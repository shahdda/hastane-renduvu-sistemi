<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{<?php
<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(): View
    {
        $patient = Auth::user()?->patient;
        abort_if(! $patient, 403, 'Hasta profiliniz bulunamadı.');

        $user = Auth::user();

        return view('patient.profile', compact('patient', 'user'));
    }

    // ...existing code...
    public function update(Request $request): RedirectResponse
    {
        $patient = Auth::user()?->patient;
        abort_if(! $patient, 403, 'Hasta profiliniz bulunamadı.');

        $validated = $request->validate([
            'ad' => ['required', 'string', 'max:100'],
            'soyad' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore(Auth::id())],
            'telefon' => ['nullable', 'string', 'max:30'],
            'tc_kimlik_no' => ['nullable', 'string', 'max:11'],
            'dogum_tarihi' => ['nullable', 'date'],
            'cinsiyet' => ['nullable', 'in:Kadın,Erkek,Diğer'],
        ]);

        // Only update patient-specific fields on the patient model
        $patientData = [
            'ad' => $validated['ad'],
            'soyad' => $validated['soyad'],
            'telefon' => $validated['telefon'] ?? null,
            'tc_kimlik_no' => $validated['tc_kimlik_no'] ?? null,
            'dogum_tarihi' => $validated['dogum_tarihi'] ?? null,
            'cinsiyet' => $validated['cinsiyet'] ?? null,
        ];
        $patient->update($patientData);

        // Update user email and name on the users table
        Auth::user()->update([
            'email' => $validated['email'],
            'name' => "{$validated['ad']} {$validated['soyad']}",
        ]);

        return redirect()
            ->route('patient.profile.edit')
            ->with('status', '✅ Profil bilgileriniz başarıyla güncellendi.');
    }
    // ...existing code...

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'min:8', 'confirmed'],
        ]);

        $user = Auth::user();

        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Mevcut şifre yanlış.']);
        }

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()
            ->route('patient.profile.edit')
            ->with('status', '✅ Şifreniz başarıyla değiştirildi.');
    }
}
        $user = Auth::user();

        return view('patient.profile', compact('patient', 'user'));
    }

    public function update(Request $request): RedirectResponse
    {
        $patient = Auth::user()?->patient;
        abort_if(! $patient, 403, 'Hasta profiliniz bulunamadı.');

        $validated = $request->validate([
            'ad' => ['required', 'string', 'max:100'],
            'soyad' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore(Auth::id())],
            'telefon' => ['nullable', 'string', 'max:30'],
            'tc_kimlik_no' => ['nullable', 'string', 'max:11'],
            'dogum_tarihi' => ['nullable', 'date'],
            'cinsiyet' => ['nullable', 'in:Kadın,Erkek,Diğer'],
        ]);

        $patient->update($validated);

        // Update user email and name if changed
        Auth::user()->update([
            'email' => $validated['email'],
            'name' => "{$validated['ad']} {$validated['soyad']}",
        ]);

        return redirect()
            ->route('patient.profile.edit')
            ->with('status', '✅ Profil bilgileriniz başarıyla güncellendi.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'min:8', 'confirmed'],
        ]);

        $user = Auth::user();

        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Mevcut şifre yanlış.']);
        }

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()
            ->route('patient.profile.edit')
            ->with('status', '✅ Şifreniz başarıyla değiştirildi.');
    }
}
}
