{{-- resources/views/layouts/frontend.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIAKAD SMP NEGERI 66') | Sistem Informasi Akademik</title>
    
    {{-- Tailwind CSS --}}
    <script src="https://cdn.tailwindcss.com"></script>
    
    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    {{-- Font Awesome 6 --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    {{-- Lightbox CSS untuk galeri --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css">
    
    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
    
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        body {
            background: #f8fafc;
        }
        .hero-gradient {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 50%, #06b6d4 100%);
        }
        .nav-link {
            position: relative;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: #fbbf24;
            transition: width 0.3s ease;
        }
        .nav-link:hover::after,
        .nav-link.active::after {
            width: 100%;
        }
        .btn-login {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(245, 158, 11, 0.4);
        }
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 25px -12px rgba(0, 0, 0, 0.15);
        }
        .stat-card {
            transition: all 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .gallery-img {
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .gallery-img:hover {
            transform: scale(1.03);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.2);
        }
        /* Dropdown menu styles */
        .dropdown-menu-custom {
            position: absolute;
            right: 0;
            top: 100%;
            margin-top: 0.5rem;
            width: 12rem;
            background-color: white;
            border-radius: 0.5rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.2s ease;
            z-index: 50;
        }
        .dropdown-menu-custom.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        .dropdown-item-custom {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            color: #374151;
            transition: background-color 0.2s ease;
        }
        .dropdown-item-custom:hover {
            background-color: #f3f4f6;
        }
        .dropdown-item-custom:first-child {
            border-radius: 0.5rem 0.5rem 0 0;
        }
        .dropdown-item-custom:last-child {
            border-radius: 0 0 0.5rem 0.5rem;
        }
        .dropdown-divider-custom {
            border-top: 1px solid #e5e7eb;
            margin: 0.25rem 0;
        }
    </style>
</head>
<body>

    {{-- HEADER GRADIENT --}}
    <header class="hero-gradient shadow-lg sticky top-0 z-50">
        <div class="container mx-auto px-6 py-4 max-w-7xl">
            <div class="flex flex-col lg:flex-row justify-between items-center gap-4">
                {{-- Logo dan Nama Sekolah --}}
                <a href="{{ route('home') }}" class="flex items-center gap-4">
                    <img src="{{ asset('images/Logo_of_Ministry_of_Education_and_Culture_of_Republic_of_Indonesia.svg.png') }}" 
                         alt="Logo Kemdikbud" 
                         class="h-14 w-auto object-contain bg-white rounded-lg p-1"
                         onerror="this.src='https://placehold.co/60x60/2563eb/white?text=Logo'">
                    <div class="text-white">
                        <h1 class="text-xl font-bold tracking-tight">SMP NEGERI 66</h1>
                        <p class="text-xs text-blue-100">MALUKU TENGAH</p>
                    </div>
                </a>

                {{-- Menu Navigasi --}}
                <nav class="flex flex-wrap justify-center gap-6 lg:gap-8">
                    <a href="{{ route('home') }}" class="nav-link text-white font-medium hover:text-yellow-300 transition {{ request()->routeIs('home') ? 'active' : '' }}">
                        <i class="fas fa-home mr-2"></i>Beranda
                    </a>
                    <a href="{{ route('profil.sekolah') }}" class="nav-link text-white font-medium hover:text-yellow-300 transition {{ request()->routeIs('profil.sekolah') ? 'active' : '' }}">
                        <i class="fas fa-school mr-2"></i>Profil Sekolah
                    </a>
                    <a href="{{ route('galeri') }}" class="nav-link text-white font-medium hover:text-yellow-300 transition {{ request()->routeIs('galeri') ? 'active' : '' }}">
                        <i class="fas fa-images mr-2"></i>Galeri
                    </a>
                    <a href="{{ route('informasi.kontak') }}" class="nav-link text-white font-medium hover:text-yellow-300 transition {{ request()->routeIs('informasi.kontak') ? 'active' : '' }}">
                        <i class="fas fa-info-circle mr-2"></i>Informasi Kontak
                    </a>
                </nav>

                {{-- Tombol Login / User Menu --}}
                @auth
                    {{-- Jika sudah login --}}
                    <div class="relative" id="user-dropdown">
                        <button onclick="toggleDropdown()" class="user-avatar flex items-center gap-3 bg-white/10 backdrop-blur-sm hover:bg-white/20 rounded-full pl-2 pr-4 py-1.5 transition-all duration-300 border border-white/30">
                            <div class="w-9 h-9 rounded-full bg-gradient-to-br from-yellow-400 to-orange-500 flex items-center justify-center text-white shadow-md">
                                <i class="fas fa-user text-sm"></i>
                            </div>
                            <span class="text-white font-medium text-sm hidden md:inline-block">
                                {{ Auth::user()->name ?? 'User' }}
                            </span>
                            <i class="fas fa-chevron-down text-white text-xs"></i>
                        </button>
                        
                        {{-- Dropdown Menu --}}
                        <div class="dropdown-menu-custom" id="dropdownMenu">
                            <a href="{{ route('dashboard') }}" class="dropdown-item-custom">
                                <i class="fas fa-tachometer-alt w-5 text-gray-500"></i>
                                <span>Dashboard</span>
                            </a>
                            
                            {{-- ============================================= --}}
                            {{-- PERBAIKAN: Link Profile berdasarkan role user --}}
                            {{-- ============================================= --}}
                            @php
                                $profileRoute = '#';
                                $user = Auth::user();
                                if ($user) {
                                    if ($user->role === 'admin') {
                                        $profileRoute = route('admin.profile.index');
                                    } elseif ($user->role === 'guru') {
                                        $profileRoute = route('guru.profile.index');
                                    } elseif ($user->role === 'siswa') {
                                        $profileRoute = route('siswa.profile.index');
                                    }
                                }
                            @endphp
                            
                            <a href="{{ $profileRoute }}" class="dropdown-item-custom">
                                <i class="fas fa-user-circle w-5 text-gray-500"></i>
                                <span>Profil Saya</span>
                            </a>
                            
                            <div class="dropdown-divider-custom"></div>
                            <form method="POST" action="{{ route('logout') }}" id="logout-form">
                                @csrf
                                <button type="submit" class="dropdown-item-custom w-full text-left">
                                    <i class="fas fa-sign-out-alt w-5 text-red-500"></i>
                                    <span class="text-red-600">Logout</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    {{-- Jika belum login --}}
                    <a href="{{ route('login') }}" class="btn-login text-white px-6 py-2 rounded-full font-semibold transition-all duration-300 flex items-center gap-2">
                        <i class="fas fa-sign-in-alt"></i>
                        <span>Login</span>
                    </a>
                @endauth
            </div>
        </div>
    </header>

    {{-- MAIN CONTENT --}}
    <main>
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="bg-gray-900 text-white py-10">
        <div class="container mx-auto px-6 max-w-7xl">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center md:text-left">
                <div>
                    <h3 class="text-xl font-bold mb-3">SMP NEGERI 66</h3>
                    <p class="text-gray-400 text-sm">Maluku Tengah</p>
                    <p class="text-gray-400 text-sm mt-2">Sistem Informasi Akademik Terintegrasi</p>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-3">Kontak</h3>
                    <p class="text-gray-400 text-sm"><i class="fas fa-map-marker-alt mr-2"></i> Rohomoni, Pulau Haruku, Maluku Tengah</p>
                    <p class="text-gray-400 text-sm"><i class="fas fa-envelope mr-2"></i> info@smpn66malukutengah.sch.id</p>
                    <p class="text-gray-400 text-sm"><i class="fas fa-phone mr-2"></i> (0911) 123456</p>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-3">Ikuti Kami</h3>
                    <div class="flex justify-center md:justify-start gap-4">
                        <a href="#" class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center hover:bg-blue-700 transition"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="w-10 h-10 bg-sky-500 rounded-full flex items-center justify-center hover:bg-sky-600 transition"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="w-10 h-10 bg-pink-600 rounded-full flex items-center justify-center hover:bg-pink-700 transition"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="w-10 h-10 bg-green-600 rounded-full flex items-center justify-center hover:bg-green-700 transition"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-6 text-center text-gray-500 text-sm">
                <p>&copy; {{ date('Y') }} SIAKAD SMP NEGERI 66 Maluku Tengah. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    {{-- Lightbox JS --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js"></script>
    
    <script>
        // Inisialisasi Lightbox
        lightbox.option({
            'resizeDuration': 200,
            'wrapAround': true,
            'albumLabel': 'Foto %1 dari %2'
        });

        // Toggle dropdown function
        function toggleDropdown() {
            const menu = document.getElementById('dropdownMenu');
            if (menu) {
                menu.classList.toggle('show');
            }
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('user-dropdown');
            const menu = document.getElementById('dropdownMenu');
            
            if (dropdown && !dropdown.contains(event.target)) {
                if (menu) {
                    menu.classList.remove('show');
                }
            }
        });

        // Prevent dropdown from closing when clicking inside
        const dropdownMenuElement = document.getElementById('dropdownMenu');
        if (dropdownMenuElement) {
            dropdownMenuElement.addEventListener('click', function(event) {
                event.stopPropagation();
            });
        }
    </script>
</body>
</html>