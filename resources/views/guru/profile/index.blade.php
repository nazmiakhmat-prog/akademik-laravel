@extends('layouts.guru')

@section('title', 'Profil Guru')

@section('content')
<style>
    /* ========== PROFILE HEADER STYLES - GREEN THEME ========== */
    .profile-header {
        background: linear-gradient(135deg, #1a5c38 0%, #22914f 100%);
        border-radius: 20px;
        padding: 30px;
        margin-bottom: 30px;
        color: white;
        position: relative;
        overflow: hidden;
    }
    
    .profile-header::before {
        content: '👨‍🏫';
        position: absolute;
        right: 20px;
        bottom: 10px;
        font-size: 80px;
        opacity: 0.1;
    }
    
    .profile-header h2 {
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 8px;
    }
    
    .profile-header p {
        opacity: 0.9;
        margin-bottom: 0;
    }
    
    /* ========== AVATAR STYLES - GREEN THEME ========== */
    .avatar-large {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid white;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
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
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }
    
    .avatar-placeholder i {
        font-size: 60px;
        color: #1a5c38;
    }
    
    /* ========== CARD STYLES - GREEN THEME ========== */
    .info-card {
        background: white;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        transition: all 0.3s;
        height: 100%;
    }
    
    .info-card:hover {
        box-shadow: 0 8px 20px rgba(26, 92, 56, 0.08);
    }
    
    .info-card-header {
        background: linear-gradient(135deg, #f0fdf4 0%, #d1fae5 100%);
        padding: 16px 20px;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .info-card-header h5 {
        margin: 0;
        font-weight: 700;
        color: #1a5c38;
    }
    
    .info-card-header h5 i {
        color: #22914f;
    }
    
    /* ========== INFO ROW STYLES ========== */
    .info-row {
        display: flex;
        padding: 14px 20px;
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
    
    /* ========== BUTTON STYLES - GREEN THEME ========== */
    .btn-primary {
        background: linear-gradient(135deg, #1a5c38 0%, #22914f 100%);
        border: none;
        border-radius: 12px;
        padding: 10px 24px;
        font-weight: 600;
        transition: all 0.2s;
    }
    
    .btn-primary:hover {
        background: linear-gradient(135deg, #0e3d24 0%, #1a6e3f 100%);
        transform: translateY(-2px);
    }
    
    .btn-outline-secondary {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 10px 24px;
        font-weight: 600;
        color: #64748b;
        transition: all 0.2s;
    }
    
    .btn-outline-secondary:hover {
        background: #f1f5f9;
        border-color: #cbd5e1;
        transform: translateY(-2px);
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
    
    /* ========== RESPONSIVE ========== */
    @media (max-width: 768px) {
        .profile-header {
            padding: 20px;
        }
        
        .profile-header h2 {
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
    
    /* ========== PRINT STYLES ========== */
    @media print {
        .navbar-top, .sidebar, .btn, .btn-primary, .btn-outline-secondary,
        .profile-header::before {
            display: none !important;
        }
        .main-wrapper {
            margin-left: 0 !important;
            padding: 0 !important;
        }
        .profile-header {
            background: #1a5c38 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .info-card {
            border: 1px solid #ddd;
        }
    }
</style>

<div>
    <!-- Header Section -->
    <div class="profile-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h2>
                    <i class="fas fa-user-circle me-2"></i>
                    Profil Saya
                </h2>
                <p>Informasi lengkap data diri Anda sebagai guru</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('guru.profile.edit') }}" class="btn btn-primary">
                    <i class="fas fa-edit me-2"></i>Edit Profil
                </a>
                <a href="{{ route('guru.dashboard') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Kolom Foto Profil -->
        <div class="col-md-4 mb-4">
            <div class="info-card text-center">
                <div class="info-card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-camera me-2"></i>
                        Foto Profil
                    </h5>
                </div>
                <div class="p-4">
                    @if($guru && $guru->foto && file_exists(public_path('uploads/guru/' . $guru->foto)))
                        <img src="{{ asset('uploads/guru/' . $guru->foto) }}" class="avatar-large mb-3" alt="Foto {{ $guru->nama }}">
                    @elseif($guru && method_exists($guru, 'hasFoto') && $guru->hasFoto())
                        <img src="{{ $guru->foto_url }}" class="avatar-large mb-3" alt="Foto {{ $guru->nama }}">
                    @else
                        <div class="avatar-placeholder mx-auto mb-3">
                            <i class="fas fa-chalkboard-user"></i>
                        </div>
                    @endif
                    <h4 class="mb-1" style="color: #1a5c38;">{{ $guru->nama ?? '-' }}</h4>
                    <p class="text-muted">
                        <i class="fas fa-book me-1" style="color: #22914f;"></i>
                        {{ $guru->mata_pelajaran ?? 'Guru' }}
                    </p>
                    <div class="mt-2">
                        @if(($guru->status ?? 'aktif') == 'aktif')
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
            </div>
            
            <!-- Statistik Singkat -->
            <div class="info-card mt-3">
                <div class="info-card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-line me-2"></i>
                        Statistik
                    </h5>
                </div>
                <div class="p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <small class="text-muted">Total Jadwal Mengajar</small>
                        <strong class="text-success">{{ $totalJadwal ?? 0 }}</strong>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <small class="text-muted">Total Kelas Diajar</small>
                        <strong class="text-success">{{ $totalKelas ?? 0 }}</strong>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">Total Siswa</small>
                        <strong class="text-success">{{ $totalSiswa ?? 0 }}</strong>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kolom Informasi Detail -->
        <div class="col-md-8 mb-4">
            <div class="info-card">
                <div class="info-card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        Informasi Detail
                    </h5>
                </div>
                
                <div class="info-row">
                    <div class="info-label">
                        <i class="fas fa-user me-2" style="color: #22914f;"></i>
                        Nama Lengkap
                    </div>
                    <div class="info-value">{{ $guru->nama ?? '-' }}</div>
                </div>
                
                <div class="info-row">
                    <div class="info-label">
                        <i class="fas fa-id-card me-2" style="color: #22914f;"></i>
                        NIP
                    </div>
                    <div class="info-value">{{ $guru->nip ?? '-' }}</div>
                </div>
                
                <div class="info-row">
                    <div class="info-label">
                        <i class="fas fa-book me-2" style="color: #22914f;"></i>
                        Mata Pelajaran
                    </div>
                    <div class="info-value">
                        <span class="badge" style="background: #d1fae5; color: #065f46; padding: 4px 12px;">
                            {{ $guru->mata_pelajaran ?? '-' }}
                        </span>
                    </div>
                </div>
                
                <div class="info-row">
                    <div class="info-label">
                        <i class="fas fa-envelope me-2" style="color: #22914f;"></i>
                        Email
                    </div>
                    <div class="info-value">{{ auth()->user()->email ?? '-' }}</div>
                </div>
                
                <div class="info-row">
                    <div class="info-label">
                        <i class="fas fa-phone me-2" style="color: #22914f;"></i>
                        No. Telepon
                    </div>
                    <div class="info-value">{{ $guru->no_hp ?? '-' }}</div>
                </div>
                
                <div class="info-row">
                    <div class="info-label">
                        <i class="fas fa-venus-mars me-2" style="color: #22914f;"></i>
                        Jenis Kelamin
                    </div>
                    <div class="info-value">
                        @if(($guru->jenis_kelamin ?? '') == 'L')
                            <span><i class="fas fa-mars me-1" style="color: #22914f;"></i> Laki-laki</span>
                        @elseif(($guru->jenis_kelamin ?? '') == 'P')
                            <span><i class="fas fa-venus me-1" style="color: #ec489a;"></i> Perempuan</span>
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
                        {{ isset($guru->tanggal_lahir) && $guru->tanggal_lahir ? \Carbon\Carbon::parse($guru->tanggal_lahir)->translatedFormat('d F Y') : '-' }}
                    </div>
                </div>
                
                <div class="info-row">
                    <div class="info-label">
                        <i class="fas fa-location-dot me-2" style="color: #22914f;"></i>
                        Alamat
                    </div>
                    <div class="info-value">{{ $guru->alamat ?? '-' }}</div>
                </div>
                
                <div class="info-row">
                    <div class="info-label">
                        <i class="fas fa-calendar-alt me-2" style="color: #22914f;"></i>
                        Bergabung Sejak
                    </div>
                    <div class="info-value">
                        {{ isset($guru->created_at) && $guru->created_at ? $guru->created_at->translatedFormat('d F Y') : '-' }}
                    </div>
                </div>
                
                <div class="info-row">
                    <div class="info-label">
                        <i class="fas fa-clock me-2" style="color: #22914f;"></i>
                        Terakhir Update
                    </div>
                    <div class="info-value">
                        {{ isset($guru->updated_at) && $guru->updated_at ? $guru->updated_at->translatedFormat('d F Y H:i') : '-' }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // SweetAlert notifications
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
    
    @if(session('warning'))
        Swal.fire({
            icon: 'warning',
            title: 'Peringatan!',
            text: '{{ session('warning') }}',
            confirmButtonColor: '#22914f'
        });
    @endif
</script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endpush
@endsection