{{-- resources/views/home.blade.php --}}
@extends('layouts.frontend')

@section('title', 'Beranda - SIAKAD SMP NEGERI 66')

@section('content')
{{-- HERO SECTION --}}
<section class="relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-r from-blue-900 to-blue-600 opacity-90"></div>
    <div class="relative container mx-auto px-6 py-16 max-w-7xl">
        <div class="flex flex-col lg:flex-row items-center gap-12">
            {{-- Kiri: Teks --}}
            <div class="lg:w-1/2 text-white">
                <div class="inline-block bg-yellow-400 text-blue-900 px-4 py-1 rounded-full text-sm font-semibold mb-4">
                    <i class="fas fa-graduation-cap mr-1"></i> SIAKAD TERINTEGRASI
                </div>
                <h1 class="text-4xl lg:text-5xl font-extrabold mb-4 leading-tight">
                    Selamat Datang di
                    <span class="text-yellow-300">Sistem Informasi Akademik</span>
                </h1>
                <p class="text-blue-100 text-lg mb-8 leading-relaxed">
                    SIAKAD adalah sistem informasi akademik terintegrasi yang memudahkan pengelolaan data sekolah, nilai, absensi, jadwal dan informasi akademik lainnya secara digital dan real-time.
                </p>
                
                {{-- Portal Buttons --}}
                <div class="flex flex-wrap gap-4">
                    <a href="#" class="bg-green-500 hover:bg-green-600 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl flex items-center gap-2">
                        <i class="fas fa-user-graduate"></i> Portal Siswa / Wali
                    </a>
                    <a href="#" class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl flex items-center gap-2">
                        <i class="fas fa-chalkboard-user"></i> Portal Guru
                    </a>
                    <a href="#" class="bg-red-500 hover:bg-red-600 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl flex items-center gap-2">
                        <i class="fas fa-user-shield"></i> Portal Admin
                    </a>
                </div>
            </div>

            {{-- Kanan: Foto Sekolah --}}
            <div class="lg:w-1/2">
                <div class="relative">
                    <div class="absolute -inset-4 bg-gradient-to-r from-yellow-400 to-orange-500 rounded-2xl blur-xl opacity-30"></div>
                    <img src="{{ asset('images/SMP 66 MALUKU TENGAH.png') }}" 
                         alt="SMP Negeri 66 Maluku Tengah"
                         class="relative rounded-2xl shadow-2xl w-full h-auto object-cover border-4 border-white"
                         onerror="this.src='https://placehold.co/600x400/3b82f6/white?text=SMP+NEGERI+66'">
                </div>
            </div>
        </div>
    </div>
    
    {{-- Wave Decoration --}}
    <div class="absolute bottom-0 left-0 w-full overflow-hidden">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none" class="relative block w-full h-12">
            <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" fill="#f8fafc"></path>
        </svg>
    </div>
</section>

{{-- STATISTIK CARDS --}}
<section class="container mx-auto px-6 py-16 max-w-7xl">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="stat-card bg-white rounded-2xl shadow-lg p-6 text-center border-b-4 border-blue-500 cursor-pointer">
            <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-users text-2xl text-blue-600"></i>
            </div>
            <p class="text-4xl font-black text-blue-600">185</p>
            <p class="font-semibold text-gray-700 mt-1">Total Siswa</p>
            <p class="text-xs text-gray-400">Siswa Aktif</p>
        </div>
        <div class="stat-card bg-white rounded-2xl shadow-lg p-6 text-center border-b-4 border-green-500 cursor-pointer">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-chalkboard text-2xl text-green-600"></i>
            </div>
            <p class="text-4xl font-black text-green-600">24</p>
            <p class="font-semibold text-gray-700 mt-1">Total Guru</p>
            <p class="text-xs text-gray-400">Guru Aktif</p>
        </div>
        <div class="stat-card bg-white rounded-2xl shadow-lg p-6 text-center border-b-4 border-yellow-500 cursor-pointer">
            <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-door-open text-2xl text-yellow-600"></i>
            </div>
            <p class="text-4xl font-black text-yellow-600">6</p>
            <p class="font-semibold text-gray-700 mt-1">Total Kelas</p>
            <p class="text-xs text-gray-400">Kelas</p>
        </div>
        <div class="stat-card bg-white rounded-2xl shadow-lg p-6 text-center border-b-4 border-purple-500 cursor-pointer">
            <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-book text-2xl text-purple-600"></i>
            </div>
            <p class="text-4xl font-black text-purple-600">12</p>
            <p class="font-semibold text-gray-700 mt-1">Total Mata Pelajaran</p>
            <p class="text-xs text-gray-400">Mata Pelajaran</p>
        </div>
    </div>
