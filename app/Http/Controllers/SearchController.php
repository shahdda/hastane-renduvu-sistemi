<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\DoctorAvailableDate;
use App\Models\DoctorSchedule;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    
    public function departments(): JsonResponse
    {
        $departments = Doctor::select('uzmanlik')
            ->distinct()
            ->whereNotNull('uzmanlik')
            ->orderBy('uzmanlik')
            ->pluck('uzmanlik');

        return response()->json($departments);
    }

   
    public function doctorsByDepartment(Request $request): JsonResponse
    {
        $request->validate([
            'uzmanlik' => 'required|string',
        ]);

        $doctors = Doctor::where('uzmanlik', $request->uzmanlik)
            ->orderBy('ad')
            ->orderBy('soyad')
            ->get()
            ->map(function ($doctor) {
                return [
                    'id' => $doctor->id,
                    'ad' => $doctor->ad,
                    'soyad' => $doctor->soyad,
                    'name' => "Dr. {$doctor->ad} {$doctor->soyad}",
                ];
            });

        return response()->json($doctors);
    }

    
    public function search(Request $request): View|JsonResponse
    {
        $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'date' => 'required|string',
        ]);

        $doctor = Doctor::findOrFail($request->doctor_id);
        
      
        $dateStr = $request->date;
        if (strpos($dateStr, '.') !== false) {
          
            $parts = explode('.', $dateStr);
            $selectedDate = Carbon::createFromDate($parts[2], $parts[1], $parts[0]);
        } else {
            $selectedDate = Carbon::parse($dateStr);
        }
        
     
        $specificDate = DoctorAvailableDate::where('doctor_id', $doctor->id)
            ->where('available_date', $selectedDate->toDateString())
            ->where('is_active', true)
            ->first();
        
        $startTime = null;
        $endTime = null;
        $sessionDuration = null;
        
        if ($specificDate) {
        
            \Log::info('Found specific date', [
                'doctor_id' => $doctor->id,
                'date' => $selectedDate->toDateString(),
                'start_time' => $specificDate->start_time,
                'end_time' => $specificDate->end_time,
            ]);
            
            $startTime = (string)$specificDate->start_time;
            $endTime = (string)$specificDate->end_time;
            $sessionDuration = $specificDate->session_duration;
        } else {
            
            $dayOfWeek = strtolower($selectedDate->format('l'));
            
            $schedule = DoctorSchedule::where('doctor_id', $doctor->id)
                ->where('day_of_week', $dayOfWeek)
                ->where('is_active', true)
                ->first();

            if (!$schedule) {
                $dayName = $selectedDate->locale('tr')->dayName;
                if ($request->expectsJson()) {
                    return response()->json([
                        'error' => "Dr. {$doctor->ad} {$doctor->soyad} için {$dayName} günü çalışma saati tanımlanmamış. Lütfen doktorun çalışma saatlerini kontrol edin.",
                        'slots' => []
                    ]);
                }
                return view('welcome', [
                    'departments' => Doctor::select('uzmanlik')->distinct()->whereNotNull('uzmanlik')->orderBy('uzmanlik')->pluck('uzmanlik'),
                    'error' => "Dr. {$doctor->ad} {$doctor->soyad} için {$dayName} günü çalışma saati tanımlanmamış. Lütfen doktorun çalışma saatlerini kontrol edin.",
                    'doctor' => $doctor,
                    'selectedDate' => $selectedDate->format('d.m.Y'),
                    'slots' => []
                ]);
            }

            \Log::info('Using weekly schedule', [
                'doctor_id' => $doctor->id,
                'day' => $dayOfWeek,
                'start_time' => $schedule->start_time,
                'end_time' => $schedule->end_time,
            ]);
            
            $startTime = (string)$schedule->start_time;
            $endTime = (string)$schedule->end_time;
            $sessionDuration = $schedule->session_duration;
        }

        
        $existingAppointments = Appointment::where('doctor_id', $doctor->id)
            ->whereDate('randevu_zamani', $selectedDate->toDateString())
            ->whereIn('durum', ['beklemede', 'onaylandi'])
            ->get()
            ->map(function ($appointment) {
                return Carbon::parse($appointment->randevu_zamani)->format('H:i');
            })
            ->toArray();

        if (strlen($startTime) == 5) {
            $startTime .= ':00';
        }
        if (strlen($endTime) == 5) { // H:i format (e.g., "17:00")
            $endTime .= ':00';
        }
        
     
        \Log::info('Generating slots', [
            'start_time' => $startTime,
            'end_time' => $endTime,
            'session_duration' => $sessionDuration,
            'booked_slots' => $existingAppointments,
        ]);
            
        $slots = $this->generateTimeSlots(
            $startTime,
            $endTime,
            $sessionDuration,
            $existingAppointments
        );
        
        
        \Log::info('Generated slots', [
            'total_slots' => count($slots),
            'available_slots' => count(array_filter($slots, fn($s) => $s['available'])),
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'slots' => $slots,
                'doctor' => [
                    'id' => $doctor->id,
                    'name' => "Dr. {$doctor->ad} {$doctor->soyad}",
                ],
                'date' => $selectedDate->format('d.m.Y'),
            ]);
        }

        return view('welcome', [
            'departments' => Doctor::select('uzmanlik')->distinct()->whereNotNull('uzmanlik')->orderBy('uzmanlik')->pluck('uzmanlik'),
            'doctor' => $doctor,
            'selectedDate' => $selectedDate->format('d.m.Y'),
            'slots' => $slots,
        ]);
    }

    
    private function generateTimeSlots($startTime, $endTime, int $sessionDuration, array $bookedSlots): array
    {
        $slots = [];
        
   
        if (is_string($startTime)) {
         
            $start = Carbon::today()->setTimeFromTimeString($startTime);
        } else {
            $start = Carbon::today()->setTimeFromTimeString($startTime->format('H:i:s'));
        }
        
        if (is_string($endTime)) {
            $end = Carbon::today()->setTimeFromTimeString($endTime);
        } else {
            $end = Carbon::today()->setTimeFromTimeString($endTime->format('H:i:s'));
        }

        $current = $start->copy();

        while ($current->lt($end)) {
            $slotTime = $current->format('H:i');
            $nextSlot = $current->copy()->addMinutes($sessionDuration);
            
         
            if ($nextSlot->lte($end)) {
                if (!in_array($slotTime, $bookedSlots)) {
                    $slots[] = [
                        'time' => $slotTime,
                        'display' => $slotTime,
                        'available' => true,
                    ];
                } else {
                    $slots[] = [
                        'time' => $slotTime,
                        'display' => $slotTime,
                        'available' => false,
                    ];
                }
            }

            $current->addMinutes($sessionDuration);
        }

        return $slots;
    }
}

