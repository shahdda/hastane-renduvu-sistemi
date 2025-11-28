<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoginController extends Controller
{
    
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * 
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'role' => ['required', Rule::in(['admin', 'doktor', 'hasta'])],
            'admin_key' => [
                Rule::requiredIf(fn () => $request->input('role') === 'admin'),
                'nullable',
                'string',
            ],
        ]);

        $credentials = [
            'email' => $validated['email'],
            'password' => $validated['password'],
        ];

        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }

        $request->session()->regenerate();

        $user = $request->user();

        if (! $user->hasRole($validated['role'])) {
            Auth::logout();

            throw ValidationException::withMessages([
                'role' => 'Bu kullanıcı seçtiğiniz role sahip değil.',
            ]);
        }

        if ($validated['role'] === 'admin') {
            $this->ensureValidAdminKey($validated['admin_key'] ?? '');
        }

        return $this->redirectToRole($validated['role']);
    }

   
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

   
    private function redirectPath(Request $request): string
    {
        $user = $request->user();

        foreach (['admin', 'doktor', 'hasta'] as $role) {
            if ($user?->hasRole($role)) {
                return $this->routeForRole($role);
            }
        }

        return route('login');
    }

    private function redirectToRole(string $role, ?string $status = null): RedirectResponse
    {
        $destination = $this->routeForRole($role);

        $response = redirect()->to($destination);

        if ($status) {
            $response->with('status', $status);
        }

        return $response;
    }

    private function routeForRole(string $role): string
    {
        return match ($role) {
            'admin' => route('admin.dashboard'),
            'doktor' => route('doktor.dashboard'),
            'hasta' => route('hasta.dashboard'),
            default => route('login'),
        };
    }

    private function ensureValidAdminKey(?string $provided): void
    {
        $masterKey = (string) config('auth.master_admin_key');

        if ($masterKey === '') {
            throw ValidationException::withMessages([
                'admin_key' => 'Admin giriş anahtarı yapılandırılmadı.',
            ]);
        }

        if (! hash_equals($masterKey, (string) $provided)) {
            throw ValidationException::withMessages([
                'admin_key' => 'Admin giriş anahtarı hatalı.',
            ]);
        }
    }
}

