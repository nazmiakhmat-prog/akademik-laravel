{{-- resources/views/informasi-kontak.blade.php --}}
@extends('layouts.frontend')

@section('title', 'Informasi Kontak - SIAKAD SMP NEGERI 66')

@section('content')
<section class="bg-white py-12">
    <div class="container mx-auto px-6 max-w-5xl">
        {{-- Header Halaman --}}
        <div class="text-center mb-10">
            <h1 class="text-4xl font-bold text-gray-800 mb-3">
                <i class="fas fa-address-card text-blue-600 mr-3"></i>
                Informasi Kontak
            </h1>
            <p class="text-gray-500">Hubungi kami untuk informasi lebih lanjut</p>
            <div class="w-24 h-1 bg-blue-600 mx-auto mt-4 rounded-full"></div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            {{-- Kartu Kontak --}}
            <div class="bg-gradient-to-br from-blue-50 to-white rounded-2xl shadow-xl p-6">
                <h2 class="text-2xl font-bold text-gray-800 mb-6 border-l-4 border-blue-600 pl-3">
                    Hubungi Kami
                </h2>
                
                <div class="space-y-5">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-building text-blue-600 text-xl"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-700">Alamat</p>
                            <p class="text-gray-600">Rohomoni, Kec. Pulau Haruku, Kab. Maluku Tengah, Maluku 97591</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-phone text-green-600 text-xl"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-700">Telepon</p>
                            <p class="text-gray-600">(0911) 123456</p>
                            <p class="text-sm text-gray-400">*Sedang dalam proses aktivasi</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-envelope text-red-600 text-xl"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-700">Email</p>
                            <p class="text-gray-600">info@smpn66malukutengah.sch.id</p>
                            <a href="mailto:info@smpn66malukutengah.sch.id" class="text-blue-600 text-sm hover:underline">Kirim Email</a>
                        </div>
                    </div>
                    
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-globe text-purple-600 text-xl"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-700">Website</p>
                            <p class="text-gray-600">www.smpn66malukutengah.sch.id</p>
                            <a href="#" class="text-blue-600 text-sm hover:underline">Kunjungi Website</a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Form Kontak / Jam Operasional --}}
            <div class="space-y-6">
                <div class="bg-gradient-to-br from-green-50 to-white rounded-2xl shadow-xl p-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4 border-l-4 border-green-600 pl-3">
                        Jam Operasional
                    </h2>
                    <div class="space-y-3">
                        <div class="flex justify-between py-2 border-b">
                            <span class="text-gray-600">Senin - Jumat</span>
                            <span class="font-semibold text-gray-800">07:30 - 15:30 WIT</span>
                        </div>
                        <div class="flex justify-between py-2 border-b">
                            <span class="text-gray-600">Sabtu</span>
                            <span class="font-semibold text-gray-800">07:30 - 12:00 WIT</span>
                        </div>
                        <div class="flex justify-between py-2">
                            <span class="text-gray-600">Minggu / Libur Nasional</span>
                            <span class="font-semibold text-red-500">Tutup</span>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-yellow-50 to-white rounded-2xl shadow-xl p-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4 border-l-4 border-yellow-600 pl-3">
                        Media Sosial
                    </h2>
                    <div class="flex flex-wrap gap-4">
                        <a href="#" class="flex items-center gap-3 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                            <i class="fab fa-facebook-f"></i> Facebook
                        </a>
                        <a href="#" class="flex items-center gap-3 bg-sky-500 text-white px-4 py-2 rounded-lg hover:bg-sky-600 transition">
                            <i class="fab fa-twitter"></i> Twitter
                        </a>
                        <a href="#" class="flex items-center gap-3 bg-pink-600 text-white px-4 py-2 rounded-lg hover:bg-pink-700 transition">
                            <i class="fab fa-instagram"></i> Instagram
                        </a>
                        <a href="#" class="flex items-center gap-3 bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                            <i class="fab fa-youtube"></i> YouTube
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Peta Lokasi --}}
        <div class="mt-8 bg-white rounded-2xl shadow-xl overflow-hidden">
            <div class="bg-gradient-to-r from-gray-700 to-gray-900 px-6 py-4">
                <h2 class="text-xl font-bold text-white">
                    <i class="fas fa-map-marked-alt mr-2"></i> Peta Lokasi
                </h2>
            </div>
            <div class="p-6">
                <div class="bg-gray-100 rounded-xl h-64 flex items-center justify-center">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15945.23456789!2d128.416!3d-3.416!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2d6b5a5a5a5a5a5a%3A0x5a5a5a5a5a5a5a5a!2sPulau%20Haruku!5e0!3m2!1sid!2sid!4v1234567890123!5m2!1sid!2sid" 
                        width="100%" 
                        height="100%" 
                        style="border:0; min-height: 250px;" 
                        allowfullscreen="" 
                        loading="lazy">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection