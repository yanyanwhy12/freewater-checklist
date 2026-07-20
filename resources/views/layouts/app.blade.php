<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'App Checklist')</title>
    
    <!-- Bootstrap 5 & Icons CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        body {
            background-color: #f4f7f6;
            font-family: 'Segoe UI', Roboto, sans-serif;
            overflow-x: hidden;
        }

        /* TAMPILAN DESKTOP (Komputer/Laptop) */
        @media (min-width: 992px) {
            .sidebar {
                width: 260px;
                height: 100vh;
                position: fixed;
                top: 0;
                left: 0;
                background-color: #1e293b;
                z-index: 1000;
            }
            .main-content {
                margin-left: 260px;
                width: calc(100% - 260px);
                padding: 25px;
            }
            .mobile-nav {
                display: none !important;
            }
        }

        /* TAMPILAN MOBILE (HP / Tablet) */
        @media (max-width: 991.98px) {
            .sidebar {
                display: none !important;
            }
            .main-content {
                margin-left: 0 !important;
                width: 100% !important;
                padding: 15px;
                margin-top: 60px; /* Jarak agar tidak tertutup navbar atas */
            }
            .mobile-nav {
                display: flex !important;
                background-color: #1e293b;
            }
            .table-responsive {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }
        }

        /* Navigasi Link Styling */
        .nav-link {
            color: #cbd5e1;
            padding: 12px 20px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.2s;
        }
        .nav-link:hover {
            background-color: #334155;
            color: #fff;
        }
        .nav-link.active {
            background-color: #0b56a4;
            color: #fff;
            font-weight: 600;
        }
    </style>
</head>
<body>

    <!-- ========================================================= -->
    <!-- 1. NAVBAR ATAS: HANYA MUNCUL DI HP (MOBILE)               -->
    <!-- ========================================================= -->
    <nav class="navbar navbar-dark fixed-top mobile-nav shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center gap-2" href="#">
                <img src="{{ asset('images/LOGO.PNG') }}" height="25" alt="Logo">
                <span style="font-size: 14px; font-weight: 600;">App Checklist</span>
            </a>
            <button class="navbar-toggler p-1 border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mobileMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse mt-2" id="mobileMenu">
                <ul class="navbar-nav gap-1 pb-2">
                    {{-- JIKA USER ADALAH ADMIN --}}
                    @if(session()->has('is_admin') || Request::is('admin*'))
                        <li class="nav-item">
                            <span class="nav-link text-warning fw-bold">
                                <i class="bi bi-shield-lock-fill"></i> Panel Admin
                            </span>
                        </li>
                        <li class="nav-item mt-2 border-top pt-2">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-sm w-100 fw-bold">
                                    <i class="bi bi-box-arrow-left me-1"></i> Keluar Admin
                                </button>
                            </form>
                        </li>
                    {{-- JIKA USER ADALAH AMT (PUBLIK) --}}
                    @else
                        <li class="nav-item">
                            <a href="{{ route('pemeriksaan.create') }}" class="nav-link {{ Request::is('pemeriksaan/create') ? 'active' : '' }}">
                                <i class="bi bi-file-earmark-plus-fill"></i> Pemeriksaan Baru
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('history') }}" class="nav-link {{ Request::is('history*') || Request::is('riwayat*') ? 'active' : '' }}">
                                <i class="bi bi-clock-history"></i> Riwayat Pemeriksaan
                            </a>
                        </li>
                        <li class="nav-item mt-2 border-top pt-2">
                            <a href="{{ route('login') }}" class="nav-link text-warning fw-bold">
                                <i class="bi bi-shield-lock-fill"></i> Login Admin
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <!-- ========================================================= -->
    <!-- 2. SIDEBAR KIRI: HANYA MUNCUL DI DESKTOP (LAPTOP)         -->
    <!-- ========================================================= -->
    <div class="sidebar shadow d-flex flex-column justify-content-between p-3">
        <div>
            <!-- Bagian Logo -->
            <div class="px-2 py-3 text-center">
                <img src="{{ asset('images/LOGO.PNG') }}" width="150" class="mb-2" alt="Logo">
                <br>
                <small class="text-white-50" style="letter-spacing: 0.5px;">App Checklist</small>
            </div>
            
            <hr class="text-white-50 opacity-25 my-2">
            
            <!-- Menu Utama -->
            <ul class="nav flex-column gap-1 mt-3">
                {{-- JIKA ADMIN --}}
                @if(session()->has('is_admin') || Request::is('admin*'))
                    <li class="nav-item px-2 py-1">
                        <span class="text-warning small fw-bold text-uppercase" style="letter-spacing: 1px;">
                            <i class="bi bi-shield-lock-fill me-1"></i> Mode Admin
                        </span>
                    </li>
                {{-- JIKA AMT (PUBLIK) --}}
                @else
                    <li class="nav-item">
                        <a href="{{ route('pemeriksaan.create') }}" class="nav-link {{ Request::is('pemeriksaan/create') ? 'active' : '' }}">
                            <i class="bi bi-file-earmark-plus-fill fs-5"></i> Pemeriksaan Baru
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('history') }}" class="nav-link {{ Request::is('history*') || Request::is('riwayat*') ? 'active' : '' }}">
                            <i class="bi bi-clock-history fs-5"></i> Riwayat Pemeriksaan
                        </a>
                    </li>
                @endif
            </ul>
        </div>
        
        <!-- Bagian Paling Bawah Sidebar -->
        <div class="p-2 border-top border-secondary pt-3">
            @if(session()->has('is_admin') || Request::is('admin*'))
                <!-- Tombol jika statusnya LOGIN Admin -->
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm w-100 d-flex align-items-center justify-content-center gap-2 fw-bold">
                        <i class="bi bi-box-arrow-left fs-6"></i> Keluar Admin
                    </button>
                </form>
            @else
                <!-- Tombol jika statusnya AMT biasa -->
                <a href="{{ route('login') }}" class="btn btn-sm btn-outline-secondary text-muted w-100 d-flex align-items-center justify-content-center gap-2" style="font-size: 11px; border-style: dashed;">
                    <i class="bi bi-person-fill-lock fs-6"></i> Login Admin
                </a>
            @endif
            <div class="text-center mt-2" style="font-size: 9px; color: #64748b;">
                &copy; 2026 Free Water System
            </div>
        </div>
    </div>

    <!-- ========================================================= -->
    <!-- 3. MAIN CONTENT                                            -->
    <!-- ========================================================= -->
    <div class="main-content">
        @yield('content')
    </div>

    <!-- Bootstrap 5 JS Bundle CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    @stack('scripts')

</body>
</html>