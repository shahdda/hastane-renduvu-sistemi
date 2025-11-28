<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminRegistrationController extends Controller
{
    public function create(): View
    {
        return view('admin.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'admin_key' => ['required', 'string'],
        ]);

        $this->ensureValidAdminKey($validated['admin_key']);

        /** @var User $user */
        $user = User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        $user->assignRole('admin');

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('admin.dashboard')
            ->with('status', 'Yeni admin hesabı başarıyla oluşturuldu.');
    }

    private function ensureValidAdminKey(string $provided): void
    {
        $masterKey = (string) config('auth.master_admin_key');

        if ($masterKey === '') {
            throw ValidationException::withMessages([
                'admin_key' => 'Admin kayıt anahtarı yapılandırılmadı.',
            ]);
        }

        if (! hash_equals($masterKey, $provided)) {
            throw ValidationException::withMessages([
                'admin_key' => 'Admin kayıt anahtarı hatalı.',
            ]);
        }
    }
}

