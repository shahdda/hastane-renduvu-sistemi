@extends('layouts.app')

@section('content')
    <style>
        .auth-shell {
            min-height: calc(100vh - 140px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: clamp(1.5rem, 3vw, 3rem);
            background: linear-gradient(135deg, #f0fdfa 0%, #ecfeff 50%, #e0f2fe 100%);
        }

        .auth-card {
            width: min(640px, 100%);
            background: white;
            border-radius: 28px;
            padding: clamp(2rem, 4vw, 3rem);
            box-shadow: 0 30px 60px rgba(8, 145, 178, 0.18);
            border: 2px solid rgba(14, 116, 144, 0.12);
        }

        .form-grid {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .form-control {
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
        }

        .form-control input {
            padding: 0.95rem 1.1rem;
            border-radius: 14px;
            border: 2px solid rgba(8, 145, 178, 0.2);
            background: #f0fdfa;
            transition: all 0.3s ease;
        }

        .form-control input:focus {
            background: white;
            border-color: #0ea5e9;
            box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.15);
            outline: none;
        }

        .cta-button {
            border: none;
            padding: 1rem;
            border-radius: 16px;
            background: linear-gradient(135deg, #0891b2, #0e7490);
            color: white;
            font-weight: 700;
            font-size: 1.05rem;
            box-shadow: 0 15px 30px rgba(8, 145, 178, 0.25);
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 0.5rem;
        }

        .cta-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 40px rgba(8, 145, 178, 0.35);
        }

        .subtle-text {
            color: #475569;
            font-size: 0.95rem;
        }
    </style>

    <div class="auth-shell">
        <div class="auth-card">
            <header>
                <p style="text-transform:uppercase; letter-spacing:0.3em; color:#38bdf8; font-weight:600; margin:0;">
                    Yönetici Kaydı
                </p>
                <h2 style="margin:0.35rem 0 0.75rem;">Yeni Admin Hesabı Oluştur</h2>
                <p class="subtle-text">
                    Bu form yalnızca hastane tarafından paylaşılan gizli admin anahtarına sahip kişiler içindir.
                </p>
            </header>

            <form method="POST" action="{{ route('admin.register.store') }}" class="form-grid">
                @csrf

                <label class="form-control">
                    <span>Ad Soyad</span>
                    <input type="text" name="name" value="{{ old('name') }}" required autofocus placeholder="Örn: Mehmet Kaya">
                    @error('name')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </label>

                <label class="form-control">
                    <span>E-posta adresi</span>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="ornek@hastane.com">
                    @error('email')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </label>

                <label class="form-control">
                    <span>Şifre</span>
                    <input type="password" name="password" required placeholder="En az 8 karakter">
                    @error('password')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </label>

                <label class="form-control">
                    <span>Şifre (Tekrar)</span>
                    <input type="password" name="password_confirmation" required placeholder="Şifreyi tekrar girin">
                </label>

                <label class="form-control">
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <span>Admin Kayıt Anahtarı</span>
                        <small style="color:#94a3b8;"></small>
                    </div>
                    <input type="text" name="admin_key" required placeholder="Gizli anahtarı girin">
                    @error('admin_key')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </label>

                <button type="submit" class="cta-button">
                    Hesabı Oluştur ve Giriş Yap
                </button>

                <p class="subtle-text" style="text-align:center;">
                    Zaten hesabın var mı? <a href="{{ route('login') }}" style="color:#0ea5e9; font-weight:600;">Giriş yap</a>
                </p>
            </form>
        </div>
    </div>
@endsection

