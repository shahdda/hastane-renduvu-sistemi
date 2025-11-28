@extends('layouts.app') 

@section('content')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
        :root {
            --primary-blue: #0891b2;
            --primary-dark: #0e7490;
            --accent-teal: #14b8a6;
            --soft-blue: #ecfeff;
            --navy: #164e63;
        }

        .form-control {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .form-control label {
            font-weight: 600;
            color: var(--navy);
            font-size: 0.95rem;
        }

        .form-control input,
        .form-control select,
        .form-control textarea {
            padding: 0.85rem;
            border-radius: 12px;
            border: 2px solid #e5e7eb;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-control input:focus,
        .form-control select:focus,
        .form-control textarea:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(8, 145, 178, 0.1);
        }

        .patient-info {
            background: linear-gradient(135deg, var(--navy), var(--primary-dark));
            color: #fff;
            border-radius: 24px;
            padding: 2rem;
            box-shadow: 0 20px 50px rgba(8, 145, 178, 0.3);
        }

        .patient-info h2 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            font-weight: 700;
        }

        .patient-info p {
            margin: 0.5rem 0;
            font-size: 1rem;
            opacity: 0.9;
        }

        .appointment-form {
            background: #fff;
            border-radius: 24px;
            padding: 2.5rem;
            box-shadow: 0 25px 60px rgba(15, 23, 42, 0.1);
        }

        .appointment-form header {
            margin-bottom: 2rem;
        }

        .appointment-form header .badge {
            color: var(--primary-blue);
            font-weight: 700;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .appointment-form header h1 {
            font-size: 2rem;
            font-weight: 800;
            color: var(--navy);
            margin: 0.5rem 0;
        }

        .appointment-form header p {
            color: #64748b;
            font-size: 1rem;
        }

        .time-slots-container {
            margin-top: 1.5rem;
            padding: 1.5rem;
            background: var(--soft-blue);
            border-radius: 16px;
            border: 2px solid rgba(8, 145, 178, 0.2);
        }

        .time-slots-title {
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 1rem;
            font-size: 1.1rem;
        }

        .time-slots-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(110px, 1fr));
            gap: 0.75rem;
        }

        .time-slot {
            padding: 0.85rem;
            border: 2px solid var(--primary-blue);
            background: white;
            border-radius: 12px;
            text-align: center;
            cursor: pointer;
            font-weight: 600;
            color: var(--navy);
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }

        .time-slot:hover:not(.booked) {
            background: var(--primary-blue);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(8, 145, 178, 0.3);
        }

        .time-slot.selected {
            background: var(--accent-teal);
            color: white;
            border-color: var(--accent-teal);
            transform: scale(1.05);
        }

        .time-slot.booked {
            background: #f3f4f6;
            color: #9ca3af;
            border-color: #d1d5db;
            cursor: not-allowed;
            text-decoration: line-through;
        }

        .loading-spinner {
            text-align: center;
            padding: 2rem;
            color: var(--primary-blue);
            font-weight: 600;
        }

        .error-message {
            background: #fef2f2;
            border: 2px solid #fca5a5;
            color: #991b1b;
            padding: 1rem;
            border-radius: 12px;
            margin-top: 1rem;
            font-weight: 600;
        }

        .auth-button {
            background: linear-gradient(135deg, var(--primary-blue), var(--accent-teal));
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 1.5rem;
        }

        .auth-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(8, 145, 178, 0.4);
        }

        .auth-button:disabled {
            background: #d1d5db;
            cursor: not-allowed;
            transform: none;
        }
    </style>

    <div style="display:grid; gap:1.5rem; grid-template-columns:repeat(auto-fit, minmax(320px,1fr)); align-items:start; max-width: 1400px; margin: 2rem auto; padding: 0 1.5rem;">
        <section class="patient-info">
            <h2><i class="bi bi-person-circle me-2"></i>Hasta Bilgileri</h2>
            <p><i class="bi bi-person me-2"></i>{{ $patient->ad }} {{ $patient->soyad }}</p>
            <p><i class="bi bi-telephone me-2"></i>{{ $patient->telefon ?? 'Telefon ekleyin' }}</p>
            <p><i class="bi bi-envelope me-2"></i>{{ $patient->user->email ?? 'E-posta ekleyin' }}</p>
            <p><i class="bi bi-shield-check me-2"></i>Rol: Hasta</p>
        </section>

        <section class="appointment-form">
            <header>
                <p class="badge">Hızlı Randevu</p>
                <h1>Randevu Talebi Oluştur</h1>
                <p>Bölüm ve doktor seç, tarih belirle, müsait saatleri gör.</p>
            </header>

            <form method="POST" action="{{ route('appointments.store') }}" id="appointmentForm">
                @csrf
                <input type="hidden" name="randevu_zamani" id="randevu_zamani_hidden">

                <div class="form-control">
                    <label for="department">Bölüm Seç</label>
                    <select id="department" required>
                        <option value="">Lütfen bölüm seçiniz</option>
                        @foreach ($departments as $dept)
                            <option value="{{ $dept }}">{{ $dept }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-control">
                    <label for="doctor_id">Doktor Seç</label>
                    <select name="doctor_id" id="doctor_id" required disabled>
                        <option value="">Önce bölüm seçiniz</option>
                    </select>
                    @error('doctor_id') <div class="error-message">{{ $message }}</div> @enderror
                </div>

                <div class="form-control">
                    <label for="date">Tarih</label>
                    <input type="text" id="date" placeholder="Tarih Seçin" required readonly>
                </div>

                <div id="timeSlotsContainer"></div>

                <div class="form-control">
                    <label for="sikayet">Şikayet / Not</label>
                    <textarea name="sikayet" id="sikayet" rows="4" placeholder="Belirtilerinizi kısaca anlatın.">{{ old('sikayet') }}</textarea>
                    @error('sikayet') <div class="error-message">{{ $message }}</div> @enderror
                </div>

                <button type="submit" class="auth-button" id="submitBtn" disabled>
                    <i class="bi bi-calendar-check me-2"></i>Talebi Gönder
                </button>
            </form>
        </section>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/tr.js"></script>
    <script>
        let selectedSlot = null;
        
        // Initialize Flatpickr
        const datePicker = flatpickr("#date", {
            dateFormat: "d.m.Y",
            minDate: "today",
            locale: "tr",
            onChange: function(selectedDates, dateStr, instance) {
                if (document.getElementById('doctor_id').value) {
                    fetchAvailableSlots();
                }
            }
        });

        // Handle department selection
        document.getElementById('department').addEventListener('change', async function() {
            const department = this.value;
            const doctorSelect = document.getElementById('doctor_id');
            
            if (!department) {
                doctorSelect.innerHTML = '<option value="">Önce bölüm seçiniz</option>';
                doctorSelect.disabled = true;
                return;
            }

            try {
                const response = await fetch(`/api/doctors?uzmanlik=${encodeURIComponent(department)}`);
                const doctors = await response.json();
                
                doctorSelect.innerHTML = '<option value="">Doktor seçiniz</option>';
                doctors.forEach(doctor => {
                    const option = document.createElement('option');
                    option.value = doctor.id;
                    option.textContent = `Dr. ${doctor.ad} ${doctor.soyad}`;
                    doctorSelect.appendChild(option);
                });
                
                doctorSelect.disabled = false;
            } catch (error) {
                console.error('Error fetching doctors:', error);
                alert('Doktorlar yüklenirken bir hata oluştu.');
            }
        });

        // Handle doctor selection
        document.getElementById('doctor_id').addEventListener('change', function() {
            if (this.value && document.getElementById('date').value) {
                fetchAvailableSlots();
            }
        });

        // Fetch available time slots
        async function fetchAvailableSlots() {
            const doctorId = document.getElementById('doctor_id').value;
            const date = document.getElementById('date').value;
            const container = document.getElementById('timeSlotsContainer');
            
            if (!doctorId || !date) return;

            container.innerHTML = '<div class="loading-spinner"><i class="bi bi-hourglass-split me-2"></i>Müsait saatler yükleniyor...</div>';

            try {
                const response = await fetch(`/arama?doctor_id=${doctorId}&date=${encodeURIComponent(date)}`, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                const data = await response.json();

                if (data.error) {
                    container.innerHTML = `<div class="error-message"><i class="bi bi-exclamation-triangle me-2"></i>${data.error}</div>`;
                    return;
                }

                if (!data.slots || data.slots.length === 0) {
                    container.innerHTML = '<div class="error-message"><i class="bi bi-calendar-x me-2"></i>Bu tarih için müsait saat bulunamadı.</div>';
                    return;
                }

                // Display available slots
                let slotsHTML = '<div class="time-slots-container">';
                slotsHTML += '<div class="time-slots-title"><i class="bi bi-clock me-2"></i>Müsait Saatler</div>';
                slotsHTML += '<div class="time-slots-grid">';
                
                data.slots.forEach(slot => {
                    const slotClass = slot.available ? 'time-slot' : 'time-slot booked';
                    const slotData = slot.available ? `data-time="${slot.time}"` : '';
                    slotsHTML += `<div class="${slotClass}" ${slotData}>${slot.time}</div>`;
                });
                
                slotsHTML += '</div></div>';
                container.innerHTML = slotsHTML;

                // Add click handlers to available slots
                document.querySelectorAll('.time-slot:not(.booked)').forEach(slot => {
                    slot.addEventListener('click', function() {
                        // Remove previous selection
                        document.querySelectorAll('.time-slot').forEach(s => s.classList.remove('selected'));
                        
                        // Select this slot
                        this.classList.add('selected');
                        selectedSlot = this.dataset.time;
                        
                        // Update hidden input
                        const dateValue = document.getElementById('date').value;
                        const [day, month, year] = dateValue.split('.');
                        const dateTimeValue = `${year}-${month}-${day}T${selectedSlot}`;
                        document.getElementById('randevu_zamani_hidden').value = dateTimeValue;
                        
                        // Enable submit button
                        document.getElementById('submitBtn').disabled = false;
                    });
                });

            } catch (error) {
                console.error('Error fetching slots:', error);
                container.innerHTML = '<div class="error-message"><i class="bi bi-x-circle me-2"></i>Saatler yüklenirken bir hata oluştu.</div>';
            }
        }

        // Form validation
        document.getElementById('appointmentForm').addEventListener('submit', function(e) {
            if (!selectedSlot) {
                e.preventDefault();
                alert('Lütfen bir saat seçiniz.');
            }
        });
    </script>
@endsection