</section>

{{-- FITUR SISTEM --}}
<section class="bg-white py-16">
    <div class="container mx-auto px-6 max-w-7xl">
        <div class="text-center mb-12">
            <h2 class="text-3xl lg:text-4xl font-bold text-gray-800 mb-3">
                <i class="fas fa-star text-yellow-500 mr-2"></i>
                Fitur Unggulan Sistem
            </h2>
            <p class="text-gray-500 max-w-2xl mx-auto">Kemudahan akses akademik dalam satu platform terintegrasi</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="card-hover bg-gradient-to-br from-blue-50 to-white rounded-2xl p-6 shadow-md">
                <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-database text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Manajemen Data</h3>
                <p class="text-gray-600">Kelola data siswa, guru, kelas, mata pelajaran dan data akademik lainnya dengan mudah.</p>
            </div>
            
            <div class="card-hover bg-gradient-to-br from-green-50 to-white rounded-2xl p-6 shadow-md">
                <div class="w-14 h-14 bg-gradient-to-br from-green-500 to-emerald-500 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-calendar-alt text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Jadwal Pelajaran</h3>
                <p class="text-gray-600">Informasi jadwal pelajaran yang terstruktur dan mudah diakses kapan saja.</p>
            </div>
            
            <div class="card-hover bg-gradient-to-br from-yellow-50 to-white rounded-2xl p-6 shadow-md">
                <div class="w-14 h-14 bg-gradient-to-br from-yellow-500 to-orange-500 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-fingerprint text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Absensi Siswa</h3>
                <p class="text-gray-600">Pencatatan kehadiran siswa secara digital dan real-time dengan teknologi modern.</p>
            </div>
            
            <div class="card-hover bg-gradient-to-br from-red-50 to-white rounded-2xl p-6 shadow-md">
                <div class="w-14 h-14 bg-gradient-to-br from-red-500 to-pink-500 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-chart-line text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Pengolahan Nilai</h3>
                <p class="text-gray-600">Input, perhitungan dan rekap nilai siswa secara otomatis dan akurat.</p>
            </div>
            
            <div class="card-hover bg-gradient-to-br from-purple-50 to-white rounded-2xl p-6 shadow-md">
                <div class="w-14 h-14 bg-gradient-to-br from-purple-500 to-indigo-500 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-file-pdf text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Laporan Akademik</h3>
                <p class="text-gray-600">Cetak laporan nilai, absensi dan laporan akademik lainnya dalam format PDF.</p>
            </div>
            
            <div class="card-hover bg-gradient-to-br from-teal-50 to-white rounded-2xl p-6 shadow-md">
                <div class="w-14 h-14 bg-gradient-to-br from-teal-500 to-cyan-500 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-chart-simple text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Dashboard Analitik</h3>
                <p class="text-gray-600">Visualisasi data akademik dengan grafik interaktif untuk monitoring perkembangan.</p>
            </div>
        </div>
    </div>
</section>

{{-- CTA SECTION --}}
<section class="hero-gradient py-16">
    <div class="container mx-auto px-6 text-center max-w-4xl">
        <h2 class="text-3xl lg:text-4xl font-bold text-white mb-4">Siap Meningkatkan Kualitas Pendidikan?</h2>
        <p class="text-blue-100 text-lg mb-8">Bergabunglah dengan SIAKAD SMP Negeri 66 Maluku Tengah sekarang juga!</p>
        <a href="#" class="inline-block bg-yellow-400 hover:bg-yellow-500 text-blue-900 font-bold px-8 py-3 rounded-full transition-all duration-300 shadow-lg hover:shadow-xl">
            <i class="fas fa-arrow-right mr-2"></i> Mulai Sekarang
        </a>
    </div>
</section>
@endsection