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

        .doctor-table {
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
            border-radius: 20px;
            overflow: hidden;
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

        .btn-edit, .btn-delete {
            padding: 0.6rem 1.2rem;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
        }

        .btn-edit {
            background: linear-gradient(135deg, var(--primary-blue), var(--accent-teal));
            color: white;
            box-shadow: 0 4px 15px rgba(8, 145, 178, 0.25);
        }

        .btn-edit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(8, 145, 178, 0.35);
            color: white;
        }

        .btn-delete {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
            box-shadow: 0 4px 15px rgba(239, 68, 68, 0.25);
        }

        .btn-delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(239, 68, 68, 0.35);
        }

        .btn-add-new {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            padding: 1rem 2rem;
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 700;
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.3);
        }

        .btn-add-new:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 35px rgba(16, 185, 129, 0.4);
            color: white;
        }

        .badge-specialty {
            display: inline-block;
            padding: 0.4rem 1rem;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
            background: linear-gradient(135deg, #dbeafe, #bfdbfe);
            color: #1e40af;
            border: 2px solid #3b82f6;
        }
    </style>

    <div style="background: linear-gradient(135deg, var(--primary-blue), var(--accent-teal)); padding: 2.5rem; border-radius: 20px; margin-bottom: 2rem; color: white; box-shadow: 0 15px 40px rgba(8, 145, 178, 0.25);">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
            <div>
                <h1 style="margin: 0; font-size: 2.5rem; font-weight: 800; display: flex; align-items: center; gap: 1rem;">
                    <i class="bi bi-hospital"></i>
                    Doktor Yönetimi
                </h1>
                <p style="margin: 0.75rem 0 0 0; font-size: 1.1rem; opacity: 0.95;">
                    Sisteme kayıtlı doktorları görüntüleyin, ekleyin veya düzenleyin
                </p>
            </div>
            <a href="{{ route('admin.doctors.create') }}" class="btn-add-new">
                <i class="bi bi-plus-circle-fill"></i>
                Yeni Doktor Ekle
            </a>
        </div>
    </div>

    <div class="doctor-table">
        @if ($doctors->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th><i class="bi bi-person me-2"></i>Doktor Adı</th>
                        <th><i class="bi bi-envelope me-2"></i>İletişim</th>
                        <th><i class="bi bi-hospital me-2"></i>Uzmanlık</th>
                        <th style="text-align: center;"><i class="bi bi-gear me-2"></i>İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($doctors as $doctor)
                        <tr>
                            <td>
                                <strong style="color: var(--navy); font-size: 1.05rem;">Dr. {{ $doctor->ad }} {{ $doctor->soyad }}</strong>
                            </td>
                            <td>
                                <div style="color: #64748b;">
                                    <i class="bi bi-envelope-fill me-1"></i>{{ $doctor->user->email }}<br>
                                    @if($doctor->telefon)
                                        <i class="bi bi-telephone-fill me-1"></i>{{ $doctor->telefon }}
                                    @endif
                                </div>
                            </td>
                            <td>
                                <span class="badge-specialty">{{ $doctor->uzmanlik }}</span>
                            </td>
                            <td style="text-align: center;">
                                <div style="display: flex; gap: 0.5rem; justify-content: center; flex-wrap: wrap;">
                                    <a href="{{ route('admin.doctors.edit', $doctor) }}" class="btn-edit">
                                        <i class="bi bi-pencil-square"></i>
                                        Düzenle
                                    </a>
                                    <form method="POST" action="{{ route('admin.doctors.destroy', $doctor) }}" 
                                          onsubmit="return confirm('Bu doktoru silmek istediğinizden emin misiniz?')" 
                                          style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-delete">
                                            <i class="bi bi-trash3"></i>
                                            Sil
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div style="padding: 1.5rem;">
                {{ $doctors->links() }}
            </div>
        @else
            <div style="text-align: center; padding: 4rem 1rem; color: #94a3b8;">
                <i class="bi bi-inbox" style="font-size: 3rem; display: block; margin-bottom: 1rem; color: #cbd5f5;"></i>
                <p style="font-size: 1.1rem; font-weight: 600;">Henüz kayıtlı doktor bulunmuyor.</p>
                <a href="{{ route('admin.doctors.create') }}" class="btn-add-new" style="margin-top: 1rem;">
                    <i class="bi bi-plus-circle-fill"></i>
                    İlk Doktoru Ekleyin
                </a>
            </div>
        @endif
    </div>
@endsection

