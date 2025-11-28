@extends('layouts.app')

@section('content')
    <style>
        .form-control {
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
        }

        .form-control input,
        .form-control select {
            padding: 0.75rem;
            border-radius: 12px;
            border: 1px solid #d1d5db;
        }
    </style>

    <div style="max-width: 720px; margin: 0 auto;">
        <h1>Doktor Kayıt Formu</h1>
        <p style="color:#64748b;">Uzmanlığınızı ve iletişim bilgilerinizi girin. Yönetici onayından sonra sisteme giriş yapabilirsiniz.</p>

        <form method="POST" action="{{ route('doctors.store') }}" style="margin-top:1.5rem; display:grid; gap:1rem;">
            @csrf
            <div style="display:grid; gap:1rem; grid-template-columns:repeat(auto-fit, minmax(200px,1fr));">
                <label class="form-control">
                    <span>Ad</span>
                    <input type="text" name="ad" value="{{ old('ad') }}" required>
                    @error('ad') <div class="error">{{ $message }}</div> @enderror
                </label>
                <label class="form-control">
                    <span>Soyad</span>
                    <input type="text" name="soyad" value="{{ old('soyad') }}" required>
                    @error('soyad') <div class="error">{{ $message }}</div> @enderror
                </label>
            </div>

            <label class="form-control">
                <span>E-posta</span>
                <input type="email" name="email" value="{{ old('email') }}" required>
                @error('email') <div class="error">{{ $message }}</div> @enderror
            </label>

            <label class="form-control">
                <span>Telefon</span>
                <input type="text" name="telefon" value="{{ old('telefon') }}" placeholder="+90 5xx xxx xx xx">
                @error('telefon') <div class="error">{{ $message }}</div> @enderror
            </label>

            <label class="form-control">
                <span>Uzmanlık</span>
                <input type="text" name="uzmanlik" value="{{ old('uzmanlik') }}" required placeholder="Örn. Kardiyoloji">
                @error('uzmanlik') <div class="error">{{ $message }}</div> @enderror
            </label>

            <div style="display:grid; gap:1rem; grid-template-columns:repeat(auto-fit, minmax(200px,1fr));">
                <label class="form-control">
                    <span>Şifre</span>
                    <input type="password" name="password" required>
                    @error('password') <div class="error">{{ $message }}</div> @enderror
                </label>
                <label class="form-control">
                    <span>Şifre (Tekrar)</span>
                    <input type="password" name="password_confirmation" required>
                </label>
            </div>

            <button type="submit" class="auth-button" style="align-self:flex-start;">Kaydı Gönder</button>
        </form>
    </div>
@endsection

