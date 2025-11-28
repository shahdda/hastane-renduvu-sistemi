@extends('layouts.app')

@section('content')
    <style>
        :root {
            --primary-blue: #0891b2;
            --primary-dark: #0e7490;
            --accent-teal: #14b8a6;
            --soft-blue: #ecfeff;
            --navy: #164e63;
        }

        .profile-header {
            background: linear-gradient(135deg, var(--navy), var(--primary-blue));
            color: white;
            padding: 2.5rem;
            border-radius: 20px;
            margin-bottom: 2rem;
            box-shadow: 0 15px 40px rgba(8, 145, 178, 0.25);
        }

        .profile-header h1 {
            margin: 0;
            font-size: 2.5rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .profile-card {
            background: white;
            border-radius: 20px;
            padding: 2.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px rgba(8, 145, 178, 0.12);
            border: 2px solid rgba(20, 184, 166, 0.1);
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding-bottom: 1rem;
            border-bottom: 3px solid var(--soft-blue);
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .form-group label {
            font-weight: 700;
            color: var(--navy);
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            padding: 0.85rem;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            font-family: inherit;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(8, 145, 178, 0.1);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-blue), var(--accent-teal));
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(8, 145, 178, 0.4);
        }

        .btn-secondary {
            background: #6b7280;
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-secondary:hover {
            background: #4b5563;
        }

        .alert-success {
            background: #d1fae5;
            border: 2px solid #10b981;
            color: #065f46;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-weight: 600;
        }

        .error-message {
            color: #dc2626;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }

        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
            margin-bottom: 1rem;
        }

        .back-button:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateX(-5px);
        }

        .info-box {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
        }

        .info-box p {
            margin: 0;
            color: #78350f;
            font-size: 0.9rem;
        }
    </style>

    <div class="profile-header">
        <a href="{{ route('doktor.dashboard') }}" class="back-button">
            <i class="bi bi-arrow-left"></i> Geri Dön
        </a>
        
        <h1>
            <i class="bi bi-person-gear"></i>
            Profil Yönetimi
        </h1>
        <p style="margin: 0.75rem 0 0 0; font-size: 1.1rem; opacity: 0.95;">
            Kişisel bilgilerinizi ve hesap ayarlarınızı yönetin
        </p>
    </div>

    @if (session('status'))
        <div class="alert-success">
            <i class="bi bi-check-circle-fill" style="font-size: 1.5rem;"></i>
            {{ session('status') }}
        </div>
    @endif

    <div class="profile-card">
        <div class="section-title">
            <i class="bi bi-person-fill"></i>
            Kişisel Bilgiler
        </div>

        <form method="POST" action="{{ route('doktor.profile.update') }}">
            @csrf
            @method('PATCH')

            <div class="form-grid">
                <div class="form-group">
                    <label for="ad">
                        <i class="bi bi-person"></i> Ad
                    </label>
                    <input type="text" id="ad" name="ad" value="{{ old('ad', $doctor->ad) }}" required>
                    @error('ad')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="soyad">
                        <i class="bi bi-person"></i> Soyad
                    </label>
                    <input type="text" id="soyad" name="soyad" value="{{ old('soyad', $doctor->soyad) }}" required>
                    @error('soyad')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">
                        <i class="bi bi-envelope"></i> E-posta
                    </label>
                    <input type="email" id="email" name="email" value="{{ old('email', $doctor->email) }}" required>
                    @error('email')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="telefon">
                        <i class="bi bi-telephone"></i> Telefon
                    </label>
                    <input type="text" id="telefon" name="telefon" value="{{ old('telefon', $doctor->telefon) }}" placeholder="+90 5XX XXX XX XX">
                    @error('telefon')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group" style="grid-column: 1 / -1;">
                    <label for="uzmanlik">
                        <i class="bi bi-hospital"></i> Uzmanlık Alanı
                    </label>
                    <input type="text" id="uzmanlik" name="uzmanlik" value="{{ old('uzmanlik', $doctor->uzmanlik) }}" placeholder="Örn: Kardiyoloji, Dahiliye" required>
                    @error('uzmanlik')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group" style="grid-column: 1 / -1;">
                    <label for="biyografi">
                        <i class="bi bi-card-text"></i> Biyografi / Hakkımda
                    </label>
                    <textarea id="biyografi" name="biyografi" rows="5" placeholder="Kendiniz hakkında kısa bir açıklama yazın. Örn: Eğitiminiz, deneyiminiz, ilgi alanlarınız...">{{ old('biyografi', $doctor->biyografi) }}</textarea>
                    <small style="color: #64748b;">Bu bilgi hastaların sizi tanımasına yardımcı olur. (İsteğe bağlı)</small>
                    @error('biyografi')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div style="margin-top: 2rem; display: flex; gap: 1rem;">
                <button type="submit" class="btn-primary">
                    <i class="bi bi-check-circle-fill"></i>
                    Bilgileri Güncelle
                </button>
            </div>
        </form>
    </div>

    <div class="profile-card">
        <div class="section-title">
            <i class="bi bi-shield-lock"></i>
            Şifre Değiştir
        </div>

        <div class="info-box">
            <p><i class="bi bi-info-circle me-2"></i><strong>Güvenlik:</strong> Güçlü bir şifre kullanın (en az 8 karakter, harf ve rakam içeren).</p>
        </div>

        <form method="POST" action="{{ route('doktor.profile.password') }}">
            @csrf
            @method('PATCH')

            <div class="form-grid">
                <div class="form-group">
                    <label for="current_password">
                        <i class="bi bi-key"></i> Mevcut Şifre
                    </label>
                    <input type="password" id="current_password" name="current_password" required>
                    @error('current_password')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">
                        <i class="bi bi-key-fill"></i> Yeni Şifre
                    </label>
                    <input type="password" id="password" name="password" required>
                    @error('password')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">
                        <i class="bi bi-key-fill"></i> Yeni Şifre (Tekrar)
                    </label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required>
                </div>
            </div>

            <div style="margin-top: 2rem;">
                <button type="submit" class="btn-secondary">
                    <i class="bi bi-shield-check"></i>
                    Şifreyi Değiştir
                </button>
            </div>
        </form>
    </div>
@endsection

