{{-- resources/views/profil-sekolah.blade.php --}}
@extends('layouts.frontend')

@section('title', 'Profil Sekolah - SIAKAD SMP NEGERI 66')

@section('content')
<section class="bg-white py-12">
    <div class="container mx-auto px-6 max-w-5xl">
        {{-- Header Halaman --}}
        <div class="text-center mb-10">
            <h1 class="text-4xl font-bold text-gray-800 mb-3">
                <i class="fas fa-school text-blue-600 mr-3"></i>
                Profil Sekolah
            </h1>
            <p class="text-gray-500">Informasi lengkap mengenai SMP Negeri 66 Maluku Tengah</p>
            <div class="w-24 h-1 bg-blue-600 mx-auto mt-4 rounded-full"></div>
        </div>

        {{-- Kartu Informasi Sekolah --}}
        <div class="bg-gradient-to-br from-blue-50 to-white rounded-2xl shadow-xl overflow-hidden">
            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-4">
                <h2 class="text-xl font-bold text-white">
                    <i class="fas fa-building mr-2"></i> Data Sekolah
                </h2>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="border-b pb-3">
                        <p class="text-sm text-gray-500">Nama Sekolah</p>
                        <p class="text-lg font-semibold text-gray-800">SMP NEGERI 6 P.HARUKU</p>
                    </div>
                    <div class="border-b pb-3">
                        <p class="text-sm text-gray-500">NPSN</p>
                        <p class="text-lg font-semibold text-gray-800">60103522</p>
                    </div>
                    <div class="border-b pb-3">
                        <p class="text-sm text-gray-500">Alamat</p>
                        <p class="text-lg font-semibold text-gray-800">Rohomoni</p>
                    </div>
                    <div class="border-b pb-3">
                        <p class="text-sm text-gray-500">Desa / Kelurahan</p>
                        <p class="text-lg font-semibold text-gray-800">Rohomoni</p>
                    </div>
                    <div class="border-b pb-3">
                        <p class="text-sm text-gray-500">Kecamatan</p>
                        <p class="text-lg font-semibold text-gray-800">Pulau Haruku</p>
                    </div>
                    <div class="border-b pb-3">
                        <p class="text-sm text-gray-500">Kabupaten / Kota</p>
                        <p class="text-lg font-semibold text-gray-800">Kabupaten Maluku Tengah</p>
                    </div>
                    <div class="border-b pb-3">
                        <p class="text-sm text-gray-500">Provinsi</p>
                        <p class="text-lg font-semibold text-gray-800">Maluku</p>
                    </div>
                    <div class="border-b pb-3">
                        <p class="text-sm text-gray-500">Kode Pos</p>
                        <p class="text-lg font-semibold text-gray-800">97591</p>
                    </div>
                    <div class="border-b pb-3">
                        <p class="text-sm text-gray-500">Status Sekolah</p>
                        <p class="text-lg font-semibold text-gray-800">
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">NEGERI</span>
                        </p>
                    </div>
                    <div class="border-b pb-3">
                        <p class="text-sm text-gray-500">Waktu Penyelenggaraan</p>
                        <p class="text-lg font-semibold text-gray-800">Double Shift / 6 hari</p>
                    </div>
                    <div class="border-b pb-3 md:col-span-2">
                        <p class="text-sm text-gray-500">Jenjang Pendidikan</p>
                        <p class="text-lg font-semibold text-gray-800">SMP</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Peta Lokasi --}}
        <div class="mt-10 bg-white rounded-2xl shadow-xl overflow-hidden">
            <div class="bg-gradient-to-r from-gray-700 to-gray-900 px-6 py-4">
                <h2 class="text-xl font-bold text-white">
                    <i class="fas fa-map-marker-alt mr-2"></i> Lokasi Sekolah
                </h2>
            </div>
            <div class="p-6">
                <div class="bg-gray-100 rounded-xl h-64 flex items-center justify-center">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1q15945.23456789!2d128.416!3d-3.416!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2d6b5a5a5a5a5a5a%3A0x5a5a5a5a5a5a5a5a!2sPulau%20Haruku!5e0!3m2!1sid!2sid!4v1234567890123!5m2!1sid!2sid" 
                        width="100%" 
                        height="100%" 
                        style="border:0; min-height: 250px;" 
                        allowfullscreen="" 
                        loading="lazy">
                    </iframe>
                </div>
                <p class="text-gray-600 text-center mt-4">
                    <i class="fas fa-location-dot text-red-500 mr-1"></i> 
                    Rohomoni, Kec. Pulau Haruku, Kab. Maluku Tengah, Maluku 97591
                </p>
            </div>
        </div>
    </div>
</section>
@endsection