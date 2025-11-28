@extends('layouts.app')

@section('content')
    @php
        $roleOptions = [
            'admin' => 'Admin (Yönetici)',
            'doktor' => 'Doktor (Doctor)',
            'hasta' => 'Hasta (Patient)',
        ];
        $selectedRole = old('role', 'hasta');
    @endphp

    <style>
        :root {
            --primary-blue: #0891b2;
            --primary-dark: #0e7490;
            --accent-teal: #14b8a6;
            --soft-blue: #ecfeff;
            --navy: #164e63;
        }

        .auth-shell {
            min-height: calc(100vh - 140px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: clamp(1.5rem, 3vw, 3rem);
            background: linear-gradient(135deg, #f0fdfa 0%, #ecfeff 50%, #e0f2fe 100%);
        }

        .auth-grid {
            width: min(1180px, 100%);
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(380px, 1fr));
            gap: 0;
            background: white;
            border-radius: 32px;
            box-shadow: 0 30px 80px rgba(8, 145, 178, 0.2);
            overflow: hidden;
            border: 2px solid rgba(20, 184, 166, 0.1);
        }

        .auth-showcase {
            position: relative;
            padding: clamp(2rem, 4vw, 3.5rem);
            background: linear-gradient(135deg, 
                var(--primary-blue) 0%, 
                var(--primary-dark) 50%, 
                var(--accent-teal) 100%
            );
            color: var(--soft-blue);
        }

        .auth-showcase::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: url('https://images.unsplash.com/photo-1504813184591-01572f98c85f?auto=format&fit=crop&w=1100&q=80');
            background-size: cover;
            background-position: center;
            opacity: 0.28;
            mix-blend-mode: lighten;
        }

        .auth-showcase > * {
            position: relative;
        }

        .trust-badges {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            margin-top: 2rem;
        }

        .trust-badges span {
            padding: 0.5rem 1rem;
            border-radius: 50px;
            background: rgba(255, 255, 255, 0.15);
            border: 2px solid rgba(255, 255, 255, 0.3);
            font-size: 0.9rem;
            backdrop-filter: blur(10px);
            font-weight: 500;
        }

        .info-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 1rem;
            margin-top: 2rem;
        }

        .info-card {
            padding: 1.25rem;
            background: rgba(255, 255, 255, 0.15);
            border: 2px solid rgba(255, 255, 255, 0.25);
            border-radius: 20px;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }

        .info-card:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }

        .auth-form {
            padding: clamp(2rem, 5vw, 3.5rem);
            background: linear-gradient(180deg, #fff, #f8fafc);
        }

        .form-grid {
            display: flex;
            flex-direction: column;
            gap: 1.1rem;
        }

        .form-control {
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
        }

        .form-control input,
        .form-control select {
            padding: 1rem 1.25rem;
            border-radius: 14px;
            border: 2px solid rgba(8, 145, 178, 0.2);
            background: #f0fdfa;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-control input:focus,
        .form-control select:focus {
            background: white;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 4px rgba(8, 145, 178, 0.1);
            outline: none;
        }

        .role-tabs {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 0.75rem;
        }

        .role-option {
            position: relative;
        }

        .role-option input {
            display: none;
        }

        .role-option label {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem 1.25rem;
            border-radius: 14px;
            border: 2px solid rgba(8, 145, 178, 0.2);
            cursor: pointer;
            font-weight: 600;
            color: var(--navy);
            background: #f0fdfa;
            transition: all 0.3s ease;
        }

        .role-option label:hover {
            border-color: var(--primary-blue);
            transform: translateY(-2px);
        }

        .role-option input:checked + label {
            border-color: var(--accent-teal);
            background: linear-gradient(135deg, var(--primary-blue), var(--accent-teal));
            color: white;
            box-shadow: 0 10px 30px rgba(8, 145, 178, 0.3);
            transform: translateY(-2px) scale(1.02);
        }

        .sample-logins {
            margin-top: 1rem;
            padding: 1rem;
            background: #e0f2fe;
            border-radius: 18px;
            border: 1px dashed #38bdf8;
        }

        .sample-logins ul {
            margin: 0.5rem 0 0;
            padding-left: 1.25rem;
            color: #0f172a;
            font-size: 0.95rem;
        }

        .auth-button {
            border: none;
            padding: 1.1rem;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--primary-blue), var(--accent-teal));
            color: white;
            font-weight: 700;
            font-size: 1.05rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px rgba(8, 145, 178, 0.25);
        }

        .auth-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(8, 145, 178, 0.4);
            background: linear-gradient(135deg, var(--accent-teal), var(--primary-blue));
        }

        .auth-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.75rem;
        }

        .back-to-home {
            position: fixed;
            top: 4rem;
            left: 1rem;
            z-index: 1000;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            background: white;
            color: var(--primary-blue);
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            box-shadow: 0 8px 25px rgba(8, 145, 178, 0.2);
            transition: all 0.3s ease;
            border: 2px solid rgba(20, 184, 166, 0.2);
        }

        .back-to-home:hover {
            background: var(--primary-blue);
            color: white;
            transform: translateX(-5px);
            box-shadow: 0 12px 35px rgba(8, 145, 178, 0.35);
        }

        .back-to-home i {
            font-size: 1.2rem;
            transition: transform 0.3s ease;
        }

        .back-to-home:hover i {
            transform: translateX(-3px);
        }

        @media (max-width: 768px) {
            .auth-grid {
                border-radius: 24px;
            }

            .trust-badges {
                flex-direction: column;
            }

            .back-to-home {
                top: 1rem;
                left: 1rem;
                padding: 0.6rem 1rem;
                font-size: 0.9rem;
            }
        }
    </style>

    <a href="{{ route('home') }}" class="back-to-home">
        <i class="bi bi-arrow-left-circle-fill"></i>
        <span>Ana Sayfa</span>
    </a>

    <div class="auth-shell">
        <div class="auth-grid">
            <aside class="auth-showcase">
                <div>
                    <p style="letter-spacing:0.4em; text-transform:uppercase; font-size:0.85rem; opacity:0.8;">
                        Hasta Randevu
                    </p>
                    
                   
                </div>


                <div class="info-cards">
                    <div class="info-card">
                        <strong style="font-size:1.6rem;">98%</strong>
                        <p style="margin:0; color:#cbd5f5;">Memnuniyet</p>
                    </div>
                    <div class="info-card">
                        <strong style="font-size:1.6rem;">+250</strong>
                        <p style="margin:0; color:#cbd5f5;">Doktor</p>
                    </div>
                    <div class="info-card">
                        <strong style="font-size:1.6rem;">45.000</strong>
                        <p style="margin:0; color:#cbd5f5;">Hasta kaydı</p>
                    </div>
                </div>
            </aside>

            <section class="auth-form">
                <header style="margin-bottom:1.5rem;">
                    <p style="color:#475569; font-weight:600; text-transform:uppercase; letter-spacing:0.25em; margin:0;">
                        Giriş Paneli
                    </p>
                    <h2 style="margin:0.2rem 0;">Hesabınıza bağlanın</h2>
                   
                </header>

                <form method="POST" action="{{ route('login.attempt') }}">
                    @csrf
                    <div class="form-grid">
                        <div>
                            <p style="margin-bottom:0.35rem; font-weight:600; color:#0f172a;">Rol seçimi</p>
                            <div class="role-tabs">
                                @foreach ($roleOptions as $value => $label)
                                    <div class="role-option">
                                        <input
                                            type="radio"
                                            id="role-{{ $value }}"
                                            name="role"
                                            value="{{ $value }}"
                                            {{ $selectedRole === $value ? 'checked' : '' }}
                                            required
                                        >
                                        <label for="role-{{ $value }}">
                                            <span>{{ $label }}</span>
                                            <span style="font-size:0.85rem; opacity:0.7;"></span>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                            @error('role')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>

                        <label class="form-control" data-field="admin-key-group" style="{{ $selectedRole === 'admin' ? '' : 'display:none;' }}">
                            <div style="display:flex; justify-content:space-between; align-items:center;">
                                <span>Admin Giriş Anahtarı</span>
                                <small style="color:#0f172a; opacity:0.6;">Ek güvenlik adımı</small>
                            </div>
                            <input
                                type="text"
                                name="admin_key"
                                inputmode="text"
                                autocomplete="off"
                            >
                            @error('admin_key')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </label>

                        <label class="form-control">
                            <span>E-posta adresi</span>
                            <input
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                placeholder="ornek@hastarandevu.com"
                            >
                            @error('email')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </label>

                        <label class="form-control">
                            <div style="display:flex; justify-content:space-between; align-items:center;">
                                <span>Şifre</span>
                                <a href="{{ url('/password/reset') }}" style="font-size:0.9rem; color:#2563eb;">Şifremi unuttum</a>
                            </div>
                            <input
                                type="password"
                                name="password"
                                required
                                placeholder="••••••••"
                            >
                            @error('password')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </label>

                        <div class="auth-actions">
                            <label style="display:flex; align-items:center; gap:0.5rem; color:#475569;">
                                <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                                <span>Beni hatırla</span>
                            </label>
                            <span style="color:#94a3b8; font-size:0.9rem;">Rolünüze göre panel yönlendirmesi yapılır.</span>
                        </div>

                        <button type="submit" class="auth-button">
                            Giriş Yap
                        </button>
                    </div>
                </form>

                <p style="margin-top:1.5rem; font-size:0.95rem; color:#475569;">
                    Yeni bir admin hesabına mı ihtiyacınız var?
                    <a href="{{ route('admin.register.create') }}" style="color:#0ea5e9; font-weight:600;">
                        Yetkili anahtarla kayıt olun
                    </a>
                </p>

            </section>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const roleInputs = document.querySelectorAll('input[name="role"]');
            const adminKeyGroup = document.querySelector('[data-field="admin-key-group"]');
            const adminKeyInput = adminKeyGroup?.querySelector('input[name="admin_key"]');

            const syncFields = () => {
                const selectedRole = document.querySelector('input[name="role"]:checked')?.value;
                const adminMode = selectedRole === 'admin';

                if (!adminKeyGroup || !adminKeyInput) {
                    return;
                }

                adminKeyGroup.style.display = adminMode ? 'flex' : 'none';

                if (adminMode) {
                    adminKeyInput.setAttribute('required', 'required');
                } else {
                    adminKeyInput.removeAttribute('required');
                    adminKeyInput.value = '';
                }
            };

            roleInputs.forEach((input) => input.addEventListener('change', syncFields));
            syncFields();
        });
    </script>
@endsection

