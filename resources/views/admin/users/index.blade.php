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

        .users-table {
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

        .role-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.4rem 1rem;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
            margin: 0.25rem;
        }

        .role-badge.admin {
            background: linear-gradient(135deg, #fef3c7, #fde68a);
            color: #92400e;
            border: 2px solid #f59e0b;
        }

        .role-badge.doktor {
            background: linear-gradient(135deg, #dbeafe, #bfdbfe);
            color: #1e40af;
            border: 2px solid #3b82f6;
        }

        .role-badge.hasta {
            background: linear-gradient(135deg, #d1fae5, #a7f3d0);
            color: #065f46;
            border: 2px solid #10b981;
        }

        .role-form {
            display: flex;
            gap: 0.5rem;
            align-items: center;
        }

        .role-form select {
            padding: 0.65rem;
            border: 2px solid rgba(8, 145, 178, 0.2);
            border-radius: 10px;
            background: #f0fdfa;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .role-form select:focus {
            outline: none;
            border-color: var(--primary-blue);
            background: white;
        }

        .btn-assign {
            padding: 0.65rem 1.25rem;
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

        .btn-assign:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(8, 145, 178, 0.35);
        }
    </style>

    <div style="background: linear-gradient(135deg, var(--primary-blue), var(--accent-teal)); padding: 2.5rem; border-radius: 20px; margin-bottom: 2rem; color: white; box-shadow: 0 15px 40px rgba(8, 145, 178, 0.25);">
        <h1 style="margin: 0; font-size: 2.5rem; font-weight: 800; display: flex; align-items: center; gap: 1rem;">
            <i class="bi bi-person-gear"></i>
            Kullanıcı Rolleri
        </h1>
        <p style="margin: 0.75rem 0 0 0; font-size: 1.1rem; opacity: 0.95;">
            Kullanıcılara rol atayın ve yetkilendirmeleri yönetin
        </p>
    </div>

    <div class="users-table">
        @if ($users->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th><i class="bi bi-person me-2"></i>Kullanıcı</th>
                        <th><i class="bi bi-envelope me-2"></i>E-posta</th>
                        <th><i class="bi bi-shield me-2"></i>Mevcut Roller</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td>
                                <strong style="color: var(--navy); font-size: 1.05rem;">{{ $user->name }}</strong>
                            </td>
                            <td style="color: #64748b;">
                                <i class="bi bi-envelope-fill me-1"></i>{{ $user->email }}
                            </td>
                            <td>
                                @forelse($user->getRoleNames() as $role)
                                    <span class="role-badge {{ $role }}">
                                        @if($role === 'admin')
                                            <i class="bi bi-shield-fill-check me-1"></i>
                                        @elseif($role === 'doktor')
                                            <i class="bi bi-hospital me-1"></i>
                                        @elseif($role === 'hasta')
                                            <i class="bi bi-person me-1"></i>
                                        @endif
                                        {{ ucfirst($role) }}
                                    </span>
                                @empty
                                    <span style="color: #94a3b8;">Rol atanmamış</span>
                                @endforelse
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div style="text-align: center; padding: 4rem 1rem; color: #94a3b8;">
                <i class="bi bi-people" style="font-size: 3rem; display: block; margin-bottom: 1rem; color: #cbd5f5;"></i>
                <p style="font-size: 1.1rem; font-weight: 600;">Henüz kullanıcı bulunmuyor.</p>
            </div>
        @endif
    </div>
@endsection

