<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Hasta Randevu') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --primary-blue: #0891b2;
            --primary-dark: #0e7490;
            --accent-teal: #14b8a6;
            --soft-blue: #ecfeff;
            --navy: #164e63;
        }

        body { 
            font-family: 'Inter', 'Segoe UI', sans-serif; 
            background: linear-gradient(to bottom, #f0fdfa, #ffffff);
            margin: 0;
            color: var(--navy);
        }

        nav { 
            background: linear-gradient(135deg, var(--primary-blue), var(--accent-teal));
            color: white;
            padding: 1.25rem 2.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 8px 30px rgba(8, 145, 178, 0.2);
        }

        nav a { 
            color: white;
            text-decoration: none;
            margin-right: 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
            padding: 0.5rem 1rem;
            border-radius: 50px;
        }

        nav a:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }

        .container { 
            max-width: 1200px;
            margin: 2.5rem auto;
            background: white;
            padding: 2.5rem;
            border-radius: 24px;
            box-shadow: 0 15px 45px rgba(8, 145, 178, 0.12);
            border: 2px solid rgba(20, 184, 166, 0.1);
        }

        .status { 
            padding: 1rem 1.5rem;
            background: linear-gradient(135deg, #d1fae5, #a7f3d0);
            border: 2px solid #10b981;
            color: #065f46;
            border-radius: 14px;
            margin-bottom: 1.5rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .status::before {
            content: '✓';
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 24px;
            height: 24px;
            background: #10b981;
            color: white;
            border-radius: 50%;
            font-weight: 700;
        }

        .error { 
            color: #dc2626;
            font-size: 0.875rem;
            margin-top: 0.5rem;
            font-weight: 500;
        }

        button, input, select, textarea { font: inherit; }

        button { 
            background: linear-gradient(135deg, var(--primary-blue), var(--accent-teal));
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 5px 20px rgba(8, 145, 178, 0.25);
        }

        button:hover { 
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(8, 145, 178, 0.35);
        }

        .auth-button {
            background: linear-gradient(135deg, var(--primary-blue), var(--accent-teal));
            border: none;
            border-radius: 14px;
            padding: 1rem 2rem;
            font-weight: 700;
            color: white;
            box-shadow: 0 8px 25px rgba(8, 145, 178, 0.3);
        }

        .auth-button:hover {
            background: linear-gradient(135deg, var(--accent-teal), var(--primary-blue));
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(8, 145, 178, 0.4);
        }

        form { margin-top: 1.5rem; }

        table { 
            width: 100%;
            border-collapse: collapse;
            margin-top: 2rem;
            border-radius: 16px;
            overflow: hidden;
        }

        th, td { 
            text-align: left;
            padding: 1rem;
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
    </style>
</head>
<body>
    <nav>
        @php
            $homeRoute = route('login');
            if (auth()->check()) {
                $user = auth()->user();
                if ($user->hasRole('admin')) {
                    $homeRoute = route('admin.dashboard');
                } elseif ($user->hasRole('doktor')) {
                    $homeRoute = route('doktor.dashboard');
                } elseif ($user->hasRole('hasta')) {
                    $homeRoute = route('hasta.dashboard');
                } else {
                    $homeRoute = url('/');
                }
            }
        @endphp
        <div style="display: flex; align-items: center; gap: 1rem;">
            <i class="bi bi-hospital-fill" style="font-size: 1.5rem;"></i>
            <a href="{{ $homeRoute }}" style="font-size: 1.2rem; font-weight: 700;">MedEase</a>
        </div>
        <div style="display: flex; align-items: center; gap: 1.5rem;">
            @auth
                <a href="{{ $homeRoute }}" style="display: flex; align-items: center; gap: 0.75rem; background: rgba(255, 255, 255, 0.15); padding: 0.5rem 1rem; border-radius: 50px; backdrop-filter: blur(10px); text-decoration: none; transition: all 0.3s ease;">
                    <i class="bi bi-speedometer2" style="font-size: 1.3rem;"></i>
                    <span style="font-weight: 600;">
                        @if(auth()->user()->hasRole('admin'))
                            Admin Paneli
                        @elseif(auth()->user()->hasRole('doktor'))
                            Doktor Paneli
                        @elseif(auth()->user()->hasRole('hasta'))
                            Hasta Paneli
                        @endif
                    </span>
                </a>
                
                @if(auth()->user()->hasRole('hasta'))
                    <a href="{{ route('patient.profile.edit') }}" 
                       style="display: flex; align-items: center; gap: 0.5rem; background: rgba(139, 92, 246, 0.25); border: 2px solid rgba(255, 255, 255, 0.4); backdrop-filter: blur(10px); padding: 0.6rem 1.25rem; border-radius: 50px; font-weight: 600; text-decoration: none; transition: all 0.3s ease;">
                        <i class="bi bi-person-circle"></i>
                        Profilim
                    </a>
                @elseif(auth()->user()->hasRole('doktor'))
                    <a href="{{ route('doktor.profile.edit') }}" 
                       style="display: flex; align-items: center; gap: 0.5rem; background: rgba(139, 92, 246, 0.25); border: 2px solid rgba(255, 255, 255, 0.4); backdrop-filter: blur(10px); padding: 0.6rem 1.25rem; border-radius: 50px; font-weight: 600; text-decoration: none; transition: all 0.3s ease;">
                        <i class="bi bi-person-circle"></i>
                        Profilim
                    </a>
                @endif
                
                <a href="{{ route('logout') }}" 
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                   style="display: flex; align-items: center; gap: 0.5rem; background: rgba(255, 255, 255, 0.2); border: 2px solid rgba(255, 255, 255, 0.3); backdrop-filter: blur(10px); padding: 0.6rem 1.25rem; border-radius: 50px; font-weight: 600; text-decoration: none; transition: all 0.3s ease;">
                    <i class="bi bi-box-arrow-right"></i>
                    Çıkış Yap
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            @else
                <a href="{{ route('patients.create') }}" style="margin-right: 1rem;">
                    <i class="bi bi-person-plus me-2"></i>Hasta Kaydı
                </a>
                <a href="{{ route('doctors.create') }}" style="margin-right: 1rem;">
                    <i class="bi bi-hospital me-2"></i>Doktor Kaydı
                </a>
                <a href="{{ route('login') }}" style="background: rgba(255, 255, 255, 0.2); padding: 0.6rem 1.25rem; border-radius: 50px; border: 2px solid rgba(255, 255, 255, 0.3);">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Giriş Yap
                </a>
            @endauth
        </div>
    </nav>

    <main class="container">
        @if (session('status'))
            <div class="status">
                {{ session('status') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>

