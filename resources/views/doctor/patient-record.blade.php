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

        .patient-header {
            background: linear-gradient(135deg, var(--navy), var(--primary-blue));
            color: white;
            padding: 2rem;
            border-radius: 20px;
            margin-bottom: 2rem;
            box-shadow: 0 15px 40px rgba(8, 145, 178, 0.25);
        }

        .patient-header h1 {
            margin: 0;
            font-size: 2rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .patient-info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .info-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 12px;
            backdrop-filter: blur(10px);
        }

        .info-item i {
            font-size: 1.2rem;
        }

        .section-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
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

        .appointment-timeline {
            position: relative;
            padding-left: 2rem;
        }

        .appointment-timeline::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 3px;
            background: linear-gradient(to bottom, var(--primary-blue), var(--accent-teal));
            border-radius: 2px;
        }

        .timeline-item {
            position: relative;
            margin-bottom: 2rem;
            padding: 1.5rem;
            background: var(--soft-blue);
            border-radius: 15px;
            border-left: 4px solid var(--primary-blue);
        }

        .timeline-item::before {
            content: '';
            position: absolute;
            left: -2.5rem;
            top: 1.5rem;
            width: 15px;
            height: 15px;
            background: var(--accent-teal);
            border: 3px solid white;
            border-radius: 50%;
            box-shadow: 0 0 0 3px var(--soft-blue);
        }

        .timeline-date {
            font-weight: 700;
            color: var(--primary-blue);
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
        }

        .timeline-status {
            display: inline-block;
            padding: 0.4rem 1rem;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 0.75rem;
        }

        .timeline-status.onaylandi {
            background: #d1fae5;
            color: #065f46;
            border: 2px solid #10b981;
        }

        .timeline-status.reddedildi {
            background: #fee2e2;
            color: #991b1b;
            border: 2px solid #ef4444;
        }

        .timeline-content {
            margin-top: 1rem;
        }

        .timeline-content p {
            margin: 0.5rem 0;
            color: #475569;
        }

        .timeline-content strong {
            color: var(--navy);
        }

        .medical-note {
            background: #fffbeb;
            border-left: 4px solid #f59e0b;
            padding: 1rem;
            border-radius: 10px;
            margin-top: 0.75rem;
        }

        .medical-note strong {
            color: #92400e;
            display: block;
            margin-bottom: 0.5rem;
        }

        .no-data {
            text-align: center;
            padding: 3rem;
            color: #94a3b8;
        }

        .no-data i {
            font-size: 3rem;
            display: block;
            margin-bottom: 1rem;
            color: #cbd5f5;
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
        }

        .back-button:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateX(-5px);
        }
    </style>

    <div class="patient-header">
        <a href="{{ route('doktor.dashboard') }}" class="back-button">
            <i class="bi bi-arrow-left"></i> Geri Dön
        </a>
        
        <h1>
            <i class="bi bi-person-lines-fill"></i>
            Hasta Dosyası
        </h1>
        
        <div class="patient-info-grid">
            <div class="info-item">
                <i class="bi bi-person-fill"></i>
                <div>
                    <small style="opacity: 0.8;">Ad Soyad</small><br>
                    <strong>{{ $patient->ad }} {{ $patient->soyad }}</strong>
                </div>
            </div>
            
            <div class="info-item">
                <i class="bi bi-calendar-event"></i>
                <div>
                    <small style="opacity: 0.8;">Doğum Tarihi</small><br>
                    <strong>{{ $patient->dogum_tarihi ? \Carbon\Carbon::parse($patient->dogum_tarihi)->format('d.m.Y') : 'Belirtilmemiş' }}</strong>
                    @if($patient->dogum_tarihi)
                        <small>({{ \Carbon\Carbon::parse($patient->dogum_tarihi)->age }} yaş)</small>
                    @endif
                </div>
            </div>
            
            <div class="info-item">
                <i class="bi bi-telephone-fill"></i>
                <div>
                    <small style="opacity: 0.8;">Telefon</small><br>
                    <strong>{{ $patient->telefon ?? 'Belirtilmemiş' }}</strong>
                </div>
            </div>
            
            <div class="info-item">
                <i class="bi bi-gender-ambiguous"></i>
                <div>
                    <small style="opacity: 0.8;">Cinsiyet</small><br>
                    <strong>{{ $patient->cinsiyet ?? 'Belirtilmemiş' }}</strong>
                </div>
            </div>
            
            <div class="info-item">
                <i class="bi bi-card-text"></i>
                <div>
                    <small style="opacity: 0.8;">TC Kimlik No</small><br>
                    <strong>{{ $patient->tc_kimlik_no ?? 'Belirtilmemiş' }}</strong>
                </div>
            </div>
            
            <div class="info-item">
                <i class="bi bi-envelope-fill"></i>
                <div>
                    <small style="opacity: 0.8;">E-posta</small><br>
                    <strong>{{ $patient->email ?? 'Belirtilmemiş' }}</strong>
                </div>
            </div>
        </div>
    </div>

    <div class="section-card">
        <div class="section-title">
            <i class="bi bi-clock-history"></i>
            Randevu Geçmişi ve Tıbbi Kayıtlar
        </div>

        @if($appointments->count() > 0)
            <div class="appointment-timeline">
                @foreach($appointments as $appointment)
                    <div class="timeline-item">
                        <div class="timeline-date">
                            <i class="bi bi-calendar-check"></i>
                            {{ $appointment->randevu_zamani->format('d.m.Y H:i') }}
                        </div>
                        
                        <span class="timeline-status {{ $appointment->durum }}">
                            {{ ucfirst($appointment->durum) }}
                        </span>

                        <div class="timeline-content">
                            @if($appointment->sikayet)
                                <p>
                                    <strong><i class="bi bi-chat-left-text me-1"></i>Hasta Şikayeti:</strong><br>
                                    {{ $appointment->sikayet }}
                                </p>
                            @else
                                <p style="color: #94a3b8;">
                                    <i class="bi bi-info-circle me-1"></i>Hasta şikayet belirtmedi
                                </p>
                            @endif

                            @if($appointment->yonetici_notu)
                                <div class="medical-note">
                                    <strong><i class="bi bi-file-medical me-1"></i>Tıbbi Kayıt (Gizli):</strong>
                                    {{ $appointment->yonetici_notu }}
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="no-data">
                <i class="bi bi-calendar-x"></i>
                <p style="font-size: 1.1rem; font-weight: 600;">
                    Bu hasta ile henüz randevu geçmişi bulunmuyor.
                </p>
            </div>
        @endif
    </div>

    <div class="section-card">
        <div class="section-title">
            <i class="bi bi-graph-up"></i>
            İstatistikler
        </div>
        
        <div class="patient-info-grid">
            <div class="info-item" style="background: linear-gradient(135deg, #dbeafe, #bfdbfe); color: #1e40af;">
                <i class="bi bi-calendar-check"></i>
                <div>
                    <small>Toplam Randevu</small><br>
                    <strong style="font-size: 1.5rem;">{{ $appointments->count() }}</strong>
                </div>
            </div>
            
            <div class="info-item" style="background: linear-gradient(135deg, #d1fae5, #a7f3d0); color: #065f46;">
                <i class="bi bi-check-circle"></i>
                <div>
                    <small>Tamamlanan</small><br>
                    <strong style="font-size: 1.5rem;">{{ $appointments->where('durum', 'onaylandi')->count() }}</strong>
                </div>
            </div>
            
            <div class="info-item" style="background: linear-gradient(135deg, #fee2e2, #fecaca); color: #991b1b;">
                <i class="bi bi-x-circle"></i>
                <div>
                    <small>İptal Edilen</small><br>
                    <strong style="font-size: 1.5rem;">{{ $appointments->where('durum', 'reddedildi')->count() }}</strong>
                </div>
            </div>
        </div>
    </div>
@endsection

