<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class DashboardController extends Controller
{
    public function admin(): View
    {
        return view('admin.dashboard');
    }

    public function users(): View
    {
        return view('admin.users.index', [
            'users' => User::orderBy('name')->get(),
            'roles' => Role::orderBy('name')->pluck('name'),
        ]);
    }

    public function doctor(): View
    {
        return view('doctor.dashboard');
    }

    public function patient(): View
    {
        $patient = Auth::user()?->patient;

        abort_if(! $patient, 403, 'Hasta profiliniz bulunamadı.');

        $appointments = $patient->appointments()
            ->with('doctor')
            ->latest('randevu_zamani')
            ->paginate(10);

        $stats = [
            'beklemede' => $patient->appointments()->where('durum', 'beklemede')->count(),
            'onaylandi' => $patient->appointments()->where('durum', 'onaylandi')->count(),
            'reddedildi' => $patient->appointments()->where('durum', 'reddedildi')->count(),
        ];

        return view('patient.dashboard', compact('appointments', 'stats'));
    }
}

