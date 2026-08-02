@extends('layouts.app')
@section('title', 'Dashboard Admin')

@section('content')
<style>
    /* ===== RESET & BASE ===== */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    
    /* ===== DASHBOARD WRAPPER ===== */
    .dashboard-wrap {
        animation: fadeUp 0.45s ease;
        padding: 0 4px;
    }
    
    @keyframes fadeUp {
        from {
            opacity: 0;
            transform: translateY(16px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    /* ===== PAGE HEADER ===== */
    .page-header {
        margin-bottom: 28px;
        padding-bottom: 12px;
        border-bottom: 2px solid #e5e7eb;
    }
    
    .page-header h4 {
        font-size: 1.5rem;
        font-weight: 800;
        color: #111928;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .page-header h4 i {
        color: #1a56db;
        font-size: 1.3rem;
    }
    
    .page-header p {
        color: #6b7280;
        font-size: 0.85rem;
        margin: 6px 0 0;
    }
    
    /* ===== STAT CARDS ===== */
    .stats-row {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-bottom: 30px;
    }
    
    @media (max-width: 992px) {
        .stats-row {
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }
    }
    
    @media (max-width: 576px) {
        .stats-row {
            grid-template-columns: 1fr;
            gap: 12px;
        }
    }
    
    /* Card styles dengan warna-warna menarik */
    .stat-card {
        border-radius: 20px;
        padding: 0;
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
        cursor: default;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }
    
    .stat-card.blue {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .stat-card.green {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }
    
    .stat-card.orange {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    }
    
    .stat-card.purple {
        background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
    }
    
    /* Alternatif warna yang lebih cerah */
    .stat-card.blue-v2 {
        background: linear-gradient(135deg, #1c64f2 0%, #1a56db 100%);
    }
    
    .stat-card.green-v2 {
        background: linear-gradient(135deg, #0e9f6e 0%, #057a55 100%);
    }
    
    .stat-card.orange-v2 {
        background: linear-gradient(135deg, #ff5a1f 0%, #d03801 100%);
    }
    
    .stat-card.purple-v2 {
        background: linear-gradient(135deg, #7e3af2 0%, #6c2bd9 100%);
    }
    
    /* Menggunakan warna yang lebih menarik */
    .stat-card.blue {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .stat-card.green {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }
    
    .stat-card.orange {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    }
    
    .stat-card.purple {
        background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
    }
    
    .stat-card-content {
        padding: 24px 20px;
        position: relative;
        z-index: 1;
    }
    
    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200"><path fill="rgba(255,255,255,0.05)" d="M0 0h200v200H0z"/><circle cx="100" cy="100" r="80" fill="rgba(255,255,255,0.05)"/><circle cx="100" cy="100" r="60" fill="rgba(255,255,255,0.03)"/><circle cx="100" cy="100" r="40" fill="rgba(255,255,255,0.02)"/></svg>');
        background-size: cover;
        opacity: 0.3;
    }
    
    .stat-card::after {
        content: '';
        position: absolute;
        right: -20px;
        bottom: -20px;
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.1);
        z-index: 0;
    }
    
    .stat-icon-wrapper {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        position: relative;
        z-index: 1;
    }
    
    .stat-icon-circle {
        width: 55px;
        height: 55px;
        border-radius: 15px;
        background: rgba(255, 255, 255, 0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        color: white;
        backdrop-filter: blur(10px);
    }
    
    .stat-percentage {
        color: rgba(255, 255, 255, 0.8);
        font-size: 0.8rem;
        font-weight: 600;
        background: rgba(255, 255, 255, 0.2);
        padding: 4px 10px;
        border-radius: 20px;
    }
    
    .stat-value {
        font-size: 2.5rem;
        font-weight: 800;
        color: white;
        line-height: 1.2;
        margin-bottom: 8px;
        position: relative;
        z-index: 1;
    }
    
    .stat-label {
        font-size: 0.85rem;
        font-weight: 500;
        color: rgba(255, 255, 255, 0.9);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        position: relative;
        z-index: 1;
    }
    
    .stat-trend {
        margin-top: 12px;
        font-size: 0.7rem;
        color: rgba(255, 255, 255, 0.7);
        display: flex;
        align-items: center;
        gap: 5px;
    }
    
    /* ===== MAIN CONTENT GRID ===== */
    .main-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
        margin-bottom: 30px;
    }
    
    @media (max-width: 992px) {
        .main-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }
    }
    
    /* ===== CHART CARD ===== */
    .chart-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
    }
    
    .chart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 12px;
        border-bottom: 2px solid #e5e7eb;
    }
    
    .chart-header h5 {
        font-size: 1rem;
        font-weight: 700;
        color: #111928;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .chart-header h5 i {
        color: #1a56db;
        font-size: 1rem;
    }
    
    .chart-badge {
        background: #dbeafe;
        color: #1a56db;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
    }
    
    .chart-container {
        position: relative;
        height: 280px;
        width: 100%;
        margin-bottom: 15px;
    }
    
    .chart-legend {
        display: flex;
        justify-content: center;
        gap: 30px;
        padding-top: 15px;
        border-top: 1px solid #e5e7eb;
    }
    
    .legend-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.85rem;
        font-weight: 500;
        color: #374151;
    }
    
    .legend-color {
        width: 12px;
        height: 12px;
        border-radius: 50%;
    }
    
    .legend-color.blue {
        background: #1a56db;
        box-shadow: 0 0 0 2px rgba(26, 86, 219, 0.2);
    }
    
    .legend-color.orange {
        background: #e3a008;
        box-shadow: 0 0 0 2px rgba(227, 160, 8, 0.2);
    }
    
    .chart-total {
        text-align: center;
        margin-top: 12px;
        padding-top: 10px;
    }
    
    .chart-total small {
        color: #6b7280;
        font-size: 0.8rem;
    }
    
    /* ===== INFO CARD ===== */
    .info-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
    }
    
    .info-card h5 {
        font-size: 1rem;
        font-weight: 700;
        color: #111928;
        margin-bottom: 15px;
        padding-bottom: 12px;
        border-bottom: 2px solid #e5e7eb;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .info-card h5 i {
        color: #1a56db;
    }
    
    .info-stats {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
        margin-bottom: 20px;
    }
    
    .info-stat-item {
        text-align: center;
        padding: 12px;
        background: #f9fafb;
        border-radius: 12px;
    }
    
    .info-stat-value {
        font-size: 1.5rem;
        font-weight: 800;
        color: #1a56db;
    }
    
    .info-stat-label {
        font-size: 0.7rem;
        color: #6b7280;
        margin-top: 5px;
    }
    
    .welcome-text {
        color: #6b7280;
        font-size: 0.85rem;
        line-height: 1.6;
        text-align: center;
        padding-top: 15px;
        border-top: 1px solid #e5e7eb;
    }
    
    /* ===== SECTION TITLE ===== */
    .section-title {
        font-size: 1rem;
        font-weight: 700;
        color: #111928;
        margin-bottom: 18px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .section-title i {
        color: #1a56db;
        font-size: 1rem;
    }
    
    /* ===== QUICK ACCESS ===== */
    .quick-grid {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 15px;
        margin-bottom: 30px;
    }
    
    @media (max-width: 992px) {
        .quick-grid {
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
        }
    }
    
    @media (max-width: 576px) {
        .quick-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    
    .quick-btn {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 15px 10px;
        text-align: center;
        text-decoration: none;
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 10px;
    }
    
    .quick-btn:hover {
        transform: translateY(-3px);
        border-color: #1a56db;
        box-shadow: 0 8px 20px rgba(26, 86, 219, 0.12);
        background: #f9fafb;
    }
    
    .quick-icon {
        width: 48px;
        height: 48px;
        background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        transition: transform 0.3s ease;
    }
    
    .quick-btn:hover .quick-icon {
        transform: scale(1.1);
    }
    
    .quick-btn span {
        font-size: 0.8rem;
        font-weight: 600;
        color: #374151;
    }
    
    /* ===== TWO COLUMN LAYOUT ===== */
    .two-col-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 30px;
    }
    
    @media (max-width: 768px) {
        .two-col-grid {
            grid-template-columns: 1fr;
        }
    }
    
    /* ===== PANEL ===== */
    .panel {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        overflow: hidden;
    }
    
    .panel-header {
        padding: 15px 20px;
        background: #f9fafb;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .panel-header h6 {
        font-size: 0.9rem;
        font-weight: 700;
        color: #111928;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .panel-header h6 i {
        color: #1a56db;
    }
    
    .panel-header a {
        font-size: 0.75rem;
        font-weight: 600;
        color: #1a56db;
        text-decoration: none;
        transition: all 0.2s;
    }
    
    .panel-header a:hover {
        text-decoration: underline;
    }
    
    /* ===== TABLES ===== */
    .data-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .data-table th {
        padding: 12px 16px;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #6b7280;
        background: #f9fafb;
        border-bottom: 1px solid #e5e7eb;
        text-align: left;
    }
    
    .data-table td {
        padding: 12px 16px;
        font-size: 0.85rem;
        color: #374151;
        border-bottom: 1px solid #f3f4f6;
    }
    
    .data-table tr:last-child td {
        border-bottom: none;
    }
    
    .data-table tr:hover td {
        background: #f9fafb;
    }
    
    /* ===== BADGES ===== */
    .badge {
        display: inline-flex;
        align-items: center;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
    }
    
    .badge-blue {
        background: #dbeafe;
        color: #1e40af;
    }
    
    .badge-green {
        background: #d1fae5;
        color: #065f46;
    }
    
    .badge-orange {
        background: #fee2e2;
        color: #991b1b;
    }
    
    .badge-purple {
        background: #ede9fe;
        color: #5b21b6;
    }
    
    .badge-teal {
        background: #ccfbf1;
        color: #0f766e;
    }
    
    /* ===== NILAI PROGRESS ===== */
    .nilai-wrapper {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .nilai-value {
        font-weight: 700;
        font-size: 0.85rem;
        min-width: 45px;
    }
    
    .nilai-bar-container {
        flex: 1;
        height: 6px;
        background: #e5e7eb;
        border-radius: 10px;
        overflow: hidden;
    }
    
    .nilai-bar-fill {
        height: 100%;
        border-radius: 10px;
        transition: width 0.3s ease;
    }
    
    /* ===== JADWAL ===== */
    .hari-tabs {
        display: flex;
        gap: 8px;
        padding: 12px 16px;
        border-bottom: 1px solid #e5e7eb;
        background: #f9fafb;
        flex-wrap: wrap;
    }
    
    .hari-tab {
        padding: 6px 18px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        border: 1px solid #e5e7eb;
        background: white;
        color: #6b7280;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    
    .hari-tab:hover {
        border-color: #1a56db;
        color: #1a56db;
        transform: translateY(-1px);
    }
    
    .hari-tab.active {
        background: #1a56db;
        border-color: #1a56db;
        color: white;
    }
    
    .jadwal-list {
        padding: 16px;
        display: flex;
        flex-direction: column;
        gap: 10px;
        max-height: 400px;
        overflow-y: auto;
    }
    
    .jadwal-item {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 12px 16px;
        background: #f9fafb;
        border-radius: 12px;
        transition: all 0.2s ease;
    }
    
    .jadwal-item:hover {
        background: #eff6ff;
        transform: translateX(5px);
    }
    
    .jadwal-time {
        font-weight: 700;
        font-size: 0.8rem;
        color: #1a56db;
        min-width: 100px;
    }
    
    .jadwal-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #1a56db;
        flex-shrink: 0;
    }
    
    .jadwal-info {
        flex: 1;
    }
    
    .jadwal-mapel {
        font-weight: 700;
        font-size: 0.85rem;
        color: #111928;
    }
    
    .jadwal-meta {
        font-size: 0.75rem;
        color: #6b7280;
        margin-top: 3px;
    }
    
    /* ===== EMPTY STATE ===== */
    .empty-state {
        text-align: center;
        padding: 40px 20px;
        color: #9ca3af;
    }
    
    .empty-state i {
        font-size: 2.5rem;
        margin-bottom: 10px;
        opacity: 0.5;
    }
    
    .empty-state p {
        font-size: 0.85rem;
        margin: 0;
    }
    
    /* ===== SCROLLBAR ===== */
    .jadwal-list::-webkit-scrollbar {
        width: 6px;
    }
    
    .jadwal-list::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }
    
    .jadwal-list::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 10px;
    }
    
    .jadwal-list::-webkit-scrollbar-thumb:hover {
        background: #a8a8a8;
    }
</style>

<div class="dashboard-wrap">
    <!-- Page Header -->
    <div class="page-header">
        <h4>
            <i class="fas fa-tachometer-alt"></i>
            Dashboard Administrator
        </h4>
        <p>Selamat datang kembali, <strong>{{ auth()->user()->name ?? 'Administrator' }}</strong> | Sistem Informasi Akademik SMP Negeri 66 Maluku Tengah</p>
    </div>
    
    <!-- Stat Cards dengan Warna Menarik -->
    <div class="stats-row">
        <!-- Total Siswa -->
        <div class="stat-card blue">
            <div class="stat-card-content">
                <div class="stat-icon-wrapper">
                    <div class="stat-icon-circle">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-percentage">
                        <i class="fas fa-chart-line"></i> +12%
                    </div>
                </div>
                <div class="stat-value" data-target="{{ $totalSiswa }}">0</div>
                <div class="stat-label">Total Siswa</div>
                <div class="stat-trend">
                    <i class="fas fa-arrow-up"></i>
                    <span> meningkat dari bulan lalu</span>
                </div>
            </div>
        </div>
        
        <!-- Total Guru -->
        <div class="stat-card green">
            <div class="stat-card-content">
                <div class="stat-icon-wrapper">
                    <div class="stat-icon-circle">
                        <i class="fas fa-chalkboard-user"></i>
                    </div>
                    <div class="stat-percentage">
                        <i class="fas fa-chart-line"></i> +5%
                    </div>
                </div>
                <div class="stat-value" data-target="{{ $totalGuru }}">0</div>
                <div class="stat-label">Total Guru</div>
                <div class="stat-trend">
                    <i class="fas fa-arrow-up"></i>
                    <span> guru profesional</span>
                </div>
            </div>
        </div>
        
        <!-- Total Kelas -->
        <div class="stat-card orange">
            <div class="stat-card-content">
                <div class="stat-icon-wrapper">
                    <div class="stat-icon-circle">
                        <i class="fas fa-building"></i>
                    </div>
                    <div class="stat-percentage">
                        <i class="fas fa-chart-line"></i> +0%
                    </div>
                </div>
                <div class="stat-value" data-target="{{ $totalKelas }}">0</div>
                <div class="stat-label">Total Kelas</div>
                <div class="stat-trend">
                    <i class="fas fa-minus"></i>
                    <span> stabil</span>
                </div>
            </div>
        </div>
        
        <!-- Total Mapel -->
        <div class="stat-card purple">
            <div class="stat-card-content">
                <div class="stat-icon-wrapper">
                    <div class="stat-icon-circle">
                        <i class="fas fa-book"></i>
                    </div>
                    <div class="stat-percentage">
                        <i class="fas fa-chart-line"></i> +8%
                    </div>
                </div>
                <div class="stat-value" data-target="{{ $totalMapel }}">0</div>
                <div class="stat-label">Total Mapel</div>
                <div class="stat-trend">
                    <i class="fas fa-arrow-up"></i>
                    <span> kurikulum merdeka</span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Main Content: Grafik & Info Sistem -->
    <div class="main-grid">
        <!-- Grafik Siswa -->
        <div class="chart-card">
            <div class="chart-header">
                <h5>
                    <i class="fas fa-chart-pie"></i>
                    Grafik Siswa
                </h5>
                <span class="chart-badge">Tahun Ajaran {{ date('Y') }}</span>
            </div>
            <div class="chart-container">
                <canvas id="siswaChart"></canvas>
            </div>
            <div class="chart-legend">
                <div class="legend-item">
                    <div class="legend-color blue"></div>
                    <span>Laki-laki: <strong id="legendLaki">{{ $siswaLaki ?? 0 }}</strong></span>
                </div>
                <div class="legend-item">
                    <div class="legend-color orange"></div>
                    <span>Perempuan: <strong id="legendPerempuan">{{ $siswaPerempuan ?? 0 }}</strong></span>
                </div>
            </div>
            <div class="chart-total">
                <small>
                    <i class="fas fa-users me-1"></i>
                    Total Keseluruhan: <strong>{{ $totalSiswa }}</strong> Siswa
                </small>
            </div>
        </div>
        
        <!-- Informasi Sistem -->
        <div class="info-card">
            <h5>
                <i class="fas fa-info-circle"></i>
                Informasi Sistem
            </h5>
            <div class="info-stats">
                <div class="info-stat-item">
                    <div class="info-stat-value">{{ $totalSiswa }}</div>
                    <div class="info-stat-label">Siswa Terdaftar</div>
                </div>
                <div class="info-stat-item">
                    <div class="info-stat-value">{{ $totalGuru }}</div>
                    <div class="info-stat-label">Guru Aktif</div>
                </div>
                <div class="info-stat-item">
                    <div class="info-stat-value">{{ $totalKelas }}</div>
                    <div class="info-stat-label">Kelas Tersedia</div>
                </div>
                <div class="info-stat-item">
                    <div class="info-stat-value">{{ $totalMapel }}</div>
                    <div class="info-stat-label">Mata Pelajaran</div>
                </div>
            </div>
            <div class="welcome-text">
                <i class="fas fa-check-circle text-success me-1"></i> Sistem siap digunakan<br>
                <i class="fas fa-chart-line me-1 text-primary"></i> Pantau terus perkembangan akademik<br>
                <i class="fas fa-calendar-alt me-1 text-primary"></i> Kelola jadwal dan nilai dengan mudah
            </div>
        </div>
    </div>
    
    <!-- Akses Cepat -->
    <div class="section-title">
        <i class="fas fa-bolt"></i>
        Akses Cepat
    </div>
    <div class="quick-grid">
        <a href="{{ route('admin.siswa.create') }}" class="quick-btn">
            <div class="quick-icon">👨‍🎓</div>
            <span>Tambah Siswa</span>
        </a>
        <a href="{{ route('admin.guru.create') }}" class="quick-btn">
            <div class="quick-icon">👨‍🏫</div>
            <span>Tambah Guru</span>
        </a>
        <a href="{{ route('admin.kelas.create') }}" class="quick-btn">
            <div class="quick-icon">🏛️</div>
            <span>Tambah Kelas</span>
        </a>
        <a href="{{ route('admin.mapel.create') }}" class="quick-btn">
            <div class="quick-icon">📚</div>
            <span>Tambah Mapel</span>
        </a>
        <a href="{{ route('admin.jadwal.create') }}" class="quick-btn">
            <div class="quick-icon">🗓️</div>
            <span>Tambah Jadwal</span>
        </a>
        <a href="{{ route('admin.nilai.create') }}" class="quick-btn">
            <div class="quick-icon">📝</div>
            <span>Input Nilai</span>
        </a>
    </div>
    
    <!-- Data Terbaru -->
    <div class="section-title">
        <i class="fas fa-clock"></i>
        Data Terbaru
    </div>
    <div class="two-col-grid">
        <!-- Siswa Terbaru -->
        <div class="panel">
            <div class="panel-header">
                <h6>
                    <i class="fas fa-user-graduate"></i>
                    Siswa Terbaru
                </h6>
                <a href="{{ route('admin.siswa.index') }}">
                    Lihat Semua <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
            @if($recentSiswa->count())
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Nama Siswa</th>
                            <th>NIS</th>
                            <th>Kelas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentSiswa as $siswa)
                            <tr>
                                <td>
                                    <strong>{{ $siswa->nama }}</strong>
                                </td>
                                <td>
                                    <span class="badge badge-blue">{{ $siswa->nis }}</span>
                                </td>
                                <td>
                                    @if($siswa->kelas)
                                        <span class="badge badge-green">{{ $siswa->kelas->nama_kelas }}</span>
                                    @else
                                        <span class="badge badge-orange">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="empty-state">
                    <i class="fas fa-user-graduate"></i>
                    <p>Belum ada data siswa</p>
                </div>
            @endif
        </div>
        
        <!-- Guru Terbaru -->
        <div class="panel">
            <div class="panel-header">
                <h6>
                    <i class="fas fa-chalkboard-user"></i>
                    Guru Terbaru
                </h6>
                <a href="{{ route('admin.guru.index') }}">
                    Lihat Semua <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
            @if($recentGuru->count())
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Nama Guru</th>
                            <th>NIP</th>
                            <th>Mata Pelajaran</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentGuru as $guru)
                            <tr>
                                <td>
                                    <strong>{{ $guru->nama }}</strong>
                                </td>
                                <td>
                                    <span class="badge badge-purple">{{ $guru->nip }}</span>
                                </td>
                                <td>
                                    <span class="badge badge-teal">{{ $guru->mata_pelajaran }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="empty-state">
                    <i class="fas fa-chalkboard"></i>
                    <p>Belum ada data guru</p>
                </div>
            @endif
        </div>
    </div>
    
    <!-- Nilai Terbaru -->
    <div class="section-title">
        <i class="fas fa-chart-line"></i>
        Nilai Terbaru
    </div>
    <div class="panel" style="margin-bottom: 30px;">
        <div class="panel-header">
            <h6>
                <i class="fas fa-edit"></i>
                Input Nilai Terbaru
            </h6>
            <a href="{{ route('admin.nilai.index') }}">
                Lihat Semua <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>
        @if($recentNilai->count())
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Siswa</th>
                        <th>Mata Pelajaran</th>
                        <th>Semester</th>
                        <th>Nilai Akhir</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentNilai as $nilai)
                        @php
                            $nilaiAngka = $nilai->nilai_akhir ?? 0;
                            $warnaNilai = $nilaiAngka >= 80 ? '#0e9f6e' : ($nilaiAngka >= 60 ? '#e3a008' : '#ef4444');
                            $gradeNilai = $nilaiAngka >= 80 ? 'A' : ($nilaiAngka >= 70 ? 'B' : ($nilaiAngka >= 60 ? 'C' : 'D'));
                        @endphp
                        <tr>
                            <td>
                                <strong>{{ $nilai->siswa->nama ?? '-' }}</strong>
                            </td>
                            <td>{{ $nilai->mapel->nama_mapel ?? '-' }}</td>
                            <td>
                                <span class="badge badge-teal">Semester {{ $nilai->semester }}</span>
                            </td>
                            <td>
                                <div class="nilai-wrapper">
                                    <span class="nilai-value" style="color: {{ $warnaNilai }}">
                                        {{ number_format($nilaiAngka, 1) }}
                                    </span>
                                    <div class="nilai-bar-container">
                                        <div class="nilai-bar-fill" style="width: {{ min($nilaiAngka, 100) }}%; background: {{ $warnaNilai }};"></div>
                                    </div>
                                    <span class="badge" style="background: {{ $warnaNilai }}20; color: {{ $warnaNilai }};">
                                        {{ $gradeNilai }}
                                    </span>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="empty-state">
                <i class="fas fa-chart-simple"></i>
                <p>Belum ada data nilai</p>
            </div>
        @endif
    </div>
    
    <!-- Jadwal Pelajaran -->
    <div class="section-title">
        <i class="fas fa-calendar-week"></i>
        Jadwal Pelajaran
    </div>
    <div class="panel">
        <div class="panel-header">
            <h6>
                <i class="fas fa-clock"></i>
                Jadwal Minggu Ini
            </h6>
            <a href="{{ route('admin.jadwal.index') }}">
                Kelola Jadwal <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>
        
        @php
            $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
            $namaHariInggris = [
                'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa',
                'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat',
                'Saturday' => 'Sabtu'
            ];
            $hariSekarang = $namaHariInggris[\Carbon\Carbon::now()->englishDayOfWeek] ?? 'Senin';
            if (!in_array($hariSekarang, $hariList)) $hariSekarang = 'Senin';
        @endphp
        
        <div class="hari-tabs">
            @foreach($hariList as $hari)
                <button class="hari-tab {{ $hari === $hariSekarang ? 'active' : '' }}"
                        onclick="filterJadwalHari('{{ $hari }}', this)">
                    {{ $hari }}
                </button>
            @endforeach
        </div>
        
        <div class="jadwal-list" id="jadwalListContainer">
            @php
                $jadwalFilter = $jadwalHari->where('hari', $hariSekarang);
            @endphp
            @if($jadwalFilter->count())
                @foreach($jadwalFilter as $jadwal)
                    <div class="jadwal-item">
                        <div class="jadwal-time">
                            <i class="far fa-clock"></i>
                            {{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}
                        </div>
                        <div class="jadwal-dot"></div>
                        <div class="jadwal-info">
                            <div class="jadwal-mapel">{{ $jadwal->mapel->nama_mapel ?? '-' }}</div>
                            <div class="jadwal-meta">
                                <i class="fas fa-building"></i> {{ $jadwal->kelas->nama_kelas ?? '-' }}
                                &nbsp;•&nbsp;
                                <i class="fas fa-user"></i> {{ $jadwal->guru->nama ?? '-' }}
                            </div>
                        </div>
                        <span class="badge badge-blue">{{ $jadwal->hari }}</span>
                    </div>
                @endforeach
            @else
                <div class="empty-state">
                    <i class="fas fa-calendar-times"></i>
                    <p>Tidak ada jadwal untuk hari {{ $hariSekarang }}</p>
                </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    // Data jadwal dari server
    const semuaDataJadwal = @json($jadwalHari);
    
    // Fungsi filter jadwal berdasarkan hari
    function filterJadwalHari(hari, element) {
        // Update active tab
        document.querySelectorAll('.hari-tab').forEach(tab => {
            tab.classList.remove('active');
        });
        element.classList.add('active');
        
        // Filter jadwal
        const jadwalFilter = semuaDataJadwal.filter(jadwal => jadwal.hari === hari);
        const container = document.getElementById('jadwalListContainer');
        
        if (jadwalFilter.length === 0) {
            container.innerHTML = `
                <div class="empty-state">
                    <i class="fas fa-calendar-times"></i>
                    <p>Tidak ada jadwal untuk hari ${hari}</p>
                </div>
            `;
            return;
        }
        
        // Render jadwal
        container.innerHTML = jadwalFilter.map(jadwal => `
            <div class="jadwal-item" style="animation: fadeUp 0.3s ease">
                <div class="jadwal-time">
                    <i class="far fa-clock"></i>
                    ${jadwal.jam_mulai.slice(0,5)} - ${jadwal.jam_selesai.slice(0,5)}
                </div>
                <div class="jadwal-dot"></div>
                <div class="jadwal-info">
                    <div class="jadwal-mapel">${jadwal.mapel?.nama_mapel || '-'}</div>
                    <div class="jadwal-meta">
                        <i class="fas fa-building"></i> ${jadwal.kelas?.nama_kelas || '-'}
                        &nbsp;•&nbsp;
                        <i class="fas fa-user"></i> ${jadwal.guru?.nama || '-'}
                    </div>
                </div>
                <span class="badge badge-blue">${jadwal.hari}</span>
            </div>
        `).join('');
    }
    
    // Animasi counter untuk statistik
    function animateCounter(element, targetValue) {
        let currentValue = 0;
        const steps = 60;
        const increment = targetValue / steps;
        const interval = setInterval(() => {
            currentValue += increment;
            if (currentValue >= targetValue) {
                element.textContent = targetValue;
                clearInterval(interval);
            } else {
                element.textContent = Math.floor(currentValue);
            }
        }, 20);
    }
    
    // Jalankan animasi counter
    document.querySelectorAll('.stat-value[data-target]').forEach(element => {
        const target = parseInt(element.dataset.target) || 0;
        animateCounter(element, target);
    });
    
    // Inisialisasi grafik siswa
    document.addEventListener('DOMContentLoaded', function() {
        // Delay untuk memastikan canvas siap
        setTimeout(function() {
            const canvasElement = document.getElementById('siswaChart');
            if (!canvasElement) {
                console.error('Canvas element tidak ditemukan!');
                return;
            }
            
            // Ambil data dari server
            const jumlahSiswaLaki = parseInt('{{ $siswaLaki ?? 0 }}');
            const jumlahSiswaPerempuan = parseInt('{{ $siswaPerempuan ?? 0 }}');
            
            console.log('Data Grafik - Laki:', jumlahSiswaLaki, 'Perempuan:', jumlahSiswaPerempuan);
            
            // Update legend
            document.getElementById('legendLaki').innerText = jumlahSiswaLaki;
            document.getElementById('legendPerempuan').innerText = jumlahSiswaPerempuan;
            
            // Cek apakah ada data
            if (jumlahSiswaLaki === 0 && jumlahSiswaPerempuan === 0) {
                console.log('Tidak ada data siswa');
                const context = canvasElement.getContext('2d');
                context.fillStyle = '#9ca3af';
                context.font = '14px "Segoe UI", "Plus Jakarta Sans"';
                context.textAlign = 'center';
                canvasElement.width = canvasElement.offsetWidth;
                canvasElement.height = canvasElement.offsetHeight;
                context.fillText('Belum ada data siswa', canvasElement.width / 2, canvasElement.height / 2);
                return;
            }
            
            // Hapus chart sebelumnya jika ada
            if (window.chartSiswa && typeof window.chartSiswa.destroy === 'function') {
                window.chartSiswa.destroy();
            }
            
            // Buat chart baru
            const context = canvasElement.getContext('2d');
            window.chartSiswa = new Chart(context, {
                type: 'doughnut',
                data: {
                    labels: ['Laki-laki', 'Perempuan'],
                    datasets: [{
                        data: [jumlahSiswaLaki, jumlahSiswaPerempuan],
                        backgroundColor: ['#1a56db', '#e3a008'],
                        borderColor: ['#ffffff', '#ffffff'],
                        borderWidth: 3,
                        hoverOffset: 15,
                        cutout: '60%',
                        radius: '90%'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: '#1f2937',
                            titleColor: '#ffffff',
                            bodyColor: '#e5e7eb',
                            borderColor: '#1a56db',
                            borderWidth: 1,
                            callbacks: {
                                label: function(context) {
                                    const label = context.label || '';
                                    const value = context.raw || 0;
                                    const total = jumlahSiswaLaki + jumlahSiswaPerempuan;
                                    const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                    return `${label}: ${value} (${percentage}%)`;
                                }
                            }
                        }
                    },
                    layout: {
                        padding: 10
                    }
                }
            });
            
            console.log('Grafik berhasil dibuat!');
        }, 100);
    });
</script>
@endpush
@endsection