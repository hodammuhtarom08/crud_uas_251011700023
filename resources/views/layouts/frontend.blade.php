<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Hodam Muhtarom | Katalog Aplikasi Mobile')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        html, body {
            height: 100%;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #ffffff;
            color: #1e293b;
            display: flex;
            flex-direction: column;
            transition: background-color 0.25s ease, color 0.25s ease;
        }
        body.dark-mode {
            background-color: #0f172a;
            color: #e2e8f0;
        }
        .top-header-wrap {
            background: linear-gradient(90deg, #e0f2fe 0%, #e0e7ff 50%, #ddd6fe 100%);
            position: relative;
            flex-shrink: 0;
        }
        body.dark-mode .top-header-wrap {
            background: linear-gradient(90deg, #0f172a 0%, #1e1b4b 50%, #312e81 100%);
        }
        .navbar-custom {
            padding: 1rem 0;
        }
        .navbar-custom .nav-link {
            color: #334155;
            font-weight: 500;
            font-size: 0.92rem;
            padding: 0.4rem 0.9rem;
        }
        .navbar-custom .nav-link:hover,
        .navbar-custom .nav-link.active {
            color: #5b46f6;
            font-weight: 600;
        }
        body.dark-mode .navbar-custom .nav-link {
            color: #cbd5e1;
        }
        body.dark-mode .navbar-custom .nav-link.active {
            color: #a5b4fc;
        }
        .theme-switch {
            width: 48px;
            height: 26px;
            background: #cbd5e1;
            border-radius: 999px;
            position: relative;
            cursor: pointer;
            border: none;
            padding: 0;
            transition: background 0.25s;
        }
        .theme-switch .knob {
            width: 20px;
            height: 20px;
            background: #fff;
            border-radius: 50%;
            position: absolute;
            top: 3px;
            left: 3px;
            transition: transform 0.25s;
            box-shadow: 0 1px 3px rgba(0,0,0,0.2);
        }
        body.dark-mode .theme-switch {
            background: #5b46f6;
        }
        body.dark-mode .theme-switch .knob {
            transform: translateX(22px);
        }
        .wave-banner {
            height: 54px;
            width: 100%;
            display: block;
        }
        .hero-photo {
            width: 210px;
            height: 260px;
            border-radius: 50%;
            object-fit: cover;
            object-position: top center;
            box-shadow: 0 20px 45px rgba(91, 70, 246, 0.2);
            border: 5px solid #ffffff;
        }
        body.dark-mode .hero-photo {
            border-color: #1e293b;
        }
        .btn-purple {
            background-color: #5b46f6;
            border-color: #5b46f6;
            color: #fff;
            border-radius: 0.5rem;
            padding: 0.6rem 1.35rem;
            font-weight: 600;
            font-size: 0.92rem;
        }
        .btn-purple:hover {
            background-color: #4834d4;
            border-color: #4834d4;
            color: #fff;
        }
        .app-card {
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            background: #fff;
        }
        .app-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 18px 30px -12px rgba(91, 70, 246, 0.16);
        }
        .app-cover {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 0.75rem;
            border: 1px solid #e2e8f0;
        }
        .app-icon-box {
            width: 60px;
            height: 60px;
            border-radius: 0.875rem;
            object-fit: cover;
            border: 1px solid #e2e8f0;
            flex-shrink: 0;
        }
        .carousel-control-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #5b46f6;
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 16px rgba(91, 70, 246, 0.3);
        }
        .carousel-indicators [data-bs-target] {
            background-color: #5b46f6;
            width: 10px;
            height: 10px;
            border-radius: 50%;
        }
        body.dark-mode .app-card,
        body.dark-mode .filter-card,
        body.dark-mode .section-card,
        body.dark-mode .modal-content {
            background: #1e293b;
            border-color: #334155;
            color: #e2e8f0;
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Navbar + Wave Banner -->
    <div class="top-header-wrap">
        <nav class="navbar navbar-expand-lg navbar-custom">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none" href="{{ route('home') }}">
                    <svg width="34" height="34" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M18 3L31 10.5V25.5L18 33L5 25.5V10.5L18 3Z" stroke="#334155" stroke-width="2.2" fill="rgba(91,70,246,0.12)"/>
                        <path d="M18 3V18M18 18L31 10.5M18 18L5 10.5M18 18V33" stroke="#5b46f6" stroke-width="1.8"/>
                    </svg>
                    <div class="lh-1">
                        <div class="fw-bold fs-6 text-dark brand-title">Hodam Muhtarom</div>
                        <small class="text-muted" style="font-size: 0.7rem;">251011700023 &bull; SI UNPAM</small>
                    </div>
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto align-items-lg-center gap-1">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('projects') ? 'active' : '' }}" href="{{ route('projects') }}">Projects</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a>
                        </li>
                        <li class="nav-item">
                            @auth
                                <a class="nav-link fw-semibold text-primary" href="{{ route('aplikasi.index') }}">Dashboard</a>
                            @else
                                <a class="nav-link fw-semibold text-primary" href="{{ route('login') }}">Login</a>
                            @endauth
                        </li>
                        <li class="nav-item ms-lg-3 d-flex align-items-center">
                            <button type="button" id="themeToggle" class="theme-switch" title="Ganti Tema Terang/Gelap" aria-label="Toggle theme">
                                <span class="knob"></span>
                            </button>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <svg class="wave-banner" viewBox="0 0 1440 80" preserveAspectRatio="none">
            <path fill="currentColor" class="wave-fill" style="color: #ffffff;" d="M0,32 C320,80 640,0 960,24 C1200,42 1350,65 1440,52 L1440,80 L0,80 Z"></path>
        </svg>
    </div>

    <main class="flex-grow-1 d-flex flex-column">
        @yield('content')
    </main>

    @if (!request()->routeIs('home'))
        <footer class="py-4 border-top mt-auto">
            <div class="container d-flex flex-wrap justify-content-between align-items-center small text-muted gap-2">
                <span>&copy; {{ date('Y') }} Prodi Sistem Informasi S-1 &bull; Universitas Pamulang</span>
                <span>Hodam Muhtarom &mdash; NIM 251011700023</span>
            </div>
        </footer>
    @endif

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function applyTheme(isDark) {
            $('body').toggleClass('dark-mode', isDark);
            $('.wave-fill').css('color', isDark ? '#0f172a' : '#ffffff');
            $('.brand-title').toggleClass('text-white', isDark).toggleClass('text-dark', !isDark);
        }

        $(document).ready(function () {
            const savedDark = localStorage.getItem('uas_dark_mode') === '1';
            if (savedDark) {
                applyTheme(true);
            }

            $('#themeToggle').on('click', function () {
                const isDark = !$('body').hasClass('dark-mode');
                localStorage.setItem('uas_dark_mode', isDark ? '1' : '0');
                applyTheme(isDark);
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
