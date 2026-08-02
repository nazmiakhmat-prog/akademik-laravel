<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\GuruController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\MapelController;
use App\Http\Controllers\Admin\JadwalController;
use App\Http\Controllers\Admin\NilaiController as AdminNilaiController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Guru\DashboardController as GuruDashboard;
use App\Http\Controllers\Guru\NilaiController as GuruNilaiController;
use App\Http\Controllers\Guru\JadwalController as GuruJadwalController;
use App\Http\Controllers\Guru\AbsensiController as GuruAbsensiController;
use App\Http\Controllers\Guru\ProfileController as GuruProfileController;
use App\Http\Controllers\Guru\SiswaController as GuruSiswaController;
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboard;
use App\Http\Controllers\Siswa\NilaiController as SiswaNilaiController;
use App\Http\Controllers\Siswa\JadwalController as SiswaJadwalController;
use App\Http\Controllers\Siswa\ProfileController as SiswaProfileController;

// =============================================
// HALAMAN FRONTEND (Publik - tanpa login)
// =============================================
Route::get('/', [FrontendController::class, 'home'])->name('home');
Route::get('/profil-sekolah', [FrontendController::class, 'profilSekolah'])->name('profil.sekolah');
Route::get('/galeri', [FrontendController::class, 'galeri'])->name('galeri');
Route::get('/informasi-kontak', [FrontendController::class, 'informasiKontak'])->name('informasi.kontak');

// =============================================
// AUTH ROUTES
// =============================================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register')->middleware('guest');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::post('/check-email', [AuthController::class, 'checkEmail'])->name('check.email')->middleware('guest');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard')->middleware('auth');

// =============================================
// ADMIN ROUTES
// =============================================
Route::prefix('admin')->middleware(['auth', 'role:admin'])->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [AdminProfileController::class, 'index'])->name('index');
        Route::get('/edit', [AdminProfileController::class, 'edit'])->name('edit');
        Route::put('/update', [AdminProfileController::class, 'update'])->name('update');
    });

    Route::prefix('laporan')->name('laporan.')->group(function () {
        Route::get('/', [LaporanController::class, 'index'])->name('index');
        Route::get('/nilai', [LaporanController::class, 'nilai'])->name('nilai');
        Route::get('/nilai/pdf', [LaporanController::class, 'nilaiPDF'])->name('nilai.pdf');
        Route::get('/jadwal', [LaporanController::class, 'jadwal'])->name('jadwal');
        Route::get('/jadwal/pdf', [LaporanController::class, 'jadwalPDF'])->name('jadwal.pdf');
        Route::get('/guru', [LaporanController::class, 'guru'])->name('guru');
        Route::get('/guru/pdf', [LaporanController::class, 'guruPDF'])->name('guru.pdf');
        Route::get('/siswa', [LaporanController::class, 'siswa'])->name('siswa');
        Route::get('/siswa/pdf', [LaporanController::class, 'siswaPDF'])->name('siswa.pdf');
    });

    Route::resource('siswa', SiswaController::class);
    Route::get('/siswa-pdf', [SiswaController::class, 'downloadPDF'])->name('siswa.pdf');
    Route::get('/siswa-excel', [SiswaController::class, 'downloadExcel'])->name('siswa.excel');

    Route::resource('guru', GuruController::class);
    Route::get('/guru-pdf', [GuruController::class, 'downloadPDF'])->name('guru.pdf');
    Route::get('/guru-excel', [GuruController::class, 'downloadExcel'])->name('guru.excel'); // TAMBAHKAN INI

    Route::resource('kelas', KelasController::class)->parameters([
        'kelas' => 'kelas'
    ]);
    
    Route::get('/kelas-pdf', [KelasController::class, 'downloadPDF'])->name('kelas.pdf');

    Route::resource('mapel', MapelController::class);
    Route::get('/mapel-pdf', [MapelController::class, 'downloadPDF'])->name('mapel.pdf');

    Route::resource('jadwal', JadwalController::class);
    Route::get('/jadwal-pdf', [JadwalController::class, 'downloadPDF'])->name('jadwal.pdf');

    // ===== NILAI ROUTES =====
    Route::resource('nilai', AdminNilaiController::class);
    Route::get('/nilai-pdf', [AdminNilaiController::class, 'downloadPDF'])->name('nilai.pdf');
    Route::get('/nilai-excel', [AdminNilaiController::class, 'downloadExcel'])->name('nilai.excel');
});

