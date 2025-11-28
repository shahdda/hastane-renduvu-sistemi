@extends('layouts.app')

@section('content')
    <style>
        .form-control {
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
        }

        .form-control input,
        .form-control select,
        .form-control textarea {
            padding: 0.75rem;
            border-radius: 12px;
            border: 1px solid #d1d5db;
        }
    </style>

    <div style="max-width: 720px; margin: 0 auto;">
        <h1>Hasta Kayıt Formu</h1>
        <p style="color:#64748b;">Bilgilerinizi doldurun, hesabınız oluşturulsun ve sisteme giriş yapın.</p>

        <form method="POST" action="{{ route('patients.store') }}" style="margin-top:1.5rem; display:grid; gap:1rem;">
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
                <span>TC Kimlik No</span>
                <input type="text" name="tc_kimlik_no" value="{{ old('tc_kimlik_no') }}">
                @error('tc_kimlik_no') <div class="error">{{ $message }}</div> @enderror
            </label>

            <label class="form-control">
                <span>Doğum Tarihi</span>
                <input type="date" name="dogum_tarihi" value="{{ old('dogum_tarihi') }}">
                @error('dogum_tarihi') <div class="error">{{ $message }}</div> @enderror
            </label>

            <label class="form-control">
                <span>Cinsiyet</span>
                <select name="cinsiyet">
                    <option value="" selected>Seçiniz</option>
                    @foreach (['Kadın', 'Erkek', 'Diğer'] as $cinsiyet)
                        <option value="{{ $cinsiyet }}" {{ old('cinsiyet') === $cinsiyet ? 'selected' : '' }}>
                            {{ $cinsiyet }}
                        </option>
                    @endforeach
                </select>
                @error('cinsiyet') <div class="error">{{ $message }}</div> @enderror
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

            <button type="submit" class="auth-button" style="align-self:flex-start;">Kayıt Ol</button>
        </form>
    </div>
@endsection

