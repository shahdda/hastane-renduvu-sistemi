<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Notifications\AppointmentStatusNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class AppointmentController extends Controller
{
    public function index(Request $request): View
    {
        $doctor = Auth::user()?->doctorProfile;

        abort_if(! $doctor, 403, 'Doktor profiliniz bulunamadı.');

        $activeStatus = $request->query('durum', 'onaylandi');
        $validStatuses = ['onaylandi', 'reddedildi'];

        if (! in_array($activeStatus, $validStatuses, true)) {
            $activeStatus = 'onaylandi';
        }

        $baseQuery = Appointment::with('patient')
            ->where('doctor_id', $doctor->id);

        $appointments = (clone $baseQuery)
            ->when($activeStatus, fn ($query) => $query->where('durum', $activeStatus))
            ->latest('randevu_zamani')
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'beklemede' => (clone $baseQuery)->where('durum', 'beklemede')->count(),
            'onaylandi' => (clone $baseQuery)->where('durum', 'onaylandi')->count(),
            'reddedildi' => (clone $baseQuery)->where('durum', 'reddedildi')->count(),
            'bugun' => (clone $baseQuery)->whereDate('randevu_zamani', now()->toDateString())->count(),
        ];

        return view('doctor.dashboard', compact('appointments', 'activeStatus', 'stats', 'doctor'));
    }


    public function updateStatus(Request $request, Appointment $appointment): RedirectResponse
    {
        // 1. YETKİLENDİRME 
        $doctor = Auth::user()?->doctorProfile;
        abort_if(! $doctor, 403, 'Doktor profiliniz bulunamadı.');
        abort_if($appointment->doctor_id !== $doctor->id, 403, 'Bu randevu size ait değil.');

        // 2. VERİ DOĞRULAMA 
        $validated = $request->validate([
            'durum' => ['required', Rule::in(['onaylandi', 'reddedildi'])],
            'doktor_notu' => ['nullable', 'string', 'max:1000'],
        ]);

        // 3. VERİTABANI GÜNCELLEME
        $appointment->update([
            'durum' => $validated['durum'],
            'yonetici_notu' => $validated['doktor_notu'] ?? $appointment->yonetici_notu,
        ]);

      
        
        try {
            // Gerekli bilgileri bir kez alalım
            $patientEmail = $appointment->patient->user->email;
            $patientName = $appointment->patient->user->name;
            $doctorName = $appointment->doctor->ad;
            $appointmentDate = $appointment->randevu_zamani;

            // DURUM 1: EĞER DOKTOR REDDETTİYSE (İPTAL E-POSTASI)
            if ($validated['durum'] == 'reddedildi') {
                
                $emailBody = "Merhaba {$patientName},\n\n"
                           . "Dr. {$doctorName} ile olan randevunuz\n"
                           . "Tarih: {$appointmentDate}\n"
                           . "Klinik tarafından iptal edilmiştir.\n\n"
                           . "Dilerseniz web sitemiz üzerinden yeni bir randevu alabilirsiniz.";

                Mail::raw($emailBody, function ($message) use ($patientEmail) {
                    $message->to($patientEmail)
                            ->subject('ÖNEMLİ: Randevunuz İptal Edildi');
                });
            }
            
            // DURUM 2: EĞER DOKTOR ONAYLADIYSA (ONAY E-POSTASI) - YENİ EKLENDİ
            elseif ($validated['durum'] == 'onaylandi') {
                
                $emailBody = "Merhaba {$patientName},\n\n"
                           . "Dr. {$doctorName} ile olan randevunuz\n"
                           . "Tarih: {$appointmentDate}\n"
                           . "BAŞARIYLA ONAYLANMIŞTIR.\n\n"
                           . "Lütfen randevu saatinizden 15 dakika önce klinikte olunuz.";

                Mail::raw($emailBody, function ($message) use ($patientEmail) {
                    $message->to($patientEmail)
                            ->subject('Randevunuz Başarıyla Onaylandı!');
                });
            }

        } catch (\Exception $e) {
           
        }
        

        // 5. DAHİLİ BİLDİRİM 
        $recipients = array_filter([
            $appointment->patient->user,
            Auth::user(),
        ]);

        $context = $validated['durum'] === 'reddedildi' ? 'doktor_iptal' : $validated['durum'];

        $this->safeNotify($recipients, $appointment, $context);

        // 6. YÖNLENDİRME (Redirect)
        return redirect()
            ->route('doktor.dashboard')
            ->with('status', 'Randevu durumu güncellendi.');
    }

    public function reschedule(Request $request, Appointment $appointment): RedirectResponse
    {
        $doctor = Auth::user()?->doctorProfile;
        abort_if(! $doctor, 403, 'Doktor profiliniz bulunamadı.');
        abort_if($appointment->doctor_id !== $doctor->id, 403, 'Bu randevu size ait değil.');
        abort_if($appointment->durum !== 'onaylandi', 403, 'Sadece onaylı randevular düzenlenebilir.');

        $validated = $request->validate([
            'randevu_zamani' => ['required', 'date', 'after:now'],
            'degisiklik_notu' => ['nullable', 'string', 'max:500'],
        ]);

        $randevuZamani = \Carbon\Carbon::parse($validated['randevu_zamani']);

        
        $conflict = Appointment::where('doctor_id', $doctor->id)
            ->where('id', '!=', $appointment->id)
            ->whereIn('durum', ['onaylandi'])
            ->where('randevu_zamani', $randevuZamani)
            ->exists();

        if ($conflict) {
            return back()->withErrors(['randevu_zamani' => 'Bu saat zaten dolu. Lütfen farklı bir saat seçin.']);
        }

        $oldTime = $appointment->randevu_zamani->format('d.m.Y H:i');
        
        $appointment->update([
            'randevu_zamani' => $randevuZamani,
            'yonetici_notu' => ($appointment->yonetici_notu ? $appointment->yonetici_notu . "\n\n" : '') 
                             . "Doktor tarafından değiştirildi: {$oldTime} → {$randevuZamani->format('d.m.Y H:i')}"
                             . ($validated['degisiklik_notu'] ? "\nNeden: {$validated['degisiklik_notu']}" : ''),
        ]);

   
        try {
            $patientEmail = $appointment->patient->user->email;
            $patientName = $appointment->patient->user->name;
            $doctorName = $doctor->ad . ' ' . $doctor->soyad;

            $emailBody = "Merhaba {$patientName},\n\n"
                       . "Dr. {$doctorName} ile olan randevunuzun zamanı değiştirilmiştir.\n\n"
                       . "Eski Zaman: {$oldTime}\n"
                       . "Yeni Zaman: {$randevuZamani->format('d.m.Y H:i')}\n\n"
                       . "Lütfen yeni randevu saatinizi not alınız.";

            Mail::raw($emailBody, function ($message) use ($patientEmail) {
                $message->to($patientEmail)
                        ->subject('Randevu Zamanı Değiştirildi');
            });
        } catch (\Exception $e) {
            \Log::error('E-posta gönderim hatası: ' . $e->getMessage());
        }

        return redirect()
            ->route('doktor.dashboard')
            ->with('status', '✅ Randevu zamanı başarıyla değiştirildi ve hasta bilgilendirildi.');
    }
    private function safeNotify(array $recipients, Appointment $appointment, string $context): void
    {
        if (empty($recipients)) {
            return;
        }

        try {
            Notification::send($recipients, new AppointmentStatusNotification($appointment, $context));
        } catch (\Throwable $e) {
            Log::error('Doctor notification failed', [
                'appointment_id' => $appointment->id,
                'context' => $context,
                'error' => $e->getMessage(),
            ]);
        }
    }
}