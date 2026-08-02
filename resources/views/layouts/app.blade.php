<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIAKAD - Admin')</title>

    <!-- CSS Libraries -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        /*---------------------------------------------
        VARIABLES & RESET
        ----------------------------------------------*/
        :root {
            --primary:          #1a56db;
            --primary-dark:     #1e40af;
            --primary-light:    #3b82f6;
            --primary-xlight:   #dbeafe;
            --secondary:        #10b981;
            --accent:           #f59e0b;
            --danger:           #ef4444;
            --purple:           #8b5cf6;
            --sidebar-bg:       #0f2b45;
            --sidebar-darker:   #0a1f33;
            --sidebar-active:   #1a56db;
            --sidebar-text:     #e0e7ff;
            --sidebar-text-muted: #94a3b8;
            --bg-light:         #f0f4fa;
            --text-dark:        #1e293b;
            --text-muted:       #64748b;
            --border:           #e2e8f0;
            --white:            #ffffff;
            --sidebar-w:        260px;
            --navbar-h:         56px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            background: var(--bg-light);
            overflow-x: hidden;
            min-height: 100vh;
        }

        /*---------------------------------------------
        TOP NAVBAR
        ----------------------------------------------*/
        .navbar-custom {
            background: var(--sidebar-darker);
            padding: 0 24px;
            height: var(--navbar-h);
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1100;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .navbar-brand-area {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .navbar-logo-box {
            width: 34px;
            height: 34px;
            background: var(--primary);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            color: white;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .navbar-brand-text {
            color: white;
            font-weight: 700;
            font-size: 1rem;
            letter-spacing: 0.5px;
        }

        .navbar-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .mobile-toggle {
            background: rgba(255, 255, 255, 0.1);
            border: none;
            color: white;
            width: 34px;
            height: 34px;
            border-radius: 8px;
            display: none;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        /* User Button */
        .nav-user-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            background: rgba(255, 255, 255, 0.1);
            border: none;
            border-radius: 40px;
            padding: 5px 14px 5px 5px;
            color: white;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .nav-user-btn:hover {
            background: rgba(255, 255, 255, 0.18);
        }

        .nav-avatar {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            object-fit: cover;
            background: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
        }

        /*---------------------------------------------
        LAYOUT WRAPPER
        ----------------------------------------------*/
        .layout-wrapper {
            display: flex;
            min-height: calc(100vh - var(--navbar-h));
        }

        /*---------------------------------------------
        SIDEBAR
        ----------------------------------------------*/
        .sidebar {
            width: var(--sidebar-w);
            background: linear-gradient(180deg, var(--sidebar-bg) 0%, var(--sidebar-darker) 100%);
            flex-shrink: 0;
            position: sticky;
            top: var(--navbar-h);
            height: calc(100vh - var(--navbar-h));
            overflow-y: auto;
            transition: left 0.3s ease;
            z-index: 1000;
        }

        .sidebar::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: transparent;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.15);
            border-radius: 10px;
        }

        .sidebar-menu {
            padding: 20px 12px;
        }

        .sidebar-title {
            padding: 10px 16px 4px;
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--sidebar-text-muted);
        }

        /* Menu Item Biasa */
        .sidebar-item {
            margin: 2px 8px;
            border-radius: 10px;
        }

        .sidebar-item a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            text-decoration: none;
            color: var(--sidebar-text);
            font-size: 0.85rem;
            font-weight: 500;
            transition: all 0.2s;
            border-radius: 10px;
        }

        .sidebar-item a i {
            width: 20px;
            font-size: 1rem;
            text-align: center;
            color: var(--sidebar-text-muted);
        }

        .sidebar-item:hover a {
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }

        .sidebar-item:hover a i {
            color: white;
        }

        .sidebar-item.active a {
            background: var(--sidebar-active);
            color: white;
            font-weight: 600;
            box-shadow: 0 2px 6px rgba(26, 86, 219, 0.3);
        }

        .sidebar-item.active a i {
            color: white;
        }

        /* Dropdown Menu */
        .sidebar-dropdown {
            margin: 2px 8px;
        }

        .sidebar-dropdown-toggle {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            color: var(--sidebar-text);
            font-size: 0.85rem;
            font-weight: 500;
            cursor: pointer;
            border-radius: 10px;
            transition: all 0.2s;
        }

        .sidebar-dropdown-toggle i.icon {
            width: 20px;
            font-size: 1rem;
            color: var(--sidebar-text-muted);
        }

        .sidebar-dropdown-toggle .dropdown-text {
            flex: 1;
        }

        .sidebar-dropdown-toggle .arrow {
            font-size: 0.7rem;
            transition: transform 0.3s;
            color: var(--sidebar-text-muted);
        }

        .sidebar-dropdown-toggle:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }

        .sidebar-dropdown-toggle:hover i.icon,
        .sidebar-dropdown-toggle:hover .arrow {
            color: white;
        }

        .sidebar-dropdown-toggle.open {
            background: rgba(26, 86, 219, 0.2);
            color: white;
        }

        .sidebar-dropdown-toggle.open .arrow {
            transform: rotate(180deg);
        }

        .sidebar-dropdown-menu {
            overflow: hidden;
            max-height: 0;
            transition: max-height 0.35s ease;
            padding-left: 8px;
        }

        .sidebar-dropdown-menu.open {
            max-height: 400px;
        }

        .sidebar-dropdown-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 14px 8px 44px;
            text-decoration: none;
            color: var(--sidebar-text-muted);
            font-size: 0.8rem;
            font-weight: 500;
            transition: all 0.2s;
            border-radius: 8px;
            margin: 2px 4px;
            position: relative;
        }

        .sidebar-dropdown-menu a::before {
            content: '';
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: var(--sidebar-text-muted);
            position: absolute;
            left: 28px;
        }

        .sidebar-dropdown-menu a:hover {
            color: white;
            background: rgba(255, 255, 255, 0.08);
        }

        .sidebar-dropdown-menu a:hover::before {
            background: white;
        }

        .sidebar-dropdown-menu a.active {
            color: white;
            background: rgba(26, 86, 219, 0.4);
        }

        .sidebar-dropdown-menu a.active::before {
            background: var(--sidebar-active);
        }

        .sidebar-divider {
            height: 1px;
            background: rgba(255, 255, 255, 0.08);
            margin: 12px 16px;
        }

        /*---------------------------------------------
        MAIN CONTENT
        ----------------------------------------------*/
        .main-content {
            flex: 1;
            padding: 24px 28px;
            min-width: 0;
            animation: fadeUp 0.4s ease;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(12px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /*---------------------------------------------
        OVERLAY MOBILE
        ----------------------------------------------*/
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
        }

        /*---------------------------------------------
        COMPONENTS
        ----------------------------------------------*/
        .btn {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 600;
            border-radius: 10px;
            padding: 0.45rem 1rem;
            transition: all 0.2s;
        }

        .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            border-color: var(--primary-dark);
            transform: translateY(-1px);
        }

        .card {
            border: 1px solid var(--border);
            border-radius: 16px;
            box-shadow: 0 1px 6px rgba(0, 0, 0, 0.04);
            background: var(--white);
        }

        .card-header {
            background: var(--white);
            border-bottom: 1px solid var(--border);
            padding: 14px 20px;
            border-radius: 16px 16px 0 0;
            font-weight: 700;
        }

        .table thead th {
            background: #f8fafc;
            border-bottom: 2px solid var(--border);
            font-weight: 700;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05rem;
            color: var(--text-muted);
            padding: 12px 16px;
        }

        .table td {
            padding: 12px 16px;
            font-size: 0.85rem;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
        }

        .alert {
            border: none;
            border-radius: 12px;
            padding: 12px 18px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .dropdown-menu {
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
            padding: 8px;
        }

        .dropdown-item {
            border-radius: 8px;
            padding: 8px 14px;
            font-weight: 500;
            font-size: 0.85rem;
        }

        .dropdown-item:hover {
            background: #f0fdf4;
            color: var(--primary);
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: #c7d2e7;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary-light);
        }

        /*---------------------------------------------
        RESPONSIVE
        ----------------------------------------------*/
        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                top: var(--navbar-h);
                left: calc(-1 * var(--sidebar-w));
                height: calc(100vh - var(--navbar-h));
            }

            .sidebar.show {
                left: 0;
            }

            .main-content {
                padding: 16px;
            }

            .mobile-toggle {
                display: flex;
            }

            .navbar-brand-text {
                display: none;
            }

            .sidebar-overlay.show {
                display: block;
            }
        }
    </style>

    @stack('styles')
