<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\DoctorAvailableDate;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AvailableDateController extends Controller
{
    public function index(Request $request): View
    {
        $doctor = Auth::user()?->doctorProfile;
        abort_if(! $doctor, 403, 'Doktor profiliniz bulunamadı.');

        $requestedYear = (int) $request->get('year', now()->year);
        $requestedMonth = (int) $request->get('month', now()->month);

        $referenceDate = Carbon::create($requestedYear, $requestedMonth, 1)->startOfMonth();
        $year = $referenceDate->year;
        $month = $referenceDate->month;

        $availableDates = $doctor->availableDates()
            ->forMonth($year, $month)
            ->orderBy('available_date')
            ->orderBy('start_time')
            ->get();

        return view('doctor.available-dates', [
            'availableDates' => $availableDates,
            'doctor' => $doctor,
            'year' => $year,
            'month' => $month,
            'referenceDate' => $referenceDate,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $doctor = Auth::user()?->doctorProfile;
        abort_if(! $doctor, 403, 'Doktor profiliniz bulunamadı.');

        $validated = $request->validate([
            'available_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'session_duration' => ['required', 'integer', 'min:5', 'max:120'],
            'is_active' => ['boolean'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $slot = $doctor->availableDates()->create($validated);

        $targetDate = Carbon::parse($slot->available_date);

        return redirect()
            ->route('doctor.available-dates.index', [
                'year' => $targetDate->year,
                'month' => $targetDate->month,
            ])
            ->with('status', 'Tarih başarıyla eklendi.');
    }

    public function update(Request $request, DoctorAvailableDate $availableDate): RedirectResponse
    {
        $doctor = Auth::user()?->doctorProfile;
        abort_if(! $doctor || $availableDate->doctor_id !== $doctor->id, 403);

        $validated = $request->validate([
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'session_duration' => ['required', 'integer', 'min:5', 'max:120'],
            'is_active' => ['boolean'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $availableDate->update($validated);

        $targetDate = Carbon::parse($availableDate->available_date);

        return redirect()
            ->route('doctor.available-dates.index', [
                'year' => $targetDate->year,
                'month' => $targetDate->month,
            ])
            ->with('status', 'Tarih başarıyla güncellendi.');
    }

    public function destroy(DoctorAvailableDate $availableDate): RedirectResponse
    {
        $doctor = Auth::user()?->doctorProfile;
        abort_if(! $doctor || $availableDate->doctor_id !== $doctor->id, 403);

        $availableDate->delete();

        $targetDate = Carbon::parse($availableDate->available_date);

        return redirect()
            ->route('doctor.available-dates.index', [
                'year' => $targetDate->year,
                'month' => $targetDate->month,
            ])
            ->with('status', 'Tarih başarıyla silindi.');
    }

   
    public function copyDates(Request $request): RedirectResponse
    {
        $doctor = Auth::user()?->doctorProfile;
        abort_if(! $doctor, 403);

        $validated = $request->validate([
            'from_date' => ['required', 'date'],
            'to_date' => ['required', 'date', 'after:from_date'],
            'copy_count' => ['required', 'integer', 'min:1', 'max:30'],
        ]);

        $sourceDate = Carbon::parse($validated['from_date']);
        $targetDate = Carbon::parse($validated['to_date']);
        
       
        $sourceDates = $doctor->availableDates()
            ->where('available_date', $sourceDate->toDateString())
            ->where('is_active', true)
            ->get();

        if ($sourceDates->isEmpty()) {
            return back()->with('error', 'Kopyalanacak tarih bulunamadı.');
        }

       
        for ($i = 0; $i < $validated['copy_count']; $i++) {
            $newDate = $targetDate->copy()->addDays($i * 7); 

            foreach ($sourceDates as $sourceSlot) {
                $doctor->availableDates()->create([
                    'available_date' => $newDate,
                    'start_time' => $sourceSlot->start_time,
                    'end_time' => $sourceSlot->end_time,
                    'session_duration' => $sourceSlot->session_duration,
                    'is_active' => true,
                    'notes' => $sourceSlot->notes,
                ]);
            }
        }

        return redirect()
            ->route('doctor.available-dates.index')
            ->with('status', "Tarihler başarıyla kopyalandı ({$validated['copy_count']} hafta).");
    }
}

