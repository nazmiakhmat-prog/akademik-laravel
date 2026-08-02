{{-- resources/views/galeri.blade.php --}}
@extends('layouts.frontend')

@section('title', 'Galeri Kegiatan - SIAKAD SMP NEGERI 66')

@section('content')
<section class="bg-white py-12">
    <div class="container mx-auto px-6 max-w-7xl">
        {{-- Header Halaman --}}
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-gray-800 mb-3">
                <i class="fas fa-images text-blue-600 mr-3"></i>
                Galeri Kegiatan
            </h1>
            <p class="text-gray-500 max-w-2xl mx-auto">Dokumentasi kegiatan belajar mengajar, ekstrakurikuler, dan berbagai acara di SMP Negeri 66 Maluku Tengah</p>
            <div class="w-24 h-1 bg-blue-600 mx-auto mt-4 rounded-full"></div>
        </div>

        {{-- Filter Kategori --}}
        <div class="flex flex-wrap justify-center gap-3 mb-10">
            <button class="filter-btn active bg-blue-600 text-white px-5 py-2 rounded-full font-semibold transition" data-filter="all">
                Semua
            </button>
            <button class="filter-btn bg-gray-200 text-gray-700 hover:bg-blue-500 hover:text-white px-5 py-2 rounded-full font-semibold transition" data-filter="kegiatan">
                Kegiatan Belajar
            </button>
            <button class="filter-btn bg-gray-200 text-gray-700 hover:bg-blue-500 hover:text-white px-5 py-2 rounded-full font-semibold transition" data-filter="ekskul">
                Ekstrakurikuler
            </button>
            <button class="filter-btn bg-gray-200 text-gray-700 hover:bg-blue-500 hover:text-white px-5 py-2 rounded-full font-semibold transition" data-filter="acara">
                Acara & Perayaan
            </button>
            <button class="filter-btn bg-gray-200 text-gray-700 hover:bg-blue-500 hover:text-white px-5 py-2 rounded-full font-semibold transition" data-filter="fasilitas">
                Fasilitas Sekolah
            </button>
        </div>

        {{-- Grid Galeri --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6" id="gallery-grid">
            {{-- Kategori: Kegiatan Belajar --}}
            <div class="gallery-item kegiatan">
                <a href="https://picsum.photos/id/20/800/600" data-lightbox="gallery" data-title="Kegiatan Belajar Mengajar di Kelas">
                    <img src="https://picsum.photos/id/20/400/300" alt="Kegiatan Belajar" class="gallery-img w-full h-56 object-cover rounded-xl shadow-md">
                </a>
                <div class="mt-2 text-center">
                    <p class="text-sm font-semibold text-gray-700">Kegiatan Belajar Mengajar</p>
                    <p class="text-xs text-gray-500">Ruang Kelas - 2025</p>
                </div>
            </div>

            <div class="gallery-item kegiatan">
                <a href="https://picsum.photos/id/1/800/600" data-lightbox="gallery" data-title="Siswa Sedang Mengerjakan Tugas">
                    <img src="https://picsum.photos/id/1/400/300" alt="Siswa Belajar" class="gallery-img w-full h-56 object-cover rounded-xl shadow-md">
                </a>
                <div class="mt-2 text-center">
                    <p class="text-sm font-semibold text-gray-700">Siswa Mengerjakan Tugas</p>
                    <p class="text-xs text-gray-500">Perpustakaan Sekolah - 2025</p>
                </div>
            </div>

            {{-- Kategori: Ekskul --}}
            <div class="gallery-item ekskul">
                <a href="https://picsum.photos/id/155/800/600" data-lightbox="gallery" data-title="Latihan Pramuka">
                    <img src="https://picsum.photos/id/155/400/300" alt="Pramuka" class="gallery-img w-full h-56 object-cover rounded-xl shadow-md">
                </a>
                <div class="mt-2 text-center">
                    <p class="text-sm font-semibold text-gray-700">Kegiatan Pramuka</p>
                    <p class="text-xs text-gray-500">Lapangan Sekolah - 2025</p>
                </div>
            </div>

            <div class="gallery-item ekskul">
                <a href="https://picsum.photos/id/24/800/600" data-lightbox="gallery" data-title="Latihan Paduan Suara">
                    <img src="https://picsum.photos/id/24/400/300" alt="Paduan Suara" class="gallery-img w-full h-56 object-cover rounded-xl shadow-md">
                </a>
                <div class="mt-2 text-center">
                    <p class="text-sm font-semibold text-gray-700">Ekstrakurikuler Paduan Suara</p>
                    <p class="text-xs text-gray-500">Aula Sekolah - 2025</p>
                </div>
            </div>

            {{-- Kategori: Acara --}}
            <div class="gallery-item acara">
                <a href="https://picsum.photos/id/26/800/600" data-lightbox="gallery" data-title="Upacara Hari Kemerdekaan">
                    <img src="https://picsum.photos/id/26/400/300" alt="Upacara" class="gallery-img w-full h-56 object-cover rounded-xl shadow-md">
                </a>
                <div class="mt-2 text-center">
                    <p class="text-sm font-semibold text-gray-700">Upacara Hari Kemerdekaan</p>
                    <p class="text-xs text-gray-500">Lapangan Upacara - 17 Agustus 2025</p>
                </div>
            </div>

            <div class="gallery-item acara">
                <a href="https://picsum.photos/id/29/800/600" data-lightbox="gallery" data-title="Perpisahan Kelas 9">
                    <img src="https://picsum.photos/id/29/400/300" alt="Perpisahan" class="gallery-img w-full h-56 object-cover rounded-xl shadow-md">
                </a>
                <div class="mt-2 text-center">
                    <p class="text-sm font-semibold text-gray-700">Acara Perpisahan Kelas 9</p>
                    <p class="text-xs text-gray-500">Aula Sekolah - Juni 2025</p>
                </div>
            </div>

            {{-- Kategori: Fasilitas --}}
            <div class="gallery-item fasilitas">
                <a href="https://picsum.photos/id/30/800/600" data-lightbox="gallery" data-title="Laboratorium Komputer">
                    <img src="https://picsum.photos/id/30/400/300" alt="Lab Komputer" class="gallery-img w-full h-56 object-cover rounded-xl shadow-md">
                </a>
                <div class="mt-2 text-center">
                    <p class="text-sm font-semibold text-gray-700">Laboratorium Komputer</p>
                    <p class="text-xs text-gray-500">Fasilitas Sekolah - 2025</p>
                </div>
            </div>

            <div class="gallery-item fasilitas">
                <a href="https://picsum.photos/id/14/800/600" data-lightbox="gallery" data-title="Perpustakaan Sekolah">
                    <img src="https://picsum.photos/id/14/400/300" alt="Perpustakaan" class="gallery-img w-full h-56 object-cover rounded-xl shadow-md">
                </a>
                <div class="mt-2 text-center">
                    <p class="text-sm font-semibold text-gray-700">Perpustakaan Sekolah</p>
                    <p class="text-xs text-gray-500">Fasilitas Sekolah - 2025</p>
                </div>
            </div>

            <div class="gallery-item kegiatan">
                <a href="https://picsum.photos/id/15/800/600" data-lightbox="gallery" data-title="Praktikum IPA">
                    <img src="https://picsum.photos/id/15/400/300" alt="Praktikum" class="gallery-img w-full h-56 object-cover rounded-xl shadow-md">
                </a>
                <div class="mt-2 text-center">
                    <p class="text-sm font-semibold text-gray-700">Praktikum Laboratorium IPA</p>
                    <p class="text-xs text-gray-500">Lab IPA - 2025</p>
                </div>
            </div>

            <div class="gallery-item ekskul">
                <a href="https://picsum.photos/id/33/800/600" data-lightbox="gallery" data-title="Turnamen Futsal">
                    <img src="https://picsum.photos/id/33/400/300" alt="Futsal" class="gallery-img w-full h-56 object-cover rounded-xl shadow-md">
                </a>
                <div class="mt-2 text-center">
                    <p class="text-sm font-semibold text-gray-700">Turnamen Futsal Antar Kelas</p>
                    <p class="text-xs text-gray-500">Lapangan Olahraga - 2025</p>
                </div>
            </div>

            <div class="gallery-item acara">
                <a href="https://picsum.photos/id/42/800/600" data-lightbox="gallery" data-title="Pentas Seni">
                    <img src="https://picsum.photos/id/42/400/300" alt="Pensi" class="gallery-img w-full h-56 object-cover rounded-xl shadow-md">
                </a>
                <div class="mt-2 text-center">
                    <p class="text-sm font-semibold text-gray-700">Pentas Seni (PENSI)</p>
                    <p class="text-xs text-gray-500">Panggung Utama - 2025</p>
                </div>
            </div>

            <div class="gallery-item fasilitas">
                <a href="https://picsum.photos/id/59/800/600" data-lightbox="gallery" data-title="Musholla Sekolah">
                    <img src="https://picsum.photos/id/59/400/300" alt="Musholla" class="gallery-img w-full h-56 object-cover rounded-xl shadow-md">
                </a>
                <div class="mt-2 text-center">
                    <p class="text-sm font-semibold text-gray-700">Musholla Sekolah</p>
                    <p class="text-xs text-gray-500">Fasilitas Ibadah - 2025</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- JavaScript untuk Filter --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const filterButtons = document.querySelectorAll('.filter-btn');
        const galleryItems = document.querySelectorAll('.gallery-item');

        filterButtons.forEach(button => {
            button.addEventListener('click', function() {
                filterButtons.forEach(btn => {
                    btn.classList.remove('active', 'bg-blue-600', 'text-white');
                    btn.classList.add('bg-gray-200', 'text-gray-700');
                });
                
                this.classList.remove('bg-gray-200', 'text-gray-700');
                this.classList.add('active', 'bg-blue-600', 'text-white');
                
                const filterValue = this.getAttribute('data-filter');
                
                galleryItems.forEach(item => {
                    if (filterValue === 'all') {
                        item.style.display = 'block';
                    } else {
                        if (item.classList.contains(filterValue)) {
                            item.style.display = 'block';
                        } else {
                            item.style.display = 'none';
                        }
                    }
                });
            });
        });
    });
</script>

<style>
    .gallery-item {
        display: block;
        animation: fadeIn 0.5s ease;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .filter-btn.active {
        background-color: #2563eb !important;
        color: white !important;
    }
</style>
@endsection