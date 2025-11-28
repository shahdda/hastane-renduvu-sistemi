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

        .form-container {
            background: linear-gradient(135deg, white, var(--soft-blue));
            border-radius: 24px;
            padding: 2.5rem;
            margin-top: 2rem;
            box-shadow: 0 15px 45px rgba(8, 145, 178, 0.15);
            border: 2px solid rgba(20, 184, 166, 0.1);
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-top: 1.5rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .form-label {
            font-weight: 700;
            color: var(--navy);
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-control {
            padding: 0.95rem 1.1rem;
            border: 2px solid rgba(8, 145, 178, 0.2);
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #f0fdfa;
            width: 100%;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 4px rgba(8, 145, 178, 0.1);
            background: white;
        }

        .btn-submit {
            padding: 1.1rem 2.5rem;
            background: linear-gradient(135deg, var(--primary-blue), var(--accent-teal));
            color: white;
            border: none;
            border-radius: 14px;
            font-weight: 700;
            font-size: 1.05rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px rgba(8, 145, 178, 0.3);
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 35px rgba(8, 145, 178, 0.4);
        }

        .btn-cancel {
            padding: 1.1rem 2.5rem;
            background: linear-gradient(135deg, #e2e8f0, #cbd5e1);
            color: var(--navy);
            border: none;
            border-radius: 14px;
            font-weight: 700;
            font-size: 1.05rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
        }

        .btn-cancel:hover {
            transform: translateY(-2px);
            background: linear-gradient(135deg, #cbd5e1, #94a3b8);
        }

        .form-actions {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            flex-wrap: wrap;
        }

        .section-title {
            color: var(--navy);
            font-weight: 700;
            font-size: 1.3rem;
            margin-top: 2rem;
            margin-bottom: 1rem;
            padding-bottom: 0.75rem;
            border-bottom: 3px solid var(--accent-teal);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .section-title i {
            color: var(--primary-blue);
        }
    </style>

    <div style="background: linear-gradient(135deg, var(--primary-blue), var(--accent-teal)); padding: 2.5rem; border-radius: 20px; margin-bottom: 2rem; color: white; box-shadow: 0 15px 40px rgba(8, 145, 178, 0.25);">
        <h1 style="margin: 0; font-size: 2.5rem; font-weight: 800; display: flex; align-items: center; gap: 1rem;">
            <i class="bi bi-person-plus-fill"></i>
            Yeni Doktor Ekle
        </h1>
        <p style="margin: 0.75rem 0 0 0; font-size: 1.1rem; opacity: 0.95;">
            Sisteme yeni bir doktor kaydı oluşturun
        </p>
    </div>

    <div class="form-container">
        <form method="POST" action="{{ route('admin.doctors.store') }}">
            @csrf

            <h3 class="section-title">
                <i class="bi bi-person-circle"></i>
                Kullanıcı Bilgileri
            </h3>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" for="name">
                        <i class="bi bi-person-badge"></i>
                        Kullanıcı Adı
                    </label>
                    <input type="text" class="form-control" id="name" name="name" 
                           value="{{ old('name') }}" required placeholder="Örn: Dr. Ahmet Yılmaz">
                    @error('name')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">
                        <i class="bi bi-envelope-fill"></i>
                        E-posta
                    </label>
                    <input type="email" class="form-control" id="email" name="email" 
                           value="{{ old('email') }}" required placeholder="ornek@hastane.com">
                    @error('email')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">
                        <i class="bi bi-lock-fill"></i>
                        Şifre
                    </label>
                    <input type="password" class="form-control" id="password" name="password" 
                           required placeholder="En az 8 karakter">
                    @error('password')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="password_confirmation">
                        <i class="bi bi-lock-fill"></i>
                        Şifre Tekrar
                    </label>
                    <input type="password" class="form-control" id="password_confirmation" 
                           name="password_confirmation" required placeholder="Şifreyi tekrar girin">
                </div>
            </div>

            <h3 class="section-title">
                <i class="bi bi-hospital"></i>
                Doktor Bilgileri
            </h3>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" for="ad">
                        <i class="bi bi-person"></i>
                        Ad
                    </label>
                    <input type="text" class="form-control" id="ad" name="ad" 
                           value="{{ old('ad') }}" required placeholder="Ahmet">
                    @error('ad')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="soyad">
                        <i class="bi bi-person"></i>
                        Soyad
                    </label>
                    <input type="text" class="form-control" id="soyad" name="soyad" 
                           value="{{ old('soyad') }}" required placeholder="Yılmaz">
                    @error('soyad')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="telefon">
                        <i class="bi bi-telephone-fill"></i>
                        Telefon
                    </label>
                    <input type="text" class="form-control" id="telefon" name="telefon" 
                           value="{{ old('telefon') }}" placeholder="+90 555 123 45 67">
                    @error('telefon')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="uzmanlik">
                        <i class="bi bi-heart-pulse"></i>
                        Uzmanlık Alanı
                    </label>
                    <select class="form-control" id="uzmanlik" name="uzmanlik" required>
                        <option value="">Seçiniz</option>
                        <option value="Kardiyoloji" {{ old('uzmanlik') == 'Kardiyoloji' ? 'selected' : '' }}>Kardiyoloji</option>
                        <option value="Nöroloji" {{ old('uzmanlik') == 'Nöroloji' ? 'selected' : '' }}>Nöroloji</option>
                        <option value="Ortopedi" {{ old('uzmanlik') == 'Ortopedi' ? 'selected' : '' }}>Ortopedi</option>
                        <option value="Pediatri" {{ old('uzmanlik') == 'Pediatri' ? 'selected' : '' }}>Pediatri</option>
                        <option value="Dahiliye" {{ old('uzmanlik') == 'Dahiliye' ? 'selected' : '' }}>Dahiliye</option>
                        <option value="Genel Cerrahi" {{ old('uzmanlik') == 'Genel Cerrahi' ? 'selected' : '' }}>Genel Cerrahi</option>
                        <option value="Göz Hastalıkları" {{ old('uzmanlik') == 'Göz Hastalıkları' ? 'selected' : '' }}>Göz Hastalıkları</option>
                        <option value="KBB" {{ old('uzmanlik') == 'KBB' ? 'selected' : '' }}>KBB (Kulak Burun Boğaz)</option>
                        <option value="Dermatoloji" {{ old('uzmanlik') == 'Dermatoloji' ? 'selected' : '' }}>Dermatoloji</option>
                        <option value="Psikiyatri" {{ old('uzmanlik') == 'Psikiyatri' ? 'selected' : '' }}>Psikiyatri</option>
                    </select>
                    @error('uzmanlik')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-submit">
                    <i class="bi bi-check-circle-fill"></i>
                    Doktoru Kaydet
                </button>
                <a href="{{ route('admin.doctors.index') }}" class="btn-cancel">
                    <i class="bi bi-x-circle"></i>
                    İptal
                </a>
            </div>
        </form>
    </div>
@endsection

