<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Notifications\AppointmentStatusNotification;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\Rule;
use Illuminate\View\View;


class AppointmentController extends Controller
{
    public function create(): View
    {
        $patient = Auth::user()?->patient;

        abort_if(! $patient, 403, 'Hasta profiliniz bulunamadı.');

        $doctors = Doctor::orderBy('ad')->get();

        $departments = Doctor::select('uzmanlik')
            ->distinct()
            ->whereNotNull('uzmanlik')
            ->orderBy('uzmanlik')
            ->pluck('uzmanlik');

        return view('appointments.create', compact('patient', 'doctors', 'departments'));
    }

    public function store(Request $request): RedirectResponse
    {
        $patient = Auth::user()?->patient;

        abort_if(! $patient, 403, 'Hasta profiliniz bulunamadı.');

        $validated = $request->validate([
            'doctor_id' => ['required', Rule::exists('doctors', 'id')],
            'randevu_zamani' => ['required', 'date', 'after:now'],
            'sikayet' => ['nullable', 'string', 'max:2000'],
        ]);

        $randevuZamani = Carbon::parse($validated['randevu_zamani']);

        $conflict = Appointment::where('doctor_id', $validated['doctor_id'])
            ->whereIn('durum', ['beklemede', 'onaylandi'])
            ->where('randevu_zamani', $randevuZamani)
            ->exists();

        if ($conflict) {
            return back()
                ->withErrors(['randevu_zamani' => 'Bu doktor için seçilen saat dolu. Lütfen farklı bir saat deneyin.'])
                ->withInput();
        }

        $appointment = Appointment::create([
            'patient_id' => $patient->id,
            'doctor_id' => $validated['doctor_id'],
            'randevu_zamani' => $randevuZamani,
            'durum' => 'onaylandi',
            'sikayet' => $validated['sikayet'] ?? null,
        ]);

        $recipients = array_filter([
            $appointment->patient->user,
            $appointment->doctor->user,
        ]);

        $this->sendNotification($recipients, $appointment, 'onaylandi');

        return redirect()
            ->route('appointments.create')
            ->with('status', '✅ Randevunuz başarıyla oluşturuldu! Belirlenen tarih ve saatte kliniğimize bekleriz.');
    }

    public function cancel(Appointment $appointment): RedirectResponse
    {
        $patient = Auth::user()?->patient;

        abort_if(! $patient, 403, 'Hasta profiliniz bulunamadı.');
        abort_if($appointment->patient_id !== $patient->id, 403, 'Bu randevu size ait değil.');
        abort_if($appointment->durum === 'reddedildi', 400, 'Bu randevu zaten iptal edilmiş.');

        $appointment->update([
            'durum' => 'reddedildi',
            'yonetici_notu' => 'Hasta tarafından iptal edildi.',
        ]);

        $recipients = array_filter([
            $appointment->doctor->user,
            Auth::user(),
        ]);

        $this->sendNotification($recipients, $appointment, 'hasta_iptal');

        return redirect()
            ->route('hasta.dashboard')
            ->with('status', 'Randevunuz başarılı şekilde iptal edildi.');
    }

    /**
     * Güvenli şekilde bildirim gönderimi.
     */
    private function sendNotification(array $recipients, Appointment $appointment, string $context): void
    {
        if (empty($recipients)) {
            return;
        }

        try {
            Notification::send($recipients, new AppointmentStatusNotification($appointment, $context));
        } catch (\Throwable $e) {
            Log::error('Appointment notification failed', [
                'appointment_id' => $appointment->id,
                'context' => $context,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
