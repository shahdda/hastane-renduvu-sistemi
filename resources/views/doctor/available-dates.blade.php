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

        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 0.5rem;
            margin-top: 1.5rem;
        }

        .calendar-day {
            aspect-ratio: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 0.75rem;
            border: 2px solid rgba(8, 145, 178, 0.2);
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            background: white;
        }

        .calendar-day:hover {
            border-color: var(--primary-blue);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(8, 145, 178, 0.2);
        }

        .calendar-day.has-slots {
            background: linear-gradient(135deg, var(--soft-blue), #e0f2fe);
            border-color: var(--accent-teal);
        }

        .calendar-day.past {
            opacity: 0.4;
            cursor: not-allowed;
        }

        .calendar-day.past:hover {
            transform: none;
        }

        .day-number {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--navy);
        }

        .day-slots-count {
            font-size: 0.75rem;
            color: var(--primary-blue);
            margin-top: 0.25rem;
        }

        .month-selector {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .month-selector button {
            background: linear-gradient(135deg, var(--primary-blue), var(--accent-teal));
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .month-selector button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(8, 145, 178, 0.3);
        }

        .dates-list {
            margin-top: 2rem;
        }

        .date-item {
            background: white;
            border: 2px solid rgba(8, 145, 178, 0.1);
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
        }

        .date-item:hover {
            border-color: var(--primary-blue);
            box-shadow: 0 5px 15px rgba(8, 145, 178, 0.15);
        }

        .add-date-form {
            background: linear-gradient(135deg, white, var(--soft-blue));
            border: 2px solid rgba(20, 184, 166, 0.2);
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 2rem;
        }
    </style>

    <div style="background: linear-gradient(135deg, var(--primary-blue), var(--accent-teal)); padding: 2.5rem; border-radius: 20px; margin-bottom: 2rem; color: white; box-shadow: 0 15px 40px rgba(8, 145, 178, 0.25);">
        <h1 style="margin: 0; font-size: 2.5rem; font-weight: 800; display: flex; align-items: center; gap: 1rem;">
            <i class="bi bi-calendar-plus"></i>
            Müsait Tarihlerim
        </h1>
        <p style="margin: 0.75rem 0 0 0; font-size: 1.1rem; opacity: 0.95;">
            Aylık bazda çalışma tarihlerinizi ve saatlerinizi belirleyin
        </p>
    </div>

    @php
        $currentMonthDate = isset($referenceDate) ? $referenceDate->copy() : \Carbon\Carbon::create($year, $month, 1);
        $prevMonthDate = $currentMonthDate->copy()->subMonth();
        $nextMonthDate = $currentMonthDate->copy()->addMonth();
    @endphp

    {{-- Seçici Ay --}}
    <div class="month-selector">
        <a href="{{ route('doctor.available-dates.index', ['year' => $prevMonthDate->year, 'month' => $prevMonthDate->month]) }}">
            <button>
                <i class="bi bi-chevron-left me-2"></i>
                Önceki Ay
            </button>
        </a>
        <h2 style="margin: 0; color: var(--navy); font-size: 1.8rem; font-weight: 700;">
            {{ $currentMonthDate->locale('tr')->translatedFormat('F Y') }}
        </h2>
        <a href="{{ route('doctor.available-dates.index', ['year' => $nextMonthDate->year, 'month' => $nextMonthDate->month]) }}">
            <button>
                Sonraki Ay
                <i class="bi bi-chevron-right ms-2"></i>
            </button>
        </a>
    </div>

    {{-- نموذج إضافة تاريخ جديد --}}
    <div class="add-date-form">
        <h3 style="color: var(--navy); font-weight: 700; margin-bottom: 1.5rem;">
            <i class="bi bi-plus-circle me-2"></i>
            Yeni Tarih Ekle
        </h3>
        <form method="POST" action="{{ route('doctor.available-dates.store') }}">
            @csrf
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: var(--navy);">
                        <i class="bi bi-calendar3 me-1"></i>Tarih
                    </label>
                    <input type="date" name="available_date" required
                           min="{{ today()->format('Y-m-d') }}"
                           style="width: 100%; padding: 0.75rem; border: 2px solid rgba(8, 145, 178, 0.2); border-radius: 10px;">
                </div>
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: var(--navy);">
                        <i class="bi bi-clock me-1"></i>Başlangıç
                    </label>
                    <input type="time" name="start_time" value="09:00" required
                           style="width: 100%; padding: 0.75rem; border: 2px solid rgba(8, 145, 178, 0.2); border-radius: 10px;">
                </div>
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: var(--navy);">
                        <i class="bi bi-clock-fill me-1"></i>Bitiş
                    </label>
                    <input type="time" name="end_time" value="17:00" required
                           style="width: 100%; padding: 0.75rem; border: 2px solid rgba(8, 145, 178, 0.2); border-radius: 10px;">
                </div>
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: var(--navy);">
                        <i class="bi bi-hourglass-split me-1"></i>Seans (dk)
                    </label>
                    <input type="number" name="session_duration" value="15" min="5" max="120" step="5" required
                           style="width: 100%; padding: 0.75rem; border: 2px solid rgba(8, 145, 178, 0.2); border-radius: 10px;">
                </div>
            </div>
            <div style="margin-top: 1rem;">
                <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                    <input type="checkbox" name="is_active" value="1" checked style="width: 18px; height: 18px;">
                    <span style="font-weight: 600; color: var(--navy);">Aktif</span>
                </label>
            </div>
            <button type="submit" style="margin-top: 1.5rem; padding: 1rem 2rem; background: linear-gradient(135deg, var(--primary-blue), var(--accent-teal)); color: white; border: none; border-radius: 12px; font-weight: 700; cursor: pointer;">
                <i class="bi bi-check-circle me-2"></i>
                Tarih Ekle
            </button>
        </form>
    </div>

    {{-- قائمة التواريخ --}}
    <div class="dates-list">
        <h3 style="color: var(--navy); font-weight: 700; margin-bottom: 1.5rem;">
            <i class="bi bi-list-check me-2"></i>
            Bu Ay Müsait Tarihler ({{ $availableDates->count() }} adet)
        </h3>

        @forelse($availableDates->groupBy(fn($date) => $date->available_date->format('Y-m-d')) as $dateGroup => $slots)
            <div class="date-item">
                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                    <div>
                        <h4 style="margin: 0; color: var(--primary-blue); font-size: 1.3rem; font-weight: 700;">
                            <i class="bi bi-calendar-event me-2"></i>
                            {{ \Carbon\Carbon::parse($dateGroup)->locale('tr')->translatedFormat('d F Y (l)') }}
                        </h4>
                        <p style="margin: 0.5rem 0 0 0; color: #64748b;">
                            {{ $slots->count() }} seans tanımlandı
                        </p>
                    </div>
                </div>
                
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 1rem; margin-top: 1rem;">
                    @foreach($slots as $slot)
                        <div style="background: {{ $slot->is_active ? 'linear-gradient(135deg, #d1fae5, #a7f3d0)' : 'linear-gradient(135deg, #fee2e2, #fecaca)' }}; padding: 1rem; border-radius: 12px; border: 2px solid {{ $slot->is_active ? '#10b981' : '#ef4444' }};">
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <div>
                                    <p style="margin: 0; font-weight: 700; color: var(--navy);">
                                        🕐 {{ $slot->start_time->format('H:i') }} - {{ $slot->end_time->format('H:i') }}
                                    </p>
                                    <p style="margin: 0.25rem 0 0 0; font-size: 0.85rem; color: #64748b;">
                                        ⏱️ {{ $slot->session_duration }} dakika
                                    </p>
                                    @if($slot->notes)
                                        <p style="margin: 0.5rem 0 0 0; font-size: 0.85rem; color: #64748b;">
                                            📝 {{ $slot->notes }}
                                        </p>
                                    @endif
                                </div>
                                <form method="POST" action="{{ route('doctor.available-dates.destroy', $slot) }}" 
                                      onsubmit="return confirm('Bu saati silmek istediğinizden emin misiniz?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background: transparent; border: none; color: #dc2626; cursor: pointer; font-size: 1.2rem;">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <div style="text-align: center; padding: 3rem; background: white; border-radius: 20px; border: 2px dashed rgba(8, 145, 178, 0.3);">
                <i class="bi bi-calendar-x" style="font-size: 3rem; color: var(--primary-blue); display: block; margin-bottom: 1rem;"></i>
                <p style="color: #64748b; font-size: 1.1rem;">
                    Bu ay için henüz müsait tarih eklenmedi.
                </p>
            </div>
        @endforelse
    </div>
@endsection

