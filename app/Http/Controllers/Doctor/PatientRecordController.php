<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PatientRecordController extends Controller
{
    public function show(Patient $patient): View
    {
        $doctor = Auth::user()?->doctorProfile;
        abort_if(! $doctor, 403, 'Doktor profiliniz bulunamadı.');

        $appointments = $patient->appointments()
            ->where('doctor_id', $doctor->id)
            ->with('doctor')
            ->latest('randevu_zamani')
            ->get();

        abort_if($appointments->isEmpty(), 403, 'Bu hasta ile randevunuz bulunmuyor.');

        return view('doctor.patient-record', compact('patient', 'appointments', 'doctor'));
    }
}