</head>
<body>

<!-- ============================================ -->
<!-- NAVBAR -->
<!-- ============================================ -->
<nav class="navbar-custom">
    <div class="d-flex align-items-center gap-3">
        <button class="mobile-toggle" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>
        <a class="navbar-brand-area" href="{{ route('admin.dashboard') }}">
            <div class="navbar-logo-box">S</div>
            <span class="navbar-brand-text">SIAKAD</span>
        </a>
    </div>

    <div class="navbar-right">
        <div class="dropdown">
            @php
                $user = auth()->user();
                $fotoUrl = null;
                $namaTampilan = $user->name ?? 'Admin';

                if ($user && $user->foto) {
                    if (file_exists(storage_path('app/public/' . $user->foto))) {
                        $fotoUrl = asset('storage/' . $user->foto);
                    } elseif (file_exists(public_path('uploads/admin/' . $user->foto))) {
                        $fotoUrl = asset('uploads/admin/' . $user->foto);
                    } elseif (file_exists(public_path('uploads/' . $user->foto))) {
                        $fotoUrl = asset('uploads/' . $user->foto);
                    } elseif (filter_var($user->foto, FILTER_VALIDATE_URL)) {
                        $fotoUrl = $user->foto;
                    }
                }
            @endphp

            <button class="nav-user-btn dropdown-toggle" type="button" data-bs-toggle="dropdown">
                @if($fotoUrl)
                    <img src="{{ $fotoUrl }}" class="nav-avatar" alt="Avatar">
                @else
                    <div class="nav-avatar d-flex align-items-center justify-content-center" style="background: var(--primary); color: white;">
                        <i class="fas fa-user"></i>
                    </div>
                @endif
                <span>{{ $namaTampilan }}</span>
            </button>

            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <a class="dropdown-item" href="{{ route('admin.profile.index') }}">
                        <i class="fas fa-user me-2 text-primary"></i> Profil Saya
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="{{ route('admin.profile.edit') }}">
                        <i class="fas fa-edit me-2 text-primary"></i> Edit Profil
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item text-danger" href="#" data-bs-toggle="modal" data-bs-target="#logoutModal">
                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- ============================================ -->
