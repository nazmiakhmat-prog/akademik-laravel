@extends('layouts.siswa')

@section('title', 'Profil Siswa')

@section('content')
<style>
    /* ========== PAGE HEADER STYLES - GREEN THEME ========== */
    .page-header {
        background: linear-gradient(135deg, #1a5c38 0%, #22914f 100%);
        border-radius: 20px;
        padding: 30px;
        margin-bottom: 30px;
        color: white;
        position: relative;
        overflow: hidden;
    }
    
    .page-header::before {
        content: '👨‍🎓';
        position: absolute;
        right: 20px;
        bottom: 10px;
        font-size: 80px;
        opacity: 0.1;
    }
    
    .page-header h2 {
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 8px;
        color: white;
    }
    
    .page-header p {
        opacity: 0.9;
        margin-bottom: 0;
        color: white;
    }
    
    /* ========== WELCOME BOX - GREEN THEME ========== */
    .welcome-box {
        background: linear-gradient(135deg, #ffffff 0%, #f0fdf4 100%);
        border: 1px solid #bbf7d0;
        border-radius: 20px;
        padding: 25px 30px;
        margin-bottom: 30px;
        display: flex;
        align-items: center;
        gap: 25px;
        transition: all 0.3s ease;
    }
    
    .welcome-box:hover {
        box-shadow: 0 5px 15px rgba(26, 92, 56, 0.1);
    }
    
    .avatar-big {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: linear-gradient(135deg, #22914f, #1a5c38);
        border: 4px solid white;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        overflow: hidden;
    }
    
    .avatar-big img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .avatar-big i {
        font-size: 3rem;
        color: white;
    }
    
    .welcome-text h5 {
        font-size: 1.2rem;
        font-weight: 700;
        color: #1a5c38;
        margin-bottom: 8px;
    }
    
    .welcome-text p {
        font-size: 0.9rem;
        color: #1e293b;
        margin: 0;
    }
    
    .welcome-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
        color: #1a5c38;
        border-radius: 30px;
        padding: 5px 15px;
        font-size: 0.75rem;
        font-weight: 600;
        margin-top: 10px;
    }
    
    @media (max-width: 576px) {
        .welcome-box {
            flex-direction: column;
            text-align: center;
        }
    }
    
    /* ========== CARD STYLES - GREEN THEME ========== */
    .info-card {
        background: white;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        height: 100%;
        transition: all 0.3s ease;
    }
    
    .info-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(26, 92, 56, 0.08);
    }
    
    .info-card-header {
        background: linear-gradient(135deg, #f0fdf4 0%, #d1fae5 100%);
        padding: 16px 24px;
        border-bottom: 1px solid #bbf7d0;
    }
    
    .info-card-header h5 {
        margin: 0;
        font-weight: 700;
        color: #1a5c38;
    }
    
    .info-card-header h5 i {
        color: #22914f;
        margin-right: 8px;
    }
    
    /* ========== INFO ROW STYLES ========== */
    .info-row {
        display: flex;
        padding: 14px 24px;
        border-bottom: 1px solid #f1f5f9;
        transition: all 0.2s;
    }
    
    .info-row:hover {
        background: #f0fdf4;
    }
    
    .info-label {
        width: 140px;
        font-weight: 600;
        color: #64748b;
    }
    
    .info-value {
        flex: 1;
        color: #1e293b;
        font-weight: 500;
    }
    
    /* ========== AVATAR LARGE STYLES ========== */
    .avatar-large {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid white;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }
    
    .avatar-placeholder {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        border: 4px solid white;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }
    
    .avatar-placeholder i {
        font-size: 60px;
        color: #1a5c38;
    }
    
    /* ========== BUTTON STYLES - GREEN THEME ========== */
    .btn-primary {
        background: linear-gradient(135deg, #1a5c38 0%, #22914f 100%);
        border: none;
        border-radius: 12px;
        padding: 10px 24px;
        font-weight: 600;
        transition: all 0.2s;
        color: white;
    }
    
    .btn-primary:hover {
        background: linear-gradient(135deg, #0e3d24 0%, #1a6e3f 100%);
        transform: translateY(-2px);
        color: white;
    }
    
    .btn-outline-secondary {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 10px 24px;
        font-weight: 600;
        color: #64748b;
        transition: all 0.2s;
        background: white;
    }
    
    .btn-outline-secondary:hover {
        background: #f1f5f9;
        border-color: #cbd5e1;
        transform: translateY(-2px);
        color: #1e293b;
    }
    
    /* ========== BADGE STYLES ========== */
    .badge-success {
        background: #d1fae5;
        color: #065f46;
        padding: 5px 12px;
        border-radius: 30px;
        font-weight: 600;
    }
    
    .badge-danger {
        background: #fee2e2;
        color: #991b1b;
        padding: 5px 12px;
        border-radius: 30px;
        font-weight: 600;
    }
    
    .badge-kelas {
        background: linear-gradient(135deg, #1a5c38 0%, #22914f 100%);
        color: white;
        padding: 5px 12px;
        border-radius: 30px;
        font-size: 0.8rem;
        font-weight: 600;
        display: inline-block;
    }
    
    /* ========== TWO COLUMN LAYOUT ========== */
    .two-col {
        display: grid;
        grid-template-columns: 1fr 1.5fr;
        gap: 25px;
        margin-bottom: 30px;
    }
    
    @media (max-width: 768px) {
        .two-col {
            grid-template-columns: 1fr;
            gap: 20px;
        }
    }
    
    /* ========== RESPONSIVE ========== */
    @media (max-width: 768px) {
        .page-header {
            padding: 20px;
        }
        
        .page-header h2 {
            font-size: 1.3rem;
        }
        
        .info-row {
            flex-direction: column;
            gap: 6px;
        }
        
        .info-label {
            width: 100%;
        }
        
        .avatar-large,
        .avatar-placeholder {
            width: 120px;
            height: 120px;
        }
        
        .avatar-placeholder i {
            font-size: 50px;
        }
        
        .btn-primary,
        .btn-outline-secondary {
            padding: 8px 16px;
            font-size: 0.85rem;
        }
    }
    
    /* ========== ANIMATION ========== */
    @keyframes fadeUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .profile-wrap {
        animation: fadeUp 0.5s ease;
    }
    
    /* ========== PRINT STYLES ========== */
    @media print {
        .btn-primary, .btn-outline-secondary,
        .page-header::before {
            display: none !important;
        }
        
        .page-header {
            background: #1a5c38 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        
        .info-card {
            border: 1px solid #ddd;
        }
    }
</style>

<div class="profile-wrap">
    <!-- Header Section -->
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h2>
                    <i class="fas fa-user-circle me-2"></i>
                    Profil Saya
                </h2>
                <p>Informasi lengkap data diri Anda sebagai siswa</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('siswa.profile.edit') }}" class="btn btn-primary">
                    <i class="fas fa-edit me-2"></i>Edit Profil
                </a>
                <a href="{{ route('siswa.dashboard') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                </a>
            </div>
        </div>
    </div>

    <!-- Welcome Box -->
    <div class="welcome-box">
        @php
            $fotoSiswa = null;
            if ($siswa && $siswa->foto) {
                if (Storage::disk('public')->exists($siswa->foto)) {
                    $fotoSiswa = Storage::url($siswa->foto);
                } elseif (file_exists(public_path('uploads/siswa/' . $siswa->foto))) {
                    $fotoSiswa = asset('uploads/siswa/' . $siswa->foto);
                }
            }
        @endphp
        
        <div class="avatar-big">
            @if($fotoSiswa)
                <img src="{{ $fotoSiswa }}" alt="Foto Siswa">
            @else
                <i class="fas fa-user-graduate"></i>
            @endif
        </div>
        
        <div class="welcome-text">
            <h5>
                <i class="fas fa-id-card me-2" style="color:#22914f;"></i> 
                Identitas Siswa
            </h5>
            <p>Selamat datang di halaman profil, <strong>{{ $siswa->nama ?? $user->name ?? 'Siswa' }}</strong></p>
            <p>Berikut adalah informasi lengkap data diri Anda</p>
            <div class="welcome-badge">
                <i class="fas fa-calendar-alt"></i>
                Terdaftar sejak {{ $user->created_at ? $user->created_at->translatedFormat('d F Y') : '-' }}
            </div>
        </div>
    </div>

    <!-- Two Column Layout -->
    <div class="two-col">
        <!-- Kolom Foto Profil -->
        <div class="info-card">
            <div class="info-card-header">
                <h5>
                    <i class="fas fa-camera me-2"></i>
                    Foto Profil
                </h5>
            </div>
            <div class="text-center p-4">
                @if($fotoSiswa)
                    <img src="{{ $fotoSiswa }}" class="avatar-large mb-3" alt="Foto {{ $siswa->nama }}">
                @else
                    <div class="avatar-placeholder mx-auto mb-3">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                @endif
                <h4 class="mb-1" style="color: #1a5c38;">{{ $siswa->nama ?? $user->name ?? '-' }}</h4>
                <p class="mb-2">
                    <span class="badge-kelas">
                        <i class="fas fa-school me-1"></i> 
                        {{ $siswa->kelas ? ($siswa->kelas->nama_kelas ?? $siswa->kelas) : 'Kelas belum diatur' }}
                    </span>
                </p>
                <p class="text-muted mb-0">
                    <i class="fas fa-envelope me-1"></i> {{ $user->email ?? '-' }}
                </p>
            </div>
        </div>

        <!-- Kolom Informasi Detail -->
        <div class="info-card">
            <div class="info-card-header">
                <h5>
                    <i class="fas fa-info-circle me-2"></i>
                    Informasi Detail
                </h5>
            </div>
            
            <div class="info-row">
                <div class="info-label">
                    <i class="fas fa-user me-2" style="color: #22914f;"></i>
                    Nama Lengkap
                </div>
                <div class="info-value">{{ $siswa->nama ?? $user->name ?? '-' }}</div>
            </div>
            
            <div class="info-row">
                <div class="info-label">
                    <i class="fas fa-id-card me-2" style="color: #22914f;"></i>
                    NIS
                </div>
                <div class="info-value">{{ $siswa->nis ?? '-' }}</div>
            </div>
            
            <div class="info-row">
                <div class="info-label">
                    <i class="fas fa-building me-2" style="color: #22914f;"></i>
                    Kelas
                </div>
                <div class="info-value">
                    @if($siswa && $siswa->kelas)
                        @if(is_object($siswa->kelas))
                            {{ $siswa->kelas->tingkat ?? '' }} - {{ $siswa->kelas->nama_kelas }}
                            @if($siswa->kelas->kapasitas)
                                <small class="text-muted"> (Kapasitas: {{ $siswa->kelas->kapasitas }} siswa)</small>
                            @endif
                        @else
                            {{ $siswa->kelas }}
                        @endif
                    @else
                        <span class="text-muted">Kelas belum diatur</span>
                    @endif
                </div>
            </div>
            
            <div class="info-row">
                <div class="info-label">
                    <i class="fas fa-envelope me-2" style="color: #22914f;"></i>
                    Email
                </div>
                <div class="info-value">{{ $user->email ?? '-' }}</div>
            </div>
            
            <div class="info-row">
                <div class="info-label">
                    <i class="fas fa-user-tag me-2" style="color: #22914f;"></i>
                    Username
                </div>
                <div class="info-value">{{ $user->name ?? '-' }}</div>
            </div>
            
            <div class="info-row">
                <div class="info-label">
                    <i class="fas fa-venus-mars me-2" style="color: #22914f;"></i>
                    Jenis Kelamin
                </div>
                <div class="info-value">
                    @if(($siswa->jenis_kelamin ?? '') == 'L')
                        <i class="fas fa-mars me-1" style="color: #22914f;"></i> Laki-laki
                    @elseif(($siswa->jenis_kelamin ?? '') == 'P')
                        <i class="fas fa-venus me-1" style="color: #ec489a;"></i> Perempuan
                    @else
                        -
                    @endif
                </div>
            </div>
            
            <div class="info-row">
                <div class="info-label">
                    <i class="fas fa-cake-candles me-2" style="color: #22914f;"></i>
                    Tanggal Lahir
                </div>
                <div class="info-value">
                    {{ isset($siswa->tanggal_lahir) && $siswa->tanggal_lahir ? \Carbon\Carbon::parse($siswa->tanggal_lahir)->translatedFormat('d F Y') : '-' }}
                </div>
            </div>
            
            <div class="info-row">
                <div class="info-label">
                    <i class="fas fa-map-marker-alt me-2" style="color: #22914f;"></i>
                    Alamat
                </div>
                <div class="info-value">{{ $siswa->alamat ?? '-' }}</div>
            </div>
            
            <div class="info-row">
                <div class="info-label">
                    <i class="fas fa-circle me-2" style="color: #22914f;"></i>
                    Status Akun
                </div>
                <div class="info-value">
                    @if(($siswa->status ?? 'aktif') == 'aktif')
                        <span class="badge-success">
                            <i class="fas fa-check-circle me-1"></i> Aktif
                        </span>
                    @else
                        <span class="badge-danger">
                            <i class="fas fa-times-circle me-1"></i> Tidak Aktif
                        </span>
                    @endif
                </div>
            </div>
            
            <div class="info-row">
                <div class="info-label">
                    <i class="fas fa-calendar-alt me-2" style="color: #22914f;"></i>
                    Terdaftar Sejak
                </div>
                <div class="info-value">
                    {{ isset($user->created_at) && $user->created_at ? $user->created_at->translatedFormat('d F Y') : '-' }}
                </div>
            </div>
            
            <div class="info-row">
                <div class="info-label">
                    <i class="fas fa-clock me-2" style="color: #22914f;"></i>
                    Terakhir Update
                </div>
                <div class="info-value">
                    {{ isset($user->updated_at) && $user->updated_at ? $user->updated_at->translatedFormat('d F Y H:i') : '-' }}
                </div>
            </div>
        </div>
    </div>

    <!-- Informasi Penting -->
    <div class="info-card">
        <div class="info-card-header">
            <h5>
                <i class="fas fa-info-circle me-2"></i>
                Informasi Penting
            </h5>
        </div>
        <div class="p-4">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="text-success">
                            <i class="fas fa-shield-alt fa-2x"></i>
                        </div>
                        <small class="text-dark">Jaga kerahasiaan data pribadi Anda</small>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="text-success">
                            <i class="fas fa-lock fa-2x"></i>
                        </div>
                        <small class="text-dark">Ganti password secara berkala untuk keamanan</small>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="text-success">
                            <i class="fas fa-envelope fa-2x"></i>
                        </div>
                        <small class="text-dark">Pastikan email aktif untuk menerima notifikasi</small>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="text-success">
                            <i class="fas fa-address-card fa-2x"></i>
                        </div>
                        <small class="text-dark">Laporkan jika ada perubahan data diri</small>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="text-success">
                            <i class="fas fa-question-circle fa-2x"></i>
                        </div>
                        <small class="text-dark">Hubungi admin jika ada kendala</small>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="text-success">
                            <i class="fas fa-clock fa-2x"></i>
                        </div>
                        <small class="text-dark">Data diperbarui secara real-time</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Animasi fade in untuk setiap card
        const elements = document.querySelectorAll('.info-card, .welcome-box');
        elements.forEach((el, index) => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            setTimeout(() => {
                el.style.transition = 'all 0.5s ease';
                el.style.opacity = '1';
                el.style.transform = 'translateY(0)';
            }, index * 100);
        });
    });

    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            timer: 3000,
            showConfirmButton: false,
            confirmButtonColor: '#22914f'
        });
    @endif
    
    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: '{{ session('error') }}',
            confirmButtonColor: '#22914f'
        });
    @endif
</script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endpush
@endsection