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

        .schedule-form {
            background: linear-gradient(135deg, white, var(--soft-blue));
            border-radius: 24px;
            padding: 2.5rem;
            margin-bottom: 2.5rem;
            box-shadow: 0 15px 45px rgba(8, 145, 178, 0.15);
            border: 2px solid rgba(20, 184, 166, 0.1);
        }

        .schedule-table {
            background: white;
            border-radius: 24px;
            padding: 2rem;
            box-shadow: 0 15px 45px rgba(8, 145, 178, 0.15);
            border: 2px solid rgba(20, 184, 166, 0.1);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 700;
            color: var(--navy);
            font-size: 0.95rem;
        }

        .form-control {
            width: 100%;
            padding: 0.95rem 1.1rem;
            border: 2px solid rgba(8, 145, 178, 0.2);
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #f0fdfa;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 4px rgba(8, 145, 178, 0.1);
            background: white;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-blue), var(--accent-teal));
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px rgba(8, 145, 178, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 35px rgba(8, 145, 178, 0.4);
            background: linear-gradient(135deg, var(--accent-teal), var(--primary-blue));
        }

        .btn-danger {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
            border: none;
            padding: 0.65rem 1.25rem;
            border-radius: 10px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(239, 68, 68, 0.3);
        }

        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(239, 68, 68, 0.4);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 1.25rem;
            text-align: left;
            border-bottom: 1px solid rgba(8, 145, 178, 0.1);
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

        .badge-active {
            background: linear-gradient(135deg, #d1fae5, #a7f3d0);
            color: #065f46;
            padding: 0.4rem 1rem;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
            border: 2px solid #10b981;
        }

        .badge-inactive {
            background: linear-gradient(135deg, #fee2e2, #fecaca);
            color: #991b1b;
            padding: 0.4rem 1rem;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
            border: 2px solid #ef4444;
        }

        h2 {
            color: var(--navy);
            font-weight: 800;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        h2 i {
            color: var(--primary-blue);
        }

        .row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }
    </style>

    <div style="background: linear-gradient(135deg, var(--primary-blue), var(--accent-teal)); padding: 2.5rem; border-radius: 20px; margin-bottom: 2rem; color: white; box-shadow: 0 15px 40px rgba(8, 145, 178, 0.25);">
        <h1 style="margin: 0; font-size: 2.5rem; font-weight: 800; display: flex; align-items: center; gap: 1rem;">
            <i class="bi bi-clock-history"></i>
            Çalışma Saatlerim
        </h1>
        <p style="margin: 0.75rem 0 0 0; font-size: 1.1rem; opacity: 0.95;">
            Haftalık çalışma saatlerinizi belirleyin ve randevu sistemini aktifleştirin.
        </p>
    </div>

    @if($schedules->count() === 0)
        <div class="alert alert-warning" style="background: linear-gradient(135deg, #fef3c7, #fde68a); border: 2px solid #f59e0b; color: #92400e; padding: 1.5rem; border-radius: 16px; margin-bottom: 2rem; font-weight: 600; display: flex; align-items: center; gap: 1rem;">
            <i class="bi bi-exclamation-triangle-fill" style="font-size: 1.5rem;"></i>
            <div>
                <strong>Önemli:</strong> Henüz çalışma saati tanımlamadınız. Hastalar sizin için randevu alabilmek için en az bir gün için çalışma saati tanımlamanız gerekiyor.
            </div>
        </div>
    @endif

    <div class="schedule-form">
        <h2 style="margin-top: 0;">
            <i class="bi bi-plus-circle"></i>
            Yeni Çalışma Saati Ekle
        </h2>
        <form method="POST" action="{{ route('doctor.schedule.store') }}">
            @csrf
            <div class="row">
                <div class="form-group">
                    <label class="form-label" for="day_of_week">Gün</label>
                    <select class="form-control" id="day_of_week" name="day_of_week" required>
                        <option value="">Gün Seçiniz</option>
                        @foreach($daysOfWeek as $key => $label)
                            <option value="{{ $key }}" {{ old('day_of_week') === $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('day_of_week')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="start_time">Başlangıç Saati</label>
                    <input type="time" class="form-control" id="start_time" name="start_time" 
                           value="{{ old('start_time', '09:00') }}" required>
                    @error('start_time')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="end_time">Bitiş Saati</label>
                    <input type="time" class="form-control" id="end_time" name="end_time" 
                           value="{{ old('end_time', '17:00') }}" required>
                    @error('end_time')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="session_duration">Seans Süresi (Dakika)</label>
                    <input type="number" class="form-control" id="session_duration" name="session_duration" 
                           value="{{ old('session_duration', 15) }}" min="5" max="120" step="5" required>
                    @error('session_duration')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                    <span>Aktif</span>
                </label>
            </div>

            <button type="submit" class="btn-primary">Kaydet</button>
        </form>
    </div>

    <div class="schedule-table">
        <h2 style="margin-top: 0;">
            <i class="bi bi-calendar-week"></i>
            Mevcut Çalışma Saatleri
        </h2>
        @if($schedules->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th><i class="bi bi-calendar3 me-2"></i>Gün</th>
                        <th><i class="bi bi-clock me-2"></i>Başlangıç</th>
                        <th><i class="bi bi-clock-fill me-2"></i>Bitiş</th>
                        <th><i class="bi bi-hourglass-split me-2"></i>Seans Süresi</th>
                        <th><i class="bi bi-toggle-on me-2"></i>Durum</th>
                        <th><i class="bi bi-gear me-2"></i>İşlem</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($schedules as $schedule)
                        <tr>
                            <td>{{ $daysOfWeek[$schedule->day_of_week] ?? $schedule->day_of_week }}</td>
                            <td>{{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }}</td>
                            <td>{{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}</td>
                            <td>{{ $schedule->session_duration }} dakika</td>
                            <td>
                                @if($schedule->is_active)
                                    <span class="badge-active">Aktif</span>
                                @else
                                    <span class="badge-inactive">Pasif</span>
                                @endif
                            </td>
                            <td>
                                <form method="POST" action="{{ route('doctor.schedule.destroy', $schedule) }}" 
                                      style="display: inline;" 
                                      onsubmit="return confirm('Bu çalışma saatini silmek istediğinizden emin misiniz?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger">Sil</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p style="color: #6b7280; text-align: center; padding: 2rem;">
                Henüz çalışma saati tanımlanmamış. Yukarıdaki formdan ekleyebilirsiniz.
            </p>
        @endif
    </div>
@endsection

