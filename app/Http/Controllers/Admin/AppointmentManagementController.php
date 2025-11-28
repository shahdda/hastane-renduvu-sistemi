<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Notifications\AppointmentStatusNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AppointmentManagementController extends Controller
{
    public function index(Request $request): View
    {
        $query = Appointment::with(['patient.user', 'doctor.user']);

       
        if ($request->has('durum') && in_array($request->durum, ['beklemede', 'onaylandi', 'reddedildi'])) {
            $query->where('durum', $request->durum);
        }

        $appointments = $query->latest('randevu_zamani')->paginate(15);

        return view('admin.appointments.index', compact('appointments'));
    }

    public function updateStatus(Request $request, Appointment $appointment): RedirectResponse
    {
        $validated = $request->validate([
            'durum' => ['required', Rule::in(['onaylandi', 'reddedildi'])],
            'yonetici_notu' => ['nullable', 'string', 'max:1000'],
        ]);

        $oldStatus = $appointment->durum;
        $appointment->update($validated);
        
        // 
        $appointment->refresh();
        $appointment->load(['patient.user', 'doctor.user']);
      
        // 
        $recipients = [];
        
        if ($appointment->patient && $appointment->patient->user) {
            $recipients[] = $appointment->patient->user;
        }
        
        if ($appointment->doctor && $appointment->doctor->user) {
            $recipients[] = $appointment->doctor->user;
        }

        // 
        if (!empty($recipients)) {
            try {
                Notification::send($recipients, new AppointmentStatusNotification($appointment, $validated['durum']));
            } catch (\Exception $e) {
                \Log::error('Failed to send appointment notification: ' . $e->getMessage());
            }
        }

        $statusMessage = $validated['durum'] === 'onaylandi' 
            ? '✅ Randevu başarıyla onaylandı ve hasta ile doktora e-posta bildirimi gönderildi.' 
            : '❌ Randevu reddedildi ve hasta ile doktora e-posta bildirimi gönderildi.';

        return redirect()
            ->route('admin.appointments.index')
            ->with('status', $statusMessage);
    }
}
