<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PatientRegistrationController extends Controller
{
    public function create(): View
    {
        return view('patients.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ad' => ['required', 'string', 'max:100'],
            'soyad' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'telefon' => ['nullable', 'string', 'max:30'],
            'tc_kimlik_no' => ['nullable', 'string', 'max:11'],
            'dogum_tarihi' => ['nullable', 'date'],
            'cinsiyet' => ['nullable', 'in:Kadın,Erkek,Diğer'],
            'password' => ['required', 'confirmed', 'min:6'],
        ]);

        $user = User::create([
            'name' => "{$validated['ad']} {$validated['soyad']}",
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        $user->assignRole('hasta');

        Patient::create([
            'user_id' => $user->id,
            'ad' => $validated['ad'],
            'soyad' => $validated['soyad'],
            'email' => $validated['email'],
            'telefon' => $validated['telefon'] ?? null,
            'tc_kimlik_no' => $validated['tc_kimlik_no'] ?? null,
            'dogum_tarihi' => $validated['dogum_tarihi'] ?? null,
            'cinsiyet' => $validated['cinsiyet'] ?? null,
        ]);

        return redirect()
            ->route('login')
            ->with('status', 'Hasta kaydı tamamlandı. Giriş yapabilirsiniz.');
    }
}
