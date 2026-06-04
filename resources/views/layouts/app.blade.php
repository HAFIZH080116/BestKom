<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - BestKom Dashboard</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    
    <!-- Custom Style Dashboard -->
    <style>
        :root {
            --bg-primary: #0f172a;
            --bg-secondary: #1e293b;
            --accent-indigo: #6366f1;
            --accent-pink: #ec4899;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --border-color: rgba(255, 255, 255, 0.08);
            --sidebar-width: 260px;

            /* Override Bootstrap 5 core variables to support dark mode globally */
            color-scheme: dark;
            --bs-body-color: var(--text-main);
            --bs-body-color-rgb: 248, 250, 252;
            --bs-body-bg: var(--bg-primary);
            --bs-body-bg-rgb: 15, 23, 42;
            
            --bs-secondary-color: var(--text-muted);
            --bs-secondary-color-rgb: 148, 163, 184;
            --bs-tertiary-color: #64748b;
            --bs-tertiary-color-rgb: 100, 116, 139;
            
            --bs-link-color: #818cf8;
            --bs-link-hover-color: #a5b4fc;
            --bs-link-color-rgb: 129, 140, 248;
            --bs-link-hover-color-rgb: 165, 180, 252;
            
            --bs-heading-color: #ffffff;
            --bs-emphasis-color: #ffffff;
            --bs-emphasis-color-rgb: 255, 255, 255;
            
            --bs-border-color: var(--border-color);
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-primary);
            color: var(--text-main);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Sidebar Style */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background-color: var(--bg-secondary);
            border-right: 1px solid var(--border-color);
            z-index: 100;
            transition: transform 0.3s ease;
            display: flex;
            flex-direction: column;
            padding: 20px;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 5px 25px 5px;
            border-bottom: 1px solid var(--border-color);
            margin-bottom: 20px;
        }

        .sidebar-brand i {
            font-size: 2rem;
            background: linear-gradient(45deg, var(--accent-indigo), var(--accent-pink));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .sidebar-brand h4 {
            font-weight: 700;
            margin: 0;
            background: linear-gradient(to right, #ffffff, #cbd5e1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-menu {
            display: flex;
            flex-direction: column;
            gap: 8px;
            flex-grow: 1;
        }

        .nav-item-link {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 12px 18px;
            color: var(--text-muted);
            text-decoration: none;
            border-radius: 12px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .nav-item-link:hover, .nav-item-link.active {
            color: #ffffff;
            background-color: rgba(99, 102, 241, 0.15);
            border-left: 4px solid var(--accent-indigo);
            padding-left: 14px;
        }

        .nav-item-link i {
            font-size: 1.25rem;
        }

        /* Top Navbar */
        .top-navbar {
            height: 70px;
            background-color: rgba(30, 41, 59, 0.8);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border-color);
            position: fixed;
            top: 0;
            right: 0;
            left: var(--sidebar-width);
            z-index: 90;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            transition: left 0.3s ease;
        }

        /* Main Content Container */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 100px 30px 40px 30px;
            min-height: 100vh;
            transition: margin-left 0.3s ease;
        }

        /* Header Gradient Card */
        .gradient-header-card {
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.25) 0%, rgba(236, 72, 153, 0.1) 100%);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 24px 30px;
            margin-bottom: 30px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        }

        /* Card Custom rounded 12px & Shadow */
        .card-custom {
            background-color: var(--bg-secondary);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card-custom:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
            border-color: rgba(99, 102, 241, 0.25);
        }

        /* Responsive Breakpoints */
        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.active {
                transform: translateX(0);
            }
            .top-navbar {
                left: 0;
            }
            .main-content {
                margin-left: 0;
                padding-left: 15px;
                padding-right: 15px;
            }
        }

        /* Hamburger menu button */
        .menu-toggle {
            background: none;
            border: none;
            color: #ffffff;
            font-size: 1.5rem;
            cursor: pointer;
            display: none;
        }

        @media (max-width: 991.98px) {
            .menu-toggle {
                display: block;
            }
        }

        /* Scrollbar custom style */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: var(--bg-primary);
        }
        ::-webkit-scrollbar-thumb {
            background: #334155;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #475569;
        }

        /* Global Table Dark Mode Overrides (Contrast Optimization) */
        .table {
            --bs-table-color: var(--text-main) !important;
            --bs-table-bg: transparent !important;
            --bs-table-border-color: var(--border-color) !important;
            --bs-table-striped-color: var(--text-main) !important;
            --bs-table-striped-bg: rgba(255, 255, 255, 0.02) !important;
            --bs-table-active-color: #ffffff !important;
            --bs-table-active-bg: rgba(255, 255, 255, 0.06) !important;
            --bs-table-hover-color: #ffffff !important;
            --bs-table-hover-bg: rgba(255, 255, 255, 0.04) !important;
            color: var(--text-main) !important;
        }
        .table td, .table th {
            background-color: transparent !important;
            color: inherit !important;
        }
        .table-hover tbody tr:hover td {
            background-color: rgba(255, 255, 255, 0.04) !important;
            color: #ffffff !important;
        }

        /* Bootstrap Card Override to prevent White Background & Black Text */
        .card {
            background-color: var(--bg-secondary) !important;
            border-color: var(--border-color) !important;
            color: var(--text-main) !important;
        }
        .card-header, .card-footer {
            background-color: rgba(15, 23, 42, 0.3) !important;
            border-color: var(--border-color) !important;
            color: var(--text-main) !important;
        }

        /* Form Controls & Dropdown Options Overrides */
        .form-control, .form-select {
            background-color: rgba(15, 23, 42, 0.5) !important;
            border-color: var(--border-color) !important;
            color: #ffffff !important;
        }
        .form-control:focus, .form-select:focus {
            background-color: rgba(15, 23, 42, 0.7) !important;
            color: #ffffff !important;
            border-color: var(--accent-indigo) !important;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.25) !important;
        }
        .form-control:disabled, .form-select:disabled {
            background-color: rgba(15, 23, 42, 0.6) !important;
            color: var(--text-muted) !important;
            border-color: var(--border-color) !important;
            opacity: 0.8 !important;
        }
        .form-select option, .form-select-custom option {
            background-color: #1e293b !important;
            color: #ffffff !important;
        }

        /* Text utility classes overrides for high contrast on Dark Navy Background */
        .text-muted {
            color: #94a3b8 !important;
        }
        .text-white-50 {
            color: #cbd5e1 !important;
        }
        .text-black-50 {
            color: #94a3b8 !important;
        }
        .text-dark {
            color: var(--text-main) !important;
        }
        .text-black {
            color: var(--text-main) !important;
        }

        /* High Contrast Badge & Text Helpers for Dark Mode */
        .bg-indigo {
            background-color: var(--accent-indigo) !important;
            color: #ffffff !important;
        }
        .bg-success-subtle {
            background-color: rgba(16, 185, 129, 0.15) !important;
        }
        .text-success {
            color: #34d399 !important;
        }
        .border-success {
            border-color: rgba(16, 185, 129, 0.3) !important;
        }
        .bg-info-subtle {
            background-color: rgba(56, 189, 248, 0.15) !important;
        }
        .text-info {
            color: #38bdf8 !important;
        }
        .border-info {
            border-color: rgba(56, 189, 248, 0.3) !important;
        }
        .bg-warning-subtle {
            background-color: rgba(245, 158, 11, 0.15) !important;
        }
        .text-warning {
            color: #fbbf24 !important;
        }
        .border-warning {
            border-color: rgba(245, 158, 11, 0.3) !important;
        }
        .bg-danger-subtle {
            background-color: rgba(239, 68, 68, 0.15) !important;
        }
        .text-danger {
            color: #f87171 !important;
        }
        .border-danger {
            border-color: rgba(239, 68, 68, 0.3) !important;
        }

        /* Autofill Styling for Dark Mode */
        input:-webkit-autofill,
        input:-webkit-autofill:hover, 
        input:-webkit-autofill:focus, 
        input:-webkit-autofill:active {
            -webkit-background-clip: text;
            -webkit-text-fill-color: #ffffff !important;
            transition: background-color 5000s ease-in-out 0s;
            box-shadow: inset 0 0 20px 20px #1e293b !important;
        }

        /* Alerts Overrides for Dark Mode Readability */
        .alert-danger {
            background-color: rgba(239, 68, 68, 0.15) !important;
            border-color: rgba(239, 68, 68, 0.3) !important;
            color: #fca5a5 !important;
        }
        .alert-success {
            background-color: rgba(16, 185, 129, 0.15) !important;
            border-color: rgba(16, 185, 129, 0.3) !important;
            color: #a7f3d0 !important;
        }
        .alert-warning {
            background-color: rgba(245, 158, 11, 0.15) !important;
            border-color: rgba(245, 158, 11, 0.3) !important;
            color: #fde047 !important;
        }
        .alert-info {
            background-color: rgba(56, 189, 248, 0.15) !important;
            border-color: rgba(56, 189, 248, 0.3) !important;
            color: #bae6fd !important;
        }

        /* SweetAlert2 Popup Overrides */
        .swal2-popup {
            background-color: #1e293b !important;
            color: #ffffff !important;
            border: 1px solid var(--border-color) !important;
        }
        .swal2-title, .swal2-html-container {
            color: #ffffff !important;
        }

        /* Pagination Dark Mode Overrides (Contrast Optimization) */
        .pagination .page-link {
            background-color: var(--bg-secondary) !important;
            border-color: var(--border-color) !important;
            color: var(--text-muted) !important;
            transition: all 0.2s ease;
        }
        .pagination .page-link:hover {
            background-color: var(--accent-indigo) !important;
            color: #ffffff !important;
            border-color: var(--accent-indigo) !important;
        }
        .pagination .page-item.active .page-link {
            background-color: var(--accent-indigo) !important;
            border-color: var(--accent-indigo) !important;
            color: #ffffff !important;
        }
        .pagination .page-item.disabled .page-link {
            background-color: rgba(30, 41, 59, 0.5) !important;
            border-color: var(--border-color) !important;
            color: #475569 !important;
        }
    </style>
    @yield('styles')
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <i class="bi bi-laptop"></i>
            <h4>BestKom</h4>
        </div>

        <div class="nav-menu">
            @if(Auth::user()->role === 'admin')
                <!-- Menu Admin -->
                <a href="{{ route('admin.dashboard') }}" class="nav-item-link {{ Request::routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a href="{{ route('admin.produk.index') }}" class="nav-item-link {{ Request::routeIs('admin.produk.*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam"></i> Produk
                </a>
                <a href="{{ route('admin.transaksi.index') }}" class="nav-item-link {{ Request::routeIs('admin.transaksi.*') ? 'active' : '' }}">
                    <i class="bi bi-receipt"></i> Transaksi
                </a>
                <a href="{{ route('admin.laporan.index') }}" class="nav-item-link {{ Request::routeIs('admin.laporan.*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-bar-graph"></i> Laporan
                </a>
            @else
                <!-- Menu User/Pelanggan -->
                <a href="{{ route('user.dashboard') }}" class="nav-item-link {{ Request::routeIs('user.dashboard') && request('tab') !== 'history' ? 'active' : '' }}">
                    <i class="bi bi-shop"></i> Belanja Produk
                </a>
                <a href="{{ route('user.cart.index') }}" class="nav-item-link {{ Request::routeIs('user.cart.*') ? 'active' : '' }}">
                    <i class="bi bi-cart3"></i> Keranjang
                    @if(isset($cartCount) && $cartCount > 0)
                        <span class="badge bg-danger ms-auto rounded-pill">{{ $cartCount }}</span>
                    @endif
                </a>
                <a href="{{ route('user.dashboard') }}?tab=history" class="nav-item-link {{ Request::routeIs('user.dashboard') && request('tab') === 'history' ? 'active' : '' }}">
                    <i class="bi bi-clock-history"></i> Riwayat Belanja
                </a>
            @endif
        </div>

        <!-- Logout Bottom Sidebar -->
        <div class="mt-auto border-top pt-3 border-secondary">
            <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="nav-item-link text-danger">
                <i class="bi bi-box-arrow-left text-danger"></i> Keluar
            </a>
        </div>
    </div>

    <!-- Hidden Logout Form -->
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <!-- Top Navbar -->
    <div class="top-navbar">
        <div class="d-flex align-items-center gap-3">
            <button class="menu-toggle" id="menu-toggle">
                <i class="bi bi-list"></i>
            </button>
            <h5 class="m-0 fw-semibold d-none d-sm-block">
                @if(Auth::user()->role === 'admin')
                    Portal Administrator
                @else
                    Selamat Datang di BestKom
                @endif
            </h5>
        </div>

        <div class="d-flex align-items-center gap-3">
            <div class="text-end d-none d-md-block">
                <div class="fw-semibold">{{ Auth::user()->nama }}</div>
                <small class="text-muted text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                    Role: <span class="badge bg-{{ Auth::user()->role === 'admin' ? 'indigo' : 'success' }}">{{ Auth::user()->role }}</span>
                </small>
            </div>
            <!-- Profile Avatar Placeholder -->
            <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center border" style="width: 40px; height: 40px; border-color: var(--border-color)!important;">
                <i class="bi bi-person-fill text-white-50"></i>
            </div>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="main-content">
        @yield('content')
    </div>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- UI Scripts -->
    <script>
        // Sidebar Mobile Toggle
        const menuToggle = document.getElementById('menu-toggle');
        const sidebar = document.getElementById('sidebar');

        if(menuToggle && sidebar) {
            menuToggle.addEventListener('click', function(e) {
                sidebar.classList.toggle('active');
                e.stopPropagation();
            });

            // Close sidebar if clicking outside on mobile
            document.addEventListener('click', function(e) {
                if (window.innerWidth < 992) {
                    if (!sidebar.contains(e.target) && e.target !== menuToggle) {
                        sidebar.classList.remove('active');
                    }
                }
            });
        }

        // SweetAlert Flash Notifications
        document.addEventListener('DOMContentLoaded', function() {
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: "{!! addslashes(session('success')) !!}",
                    background: '#1e293b',
                    color: '#ffffff',
                    confirmButtonColor: '#6366f1',
                    timer: 4000
                });
            @endif

            @if(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: "{!! addslashes(session('error')) !!}",
                    background: '#1e293b',
                    color: '#ffffff',
                    confirmButtonColor: '#6366f1',
                    timer: 4000
                });
            @endif
        });
    </script>
    @yield('scripts')
</body>
</html>
