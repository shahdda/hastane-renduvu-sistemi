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

        .appointments-table {
            background: white;
            border-radius: 24px;
            padding: 0;
            margin-top: 2rem;
            box-shadow: 0 15px 45px rgba(8, 145, 178, 0.12);
            overflow-x: auto;
            border: 2px solid rgba(20, 184, 166, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 1.25rem;
            text-align: left;
            border-bottom: 1px solid rgba(8, 145, 178, 0.1);
            vertical-align: top;
        }

        th {
            background: linear-gradient(135deg, var(--soft-blue), #e0f2fe);
            font-weight: 700;
            color: var(--navy);
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.05em;
        }

        tbody tr {
            transition: all 0.3s ease;
        }

        tbody tr:hover {
            background: var(--soft-blue);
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

        .status-form {
            display: grid;
            gap: 0.75rem;
        }

        .status-form select,
        .status-form textarea {
            width: 100%;
            border-radius: 10px;
            border: 2px solid rgba(8, 145, 178, 0.2);
            padding: 0.65rem;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            background: #f0fdfa;
        }

        .status-form select:focus,
        .status-form textarea:focus {
            outline: none;
            border-color: var(--primary-blue);
            background: white;
        }

        .btn-update {
            padding: 0.65rem 1rem;
            background: linear-gradient(135deg, var(--primary-blue), var(--accent-teal));
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(8, 145, 178, 0.25);
            font-size: 0.9rem;
        }

        .btn-update:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(8, 145, 178, 0.35);
        }

        .filter-tabs {
            display: flex;
            gap: 0.75rem;
            margin-top: 1.5rem;
            flex-wrap: wrap;
        }

        .filter-tabs a {
            padding: 0.75rem 1.5rem;
            border-radius: 50px;
            border: 2px solid rgba(8, 145, 178, 0.2);
            color: var(--navy);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            background: white;
        }

        .filter-tabs a:hover,
        .filter-tabs a.active {
            background: linear-gradient(135deg, var(--primary-blue), var(--accent-teal));
            color: white;
            border-color: var(--accent-teal);
            box-shadow: 0 8px 25px rgba(8, 145, 178, 0.3);
            transform: translateY(-2px);
        }
    </style>

    <div style="background: linear-gradient(135deg, var(--primary-blue), var(--accent-teal)); padding: 2.5rem; border-radius: 20px; margin-bottom: 2rem; color: white; box-shadow: 0 15px 40px rgba(8, 145, 178, 0.25);">
        <h1 style="margin: 0; font-size: 2.5rem; font-weight: 800; display: flex; align-items: center; gap: 1rem;">
            <i class="bi bi-calendar-check-fill"></i>
            Randevu Yönetimi
        </h1>
        <p style="margin: 0.75rem 0 0 0; font-size: 1.1rem; opacity: 0.95;">
            Tüm randevuları görüntüleyin, notlar ekleyin ve gerekirse iptal edin
        </p>
        <div style="margin-top: 1rem; padding: 0.75rem 1.25rem; background: rgba(255, 255, 255, 0.15); border-radius: 12px; border: 2px solid rgba(255, 255, 255, 0.3); backdrop-filter: blur(10px); display: inline-flex; align-items: center; gap: 0.75rem;">
            <i class="bi bi-info-circle" style="font-size: 1.2rem;"></i>
            <span style="font-size: 0.95rem;">Hastalar doğrudan randevu alabilir. İptal işlemlerinde otomatik e-posta gönderilir.</span>
        </div>
    </div>

    <div class="filter-tabs">
        <a href="{{ route('admin.appointments.index') }}" class="{{ !request('durum') ? 'active' : '' }}">
            <i class="bi bi-list-ul me-2"></i>Tümü
        </a>
        <a href="{{ route('admin.appointments.index', ['durum' => 'onaylandi']) }}" 
           class="{{ request('durum') == 'onaylandi' ? 'active' : '' }}">
            <i class="bi bi-check-circle me-2"></i>Aktif Randevular
        </a>
        <a href="{{ route('admin.appointments.index', ['durum' => 'reddedildi']) }}" 
           class="{{ request('durum') == 'reddedildi' ? 'active' : '' }}">
            <i class="bi bi-x-circle me-2"></i>İptal Edilenler
        </a>
    </div>

    <div class="appointments-table">
        @if ($appointments->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th><i class="bi bi-person me-2"></i>Hasta</th>
                        <th><i class="bi bi-hospital me-2"></i>Doktor</th>
                        <th><i class="bi bi-calendar3 me-2"></i>Tarih / Saat</th>
                        <th><i class="bi bi-info-circle me-2"></i>Durum</th>
                        <th><i class="bi bi-file-text me-2"></i>Şikayet / Not</th>
                        <th style="text-align: center;"><i class="bi bi-gear me-2"></i>İşlem</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($appointments as $appointment)
                        <tr>
                            <td>
                                <strong style="color: var(--navy); font-size: 1.05rem;">
                                    {{ $appointment->patient->ad }} {{ $appointment->patient->soyad }}
                                </strong><br>
                                <small style="color: #64748b;">
                                    <i class="bi bi-telephone me-1"></i>{{ $appointment->patient->telefon ?? 'Telefon yok' }}
                                </small>
                            </td>
                            <td>
                                <strong style="color: var(--primary-blue);">
                                    Dr. {{ $appointment->doctor->ad }} {{ $appointment->doctor->soyad }}
                                </strong><br>
                                <small style="color: #64748b;">
                                    {{ $appointment->doctor->uzmanlik }}
                                </small>
                            </td>
                            <td style="white-space: nowrap;">
                                <strong>{{ $appointment->randevu_zamani->format('d.m.Y') }}</strong><br>
                                <small style="color: #64748b;">{{ $appointment->randevu_zamani->format('H:i') }}</small>
                            </td>
                            <td>
                                <span class="badge badge-{{ $appointment->durum }}">
                                    {{ ucfirst($appointment->durum) }}
                                </span>
                            </td>
                            <td style="max-width: 300px;">
                                <div style="margin-bottom: 0.5rem;">
                                    <strong style="color: var(--navy); font-size: 0.9rem;">Şikayet:</strong><br>
                                    <span style="color: #64748b;">{{ $appointment->sikayet ?? '—' }}</span>
                                </div>
                                @if($appointment->yonetici_notu)
                                    <div>
                                        <strong style="color: var(--accent-teal); font-size: 0.9rem;">Not:</strong><br>
                                        <span style="color: #64748b;">{{ $appointment->yonetici_notu }}</span>
                                    </div>
                                @endif
                            </td>
                            <td style="min-width: 250px;">
                                @if($appointment->durum === 'onaylandi')
                                    <form method="POST" action="{{ route('admin.appointments.update', $appointment) }}" class="status-form">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="durum" value="onaylandi">
                                        <textarea name="yonetici_notu" rows="2" placeholder="Yönetici notu ekleyin (opsiyonel)">{{ old('yonetici_notu', $appointment->yonetici_notu) }}</textarea>
                                        <div style="display: flex; gap: 0.5rem; margin-top: 0.5rem;">
                                            <button type="submit" class="btn-update" style="flex: 1;">
                                                <i class="bi bi-save me-1"></i>Not Kaydet
                                            </button>
                                        </div>
                                    </form>
                                    <form method="POST" action="{{ route('admin.appointments.update', $appointment) }}" onsubmit="return confirm('Bu randevuyu iptal etmek istediğinizden emin misiniz?');" style="margin-top: 0.5rem;">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="durum" value="reddedildi">
                                        <button type="submit" class="btn-update" style="background: linear-gradient(135deg, #ef4444, #dc2626); width: 100%;">
                                            <i class="bi bi-x-circle me-1"></i>İptal Et
                                        </button>
                                    </form>
                                @else
                                    <span style="color: #94a3b8; font-size: 0.9rem;">İptal edildi</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div style="padding: 1.5rem;">
                {{ $appointments->links() }}
            </div>
        @else
            <div style="text-align: center; padding: 4rem 1rem; color: #94a3b8;">
                <i class="bi bi-calendar-x" style="font-size: 3rem; display: block; margin-bottom: 1rem; color: #cbd5f5;"></i>
                <p style="font-size: 1.1rem; font-weight: 600;">
                    @if(request('durum'))
                        Bu kategoride randevu bulunmuyor.
                    @else
                        Henüz randevu bulunmuyor.
                    @endif
                </p>
            </div>
        @endif
    </div>
@endsection
