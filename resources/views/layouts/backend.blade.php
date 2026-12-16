<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') | SI UNPAM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f8fb;
            color: #495057;
            font-size: 0.875rem;
        }
        .sidebar {
            width: 240px;
            min-height: 100vh;
            background-color: #2a3042;
            color: #a6b0cf;
            flex-shrink: 0;
        }
        .sidebar .brand {
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-weight: 700;
            letter-spacing: 0.08em;
            font-size: 1.05rem;
        }
        .sidebar .menu-title {
            padding: 12px 20px 8px;
            font-size: 0.68rem;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #6a7187;
        }
        .sidebar .nav-link {
            color: #a6b0cf;
            padding: 9px 20px;
            font-size: 0.84rem;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: color 0.15s;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: #ffffff;
        }
        .sidebar .sub-menu .nav-link {
            padding: 7px 20px 7px 46px;
            font-size: 0.82rem;
        }
        .topbar {
            height: 70px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgba(56, 65, 74, 0.08);
            padding: 0 24px;
        }
        .topbar-search {
            background-color: #f3f3f9;
            border: none;
            border-radius: 30px;
            padding: 7px 16px 7px 36px;
            font-size: 0.82rem;
            width: 240px;
        }
        .topbar-search:focus {
            outline: none;
            box-shadow: none;
            background-color: #ebebf5;
        }
        .content-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }
        .app-thumb {
            width: 42px;
            height: 42px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #eff2f7;
        }
        .btn-skote-primary {
            background-color: #556ee6;
            border-color: #556ee6;
            color: #fff;
        }
        .btn-skote-primary:hover {
            background-color: #485ec4;
            border-color: #485ec4;
            color: #fff;
        }
        .btn-skote-success {
            background-color: #34c38f;
            border-color: #34c38f;
            color: #fff;
        }
        .btn-skote-success:hover {
            background-color: #2ca67a;
            color: #fff;
        }
        .btn-skote-danger {
            background-color: #f46a6a;
            border-color: #f46a6a;
            color: #fff;
        }
        .btn-skote-danger:hover {
            background-color: #cf5959;
            color: #fff;
        }
        .btn-skote-gray {
            background-color: #74788d;
            border-color: #74788d;
            color: #fff;
        }
        .btn-skote-gray:hover {
            background-color: #5f6375;
            color: #fff;
        }
        @media (max-width: 991.98px) {
            .sidebar {
                display: none;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="d-flex min-vh-100">
        <!-- Dark Sidebar (SKOTE Style) -->
        <aside class="sidebar d-none d-lg-flex flex-column">
            <div class="brand">
                <i class="bi bi-hexagon-fill text-primary me-2"></i> SKOTE
            </div>

            <div class="menu-title">MENU</div>

            <nav class="nav flex-column mb-auto">
                <a class="nav-link active fw-medium" data-bs-toggle="collapse" href="#siUnpamMenu" role="button" aria-expanded="true">
                    <i class="bi bi-house-door"></i>
                    <span class="flex-grow-1">SI UNPAM</span>
                    <i class="bi bi-chevron-up small"></i>
                </a>
                <div class="collapse show sub-menu" id="siUnpamMenu">
                    <a class="nav-link" href="{{ route('home') }}" target="_blank">Home</a>
                    <a class="nav-link {{ request()->routeIs('aplikasi.index') ? 'active fw-medium' : '' }}" href="{{ route('aplikasi.index') }}">Kelola Data Aplikasi</a>
                    <a class="nav-link {{ request()->routeIs('projects') ? 'active fw-medium' : '' }}" href="{{ route('projects') }}">Projects</a>
                    <a class="nav-link {{ request()->routeIs('aplikasi.create') ? 'active fw-medium' : '' }}" href="{{ route('aplikasi.create') }}">Tambah Data</a>
                    <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active fw-medium' : '' }}" href="{{ route('admin.users.index') }}">Kelola Admin</a>
                    <a class="nav-link" href="{{ route('aplikasi.export-pdf') }}">Export PDF</a>
                </div>
            </nav>

            <div class="p-3 border-top border-secondary border-opacity-25">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm w-100 opacity-75">
                        <i class="bi bi-box-arrow-right me-1"></i> Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="content-wrapper">
            <header class="topbar d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-sm text-secondary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
                        <i class="bi bi-list fs-4"></i>
                    </button>
                    <i class="bi bi-list fs-5 text-secondary d-none d-lg-inline"></i>
                    <div class="position-relative d-none sm:block d-sm-block">
                        <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted" style="font-size: 0.8rem;"></i>
                        <input type="text" id="topbarSearch" class="topbar-search" placeholder="Search...">
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <button type="button" class="btn btn-sm text-secondary d-none d-md-inline" id="btnFullscreen" title="Fullscreen">
                        <i class="bi bi-fullscreen"></i>
                    </button>
                    <div class="dropdown">
                        <button class="btn btn-sm dropdown-toggle d-flex align-items-center gap-2 border-0" type="button" data-bs-toggle="dropdown">
                            <span class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center fw-semibold" style="width: 32px; height: 32px; font-size: 0.78rem;">
                                HM
                            </span>
                            <span class="text-dark fw-medium">{{ Auth::user()->username ?? 'admin' }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                            <li><span class="dropdown-item-text small text-muted">{{ Auth::user()->name ?? 'Hodam Muhtarom' }}</span></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-right me-2"></i>Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                    <i class="bi bi-gear text-secondary d-none d-md-inline"></i>
                </div>
            </header>

            <main class="p-4 flex-grow-1">
                <!-- Page Title & Breadcrumb (Contoh View 2) -->
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                    <h6 class="mb-0 fw-semibold text-uppercase text-dark" style="letter-spacing: 0.04em;">
                        @yield('page_title', 'DASHBOARD')
                    </h6>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 small">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted">Home</a></li>
                            <li class="breadcrumb-item active text-dark" aria-current="page">@yield('breadcrumb', 'Data Aplikasi Mobile')</li>
                        </ol>
                    </nav>
                </div>

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="bg-white border-top px-4 py-3 small text-muted d-flex flex-wrap justify-content-between gap-2">
                <span>{{ date('Y') }} &copy; Prodi Sistem Informasi.</span>
                <span>Universitas Pamulang</span>
            </footer>
        </div>
    </div>

    <!-- Mobile Offcanvas Sidebar -->
    <div class="offcanvas offcanvas-start text-white" style="background-color: #2a3042;" tabindex="-1" id="mobileSidebar">
        <div class="offcanvas-header border-bottom border-secondary border-opacity-25">
            <h5 class="offcanvas-title fw-bold">SKOTE &bull; SI UNPAM</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body p-0">
            <nav class="nav flex-column p-2">
                <a class="nav-link text-white" href="{{ route('home') }}">Home</a>
                <a class="nav-link text-white" href="{{ route('aplikasi.index') }}">Kelola Data Aplikasi</a>
                <a class="nav-link text-white" href="{{ route('projects') }}">Projects</a>
                <a class="nav-link text-white" href="{{ route('aplikasi.create') }}">Tambah Data</a>
                <a class="nav-link text-white" href="{{ route('admin.users.index') }}">Kelola Admin</a>
                <a class="nav-link text-white" href="{{ route('aplikasi.export-pdf') }}">Export PDF</a>
            </nav>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $('#btnFullscreen').on('click', function () {
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen();
            } else {
                document.exitFullscreen();
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
