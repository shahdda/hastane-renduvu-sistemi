<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MedEase | Online Hastane Randevu Sistemi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #0891b2;
            --primary-dark: #0e7490;
            --accent-teal: #14b8a6;
            --soft-blue: #ecfeff;
            --navy: #164e63;
            --light-bg: #f0fdfa;
            --text-dark: #134e4a;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: linear-gradient(to bottom, #f0fdfa, #ffffff);
            color: var(--text-dark);
        }

        .hero-section {
            position: relative;
            min-height: 90vh;
            color: #fff;
            overflow: hidden;
            display: flex;
            align-items: center;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: url('https://images.unsplash.com/photo-1505751172876-fa1923c5c528?auto=format&fit=crop&w=2000&q=80');
            background-size: cover;
            background-position: center;
            filter: brightness(0.75);
        }

        .hero-section::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, 
                rgba(8, 145, 178, 0.88) 0%,
                rgba(14, 116, 144, 0.85) 50%,
                rgba(20, 184, 166, 0.75) 100%
            );
        }

        .hero-overlay {
            position: relative;
            z-index: 2;
        }

        .search-card {
            margin-top: -100px;
            position: relative;
            z-index: 3;
            border-radius: 24px;
            margin-bottom: 4rem;
            background: white;
            box-shadow: 0 25px 60px rgba(8, 145, 178, 0.2);
            border: 1px solid rgba(20, 184, 166, 0.1);
        }

        .how-it-works {
            background: linear-gradient(to bottom, #ffffff, var(--soft-blue));
            padding: 5rem 0;
        }

        .how-card {
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 10px 35px rgba(8, 145, 178, 0.08);
            border: 1px solid rgba(20, 184, 166, 0.15);
            background: white;
        }

        .how-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 25px 50px rgba(8, 145, 178, 0.18);
            border-color: var(--accent-teal);
        }

        .how-icon {
            width: 72px;
            height: 72px;
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.75rem;
            color: white;
            background: linear-gradient(135deg, var(--primary-blue), var(--accent-teal));
            box-shadow: 0 8px 20px rgba(8, 145, 178, 0.25);
        }

        .link-glow {
            position: relative;
            padding-bottom: 4px;
            transition: color 0.25s ease;
        }

        .link-glow::after,
        .link-glow::before {
            content: '';
            position: absolute;
            left: 0;
            bottom: -4px;
            height: 3px;
            border-radius: 999px;
        }

        .link-glow::after {
            width: 100%;
            background: linear-gradient(90deg, rgba(255, 255, 255, 0), rgba(255, 255, 255, 0.35), rgba(255, 255, 255, 0));
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .link-glow::before {
            width: 40%;
            background: linear-gradient(90deg, transparent, #ffffff, transparent);
            opacity: 0;
            transform: translateX(-150%) skewX(-15deg);
        }

        .link-glow:hover {
            color: #fff;
        }

        .link-glow:hover::after {
            opacity: 1;
        }

        .link-glow:hover::before {
            opacity: 1;
            animation: glow-trail 0.8s forwards;
        }

        @keyframes glow-trail {
            0% {
                transform: translateX(-150%) skewX(-15deg);
                opacity: 0;
            }
            40% {
                opacity: 1;
            }
            100% {
                transform: translateX(220%) skewX(-15deg);
                opacity: 0;
            }
        }

        .btn-cta-white {
            background: white;
            color: var(--primary-blue);
            border: 3px solid white;
            font-weight: 700;
            font-size: 1.1rem;
            padding: 1rem 2.5rem;
            border-radius: 50px;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }

        .btn-cta-white:hover {
            background: var(--soft-blue);
            color: var(--primary-dark);
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 15px 40px rgba(8, 145, 178, 0.35);
        }

        .doctor-link {
            color: white;
            text-decoration: none;
            font-weight: 500;
            font-size: 1.05rem;
            transition: all 0.3s ease;
            padding: 0.75rem 1.5rem;
            border: 2px solid rgba(255, 255, 255, 0.4);
            border-radius: 50px;
            display: inline-block;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
        }

        .doctor-link:hover {
            color: white;
            background: rgba(255, 255, 255, 0.2);
            border-color: white;
            transform: translateY(-2px);
        }

        .doctor-link .highlight {
            color: var(--soft-blue);
            text-decoration: none;
            font-weight: 700;
        }

        #doctor-select:disabled {
            background-color: #e9ecef;
            cursor: not-allowed;
            opacity: 0.6;
        }

        .time-slot-btn {
            transition: all 0.3s ease;
            border: 2px solid var(--primary-blue) !important;
            color: var(--primary-blue) !important;
            font-weight: 600;
            border-radius: 12px;
            padding: 0.75rem 1rem;
        }

        .time-slot-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(8, 145, 178, 0.25);
            background: var(--primary-blue) !important;
            color: white !important;
        }

        #time-slots {
            margin-top: 1.5rem;
        }

        .form-select, .form-control {
            border: 2px solid rgba(8, 145, 178, 0.2);
            border-radius: 12px;
            padding: 0.85rem 1rem;
            transition: all 0.3s ease;
        }

        .form-select:focus, .form-control:focus {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 4px rgba(8, 145, 178, 0.1);
            outline: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-blue), var(--accent-teal));
            border: none;
            border-radius: 12px;
            font-weight: 700;
            padding: 0.85rem 2rem;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(8, 145, 178, 0.3);
            background: linear-gradient(135deg, var(--primary-dark), var(--primary-blue));
        }

        header .btn-info {
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid white;
            backdrop-filter: blur(10px);
            border-radius: 50px;
            padding: 0.6rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        header .btn-info:hover {
            background: white;
            color: var(--primary-blue) !important;
            transform: translateY(-2px);
        }
            </style>
    </head>
<body>
    <header class="position-absolute top-0 start-0 end-0 py-3">
        <div class="container d-flex flex-wrap justify-content-between align-items-center hero-overlay">
            <div class="d-flex align-items-center gap-3 text-white fw-semibold">
                <div>
                    <span class="fs-4">MedEase</span>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-3 align-items-center">
                <a href="#how-it-works" class="text-white text-decoration-none fw-semibold link-glow">Sistem Özellikleri</a>
            @if (Route::has('login'))
                    <a href="{{ route('login') }}" class="btn btn-info text-white fw-semibold">Giriş Yap</a>
                @endif
            </div>
        </div>
    </header>

    <section class="hero-section d-flex align-items-center">
        <div class="container hero-overlay py-5">
            <div class="row align-items-center g-5 justify-content-center">
                <div class="col-lg-10 col-xl-8 text-center">
                    <h1 class="display-5 fw-bold mb-4">Online Hastane Randevu Sistemi</h1>
                    <div class="row justify-content-center mb-4">
                        <div class="col-lg-8">
                            <p class="lead mb-0">
                                Bölüm ve doktor seçin, randevu talebinizi oluşturun, yöneticiler hızlıca onaylasın,
                                E-posta bildirimleri ile süreçten anında haberdar olun.
                            </p>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap align-items-center gap-3 justify-content-center">
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}" class="btn btn-cta-white btn-lg px-4">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Giriş Yap
                            </a>
                        @endif
                        <a href="{{ route('doctors.create') }}" class="doctor-link">
                            Doktor musunuz? <span class="highlight">Hemen katılın</span>
                        </a>
                    </div>
                </div>
            </div>
                </div>
    </section>

    <div class="container">
        <div class="card search-card shadow-lg border-0 p-4">
            <form id="search-form" method="GET" action="{{ route('search.available-slots') }}">
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label text-muted">Bölüm Seç</label>
                        <select id="department-select" class="form-select form-select-lg" name="department">
                            <option value="">Bölüm Seçiniz</option>
                            @foreach($departments ?? [] as $department)
                                <option value="{{ $department }}" {{ request('department') === $department ? 'selected' : '' }}>{{ $department }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label text-muted">Doktor Seç</label>
                        <select id="doctor-select" class="form-select form-select-lg" name="doctor_id" disabled>
                            <option value="">Önce bölüm seçiniz</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label text-muted">Tarih</label>
                        <input type="text" id="appointment-date" name="date" class="form-control form-control-lg" 
                               placeholder="Tarih Seçin" value="{{ request('date') }}">
                    </div>
                    <div class="col-md-3 d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-search me-2"></i>Ara
                        </button>
                    </div>
                </div>
            </form>
        </div>

        @if(isset($slots) && isset($doctor))
            <div class="mt-4">
                <div class="card shadow-lg border-0 p-4">
                    <h4 class="mb-3">
                        <i class="bi bi-calendar-check me-2"></i>
                        Dr. {{ $doctor->ad }} {{ $doctor->soyad }} - {{ $selectedDate ?? '' }}
                    </h4>
                    @php
                        $availableSlots = array_filter($slots, fn($slot) => $slot['available']);
                    @endphp
                    @if(count($availableSlots) > 0)
                        <p class="text-muted mb-3">Müsait saatler ({{ count($availableSlots) }} adet):</p>
                        <div class="row g-2" id="time-slots">
                            @foreach($slots as $slot)
                                @if($slot['available'])
                                    <div class="col-md-2 col-sm-3 col-4">
                                        <a href="{{ route('login') }}?redirect=appointment&doctor_id={{ $doctor->id }}&date={{ request('date') }}&time={{ $slot['time'] }}" 
                                           class="btn btn-outline-primary w-100 time-slot-btn">
                                            {{ $slot['display'] }}
                                        </a>
                                    </div>
                                @else
                                    <div class="col-md-2 col-sm-3 col-4">
                                        <button class="btn btn-outline-secondary w-100" disabled title="Bu saat dolu">
                                            {{ $slot['display'] }}
                                        </button>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @else
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                              başka bir tarih seçin.
                        </div>
                        @if(count($slots) > 0)
                            <p class="text-muted small mt-2">Dolu saatler:</p>
                            <div class="row g-2">
                                @foreach($slots as $slot)
                                    @if(!$slot['available'])
                                        <div class="col-md-2 col-sm-3 col-4">
                                            <button class="btn btn-outline-secondary w-100" disabled>
                                                {{ $slot['display'] }}
                                            </button>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        @elseif(isset($error))
            <div class="mt-4">
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    {{ $error }}
                    <div class="mt-2">
                        <small>Doktorlar çalışma saatlerini <strong>Doktor Paneli → Çalışma Saatlerimi Yönet</strong> bölümünden ekleyebilir.</small>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <section class="how-it-works py-5" id="how-it-works">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Sistem Nasıl Çalışır?</h2>
                <p class="text-muted mb-0">
                    Doktor/Hasta rolleri, randevu ve bildirim süreçleri tek platformda birleştirildi.
                </p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="text-center p-4 h-100 border rounded-4 how-card bg-white">
                        <div class="how-icon mb-3">
                            <i class="bi bi-calendar2-check"></i>
                        </div>
                        <h5>Doktor & Tarih Seç</h5>
                        <p class="text-muted">
                            Hastalar bölüm ve doktor seçerek uygun tarih için talep oluşturur.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-center p-4 h-100 border rounded-4 how-card bg-white">
                        <div class="how-icon mb-3">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <h5>Hızlı Onay</h5>
                        <p class="text-muted">
                            Yönetici ya da doktor panelinden randevular incelenir, onay ya da ret verilir.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-center p-4 h-100 border rounded-4 how-card bg-white">
                        <div class="how-icon mb-3">
                            <i class="bi bi-chat-left-text"></i>
                        </div>
                        <h5>E-posta ile Bilgilendirme</h5>
                        <p class="text-muted">
                            Onay/iptal durumlarında e-posta bildirimleri otomatik gönderilir.
                        </p>
                    </div>
                </div>
            </div>
                </div>
    </section>

    <footer class="py-5 mt-5" style="background: linear-gradient(135deg, var(--navy), var(--primary-dark)); color:#ecfeff;">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <h5 class="fw-bold mb-3" style="color: var(--soft-blue);">
                        <i class="bi bi-heart-pulse-fill me-2"></i>MedEase
                    </h5>
                    <p style="color: #cffafe; opacity: 0.9; line-height: 1.7;">
                        Modern ve güvenilir online hastane randevu sistemi. Doktorunuza kolayca ulaşın.
                    </p>
                </div>
                <div class="col-md-4">
                    <h6 class="fw-bold mb-3" style="color: var(--soft-blue);">Hızlı Bağlantılar</h6>
                    <ul style="list-style: none; padding: 0; color: #cffafe;">
                        <li class="mb-2">
                            <a href="{{ route('home') }}" style="color: #cffafe; text-decoration: none; transition: 0.3s;">
                                <i class="bi bi-house me-2"></i>Ana Sayfa
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="{{ route('login') }}" style="color: #cffafe; text-decoration: none; transition: 0.3s;">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Giriş Yap
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="{{ route('doctors.create') }}" style="color: #cffafe; text-decoration: none; transition: 0.3s;">
                                <i class="bi bi-person-badge me-2"></i>Doktor Kaydı
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h6 class="fw-bold mb-3" style="color: var(--soft-blue);">İletişim</h6>
                    <p style="color: #cffafe; opacity: 0.9;">
                        <i class="bi bi-envelope me-2"></i>info@medease.com<br>
                        <i class="bi bi-telephone me-2"></i>+90 (555) 123 45 67<br>
                        <i class="bi bi-geo-alt me-2"></i>İstanbul, Türkiye
                    </p>
                </div>
            </div>
            <hr style="border-color: rgba(236, 254, 255, 0.2); margin: 2rem 0;">
            <p class="text-center mb-0" style="color: #cffafe; opacity: 0.7;">
                © {{ date('Y') }} MedEase. Tüm hakları saklıdır.
            </p>
        </div>
    </footer>

    <style>
        footer a:hover {
            color: var(--soft-blue) !important;
            padding-left: 5px;
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        flatpickr("#appointment-date", {
            dateFormat: "d.m.Y",
            minDate: "today",
            locale: {
                firstDayOfWeek: 1
            }
        });

        // Function to load doctors for a department
        function loadDoctors(department, selectedDoctorId = null) {
            const doctorSelect = document.getElementById('doctor-select');
            
            if (!department) {
                doctorSelect.innerHTML = '<option value="">Önce bölüm seçiniz</option>';
                doctorSelect.disabled = true;
                return;
            }
            
            // Clear and disable doctor dropdown
            doctorSelect.innerHTML = '<option value="">Yükleniyor...</option>';
            doctorSelect.disabled = true;
            
            // Fetch doctors for selected department
            fetch(`{{ route('api.doctors') }}?uzmanlik=${encodeURIComponent(department)}`, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    doctorSelect.innerHTML = '<option value="">Doktor Seçiniz</option>';
                    
                    if (data.length === 0) {
                        doctorSelect.innerHTML = '<option value="">Bu bölümde doktor bulunamadı</option>';
                    } else {
                        data.forEach(doctor => {
                            const option = document.createElement('option');
                            option.value = doctor.id;
                            option.textContent = doctor.name;
                            if (selectedDoctorId && doctor.id == selectedDoctorId) {
                                option.selected = true;
                            }
                            doctorSelect.appendChild(option);
                        });
                        doctorSelect.disabled = false;
                    }
                })
                .catch(error => {
                    console.error('Error fetching doctors:', error);
                    doctorSelect.innerHTML = '<option value="">Hata oluştu. Lütfen tekrar deneyin.</option>';
                    doctorSelect.disabled = true;
                });
        }

        // Department change handler
        document.getElementById('department-select').addEventListener('change', function() {
            loadDoctors(this.value);
        });

        // Load doctors on page load if department is already selected
        @if(request('department'))
            document.addEventListener('DOMContentLoaded', function() {
                const selectedDepartment = '{{ request('department') }}';
                const selectedDoctorId = {{ request('doctor_id') ?: 'null' }};
                
                if (selectedDepartment) {
                    loadDoctors(selectedDepartment, selectedDoctorId);
                }
            });
        @endif
    </script>
    </body>
</html>

