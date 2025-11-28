<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class DoctorManagementController extends Controller
{
    public function index(): View
    {
        $doctors = Doctor::with('user')->orderBy('ad')->paginate(15);

        return view('admin.doctors.index', compact('doctors'));
    }

    public function create(): View
    {
        return view('admin.doctors.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'ad' => ['required', 'string', 'max:100'],
            'soyad' => ['required', 'string', 'max:100'],
            'telefon' => ['nullable', 'string', 'max:20'],
            'uzmanlik' => ['required', 'string', 'max:100'],
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
            ]);

            $user->assignRole('doktor');

            Doctor::create([
                'user_id' => $user->id,
                'ad' => $validated['ad'],
                'soyad' => $validated['soyad'],
                'telefon' => $validated['telefon'],
                'uzmanlik' => $validated['uzmanlik'],
            ]);
        });

        return redirect()
            ->route('admin.doctors.index')
            ->with('status', 'Doktor başarıyla eklendi.');
    }

    public function edit(Doctor $doctor): View
    {
        return view('admin.doctors.edit', compact('doctor'));
    }

    public function update(Request $request, Doctor $doctor): RedirectResponse
    {
        $validated = $request->validate([
            'ad' => ['required', 'string', 'max:100'],
            'soyad' => ['required', 'string', 'max:100'],
            'telefon' => ['nullable', 'string', 'max:20'],
            'uzmanlik' => ['required', 'string', 'max:100'],
        ]);

        $doctor->update($validated);

        return redirect()
            ->route('admin.doctors.index')
            ->with('status', 'Doktor bilgileri güncellendi.');
    }

    public function destroy(Doctor $doctor): RedirectResponse
    {
        DB::transaction(function () use ($doctor) {
          
            $doctor->appointments()->delete();
            
         
            $doctor->delete();
          
            $doctor->user->delete();
        });

        return redirect()
            ->route('admin.doctors.index')
            ->with('status', 'Doktor başarıyla silindi.');
    }
}

