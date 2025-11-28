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

        .info-box {
            background: linear-gradient(135deg, #dbeafe, #bfdbfe);
            border: 2px solid #3b82f6;
            border-radius: 14px;
            padding: 1.25rem;
            margin-top: 1.5rem;
            display: flex;
            align-items: start;
            gap: 1rem;
        }

        .info-box i {
            color: #1e40af;
            font-size: 1.5rem;
        }
    </style>

    <div style="background: linear-gradient(135deg, var(--primary-blue), var(--accent-teal)); padding: 2.5rem; border-radius: 20px; margin-bottom: 2rem; color: white; box-shadow: 0 15px 40px rgba(8, 145, 178, 0.25);">
        <h1 style="margin: 0; font-size: 2.5rem; font-weight: 800; display: flex; align-items: center; gap: 1rem;">
            <i class="bi bi-pencil-square"></i>
            Doktor Bilgilerini Düzenle
        </h1>
        <p style="margin: 0.75rem 0 0 0; font-size: 1.1rem; opacity: 0.95;">
            Dr. {{ $doctor->ad }} {{ $doctor->soyad }} - {{ $doctor->uzmanlik }}
        </p>
    </div>

    <div class="info-box">
        <i class="bi bi-info-circle-fill"></i>
        <div>
            <strong style="display: block; margin-bottom: 0.5rem; color: #1e40af;">Bilgilendirme</strong>
            <p style="margin: 0; color: #1e3a8a;">
                Doktorun e-posta adresi ve şifre bilgilerini değiştirmek için ayrı bir kullanıcı yönetimi sayfası kullanmalısınız.
                Bu formda sadece doktorun kişisel ve profesyonel bilgilerini güncelleyebilirsiniz.
            </p>
        </div>
    </div>

    <div class="form-container">
        <form method="POST" action="{{ route('admin.doctors.update', $doctor) }}">
            @csrf
            @method('PATCH')

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" for="ad">
                        <i class="bi bi-person"></i>
                        Ad
                    </label>
                    <input type="text" class="form-control" id="ad" name="ad" 
                           value="{{ old('ad', $doctor->ad) }}" required>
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
                           value="{{ old('soyad', $doctor->soyad) }}" required>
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
                           value="{{ old('telefon', $doctor->telefon) }}">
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
                        @php
                            $specialties = ['Kardiyoloji', 'Nöroloji', 'Ortopedi', 'Pediatri', 'Dahiliye', 'Genel Cerrahi', 'Göz Hastalıkları', 'KBB', 'Dermatoloji', 'Psikiyatri'];
                        @endphp
                        @foreach($specialties as $specialty)
                            <option value="{{ $specialty }}" {{ old('uzmanlik', $doctor->uzmanlik) == $specialty ? 'selected' : '' }}>
                                {{ $specialty }}
                            </option>
                        @endforeach
                    </select>
                    @error('uzmanlik')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-submit">
                    <i class="bi bi-check-circle-fill"></i>
                    Değişiklikleri Kaydet
                </button>
                <a href="{{ route('admin.doctors.index') }}" class="btn-cancel">
                    <i class="bi bi-x-circle"></i>
                    İptal
                </a>
            </div>
        </form>
    </div>
@endsection