// =============================================
// GURU ROUTES
// =============================================
Route::prefix('guru')->middleware(['auth', 'role:guru'])->name('guru.')->group(function () {
    Route::get('/dashboard', [GuruDashboard::class, 'index'])->name('dashboard');
    Route::get('/', function () { return redirect()->route('guru.dashboard'); });
    
    // ========== JADWAL ROUTES ==========
    Route::get('/jadwal', [GuruJadwalController::class, 'index'])->name('jadwal');
    Route::get('/jadwal/export-pdf', [GuruJadwalController::class, 'exportPdf'])->name('jadwal.export-pdf');
    Route::get('/jadwal/detail/{id}', [GuruJadwalController::class, 'detail'])->name('jadwal.detail');
    Route::get('/jadwal/hari/{hari}', [GuruJadwalController::class, 'byHari'])->name('jadwal.by-hari');
    
    // ========== NILAI ROUTES ==========
    Route::prefix('nilai')->name('nilai.')->group(function () {
        Route::get('/', [GuruNilaiController::class, 'index'])->name('index');
        Route::post('/save-all', [GuruNilaiController::class, 'saveAllNilai'])->name('save-all');
        Route::get('/get-siswa/{kelasId}/{mataPelajaranId}', [GuruNilaiController::class, 'getSiswaByKelas'])->name('get-siswa');
        Route::post('/store', [GuruNilaiController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [GuruNilaiController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [GuruNilaiController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [GuruNilaiController::class, 'destroy'])->name('destroy');
        Route::get('/rekap', [GuruNilaiController::class, 'rekap'])->name('rekap');
        Route::get('/download-pdf', [GuruNilaiController::class, 'downloadPDF'])->name('download-pdf');
        Route::get('/download-excel', [GuruNilaiController::class, 'downloadExcel'])->name('download-excel');
        Route::get('/get-siswa-by-kelas', [GuruNilaiController::class, 'getSiswaByKelas'])->name('get-siswa-by-kelas');
        Route::get('/get-mapel-by-guru', [GuruNilaiController::class, 'getMapelByGuru'])->name('get-mapel-by-guru');
    });
    
    // ========== SISWA ROUTES ==========
    Route::prefix('siswa')->name('siswa.')->group(function () {
        Route::get('/', [GuruSiswaController::class, 'index'])->name('index');
        Route::get('/create', [GuruSiswaController::class, 'create'])->name('create');
        Route::post('/store', [GuruSiswaController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [GuruSiswaController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [GuruSiswaController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [GuruSiswaController::class, 'destroy'])->name('destroy');
        Route::get('/detail/{id}', [GuruSiswaController::class, 'detail'])->name('detail');
        Route::get('/export-pdf', [GuruSiswaController::class, 'exportPdf'])->name('export-pdf');
        Route::get('/export-excel', [GuruSiswaController::class, 'exportExcel'])->name('export-excel');
    });
    
    // ========== ABSENSI ROUTES ==========
    Route::prefix('absensi')->name('absensi.')->group(function () {
        Route::get('/', [GuruAbsensiController::class, 'index'])->name('index');
        Route::get('/get-data', [GuruAbsensiController::class, 'getData'])->name('get-data');
        Route::get('/get-jadwal-info', [GuruAbsensiController::class, 'getJadwalInfo'])->name('get-jadwal-info');
        Route::post('/store', [GuruAbsensiController::class, 'store'])->name('store');
        Route::get('/rekap', [GuruAbsensiController::class, 'rekap'])->name('rekap');
        Route::get('/laporan', [GuruAbsensiController::class, 'laporan'])->name('laporan');
        Route::get('/kelas/{kelasId}', [GuruAbsensiController::class, 'byKelas'])->name('by-kelas');
        Route::get('/export-pdf', [GuruAbsensiController::class, 'exportPdf'])->name('export-pdf');
        Route::get('/export-excel', [GuruAbsensiController::class, 'exportExcel'])->name('export-excel');
        Route::get('/edit/{id}', [GuruAbsensiController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [GuruAbsensiController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [GuruAbsensiController::class, 'destroy'])->name('destroy');
    });
    
    // ========== PROFILE ROUTES ==========
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [GuruProfileController::class, 'index'])->name('index');
        Route::get('/edit', [GuruProfileController::class, 'edit'])->name('edit');
        Route::put('/update', [GuruProfileController::class, 'update'])->name('update');
        Route::get('/ubah-password', [GuruProfileController::class, 'ubahPassword'])->name('ubah-password');
        Route::put('/update-password', [GuruProfileController::class, 'updatePassword'])->name('update-password');
    });
    
    // ========== API ROUTES (AJAX) ==========
    Route::prefix('api')->name('api.')->group(function () {
        Route::get('/get-siswa-by-kelas', [GuruNilaiController::class, 'getSiswaByKelas'])->name('get-siswa-by-kelas');
        Route::get('/get-mapel-by-guru', [GuruNilaiController::class, 'getMapelByGuru'])->name('get-mapel-by-guru');
        Route::get('/get-jadwal-by-guru', [GuruJadwalController::class, 'getJadwalByGuru'])->name('get-jadwal-by-guru');
    });
});

// =============================================
// SISWA ROUTES
// =============================================
Route::prefix('siswa')->middleware(['auth', 'role:siswa'])->name('siswa.')->group(function () {
    Route::get('/dashboard', [SiswaDashboard::class, 'index'])->name('dashboard');
    Route::get('/', function () { return redirect()->route('siswa.dashboard'); });
    
    Route::prefix('nilai')->name('nilai.')->group(function () {
        Route::get('/', [SiswaNilaiController::class, 'index'])->name('index');
        Route::get('/download-pdf', [SiswaNilaiController::class, 'downloadPDF'])->name('download-pdf');
        Route::get('/download-pdf/{semester}/{tahunAjaran?}', [SiswaNilaiController::class, 'downloadPDFPerSemester'])->name('download-pdf-semester');
        Route::get('/detail/{id}', [SiswaNilaiController::class, 'detail'])->name('detail');
        Route::get('/rekap', [SiswaNilaiController::class, 'rekap'])->name('rekap');
    });
    
    Route::prefix('jadwal')->name('jadwal.')->group(function () {
        Route::get('/', [SiswaJadwalController::class, 'index'])->name('index');
        Route::get('/hari/{hari}', [SiswaJadwalController::class, 'byHari'])->name('by-hari');
        Route::get('/detail/{id}', [SiswaJadwalController::class, 'detail'])->name('detail');
    });
    
    Route::prefix('absensi')->name('absensi.')->group(function () {
        Route::get('/', [SiswaJadwalController::class, 'absensi'])->name('index');
        Route::get('/rekap', [SiswaJadwalController::class, 'rekapAbsensi'])->name('rekap');
    });
    
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [SiswaProfileController::class, 'index'])->name('index');
        Route::get('/edit', [SiswaProfileController::class, 'edit'])->name('edit');
        Route::put('/update', [SiswaProfileController::class, 'update'])->name('update');
        Route::get('/ubah-password', [SiswaProfileController::class, 'ubahPassword'])->name('ubah-password');
        Route::put('/update-password', [SiswaProfileController::class, 'updatePassword'])->name('update-password');
    });
});

// =============================================
// FALLBACK ROUTE
// =============================================
Route::fallback(function () {
    return view('errors.404');
});