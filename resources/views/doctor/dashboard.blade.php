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

        table.doctor-table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 20px;
            overflow: hidden;
        }

        table.doctor-table th,
        table.doctor-table td {
            padding: 1rem;
            border-bottom: 1px solid rgba(8, 145, 178, 0.1);
            font-size: 0.95rem;
        }

        table.doctor-table th {
            background: linear-gradient(135deg, var(--soft-blue), #e0f2fe);
            color: var(--navy);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-size: 0.8rem;
            font-weight: 700;
        }

        table.doctor-table tbody tr {
            transition: all 0.3s ease;
        }

        table.doctor-table tbody tr:hover {
            background: var(--soft-blue);
            transform: scale(1.01);
        }

        .badge {
            display: inline-flex;
            align-items: center;
            padding: 0.4rem 1rem;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
            border: 2px solid;
        }

        .badge-beklemede { 
            background: linear-gradient(135deg, #fef3c7, #fde68a);
            color: #92400e;
            border-color: #f59e0b;
        }
        .badge-onaylandi { 
            background: linear-gradient(135deg, #d1fae5, #a7f3d0);
            color: #065f46;
            border-color: #10b981;
        }
        .badge-reddedildi { 
            background: linear-gradient(135deg, #fee2e2, #fecaca);
            color: #991b1b;
            border-color: #ef4444;
        }

        .status-actions {
            display: flex;
            gap: 0.4rem;
            flex-wrap: wrap;
        }

        .btn-approve,
        .btn-text-danger,
        .btn-icon {
            border: none;
            border-radius: 12px;
            padding: 0.6rem 1.2rem;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-approve { 
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
        }
        .btn-approve:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.4);
        }

        .btn-text-danger { 
            background: linear-gradient(135deg, #fee2e2, #fecaca);
            color: #dc2626;
            border: 2px solid #ef4444;
        }
        .btn-text-danger:hover {
            background: linear-gradient(135deg, #fecaca, #fca5a5);
            transform: translateY(-2px);
        }

        .btn-icon {
            background: linear-gradient(135deg, var(--soft-blue), #e0f2fe);
            color: var(--primary-blue);
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 1.1rem;
        }
        .btn-icon:hover {
            background: linear-gradient(135deg, var(--primary-blue), var(--accent-teal));
            color: white;
            transform: translateY(-2px) rotate(5deg);
        }

        .tabs {
            display: flex;
            gap: 0.75rem;
            margin-top: 1.5rem;
            flex-wrap: wrap;
        }

        .tabs a {
            padding: 0.75rem 1.5rem;
            border-radius: 50px;
            border: 2px solid rgba(8, 145, 178, 0.2);
            color: var(--navy);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            background: white;
        }

        .tabs a:hover {
            border-color: var(--primary-blue);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(8, 145, 178, 0.2);
        }

        .tabs a.active {
            background: linear-gradient(135deg, var(--primary-blue), var(--accent-teal));
            color: white;
            border-color: var(--accent-teal);
            box-shadow: 0 8px 25px rgba(8, 145, 178, 0.3);
        }

        .stats-grid {
            display: grid;
            gap: 1.25rem;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            margin-top: 1.5rem;
        }

        .stats-card {
            background: linear-gradient(135deg, white, var(--soft-blue));
            border-radius: 20px;
            padding: 1.75rem;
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

        .stats-card p {
            position: relative;
            z-index: 1;
        }

        .stats-card strong {
            position: relative;
            z-index: 1;
            background: linear-gradient(135deg, var(--primary-blue), var(--accent-teal));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .table-wrapper {
            background: white;
            border-radius: 24px;
            padding: 0;
            margin-top: 2rem;
            box-shadow: 0 15px 45px rgba(8, 145, 178, 0.12);
            overflow-x: auto;
            border: 2px solid rgba(20, 184, 166, 0.1);
        }

        .empty-state {
            text-align:center;
            padding:4rem 1rem;
            color:#94a3b8;
        }

        .empty-state svg {
            width:56px;
            height:56px;
            margin-bottom:1rem;
            color:#cbd5f5;
        }
    </style>

    <div style="background: linear-gradient(135deg, var(--primary-blue), var(--accent-teal)); padding: 2.5rem; border-radius: 20px; margin-bottom: 2rem; color: white; box-shadow: 0 15px 40px rgba(8, 145, 178, 0.25);">
        <h1 style="margin: 0; font-size: 2.5rem; font-weight: 800;">
            <i class="bi bi-hospital me-3"></i>Doktor Paneli
        </h1>
        <p style="margin: 0.75rem 0 1.5rem 0; font-size: 1.1rem; opacity: 0.95;">
            Randevularınızı görüntüleyin, düzenleyin veya iptal edin.
        </p>
        <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
            <a href="{{ route('doctor.schedule.index') }}" style="text-decoration: none; display: inline-flex; align-items: center; background: white; color: var(--primary-blue); padding: 0.85rem 1.75rem; border-radius: 50px; font-weight: 700; transition: all 0.3s ease; box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);">
                <i class="bi bi-clock me-2"></i>Haftalık Çalışma Saatleri
            </a>
            <a href="{{ route('doctor.available-dates.index') }}" style="text-decoration: none; display: inline-flex; align-items: center; background: rgba(255, 255, 255, 0.2); color: white; padding: 0.85rem 1.75rem; border-radius: 50px; font-weight: 700; transition: all 0.3s ease; border: 2px solid white;">
                <i class="bi bi-calendar-plus me-2"></i>Aylık Müsait Tarihler
            </a>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stats-card">
            <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.5rem;">
                <i class="bi bi-calendar-day" style="font-size: 1.5rem; color: var(--accent-teal);"></i>
                <p style="margin:0; color: var(--navy); font-weight: 600; font-size: 0.9rem;">Bugünkü Randevular</p>
            </div>
            <strong style="font-size: 2.5rem; font-weight: 800;">{{ $stats['bugun'] ?? 0 }}</strong>
        </div>
        <div class="stats-card">
            <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.5rem;">
                <i class="bi bi-check-circle" style="font-size: 1.5rem; color: #10b981;"></i>
                <p style="margin:0; color: var(--navy); font-weight: 600; font-size: 0.9rem;">Onaylanan</p>
            </div>
            <strong style="font-size: 2.5rem; font-weight: 800;">{{ $stats['onaylandi'] ?? 0 }}</strong>
        </div>
        <div class="stats-card">
            <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.5rem;">
                <i class="bi bi-x-circle" style="font-size: 1.5rem; color: #ef4444;"></i>
                <p style="margin:0; color: var(--navy); font-weight: 600; font-size: 0.9rem;">İptal Edilen</p>
            </div>
            <strong style="font-size: 2.5rem; font-weight: 800;">{{ $stats['reddedildi'] ?? 0 }}</strong>
        </div>
    </div>

    <div class="tabs">
        @foreach (['onaylandi' => 'Aktif Randevular', 'reddedildi' => 'İptal Edilen'] as $key => $label)
            <a href="{{ route('doktor.dashboard', ['durum' => $key]) }}"
               class="{{ $activeStatus === $key ? 'active' : '' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="table-wrapper">
        @if ($appointments->count())
            <table class="doctor-table">
                <thead>
                    <tr>
                        <th style="text-align:left;">Hasta</th>
                        <th style="text-align:center;">Tarih / Saat</th>
                        <th style="text-align:center;">Durum</th>
                        <th style="text-align:left; width:32%;">Şikayet</th>
                        <th style="text-align:right;">İşlem</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($appointments as $appointment)
                        @php
                            $patient = $appointment->patient;
                            $age = $patient->dogum_tarihi ? \Carbon\Carbon::parse($patient->dogum_tarihi)->age : null;
                        @endphp
                        <tr>
                            <td style="text-align:left;">
                                <div style="display: flex; align-items: center; gap: 0.75rem;">
                                    <div style="flex: 1;">
                                        <strong>{{ $patient->ad }} {{ $patient->soyad }}</strong>
                                        <div style="color:#94a3b8; font-size:0.85rem;">
                                            {{ $patient->telefon ?? 'Telefon yok' }}
                                            @if($age)
                                                • {{ $age }} Yaşında
                                            @endif
                                            @if($patient->cinsiyet)
                                                • {{ $patient->cinsiyet }}
                                            @endif
                                        </div>
                                        <div style="font-size:0.82rem; color:#475569; margin-top:0.2rem;">
                                            Bölüm: {{ $doctor->uzmanlik ?? 'Genel Klinik' }}
                                        </div>
                                    </div>
                                    <a href="{{ route('doktor.patient.record', $patient) }}" 
                                       class="btn-icon" 
                                       title="Hasta Dosyası"
                                       style="background: linear-gradient(135deg, var(--primary-blue), var(--accent-teal)); color: white; padding: 0.5rem 0.75rem; text-decoration: none; border-radius: 8px; font-size: 0.9rem; white-space: nowrap;">
                                        <i class="bi bi-folder2-open"></i> Dosya
                                    </a>
                                </div>
                            </td>
                            <td style="text-align:center;">{{ $appointment->randevu_zamani->format('d.m.Y H:i') }}</td>
                            <td style="text-align:center;">
                                <span class="badge badge-{{ $appointment->durum }}">
                                    {{ ucfirst($appointment->durum) }}
                                </span>
                            </td>
                            <td style="text-align:left;">
                                {{ $appointment->sikayet ? \Illuminate\Support\Str::limit($appointment->sikayet, 100) : 'Şikayet belirtilmedi.' }}
                            </td>
                            <td style="text-align:right; width:320px;">
                                @if ($appointment->durum === 'onaylandi')
                                    <div class="status-actions" style="justify-content:flex-end; flex-wrap: wrap; gap: 0.5rem;">
                                        <button type="button" class="btn-approve" onclick="document.getElementById('reschedule-form-{{ $appointment->id }}').showModal()" style="font-size: 0.85rem; padding: 0.5rem 0.75rem;">
                                            <i class="bi bi-clock-history"></i> Zamanı Değiştir
                                        </button>
                                        <button type="button" class="btn-icon" onclick="document.getElementById('medical-note-form-{{ $appointment->id }}').showModal()" style="background: linear-gradient(135deg, #10b981, #059669); color: white; padding: 0.5rem 0.75rem; font-size: 0.85rem; white-space: nowrap;">
                                            <i class="bi bi-file-medical-fill"></i> Not
                                        </button>
                                        <form method="POST" action="{{ route('doktor.appointments.update', $appointment) }}" onsubmit="return confirm('Bu randevuyu iptal etmek istediğinizden emin misiniz?')">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="durum" value="reddedildi">
                                            <button type="submit" class="btn-text-danger" style="font-size: 0.85rem; padding: 0.5rem 0.75rem;"><i class="bi bi-x-circle"></i> İptal Et</button>
                                        </form>
                                    </div>
                                @else
                                    <span style="color:#94a3b8; font-size:0.9rem;">İptal edildi</span>
                                    @if($appointment->yonetici_notu)
                                        <button type="button" class="btn-icon" onclick="document.getElementById('view-medical-note-{{ $appointment->id }}').showModal()" style="background: #6b7280; color: white; padding: 0.4rem 0.65rem; font-size: 0.8rem; margin-top: 0.25rem;">
                                            <i class="bi bi-eye"></i> Notları Gör
                                        </button>
                                    @endif
                                @endif
                            </td>
                        </tr>

                        <dialog id="medical-note-form-{{ $appointment->id }}" style="border:none; border-radius:20px; width:90%; max-width:700px; padding:2.5rem; box-shadow: 0 25px 50px rgba(0,0,0,0.25);">
                            <form method="POST" action="{{ route('doktor.appointments.update', $appointment) }}">
                                @csrf @method('PATCH')
                                <input type="hidden" name="durum" value="{{ $appointment->durum }}">
                                
                                <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 3px solid var(--soft-blue);">
                                    <i class="bi bi-file-medical-fill" style="font-size: 2rem; color: var(--primary-blue);"></i>
                                    <div>
                                        <h3 style="margin:0; color:var(--navy); font-size: 1.5rem;">Tıbbi Muayene Kaydı</h3>
                                        <p style="margin:0; color:#64748b; font-size: 0.9rem;">Hasta: {{ $appointment->patient->ad }} {{ $appointment->patient->soyad }} • {{ $appointment->randevu_zamani->format('d.m.Y H:i') }}</p>
                                    </div>
                                </div>

                                <div style="background: #fef3c7; border-left: 4px solid #f59e0b; padding: 1rem; border-radius: 10px; margin-bottom: 1.5rem;">
                                    <strong style="color: #92400e; display: flex; align-items: center; gap: 0.5rem;">
                                        <i class="bi bi-shield-lock-fill"></i>
                                        Gizlilik Uyarısı
                                    </strong>
                                    <p style="margin: 0.5rem 0 0 0; color: #78350f; font-size: 0.9rem;">
                                        Bu notlar <strong>tamamen gizlidir</strong>. Sadece doktorlar ve yöneticiler görebilir. Hasta bu notları göremez.
                                    </p>
                                </div>

                                <div style="margin-bottom: 1.5rem;">
                                    <label style="display: block; font-weight: 700; color: var(--navy); margin-bottom: 0.5rem; font-size: 1rem;">
                                        <i class="bi bi-clipboard-pulse me-2"></i>Şikayet / Belirtiler
                                    </label>
                                    <div style="padding: 1rem; background: var(--soft-blue); border-radius: 10px; color: #475569;">
                                        {{ $appointment->sikayet ?? 'Hasta şikayet belirtmedi.' }}
                                    </div>
                                </div>

                                <div style="margin-bottom: 1.5rem;">
                                    <label style="display: block; font-weight: 700; color: var(--navy); margin-bottom: 0.5rem; font-size: 1rem;">
                                        <i class="bi bi-heart-pulse-fill me-2"></i>Muayene Bulguları & Teşhis
                                    </label>
                                    <textarea name="doktor_notu" rows="6" style="width:100%; border-radius:12px; border:2px solid #cbd5e1; padding:1rem; font-size: 0.95rem; font-family: inherit;" placeholder="Örnek:&#10;• Fizik muayene: Normal&#10;• Teşhis: Grip (İnfluenza)&#10;• Vital bulgular: Ateş 38.5°C">{{ old('doktor_notu', $appointment->yonetici_notu) }}</textarea>
                                    <small style="color: #64748b; font-size: 0.85rem;">💡 İpucu: Teşhis, bulgular, vital bulgular, ve gözlemlerinizi detaylı yazın.</small>
                                </div>

                                <div style="margin-top:2rem; display:flex; justify-content:flex-end; gap:0.75rem;">
                                    <button type="button" class="btn-text-danger" onclick="document.getElementById('medical-note-form-{{ $appointment->id }}').close()" style="padding: 0.75rem 1.5rem;">
                                        <i class="bi bi-x-circle me-1"></i>İptal
                                    </button>
                                    <button type="submit" class="btn-approve" style="padding: 0.75rem 1.5rem;">
                                        <i class="bi bi-check-circle-fill me-1"></i>Kaydet
                                    </button>
                                </div>
                            </form>
                        </dialog>

                        @if($appointment->yonetici_notu)
                            <dialog id="view-medical-note-{{ $appointment->id }}" style="border:none; border-radius:20px; width:90%; max-width:600px; padding:2.5rem; box-shadow: 0 25px 50px rgba(0,0,0,0.25);">
                                <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 3px solid var(--soft-blue);">
                                    <i class="bi bi-file-medical-fill" style="font-size: 2rem; color: var(--primary-blue);"></i>
                                    <div>
                                        <h3 style="margin:0; color:var(--navy); font-size: 1.5rem;">Tıbbi Kayıt</h3>
                                        <p style="margin:0; color:#64748b; font-size: 0.9rem;">{{ $appointment->patient->ad }} {{ $appointment->patient->soyad }} • {{ $appointment->randevu_zamani->format('d.m.Y H:i') }}</p>
                                    </div>
                                </div>

                                <div style="background: var(--soft-blue); padding: 1.5rem; border-radius: 12px; border-left: 4px solid var(--primary-blue);">
                                    <strong style="color: var(--navy); display: block; margin-bottom: 0.75rem;">
                                        <i class="bi bi-clipboard-pulse me-2"></i>Muayene Kaydı:
                                    </strong>
                                    <p style="margin: 0; color: #475569; white-space: pre-wrap; line-height: 1.6;">{{ $appointment->yonetici_notu }}</p>
                                </div>

                                <div style="margin-top:1.5rem; display:flex; justify-content:flex-end;">
                                    <button type="button" class="btn-approve" onclick="document.getElementById('view-medical-note-{{ $appointment->id }}').close()" style="padding: 0.75rem 1.5rem;">
                                        <i class="bi bi-x-lg me-1"></i>Kapat
                                    </button>
                                </div>
                            </dialog>
                        @endif

                        <dialog id="reschedule-form-{{ $appointment->id }}" style="border:none; border-radius:16px; width:90%; max-width:500px; padding:2rem;">
                            <form method="POST" action="{{ route('doktor.appointments.reschedule', $appointment) }}">
                                @csrf @method('PATCH')
                                <h3 style="margin-top:0; color:var(--navy);">
                                    <i class="bi bi-clock-history me-2"></i>Randevu Zamanını Değiştir
                                </h3>
                                <p style="color:#64748b; margin-bottom:1.5rem;">
                                    Hasta: <strong>{{ $appointment->patient->ad }} {{ $appointment->patient->soyad }}</strong><br>
                                    Mevcut Zaman: <strong>{{ $appointment->randevu_zamani->format('d.m.Y H:i') }}</strong>
                                </p>
                                <div style="margin-bottom:1rem;">
                                    <label style="display:block; font-weight:600; margin-bottom:0.5rem; color:var(--navy);">Yeni Tarih ve Saat</label>
                                    <input type="datetime-local" name="randevu_zamani" value="{{ $appointment->randevu_zamani->format('Y-m-d\TH:i') }}" required style="width:100%; border-radius:12px; border:2px solid #d1d5db; padding:0.75rem; font-size:1rem;">
                                </div>
                                <div style="margin-bottom:1rem;">
                                    <label style="display:block; font-weight:600; margin-bottom:0.5rem; color:var(--navy);">Değişiklik Nedeni (Opsiyonel)</label>
                                    <textarea name="degisiklik_notu" rows="3" style="width:100%; border-radius:12px; border:2px solid #d1d5db; padding:0.75rem;" placeholder="Örn. Acil durum nedeniyle"></textarea>
                                </div>
                                <div style="margin-top:1.5rem; display:flex; justify-content:flex-end; gap:0.5rem;">
                                    <button type="button" class="btn-text-danger" onclick="document.getElementById('reschedule-form-{{ $appointment->id }}').close()">İptal</button>
                                    <button type="submit" class="btn-approve"><i class="bi bi-check-circle me-1"></i> Değiştir</button>
                                </div>
                            </form>
                        </dialog>
                    @endforeach
                </tbody>
            </table>

            <div style="margin:1rem;">
                {{ $appointments->links() }}
            </div>
        @else
            <div class="empty-state">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.4" d="M7 3v4m10-4v4M5 7h14M6 11h12M6 15h8M5 3h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z"/>
                </svg>
                <p>Bu sekmede görüntülenecek randevu bulunmuyor.</p>
            </div>
        @endif
    </div>
@endsection

