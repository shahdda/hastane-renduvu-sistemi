<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DoctorRegistrationController extends Controller
{
    public function create(): View
    {
        return view('doctors.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ad' => ['required', 'string', 'max:100'],
            'soyad' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'telefon' => ['nullable', 'string', 'max:30'],
            'uzmanlik' => ['required', 'string', 'max:150'],
            'password' => ['required', 'confirmed', 'min:6'],
        ]);

        $user = User::create([
            'name' => "Dr. {$validated['ad']} {$validated['soyad']}",
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        $user->assignRole('doktor');

        Doctor::create([
            'user_id' => $user->id,
            'ad' => $validated['ad'],
            'soyad' => $validated['soyad'],
            'email' => $validated['email'],
            'telefon' => $validated['telefon'] ?? null,
            'uzmanlik' => $validated['uzmanlik'],
        ]);

        return redirect()
            ->route('login')
            ->with('status', 'Doktor kaydı alındı. Yönetici onayı sonrasında giriş yapabilirsiniz.');
    }
}
