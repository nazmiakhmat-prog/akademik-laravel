@extends('layouts.guru')

@section('title', 'Dashboard Guru')

@section('content')
<style>
    /* ========== FONT ========== */
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');
    * { font-family: 'Poppins', sans-serif; }

    /* ========== GLOBAL STYLE ========== */
    .dashboard-container {
        padding: 0.5rem 0;
    }
    
    /* ========== WELCOME CARD GRADIENT HIJAU ========== */
    .welcome-card {
        background: linear-gradient(135deg, #1a5c2a 0%, #2e8b4a 55%, #4caf70 100%);
        border-radius: 24px;
        padding: 32px 36px;
        margin-bottom: 32px;
        color: white;
        position: relative;
        overflow: hidden;
        box-shadow: 0 15px 35px rgba(26, 92, 42, 0.3);
    }
    
    .welcome-card::before {
        content: '🍃';
        position: absolute;
        right: 20px;
        bottom: 10px;
        font-size: 120px;
        opacity: 0.12;
        pointer-events: none;
    }
    
    .welcome-card::after {
        content: '🌿';
        position: absolute;
        right: 120px;
        top: -20px;
        font-size: 80px;
        opacity: 0.08;
        pointer-events: none;
    }
    
    .welcome-title {
        font-size: 1.85rem;
        font-weight: 800;
        margin-bottom: 0.5rem;
        letter-spacing: -0.01em;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
    }
    
    .welcome-subtitle {
        font-size: 0.95rem;
        opacity: 0.92;
        margin-bottom: 0;
    }
    
    .welcome-date {
        font-size: 0.85rem;
        opacity: 0.8;
        margin-top: 10px;
    }
    
    /* ========== STATISTIC CARDS ========== */
    .stat-card {
        background: white;
        border-radius: 20px;
        padding: 22px 18px;
        transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        height: 100%;
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }
    
    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
    }
    
    .stat-card:nth-child(1)::before { background: linear-gradient(90deg, #2e8b4a, #4caf70); }
    .stat-card:nth-child(2)::before { background: linear-gradient(90deg, #0d9488, #14b8a6); }
    .stat-card:nth-child(3)::before { background: linear-gradient(90deg, #eab308, #facc15); }
    .stat-card:nth-child(4)::before { background: linear-gradient(90deg, #1a5c2a, #2e8b4a); }
    
    .stat-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 30px -12px rgba(0, 0, 0, 0.15);
    }
    
    .stat-icon {
        width: 56px;
        height: 56px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
    }
    
    .stat-number {
        font-size: 34px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.2;
        letter-spacing: -0.02em;
    }
    
    .stat-label {
        font-size: 12px;
        color: #64748b;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-top: 6px;
    }
    
    /* ========== GLASS CARD ========== */
    .glass-card {
        background: white;
        border-radius: 24px;
        overflow: hidden;
        height: 100%;
        transition: all 0.3s;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
        border: 1px solid rgba(255,255,255,0.5);
    }
    
    .glass-card:hover {
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        transform: translateY(-2px);
    }
    
    /* Header Jadwal - Hijau Muda */
    .schedule-header-custom {
        background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
        padding: 18px 24px;
        border-bottom: none;
    }
    
    .schedule-header-custom h5 {
        font-weight: 800;
        font-size: 1.1rem;
        margin: 0;
        color: #065f46;
    }
    
    /* Header Statistik - Hijau Tua Muda */
    .statistik-header-custom {
        background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
        padding: 18px 24px;
        border-bottom: none;
    }
    
    .statistik-header-custom h5 {
        font-weight: 800;
        font-size: 1.1rem;
        margin: 0;
        color: #065f46;
    }
    
    /* Header Aksi Cepat - Hijau Keemasan */
    .action-header-custom {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        padding: 18px 24px;
        border-bottom: none;
    }
    
    .action-header-custom h5 {
        font-weight: 800;
        font-size: 1.1rem;
        margin: 0;
        color: #92400e;
    }
    
    /* Schedule Items */
    .schedule-item {
        padding: 16px 24px;
        border-bottom: 1px solid #f1f5f9;
        transition: all 0.2s;
        background: white;
    }
    
    .schedule-item:last-child {
        border-bottom: none;
    }
    
    .schedule-item:hover {
        background: #f0fdf4;
        padding-left: 28px;
    }
    
    .badge-time {
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        color: #065f46;
        padding: 6px 14px;
        border-radius: 40px;
        font-size: 12px;
        font-weight: 700;
        box-shadow: 0 1px 2px rgba(0,0,0,0.05);
    }
    
    .today-badge {
        background: linear-gradient(135deg, #2e8b4a, #1a5c2a);
        color: white;
        padding: 6px 16px;
        border-radius: 40px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.3px;
        box-shadow: 0 2px 6px rgba(46, 139, 74, 0.3);
    }
    
    /* Quick Action Buttons */
    .quick-action-btn {
        padding: 22px 12px;
        border-radius: 20px;
        transition: all 0.3s ease;
        text-align: center;
        text-decoration: none;
        display: block;
        background: white;
        border: 2px solid transparent;
        position: relative;
        overflow: hidden;
    }
    
    .quick-action-btn:nth-child(1) { border-color: #d1fae5; }
    .quick-action-btn:nth-child(2) { border-color: #d1fae5; }
    .quick-action-btn:nth-child(3) { border-color: #fef3c7; }
    .quick-action-btn:nth-child(4) { border-color: #e0e7ff; }
    
    .quick-action-btn:hover {
        transform: translateY(-6px);
    }
    
    .quick-action-btn:nth-child(1):hover { background: linear-gradient(135deg, #ecfdf5, #d1fae5); box-shadow: 0 12px 20px -12px #2e8b4a; }
    .quick-action-btn:nth-child(2):hover { background: linear-gradient(135deg, #ecfdf5, #d1fae5); box-shadow: 0 12px 20px -12px #2e8b4a; }
    .quick-action-btn:nth-child(3):hover { background: linear-gradient(135deg, #fffbeb, #fef3c7); box-shadow: 0 12px 20px -12px #eab308; }
    .quick-action-btn:nth-child(4):hover { background: linear-gradient(135deg, #eef2ff, #e0e7ff); box-shadow: 0 12px 20px -12px #6366f1; }
    
    /* Statistik Nilai Box */
    .stats-box-lulus {
        background: linear-gradient(135deg, #ecfdf5, #d1fae5);
        padding: 20px;
        border-radius: 20px;
        text-align: center;
        transition: all 0.3s;
        border: 1px solid #a7f3d0;
    }
    
    .stats-box-lulus:hover {
        transform: scale(1.03);
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
    }
    
    .stats-box-tidak {
        background: linear-gradient(135deg, #fef2f2, #fee2e2);
        padding: 20px;
        border-radius: 20px;
        text-align: center;
        transition: all 0.3s;
        border: 1px solid #fecaca;
    }
    
    .stats-box-tidak:hover {
        transform: scale(1.03);
        background: linear-gradient(135deg, #fee2e2, #fecaca);
    }
    
    /* Progress Bar Hijau */
    .progress-custom {
        background: #e2e8f0;
        border-radius: 12px;
        height: 10px;
        overflow: hidden;
    }
    
    .progress-bar-custom {
        background: linear-gradient(90deg, #1a5c2a, #2e8b4a, #4caf70);
        border-radius: 12px;
        height: 100%;
        position: relative;
        animation: shimmer 2s infinite;
        background-size: 200% 100%;
    }
    
    @keyframes shimmer {
        0% { background-position: -100% 0; }
        100% { background-position: 200% 0; }
    }
    
    /* Animasi Fade Up */
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .dashboard-container > * {
        animation: fadeUp 0.5s ease forwards;
        opacity: 0;
    }
    
    .dashboard-container > *:nth-child(1) { animation-delay: 0.1s; }
    .dashboard-container > *:nth-child(2) { animation-delay: 0.2s; }
    .dashboard-container > *:nth-child(3) { animation-delay: 0.3s; }
    .dashboard-container > *:nth-child(4) { animation-delay: 0.4s; }
    
    /* ========== RESPONSIVE ========== */
    @media (max-width: 768px) {
        .welcome-card {
            padding: 20px;
        }
        
        .welcome-title {
            font-size: 1.3rem;
        }
        
        .stat-number {
            font-size: 1.6rem;
        }
        
        .quick-action-btn {
            padding: 16px 8px;
        }
    }
</style>

<div class="dashboard-container">
    <!-- ========== WELCOME CARD GRADIENT HIJAU ========== -->
    <div class="welcome-card">
        <div>
            <h1 class="welcome-title">
                <i class="fas fa-chalkboard-user me-2"></i>
                Selamat Datang, {{ $guru->nama ?? $guru->name ?? 'Guru' }}
            </h1>
            <p class="welcome-subtitle">
                <i class="fas fa-book-open me-1"></i> {{ $guru->mata_pelajaran ?? '-' }} &nbsp;|&nbsp;
                <i class="fas fa-id-card me-1"></i> NIP: {{ $guru->nip ?? '-' }}
            </p>
            <div class="welcome-date">
                <i class="fas fa-calendar-alt me-1"></i>
                {{ now()->translatedFormat('l, d F Y') }}
            </div>
        </div>
    </div>
    
    <!-- ========== STATISTIK CARDS ========== -->
    <div class="row g-4 mb-5">
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-number">{{ $totalJadwal ?? 0 }}</div>
                        <div class="stat-label">Total Jam Mengajar</div>
                    </div>
                    <div class="stat-icon" style="background: linear-gradient(135deg, #d1fae5, #a7f3d0); color: #2e8b4a;">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-number">{{ $totalMapel ?? 0 }}</div>
                        <div class="stat-label">Mata Pelajaran</div>
                    </div>
                    <div class="stat-icon" style="background: linear-gradient(135deg, #d1fae5, #a7f3d0); color: #2e8b4a;">
                        <i class="fas fa-book"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-number">{{ $totalSiswa ?? 0 }}</div>
                        <div class="stat-label">Total Siswa</div>
                    </div>
                    <div class="stat-icon" style="background: linear-gradient(135deg, #fef3c7, #fde68a); color: #eab308;">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-number">{{ $totalNilai ?? 0 }}</div>
                        <div class="stat-label">Nilai Terinput</div>
                    </div>
                    <div class="stat-icon" style="background: linear-gradient(135deg, #e0e7ff, #c7d2fe); color: #4f46e5;">
                        <i class="fas fa-chart-line"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- ========== ROW 2: JADWAL & STATISTIK NILAI ========== -->
    <div class="row g-4 mb-5">
        <!-- Kolom Kiri: Jadwal Hari Ini -->
        <div class="col-lg-6">
            <div class="glass-card">
                <div class="schedule-header-custom d-flex justify-content-between align-items-center">
                    <h5>
                        <i class="fas fa-clock text-success me-2"></i>
                        Jadwal Mengajar Hari Ini
                    </h5>
                    <span class="today-badge">
                        <i class="fas fa-calendar-day me-1"></i>
                        {{ now()->translatedFormat('l') }}
                    </span>
                </div>
                <div>
                    @php
                        $hariIndonesia = now()->translatedFormat('l');
                        $todayJadwal = isset($jadwal) ? $jadwal->filter(function($j) use ($hariIndonesia) {
                            return $j->hari === $hariIndonesia;
                        }) : collect();
                    @endphp
                    
                    @if($todayJadwal->count() > 0)
                        @foreach($todayJadwal as $j)
                        <div class="schedule-item">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                                <div>
                                    <strong class="text-dark fs-6">{{ $j->mapel->nama_mapel ?? $j->mataPelajaran->nama_mapel ?? '-' }}</strong>
                                    <div class="text-muted small mt-1">
                                        <i class="fas fa-building me-1"></i> {{ $j->kelas->nama_kelas ?? '-' }}
                                    </div>
                                </div>
                                <div class="badge-time">
                                    <i class="far fa-clock me-1"></i>
                                    {{ $j->jam_mulai_formatted ?? ($j->jam_mulai ? date('H:i', strtotime($j->jam_mulai)) : '-') }} - 
                                    {{ $j->jam_selesai_formatted ?? ($j->jam_selesai ? date('H:i', strtotime($j->jam_selesai)) : '-') }}
                                </div>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="text-center py-5 px-3">
                            <i class="fas fa-calendar-check fa-3x text-muted mb-3 opacity-50" style="color: #2e8b4a !important;"></i>
                            <p class="text-muted mb-1 fw-semibold">Tidak ada jadwal mengajar hari ini</p>
                            <small class="text-muted">Selamat beristirahat! 🎉</small>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Kolom Kanan: Statistik Nilai -->
        <div class="col-lg-6">
            <div class="glass-card">
                <div class="statistik-header-custom">
                    <h5>
                        <i class="fas fa-chart-pie text-success me-2"></i>
                        Statistik Penilaian
                    </h5>
                </div>
                <div class="p-4">
                    <div class="row g-3 mb-4">
                        <div class="col-6">
                            <div class="stats-box-lulus">
                                <div class="display-6 fw-bold text-success" style="font-size: 2.5rem;">
                                    {{ $statistikKelulusan['lulus'] ?? 0 }}
                                </div>
                                <div class="text-muted small fw-semibold mt-2">
                                    <i class="fas fa-graduation-cap me-1"></i> Siswa Lulus (≥70)
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stats-box-tidak">
                                <div class="display-6 fw-bold text-danger" style="font-size: 2.5rem;">
                                    {{ $statistikKelulusan['tidak_lulus'] ?? 0 }}
                                </div>
                                <div class="text-muted small fw-semibold mt-2">
                                    <i class="fas fa-exclamation-triangle me-1"></i> Tidak Lulus (&lt;70)
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    @php
                        $totalNilaiCount = ($statistikKelulusan['lulus'] ?? 0) + ($statistikKelulusan['tidak_lulus'] ?? 0);
                        $persenLulus = $totalNilaiCount > 0 ? round(($statistikKelulusan['lulus'] ?? 0) / $totalNilaiCount * 100) : 0;
                    @endphp
                    
                    <div class="mt-3">
                        <div class="d-flex justify-content-between small mb-2 fw-semibold">
                            <span><i class="fas fa-chart-line me-1"></i> Tingkat Kelulusan</span>
                            <span class="text-success fw-bold">{{ $persenLulus }}%</span>
                        </div>
                        <div class="progress-custom">
                            <div class="progress-bar-custom" style="width: {{ $persenLulus }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- ========== QUICK ACTIONS ========== -->
    <div class="glass-card">
        <div class="action-header-custom">
            <h5>
                <i class="fas fa-bolt text-warning me-2"></i>
                Aksi Cepat
            </h5>
        </div>
        <div class="p-4">
            <div class="row g-3">
                <div class="col-md-3 col-6">
                    <a href="{{ route('guru.jadwal') }}" class="quick-action-btn">
                        <div style="color: #2e8b4a; font-size: 2rem; margin-bottom: 12px;">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <div class="fw-bold text-dark">Lihat Jadwal</div>
                        <small class="text-muted d-block mt-1">Jadwal mengajar</small>
                    </a>
                </div>
                <div class="col-md-3 col-6">
                    <a href="{{ route('guru.nilai.index') }}" class="quick-action-btn">
                        <div style="color: #2e8b4a; font-size: 2rem; margin-bottom: 12px;">
                            <i class="fas fa-star"></i>
                        </div>
                        <div class="fw-bold text-dark">Input Nilai</div>
                        <small class="text-muted d-block mt-1">Kelola nilai siswa</small>
                    </a>
                </div>
                <div class="col-md-3 col-6">
                    <a href="{{ route('guru.absensi.index') }}" class="quick-action-btn">
                        <div style="color: #eab308; font-size: 2rem; margin-bottom: 12px;">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="fw-bold text-dark">Absensi</div>
                        <small class="text-muted d-block mt-1">Rekap kehadiran</small>
                    </a>
                </div>
                <div class="col-md-3 col-6">
                    <a href="{{ route('guru.siswa.index') }}" class="quick-action-btn">
                        <div style="color: #4f46e5; font-size: 2rem; margin-bottom: 12px;">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="fw-bold text-dark">Data Siswa</div>
                        <small class="text-muted d-block mt-1">Lihat data siswa</small>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Animasi tambahan untuk elemen yang muncul
        const statCards = document.querySelectorAll('.stat-card');
        statCards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            setTimeout(() => {
                card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, 100 + (index * 80));
        });
    });
</script>
@endpush