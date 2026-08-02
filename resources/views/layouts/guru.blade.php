<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIAKAD - Guru')</title>

    <!-- CSS Libraries -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        /*---------------------------------------------
        VARIABLES & RESET
        ----------------------------------------------*/
        :root {
            --green-dark:    #1a5c38;
            --green-mid:     #1e7a4a;
            --green-base:    #22914f;
            --green-light:   #28a45a;
            --green-pale:    #d1fae5;
            --sidebar-w:     260px;
            --navbar-h:      60px;
            --bg:            #f8fafc;
            --white:         #ffffff;
            --border:        #e2e8f0;
            --text-dark:     #0f172a;
            --text-mid:      #334155;
            --text-muted:    #64748b;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            color: var(--text-dark);
            overflow-x: hidden;
        }

        /*---------------------------------------------
        NAVBAR
        ----------------------------------------------*/
        .navbar-top {
            background: linear-gradient(135deg, var(--green-dark), var(--green-mid));
            height: var(--navbar-h);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1100;
            display: flex;
            align-items: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .navbar-brand-area {
            width: var(--sidebar-w);
            height: 100%;
            background: rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 20px;
            flex-shrink: 0;
        }

        .brand-icon {
            width: 34px;
            height: 34px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
        }

        .brand-text {
            color: white;
            text-decoration: none;
            font-weight: 800;
            font-size: 1.1rem;
            letter-spacing: 0.5px;
        }

        .navbar-right-area {
            flex: 1;
            display: flex;
            justify-content: flex-end;
            padding: 0 24px;
        }

        .mobile-toggle {
            display: none;
            background: rgba(255, 255, 255, 0.15);
            border: none;
            color: white;
            width: 36px;
            height: 36px;
            border-radius: 8px;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            margin-right: 12px;
        }

        /* User Button */
        .user-btn {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 40px;
            padding: 6px 16px 6px 10px;
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            transition: all 0.2s;
            color: white;
            font-weight: 500;
        }

        .user-btn:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .user-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /*---------------------------------------------
        SIDEBAR
        ----------------------------------------------*/
        .sidebar {
            position: fixed;
            top: var(--navbar-h);
            left: 0;
            bottom: 0;
            width: var(--sidebar-w);
            background: var(--green-dark);
            z-index: 1000;
            transition: left 0.3s ease;
            overflow-y: auto;
        }

        .sidebar::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.3);
            border-radius: 10px;
        }

        .sidebar-menu {
            padding: 20px 12px;
        }

        .s-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 16px;
            margin-bottom: 4px;
            border-radius: 12px;
            color: rgba(255, 255, 255, 0.75);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s;
        }

        .s-item i {
            width: 20px;
            font-size: 1rem;
        }

        .s-item:hover {
            background: rgba(255, 255, 255, 0.12);
            color: white;
        }

        .s-item.active {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            font-weight: 600;
        }

        .s-divider {
            height: 1px;
            background: rgba(255, 255, 255, 0.15);
            margin: 12px 16px;
        }

        /*---------------------------------------------
        MAIN CONTENT
        ----------------------------------------------*/
        .main-wrapper {
            margin-left: var(--sidebar-w);
            margin-top: var(--navbar-h);
            min-height: calc(100vh - var(--navbar-h));
            padding: 24px 28px;
            transition: margin-left 0.3s ease;
        }

        /*---------------------------------------------
        MOBILE RESPONSIVE
        ----------------------------------------------*/
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
        }

        @media (max-width: 768px) {
            .sidebar {
                left: calc(-1 * var(--sidebar-w));
            }
            .sidebar.show {
                left: 0;
            }
            .main-wrapper {
                margin-left: 0;
                padding: 16px;
            }
            .mobile-toggle {
                display: flex;
            }
            .navbar-brand-area {
                width: auto;
            }
            .sidebar-overlay.show {
                display: block;
            }
        }

        /*---------------------------------------------
        UTILITIES & COMPONENTS
        ----------------------------------------------*/
        .alert {
            border: none;
            border-radius: 14px;
            padding: 12px 20px;
            font-weight: 500;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .dropdown-menu {
            border: none;
            border-radius: 14px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
            padding: 8px;
        }

        .dropdown-item {
            border-radius: 10px;
            padding: 8px 14px;
            font-weight: 500;
            transition: all 0.2s;
        }

        .dropdown-item:hover {
            background: #f0fdf4;
            color: var(--green-base);
        }

        /* Scrollbar Global */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #e2e8f0;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb {
            background: #86efac;
            border-radius: 10px;
        }
    </style>

    @stack('styles')
</head>
<body>

