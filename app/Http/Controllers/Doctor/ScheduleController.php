<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\DoctorSchedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $doctor = $user->doctorProfile ?? Doctor::where('user_id', $user->id)->first();
        abort_if(! $doctor, 403, 'Doktor profiliniz bulunamadı.');

        $schedules = DoctorSchedule::where('doctor_id', $doctor->id)
            ->orderByRaw("FIELD(day_of_week, 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday')")
            ->get();

        $daysOfWeek = [
            'monday' => 'Pazartesi',
            'tuesday' => 'Salı',
            'wednesday' => 'Çarşamba',
            'thursday' => 'Perşembe',
            'friday' => 'Cuma',
            'saturday' => 'Cumartesi',
            'sunday' => 'Pazar',
        ];

        return view('doctor.schedule', compact('schedules', 'daysOfWeek', 'doctor'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $doctor = $user->doctorProfile ?? Doctor::where('user_id', $user->id)->first();
        abort_if(! $doctor, 403, 'Doktor profiliniz bulunamadı.');

        $validated = $request->validate([
            'day_of_week' => ['required', 'string', 'in:monday,tuesday,wednesday,thursday,friday,saturday,sunday'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'session_duration' => ['required', 'integer', 'min:5', 'max:120'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        DoctorSchedule::updateOrCreate(
            [
                'doctor_id' => $doctor->id,
                'day_of_week' => $validated['day_of_week'],
            ],
            [
                'start_time' => $validated['start_time'],
                'end_time' => $validated['end_time'],
                'session_duration' => $validated['session_duration'],
                'is_active' => $request->has('is_active'),
            ]
        );

        return redirect()
            ->route('doctor.schedule.index')
            ->with('status', 'Çalışma saatleri kaydedildi.');
    }

    public function destroy(DoctorSchedule $schedule): RedirectResponse
    {
        $user = Auth::user();
        $doctor = $user->doctorProfile ?? Doctor::where('user_id', $user->id)->first();
        abort_if(! $doctor, 403, 'Doktor profiliniz bulunamadı.');
        abort_if($schedule->doctor_id !== $doctor->id, 403, 'Bu çalışma saati size ait değil.');

        $schedule->delete();

        return redirect()
            ->route('doctor.schedule.index')
            ->with('status', 'Çalışma saati silindi.');
    }
}
