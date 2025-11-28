@extends('layouts.app')

@section('content')
    <style>
        table.patient-table {
            width: 100%;
            border-collapse: collapse;
        }

        table.patient-table th,
        table.patient-table td {
            padding: 0.85rem;
            border-bottom: 1px solid #e5e7eb;
        }

        table.patient-table th {
            background: #f8fafc;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-size: 0.78rem;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.75rem;
            border-radius: 999px;
            font-size: 0.85rem;
        }

        .badge-beklemede { background:#fef3c7; color:#92400e; }
        .badge-onaylandi { background:#dcfce7; color:#166534; }
        .badge-reddedildi { background:#fee2e2; color:#991b1b; }

        .btn-text-danger {
            background: transparent;
            color: #dc2626;
            border: 1px solid #fecdd3;
            border-radius: 10px;
            padding: 0.45rem 0.85rem;
            font-weight: 500;
            cursor: pointer;
        }
    </style>

    <h1>Hasta Paneli</h1>
    <p style="color:#6b7280;">Randevularınızı takip edin ve yeni başvuru oluşturun.</p>

    <div style="display:flex; gap:1rem; flex-wrap:wrap; margin:1.5rem 0;">
        <div style="flex:1; min-width:200px; background:#fff; border-radius:20px; padding:1rem; box-shadow:0 15px 35px rgba(15,23,42,0.12);">
            <p style="color:#94a3b8; margin:0;">Onaylanan</p>
            <strong style="font-size:1.8rem;">{{ $stats['onaylandi'] ?? 0 }}</strong>
        </div>
        <div style="flex:1; min-width:200px; background:#fff; border-radius:20px; padding:1rem; box-shadow:0 15px 35px rgba(15,23,42,0.12);">
            <p style="color:#94a3b8; margin:0;">İptal Edilen</p>
            <strong style="font-size:1.8rem;">{{ $stats['reddedildi'] ?? 0 }}</strong>
        </div>
        <div style="flex:1; min-width:200px;">
            <a href="{{ route('appointments.create') }}" class="auth-button" style="display:inline-flex; justify-content:center; width:100%; height:100%; align-items:center;">
                <i class="bi bi-calendar-plus me-2"></i> Yeni Randevu Oluştur
            </a>
        </div>
    </div>

    <div style="background:#fff; border-radius:24px; padding:1.5rem; box-shadow:0 20px 50px rgba(15,23,42,0.08);">
        @if ($appointments->count())
            <table class="patient-table">
                <thead>
                    <tr>
                        <th style="text-align:left;">Doktor</th>
                        <th style="text-align:center;">Tarih / Saat</th>
                        <th style="text-align:center;">Durum</th>
                        <th style="text-align:left;">Şikayetiniz</th>
                        <th style="text-align:right;">İşlem</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($appointments as $appointment)
                        <tr>
                            <td>
                                <strong>Dr. {{ $appointment->doctor->ad }} {{ $appointment->doctor->soyad }}</strong><br>
                                <small style="color:#94a3b8;">{{ $appointment->doctor->uzmanlik ?? 'Genel Klinik' }}</small>
                            </td>
                            <td style="text-align:center;">
                                {{ $appointment->randevu_zamani->locale('tr')->translatedFormat('d F Y H:i') }}
                            </td>
                            <td style="text-align:center;">
                                <span class="badge badge-{{ $appointment->durum }}">
                                    @if ($appointment->durum === 'beklemede')
                                        Onay Bekliyor
                                    @elseif($appointment->durum === 'onaylandi')
                                        Onaylandı
                                    @else
                                        İptal Edildi
                                    @endif
                                </span>
                            </td>
                            <td style="color:#64748b;">
                                {{ $appointment->sikayet ? \Illuminate\Support\Str::limit($appointment->sikayet, 80) : 'Şikayet belirtilmedi' }}
                            </td>
                            <td style="text-align:right;">
                                @if ($appointment->durum !== 'reddedildi')
                                    <form method="POST" action="{{ route('appointments.cancel', $appointment) }}" onsubmit="return confirm('Randevuyu iptal etmek istediğinize emin misiniz?');">
                                        @csrf
                                        <button type="submit" class="btn-text-danger">İptal Et</button>
                                    </form>
                                @else
                                    <span style="color:#94a3b8; font-size:0.85rem;">İptal edildi</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div style="margin-top:1rem;">
                {{ $appointments->links() }}
            </div>
        @else
            <div style="text-align:center; color:#94a3b8; padding:3rem 1rem;">
                Henüz oluşturduğunuz bir randevu bulunmuyor. Sağ üstteki “Yeni Randevu Oluştur” butonuna tıklayarak ilk talebinizi gönderebilirsiniz.
            </div>
        @endif
    </div>
@endsection

