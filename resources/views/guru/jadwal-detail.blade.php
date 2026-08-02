@extends('layouts.guru')

@section('title', 'Detail Jadwal Mengajar')

@section('content')
<style>
    /* ========== HEADER STYLES - GREEN THEME ========== */
    .page-header {
        background: linear-gradient(135deg, #1a5c38 0%, #22914f 100%);
        border-radius: 20px;
        padding: 24px 32px;
        margin-bottom: 32px;
        color: white;
        position: relative;
        overflow: hidden;
    }
    
    .page-header::before {
        content: '📋';
        position: absolute;
        right: 20px;
        bottom: 10px;
        font-size: 80px;
        opacity: 0.1;
    }
    
    .page-header h1 {
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 8px;
    }
    
    .page-header p {
        opacity: 0.9;
        margin-bottom: 0;
    }
    
    /* ========== DETAIL CARD STYLES - GREEN THEME ========== */
    .detail-card {
        background: white;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        margin-bottom: 24px;
    }
    
    .detail-card-header {
        background: linear-gradient(135deg, #f0fdf4 0%, #d1fae5 100%);
        padding: 16px 24px;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .detail-card-header h3 {
        font-size: 1.1rem;
        font-weight: 700;
        margin: 0;
        color: #1a5c38;
    }
    
    .detail-card-header h3 i {
        color: #22914f;
        margin-right: 8px;
    }
    
    .detail-card-body {
        padding: 24px;
    }
    
    /* ========== INFO ROW STYLES - GREEN THEME ========== */
    .info-row {
        display: flex;
        padding: 12px 0;
        border-bottom: 1px solid #f1f5f9;
    }
    
    .info-row:last-child {
        border-bottom: none;
    }
    
    .info-label {
        width: 160px;
        font-weight: 600;
        color: #64748b;
        font-size: 0.85rem;
    }
    
    .info-label i {
        color: #22914f;
    }
    
    .info-value {
        flex: 1;
        color: #1e293b;
        font-size: 0.9rem;
    }
    
    /* ========== BADGE STYLES - GREEN THEME ========== */
    .badge-hari {
        display: inline-flex;
        align-items: center;
        padding: 6px 14px;
        border-radius: 30px;
        font-size: 0.8rem;
        font-weight: 600;
    }
    
    /* Semua badge hari menggunakan warna hijau yang konsisten */
    .badge-senin { background: #d1fae5; color: #065f46; }
    .badge-selasa { background: #d1fae5; color: #065f46; }
    .badge-rabu { background: #d1fae5; color: #065f46; }
    .badge-kamis { background: #d1fae5; color: #065f46; }
    .badge-jumat { background: #d1fae5; color: #065f46; }
    .badge-sabtu { background: #d1fae5; color: #065f46; }
    
    .badge-kelas {
        background: #d1fae5;
        color: #065f46;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        display: inline-block;
    }
    
    .badge-guru {
        background: #d1fae5;
        color: #065f46;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        display: inline-block;
    }
    
    /* ========== TIMELINE STYLES - GREEN THEME ========== */
    .timeline {
        margin-top: 20px;
    }
    
    .timeline-item {
        display: flex;
        margin-bottom: 16px;
    }
    
    .timeline-time {
        width: 100px;
        font-weight: 700;
        color: #22914f;
    }
    
    .timeline-time i {
        color: #22914f;
    }
    
    .timeline-content {
        flex: 1;
        padding-left: 20px;
        border-left: 2px solid #d1fae5;
    }
    
    .timeline-title {
        font-weight: 600;
        color: #1a5c38;
        margin-bottom: 4px;
    }
    
    .timeline-desc {
        font-size: 0.8rem;
        color: #64748b;
    }
    
    /* ========== BUTTON STYLES - GREEN THEME ========== */
    .btn-back {
        background: rgba(255, 255, 255, 0.2);
        color: white;
        border: 1px solid rgba(255, 255, 255, 0.3);
        padding: 8px 20px;
        border-radius: 12px;
        font-weight: 500;
        transition: all 0.2s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-back:hover {
        background: rgba(255, 255, 255, 0.3);
        color: white;
        transform: translateY(-2px);
    }
    
    /* ========== ALERT STYLES - GREEN THEME ========== */
    .alert-info {
        background: #d1fae5;
        border: none;
        color: #065f46;
        border-radius: 12px;
    }
    
    .alert-info i {
        color: #22914f;
    }
    
    /* ========== RESPONSIVE ========== */
    @media (max-width: 768px) {
        .page-header {
            padding: 20px;
        }
        
        .page-header h1 {
            font-size: 1.3rem;
        }
        
        .info-row {
            flex-direction: column;
            gap: 8px;
        }
        
        .info-label {
            width: 100%;
        }
        
        .timeline-item {
            flex-direction: column;
        }
        
        .timeline-time {
            margin-bottom: 8px;
        }
        
        .timeline-content {
            padding-left: 12px;
            margin-left: 20px;
        }
    }
</style>

<div class="container-fluid">
    <!-- Header Section -->
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h1>
                    <i class="fas fa-calendar-alt me-2"></i>Detail Jadwal Mengajar
                </h1>
                <p>Informasi lengkap jadwal mengajar</p>
            </div>
            <div>
                <a href="{{ route('guru.jadwal') }}" class="btn-back">
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                </a>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-lg-8">
            <!-- Informasi Utama -->
            <div class="detail-card">
                <div class="detail-card-header">
                    <h3>
                        <i class="fas fa-info-circle"></i>
                        Informasi Jadwal
                    </h3>
                </div>
                <div class="detail-card-body">
                    <div class="info-row">
                        <div class="info-label">
                            <i class="fas fa-calendar-day me-2"></i>
                            Hari
                        </div>
                        <div class="info-value">
                            <span class="badge-hari badge-senin">
                                <i class="fas fa-calendar-day me-1"></i>
                                {{ $jadwal->hari }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="info-row">
                        <div class="info-label">
                            <i class="fas fa-clock me-2"></i>
                            Waktu
                        </div>
                        <div class="info-value">
                            <strong>{{ $jadwal->jam_mulai_formatted ?? ($jadwal->jam_mulai ? date('H:i', strtotime($jadwal->jam_mulai)) : '-') }}</strong>
                            s/d
                            <strong>{{ $jadwal->jam_selesai_formatted ?? ($jadwal->jam_selesai ? date('H:i', strtotime($jadwal->jam_selesai)) : '-') }}</strong>
                            <span class="text-muted ms-2">
                                <i class="fas fa-hourglass-half me-1"></i>
                                @php
                                    $start = strtotime($jadwal->jam_mulai);
                                    $end = strtotime($jadwal->jam_selesai);
                                    $diff = ($end - $start) / 3600;
                                    echo number_format($diff, 1) . ' jam';
                                @endphp
                            </span>
                        </div>
                    </div>
                    
                    <div class="info-row">
                        <div class="info-label">
                            <i class="fas fa-book me-2"></i>
                            Mata Pelajaran
                        </div>
                        <div class="info-value">
                            <strong>{{ $jadwal->mapel->nama_mapel ?? $jadwal->mataPelajaran->nama_mapel ?? '-' }}</strong>
                            @if(($jadwal->mapel->kode_mapel ?? $jadwal->mataPelajaran->kode_mapel ?? false))
                                <br>
                                <small class="text-muted">Kode: {{ $jadwal->mapel->kode_mapel ?? $jadwal->mataPelajaran->kode_mapel }}</small>
                            @endif
                            @if(($jadwal->mapel->jam_per_minggu ?? $jadwal->mataPelajaran->jam_per_minggu ?? false))
                                <br>
                                <small class="text-muted">Jam per Minggu: {{ $jadwal->mapel->jam_per_minggu ?? $jadwal->mataPelajaran->jam_per_minggu }} JP</small>
                            @endif
                        </div>
                    </div>
                    
                    <div class="info-row">
                        <div class="info-label">
                            <i class="fas fa-building me-2"></i>
                            Kelas
                        </div>
                        <div class="info-value">
                            <span class="badge-kelas">
                                <i class="fas fa-users me-1"></i>
                                {{ $jadwal->kelas->nama_kelas ?? '-' }}
                            </span>
                            <br>
                            <small class="text-muted mt-1 d-block">
                                <i class="fas fa-chair me-1"></i>
                                Kapasitas: {{ $jadwal->kelas->kapasitas ?? '-' }} siswa
                            </small>
                        </div>
                    </div>
                    
                    <div class="info-row">
                        <div class="info-label">
                            <i class="fas fa-chalkboard-user me-2"></i>
                            Guru Pengajar
                        </div>
                        <div class="info-value">
                            <span class="badge-guru">
                                <i class="fas fa-user-check me-1"></i>
                                {{ $jadwal->guru->nama ?? $guru->nama ?? '-' }}
                            </span>
                            @if(($jadwal->guru->nip ?? $guru->nip ?? false))
                                <br>
                                <small class="text-muted">NIP: {{ $jadwal->guru->nip ?? $guru->nip }}</small>
                            @endif
                        </div>
                    </div>
                    
                    <div class="info-row">
                        <div class="info-label">
                            <i class="fas fa-calendar-alt me-2"></i>
                            Status Jadwal
                        </div>
                        <div class="info-value">
                            <span class="badge" style="background: #d1fae5; color: #065f46; padding: 5px 12px; border-radius: 12px;">
                                <i class="fas fa-check-circle me-1"></i>
                                Aktif - Semester {{ now()->month <= 6 ? 'Genap' : 'Ganjil' }} {{ now()->year }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <!-- Informasi Guru -->
            <div class="detail-card">
                <div class="detail-card-header">
                    <h3>
                        <i class="fas fa-user-graduate"></i>
                        Informasi Guru
                    </h3>
                </div>
                <div class="detail-card-body">
                    <div class="info-row">
                        <div class="info-label">
                            <i class="fas fa-user me-2"></i>
                            Nama
                        </div>
                        <div class="info-value">
                            <strong>{{ $guru->nama ?? $jadwal->guru->nama ?? '-' }}</strong>
                        </div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">
                            <i class="fas fa-id-card me-2"></i>
                            NIP
                        </div>
                        <div class="info-value">
                            {{ $guru->nip ?? $jadwal->guru->nip ?? '-' }}
                        </div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">
                            <i class="fas fa-book-open me-2"></i>
                            Mata Pelajaran
                        </div>
                        <div class="info-value">
                            {{ $guru->mata_pelajaran ?? $jadwal->guru->mata_pelajaran ?? '-' }}
                        </div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">
                            <i class="fas fa-phone me-2"></i>
                            No. Telepon
                        </div>
                        <div class="info-value">
                            {{ $guru->no_hp ?? $jadwal->guru->no_hp ?? '-' }}
                        </div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">
                            <i class="fas fa-envelope me-2"></i>
                            Email
                        </div>
                        <div class="info-value">
                            {{ $guru->email ?? auth()->user()->email ?? $jadwal->guru->email ?? '-' }}
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Informasi Kelas -->
            <div class="detail-card">
                <div class="detail-card-header">
                    <h3>
                        <i class="fas fa-school"></i>
                        Detail Kelas
                    </h3>
                </div>
                <div class="detail-card-body">
                    <div class="info-row">
                        <div class="info-label">
                            <i class="fas fa-tag me-2"></i>
                            Nama Kelas
                        </div>
                        <div class="info-value">
                            <strong>{{ $jadwal->kelas->nama_kelas ?? '-' }}</strong>
                        </div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">
                            <i class="fas fa-layer-group me-2"></i>
                            Tingkat
                        </div>
                        <div class="info-value">
                            Kelas {{ $jadwal->kelas->tingkat ?? '-' }}
                        </div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">
                            <i class="fas fa-users me-2"></i>
                            Jumlah Siswa
                        </div>
                        <div class="info-value">
                            {{ $jadwal->kelas->siswa_count ?? ($jadwal->kelas->siswa ? $jadwal->kelas->siswa->count() : 0) }} siswa
                        </div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">
                            <i class="fas fa-chair me-2"></i>
                            Kapasitas Maksimal
                        </div>
                        <div class="info-value">
                            {{ $jadwal->kelas->kapasitas ?? '-' }} siswa
                        </div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">
                            <i class="fas fa-chalkboard me-2"></i>
                            Ruangan
                        </div>
                        <div class="info-value">
                            Ruang Kelas {{ $jadwal->kelas->tingkat ?? '-' }}{{ $jadwal->kelas->nama_kelas ?? '' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Timeline / Catatan -->
    <div class="detail-card">
        <div class="detail-card-header">
            <h3>
                <i class="fas fa-clock"></i>
                Waktu Pelaksanaan
            </h3>
        </div>
        <div class="detail-card-body">
            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-time">
                        <i class="fas fa-hourglass-start me-1"></i> Mulai
                    </div>
                    <div class="timeline-content">
                        <div class="timeline-title">{{ $jadwal->jam_mulai_formatted ?? ($jadwal->jam_mulai ? date('H:i', strtotime($jadwal->jam_mulai)) : '-') }} WIB</div>
                        <div class="timeline-desc">Waktu mulai pelajaran dimulai</div>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-time">
                        <i class="fas fa-hourglass-end me-1"></i> Selesai
                    </div>
                    <div class="timeline-content">
                        <div class="timeline-title">{{ $jadwal->jam_selesai_formatted ?? ($jadwal->jam_selesai ? date('H:i', strtotime($jadwal->jam_selesai)) : '-') }} WIB</div>
                        <div class="timeline-desc">Waktu selesai pelajaran berakhir</div>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-time">
                        <i class="fas fa-clock me-1"></i> Durasi
                    </div>
                    <div class="timeline-content">
                        <div class="timeline-title">
                            @php
                                $start = strtotime($jadwal->jam_mulai);
                                $end = strtotime($jadwal->jam_selesai);
                                $diff = ($end - $start) / 60;
                                $hours = floor($diff / 60);
                                $minutes = $diff % 60;
                                echo $hours . ' jam ' . $minutes . ' menit';
                            @endphp
                        </div>
                        <div class="timeline-desc">Total waktu pelajaran berlangsung</div>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-time">
                        <i class="fas fa-calendar-week me-1"></i> Hari
                    </div>
                    <div class="timeline-content">
                        <div class="timeline-title">Setiap Hari {{ $jadwal->hari }}</div>
                        <div class="timeline-desc">Jadwal rutin mingguan</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Catatan Penting -->
    <div class="alert alert-info">
        <i class="fas fa-info-circle me-2"></i>
        <strong>Informasi Penting:</strong> Jadwal dapat berubah sewaktu-waktu sesuai kebijakan sekolah. Pastikan untuk selalu mengecek jadwal secara berkala.
    </div>
    
    <!-- Tombol Aksi Tambahan -->
    <div class="d-flex gap-2 justify-content-end mb-4">
        <a href="{{ route('guru.jadwal') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar Jadwal
        </a>
        <button onclick="window.print()" class="btn" style="background: #d1fae5; color: #065f46;">
            <i class="fas fa-print me-2"></i>Cetak Detail
        </button>
    </div>
</div>

<script>
    // Notifikasi dengan SweetAlert
    @if(session('success'))
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                timer: 3000,
                showConfirmButton: false,
                confirmButtonColor: '#22914f'
            });
        } else {
            alert('{{ session('success') }}');
        }
    @endif
    
    @if(session('error'))
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: '{{ session('error') }}',
                timer: 3000,
                showConfirmButton: false,
                confirmButtonColor: '#22914f'
            });
        } else {
            alert('Error: {{ session('error') }}');
        }
    @endif
    
    @if(session('warning'))
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'warning',
                title: 'Peringatan!',
                text: '{{ session('warning') }}',
                timer: 3000,
                showConfirmButton: false,
                confirmButtonColor: '#22914f'
            });
        } else {
            alert('Warning: {{ session('warning') }}');
        }
    @endif
</script>
@endsection