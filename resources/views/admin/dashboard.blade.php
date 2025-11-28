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

        .stats-grid {
            display: grid;
            gap: 1.5rem;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            margin-top: 2rem;
        }

        .stats-card {
            background: linear-gradient(135deg, white, var(--soft-blue));
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 10px 35px rgba(8, 145, 178, 0.15);
            border: 2px solid rgba(20, 184, 166, 0.1);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .stats-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(20, 184, 166, 0.1), transparent);
            transition: all 0.5s ease;
        }

        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 50px rgba(8, 145, 178, 0.25);
            border-color: var(--accent-teal);
        }

        .stats-card:hover::before {
            top: -10%;
            right: -10%;
        }

        .stats-card-content {
            position: relative;
            z-index: 1;
        }

        .stats-card-content strong {
            background: linear-gradient(135deg, var(--primary-blue), var(--accent-teal));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-size: 2.5rem;
            font-weight: 800;
            display: block;
            margin-top: 0.5rem;
        }

        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-top: 3rem;
        }

        .action-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 10px 35px rgba(8, 145, 178, 0.12);
            border: 2px solid rgba(20, 184, 166, 0.1);
            transition: all 0.3s ease;
        }

        .action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 45px rgba(8, 145, 178, 0.2);
        }

        .action-card h3 {
            color: var(--navy);
            font-weight: 700;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .action-card h3 i {
            color: var(--primary-blue);
            font-size: 1.5rem;
        }

        .action-card p {
            color: #64748b;
            margin-bottom: 1.5rem;
        }

        .btn-action {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.85rem 1.75rem;
            background: linear-gradient(135deg, var(--primary-blue), var(--accent-teal));
            color: white;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 700;
            transition: all 0.3s ease;
            box-shadow: 0 5px 20px rgba(8, 145, 178, 0.25);
        }

        .btn-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(8, 145, 178, 0.35);
            color: white;
        }
    </style>

    <div style="background: linear-gradient(135deg, var(--primary-blue), var(--accent-teal)); padding: 2.5rem; border-radius: 20px; margin-bottom: 2rem; color: white; box-shadow: 0 15px 40px rgba(8, 145, 178, 0.25);">
        <h1 style="margin: 0; font-size: 2.5rem; font-weight: 800; display: flex; align-items: center; gap: 1rem;">
            <i class="bi bi-shield-fill-check"></i>
            Admin Panel
        </h1>
        <p style="margin: 0.75rem 0 0 0; font-size: 1.1rem; opacity: 0.95;">
            Sistem yönetimi ve kontrol paneli - Doktorları yönetin, randevuları takip edin
        </p>
    </div>

    @php
        $totalDoctors = \App\Models\Doctor::count();
        $totalPatients = \App\Models\Patient::count();
        $todayAppointments = \App\Models\Appointment::whereDate('randevu_zamani', today())->count();
    @endphp

    <div class="stats-grid">
        <div class="stats-card">
            <div class="stats-card-content">
                <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.5rem;">
                    <i class="bi bi-person-badge" style="font-size: 1.5rem; color: var(--primary-blue);"></i>
                    <p style="margin:0; color: var(--navy); font-weight: 600; font-size: 0.95rem;">Toplam Doktor</p>
                </div>
                <strong>{{ $totalDoctors }}</strong>
            </div>
        </div>

        <div class="stats-card">
            <div class="stats-card-content">
                <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.5rem;">
                    <i class="bi bi-people" style="font-size: 1.5rem; color: var(--accent-teal);"></i>
                    <p style="margin:0; color: var(--navy); font-weight: 600; font-size: 0.95rem;">Toplam Hasta</p>
                </div>
                <strong>{{ $totalPatients }}</strong>
            </div>
        </div>

        <div class="stats-card">
            <div class="stats-card-content">
                <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.5rem;">
                    <i class="bi bi-calendar-check" style="font-size: 1.5rem; color: #10b981;"></i>
                    <p style="margin:0; color: var(--navy); font-weight: 600; font-size: 0.95rem;">Bugünkü Randevular</p>
                </div>
                <strong>{{ $todayAppointments }}</strong>
            </div>
        </div>
    </div>

    <div class="quick-actions">
        <div class="action-card">
            <h3>
                <i class="bi bi-calendar2-check"></i>
                Randevu Yönetimi
            </h3>
            <p>Tüm randevuları görüntüleyin ve gerekirse iptal işlemleri yapın.</p>
            <a href="{{ route('admin.appointments.index') }}" class="btn-action">
                <i class="bi bi-arrow-right-circle"></i>
                Randevuları Görüntüle
            </a>
        </div>

        <div class="action-card">
            <h3>
                <i class="bi bi-hospital"></i>
                Doktor Yönetimi
            </h3>
            <p>Sisteme yeni doktor ekleyin veya mevcut doktorları yönetin.</p>
            <a href="{{ route('admin.doctors.index') }}" class="btn-action">
                <i class="bi bi-arrow-right-circle"></i>
                Doktorları Yönet
            </a>
        </div>

        <div class="action-card">
            <h3>
                <i class="bi bi-person-gear"></i>
                Kullanıcı Rolleri
            </h3>
            <p>Kullanıcılara rol atayın ve yetkilendirmeleri yapın.</p>
            <a href="{{ route('admin.users.index') }}" class="btn-action">
                <i class="bi bi-arrow-right-circle"></i>
                Rolleri Düzenle
            </a>
        </div>
    </div>
@endsection