<!-- ============================================ -->
<!-- NAVBAR -->
<!-- ============================================ -->
<nav class="navbar-top">
    <div class="navbar-brand-area">
        <button class="mobile-toggle" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>
        <a href="{{ route('guru.dashboard') }}" class="brand-text">
            <div class="brand-icon">
                <i class="fas fa-chalkboard-user"></i>
            </div>
            SIAKAD
        </a>
    </div>

    <div class="navbar-right-area">
        <div class="dropdown">
            @php
                $user = auth()->user();
                $guru = $user->guru ?? null;
                $fotoUrl = null;
                $namaTampilan = $guru->nama ?? $user->name ?? 'Guru';

                // Cek foto dari guru atau user
                $fotoPath = $guru->foto ?? $user->foto ?? null;
                if ($fotoPath) {
                    if (file_exists(public_path('uploads/guru/' . $fotoPath)))
                        $fotoUrl = asset('uploads/guru/' . $fotoPath);
                    elseif (file_exists(storage_path('app/public/' . $fotoPath)))
                        $fotoUrl = asset('storage/' . $fotoPath);
                    elseif (file_exists(public_path('uploads/' . $fotoPath)))
                        $fotoUrl = asset('uploads/' . $fotoPath);
                    elseif (filter_var($fotoPath, FILTER_VALIDATE_URL))
                        $fotoUrl = $fotoPath;
                }
            @endphp

            <div class="user-btn" data-bs-toggle="dropdown">
                <div class="user-avatar">
                    @if($fotoUrl)
                        <img src="{{ $fotoUrl }}" alt="Avatar">
                    @else
                        <i class="fas fa-chalkboard-user"></i>
                    @endif
                </div>
                <span>{{ $namaTampilan }}</span>
                <i class="fas fa-chevron-down" style="font-size: 0.7rem;"></i>
            </div>

            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <a class="dropdown-item" href="{{ route('guru.profile.index') }}">
                        <i class="fas fa-user me-2 text-success"></i> Profil Saya
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="{{ route('guru.profile.edit') }}">
                        <i class="fas fa-edit me-2 text-success"></i> Edit Profil
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="{{ route('guru.profile.ubah-password') }}">
                        <i class="fas fa-key me-2 text-success"></i> Ubah Password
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
<!-- SIDEBAR -->
<!-- ============================================ -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-menu">
        <a href="{{ route('guru.dashboard') }}" 
           class="s-item {{ request()->routeIs('guru.dashboard') ? 'active' : '' }}">
            <i class="fas fa-th-large"></i> Dashboard
        </a>

        <div class="s-divider"></div>

        <a href="{{ route('guru.nilai.index') }}" 
           class="s-item {{ request()->routeIs('guru.nilai*') && !request()->routeIs('guru.nilai.rekap') ? 'active' : '' }}">
            <i class="fas fa-chart-line"></i> Input Nilai
        </a>

        <a href="{{ route('guru.nilai.rekap') }}" 
           class="s-item {{ request()->routeIs('guru.nilai.rekap') ? 'active' : '' }}">
            <i class="fas fa-file-alt"></i> Rekap Nilai
        </a>

        <div class="s-divider"></div>

        <a href="{{ route('guru.jadwal') }}" 
           class="s-item {{ request()->routeIs('guru.jadwal*') ? 'active' : '' }}">
            <i class="fas fa-calendar-alt"></i> Jadwal Mengajar
        </a>

        <a href="{{ route('guru.siswa.index') }}" 
           class="s-item {{ request()->routeIs('guru.siswa*') ? 'active' : '' }}">
            <i class="fas fa-users"></i> Data Siswa
        </a>

        <a href="{{ route('guru.absensi.index') }}" 
           class="s-item {{ request()->routeIs('guru.absensi*') ? 'active' : '' }}">
            <i class="fas fa-fingerprint"></i> Absensi Siswa
        </a>

        <div class="s-divider"></div>

        <a href="{{ route('guru.profile.index') }}" 
           class="s-item {{ request()->routeIs('guru.profile*') ? 'active' : '' }}">
            <i class="fas fa-user-circle"></i> Profil Saya
        </a>

        <div class="s-divider"></div>

        <a href="#" class="s-item" data-bs-toggle="modal" data-bs-target="#logoutModal">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>
</aside>

<!-- Overlay untuk mobile -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- ============================================ -->
<!-- MAIN CONTENT -->
<!-- ============================================ -->
<main class="main-wrapper">
    <!-- Alert Session -->
    @foreach(['success' => 'success', 'error' => 'danger', 'warning' => 'warning', 'info' => 'info'] as $type => $class)
        @if(session($type))
            <div class="alert alert-{{ $class }} alert-dismissible fade show" role="alert">
                <i class="fas fa-{{ $type === 'success' ? 'check-circle' : ($type === 'error' ? 'exclamation-circle' : ($type === 'warning' ? 'exclamation-triangle' : 'info-circle')) }} me-2"></i>
                {{ session($type) }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    @endforeach

    @yield('content')
</main>

<!-- ============================================ -->
<!-- MODAL LOGOUT -->
<!-- ============================================ -->
<div class="modal fade" id="logoutModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0">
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

<script>
    (function() {
        // Sidebar Toggle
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

        // Auto close sidebar on resize > 768px
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 769) {
                sidebar.classList.remove('show');
                overlay.classList.remove('show');
            }
        });

        // Auto hide alert after 5 seconds
        setTimeout(() => {
            document.querySelectorAll('.alert').forEach(alert => {
                const bsAlert = new bootstrap.Alert(alert);
                setTimeout(() => bsAlert.close(), 5000);
            });
        }, 100);

        // Prevent double submit on forms
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function(e) {
                const submitBtn = this.querySelector('button[type="submit"]');
                if (submitBtn && !submitBtn.disabled) {
                    submitBtn.disabled = true;
                    const originalHtml = submitBtn.innerHTML;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Memproses...';
                    
                    // Re-enable after timeout (in case of validation error)
                    setTimeout(() => {
                        if (submitBtn.disabled) {
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = originalHtml;
                        }
                    }, 3000);
                }
            });
        });
    })();
</script>

@stack('scripts')
</body>
</html>