<!-- MAIN LAYOUT -->
<!-- ============================================ -->
<div class="layout-wrapper">
    <!-- Overlay Mobile -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-menu">
            <!-- Dashboard -->
            <div class="sidebar-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <a href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </div>

            <div class="sidebar-divider"></div>
            <div class="sidebar-title">DATA MASTER</div>

            <!-- Data Master Dropdown -->
            @php
                $isMasterOpen = request()->routeIs('admin.siswa.*', 'admin.guru.*', 'admin.kelas.*', 'admin.mapel.*');
            @endphp
            <div class="sidebar-dropdown">
                <div class="sidebar-dropdown-toggle {{ $isMasterOpen ? 'open' : '' }}" onclick="toggleDropdown(this)">
                    <i class="fas fa-database icon"></i>
                    <span class="dropdown-text">Data Master</span>
                    <i class="fas fa-chevron-down arrow"></i>
                </div>
                <div class="sidebar-dropdown-menu {{ $isMasterOpen ? 'open' : '' }}">
                    <a href="{{ route('admin.siswa.index') }}" class="{{ request()->routeIs('admin.siswa.*') ? 'active' : '' }}">Data Siswa</a>
                    <a href="{{ route('admin.guru.index') }}" class="{{ request()->routeIs('admin.guru.*') ? 'active' : '' }}">Data Guru</a>
                    <a href="{{ route('admin.kelas.index') }}" class="{{ request()->routeIs('admin.kelas.*') ? 'active' : '' }}">Data Kelas</a>
                    <a href="{{ route('admin.mapel.index') }}" class="{{ request()->routeIs('admin.mapel.*') ? 'active' : '' }}">Mata Pelajaran</a>
                </div>
            </div>

            <div class="sidebar-divider"></div>
            <div class="sidebar-title">AKADEMIK</div>

            <!-- Akademik Dropdown -->
            @php
                $isAkademikOpen = request()->routeIs('admin.jadwal.*', 'admin.nilai.*');
            @endphp
            <div class="sidebar-dropdown">
                <div class="sidebar-dropdown-toggle {{ $isAkademikOpen ? 'open' : '' }}" onclick="toggleDropdown(this)">
                    <i class="fas fa-book-open icon"></i>
                    <span class="dropdown-text">Akademik</span>
                    <i class="fas fa-chevron-down arrow"></i>
                </div>
                <div class="sidebar-dropdown-menu {{ $isAkademikOpen ? 'open' : '' }}">
                    <a href="{{ route('admin.jadwal.index') }}" class="{{ request()->routeIs('admin.jadwal.*') ? 'active' : '' }}">Jadwal Pelajaran</a>
                    <a href="{{ route('admin.nilai.index') }}" class="{{ request()->routeIs('admin.nilai.*') ? 'active' : '' }}">Nilai Siswa</a>
                </div>
            </div>

            <div class="sidebar-divider"></div>
            <div class="sidebar-title">LAPORAN</div>

            <!-- Laporan Dropdown -->
            @php
                $isLaporanOpen = request()->routeIs('admin.laporan.*');
            @endphp
            <div class="sidebar-dropdown">
                <div class="sidebar-dropdown-toggle {{ $isLaporanOpen ? 'open' : '' }}" onclick="toggleDropdown(this)">
                    <i class="fas fa-chart-bar icon"></i>
                    <span class="dropdown-text">Laporan</span>
                    <i class="fas fa-chevron-down arrow"></i>
                </div>
                <div class="sidebar-dropdown-menu {{ $isLaporanOpen ? 'open' : '' }}">
                    <a href="{{ route('admin.laporan.nilai') }}" class="{{ request()->routeIs('admin.laporan.nilai') ? 'active' : '' }}">Laporan Nilai</a>
                    <a href="{{ route('admin.laporan.jadwal') }}" class="{{ request()->routeIs('admin.laporan.jadwal') ? 'active' : '' }}">Laporan Jadwal</a>
                    <a href="{{ route('admin.laporan.guru') }}" class="{{ request()->routeIs('admin.laporan.guru') ? 'active' : '' }}">Laporan Guru</a>
                    <a href="{{ route('admin.laporan.siswa') }}" class="{{ request()->routeIs('admin.laporan.siswa') ? 'active' : '' }}">Laporan Siswa</a>
                </div>
            </div>

            <div class="sidebar-divider"></div>
            <div class="sidebar-title">PENGATURAN</div>

            <!-- Profile -->
            <div class="sidebar-item {{ request()->routeIs('admin.profile.*') && !request()->routeIs('admin.profile.edit') ? 'active' : '' }}">
                <a href="{{ route('admin.profile.index') }}">
                    <i class="fas fa-user-circle"></i>
                    <span>Profil Saya</span>
                </a>
            </div>

            <div class="sidebar-divider"></div>
            <div class="sidebar-title">LAINNYA</div>

            <!-- Logout -->
            <div class="sidebar-item">
                <a href="#" data-bs-toggle="modal" data-bs-target="#logoutModal">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Alert Success -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Alert Error -->
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Alert Warning -->
        @if(session('warning'))
            <div class="alert alert-warning alert-dismissible fade show mb-4" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i> {{ session('warning') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Alert Info -->
        @if(session('info'))
            <div class="alert alert-info alert-dismissible fade show mb-4" role="alert">
                <i class="fas fa-info-circle me-2"></i> {{ session('info') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>
</div>

<!-- ============================================ -->
<!-- LOGOUT MODAL -->
<!-- ============================================ -->
<div class="modal fade" id="logoutModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-sign-out-alt text-danger me-2"></i> Konfirmasi Logout
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="mb-1">Apakah Anda yakin ingin keluar dari sistem?</p>
                <small class="text-muted">Anda perlu login kembali untuk mengakses sistem.</small>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Batal
                </button>
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-sign-out-alt me-1"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- ============================================ -->
<!-- SCRIPTS -->
<!-- ============================================ -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Dropdown Toggle Function
    function toggleDropdown(element) {
        const parent = element.parentElement;
        const menu = parent.querySelector('.sidebar-dropdown-menu');
        const isOpen = menu.classList.contains('open');

        // Close all other dropdowns
        document.querySelectorAll('.sidebar-dropdown-menu').forEach(item => {
            if (item !== menu) {
                item.classList.remove('open');
                const toggle = item.parentElement.querySelector('.sidebar-dropdown-toggle');
                if (toggle) toggle.classList.remove('open');
            }
        });

        // Toggle current dropdown
        if (!isOpen) {
            menu.classList.add('open');
            element.classList.add('open');
        } else {
            menu.classList.remove('open');
            element.classList.remove('open');
        }
    }

    // Mobile Sidebar Toggle
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');

    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('show');
            overlay.classList.toggle('show');
        });
    }

    if (overlay) {
        overlay.addEventListener('click', () => {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
        });
    }

    // Auto close sidebar on resize
    window.addEventListener('resize', () => {
        if (window.innerWidth >= 768) {
            sidebar.classList.remove('show');
            if (overlay) overlay.classList.remove('show');
        }
    });

    // Auto dismiss alerts after 5 seconds
    $(document).ready(function() {
        setTimeout(() => {
            $('.alert').fadeOut('slow');
        }, 5000);
    });

    // Prevent double submit on forms
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function() {
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn && !submitBtn.disabled) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Memproses...';
            }
        });
    });
</script>

@stack('scripts')
</body>
</html>