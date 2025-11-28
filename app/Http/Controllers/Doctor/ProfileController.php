<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(): View
    {
        $doctor = Auth::user()?->doctorProfile;
        abort_if(! $doctor, 403, 'Doktor profiliniz bulunamadı.');

        $user = Auth::user();

        return view('doctor.profile', compact('doctor', 'user'));
    }

    public function update(Request $request): RedirectResponse
    {
        $doctor = Auth::user()?->doctorProfile;
        abort_if(! $doctor, 403, 'Doktor profiliniz bulunamadı.');

        $validated = $request->validate([
            'ad' => ['required', 'string', 'max:100'],
            'soyad' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'telefon' => ['nullable', 'string', 'max:20'],
            'uzmanlik' => ['required', 'string', 'max:100'],
            'biyografi' => ['nullable', 'string', 'max:1000'],
        ]);

        $doctor->update($validated);

        if ($doctor->user->email !== $validated['email']) {
            $doctor->user->update(['email' => $validated['email']]);
        }

        return redirect()
            ->route('doktor.profile.edit')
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
            ->route('doktor.profile.edit')
            ->with('status', '✅ Şifreniz başarıyla değiştirildi.');
    }
}

