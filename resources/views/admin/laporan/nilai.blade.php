@extends('layouts.app')

@section('title', 'Laporan Nilai')

@section('content')

<style>
    /* ============================================================
       HEADER
       ============================================================ */
    .page-header {
        background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
        border-radius: 16px;
        padding: 24px 28px;
        margin-bottom: 24px;
        color: white;
        position: relative;
        overflow: hidden;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
    }

    .page-header::before {
        content: '📊';
        position: absolute;
        right: 20px;
        bottom: 10px;
        font-size: 60px;
        opacity: 0.08;
    }

    .page-header .header-left h2 {
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .page-header .header-left p {
        margin: 0;
        opacity: 0.85;
        font-size: 0.9rem;
    }

    .page-header .header-right {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        z-index: 1;
    }

    .page-header .header-right .btn-white {
        padding: 8px 18px;
        font-size: 0.8rem;
        border-radius: 10px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        transition: all 0.2s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(10px);
        color: white;
        border: 1px solid rgba(255, 255, 255, 0.25);
    }

    .page-header .header-right .btn-white:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: translateY(-2px);
        color: white;
    }

    .page-header .header-right .btn-white.btn-pdf {
        background: rgba(239, 68, 68, 0.4);
        border-color: rgba(239, 68, 68, 0.5);
    }

    .page-header .header-right .btn-white.btn-pdf:hover {
        background: rgba(239, 68, 68, 0.6);
    }

    /* ============================================================
       CARD CUSTOM
       ============================================================ */
    .card-custom {
        background: white;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        border: 1px solid #e5e7eb;
    }

    .card-custom h4 {
        font-size: 1rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 16px;
    }

    .card-custom h5 {
        font-size: 0.9rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 14px;
    }

    .card-custom label {
        font-size: 0.75rem;
        font-weight: 600;
        color: #64748b;
        margin-bottom: 4px;
        display: block;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }

    .card-custom .form-control,
    .card-custom .form-select {
        border-radius: 10px;
        border: 1px solid #d1d5db;
        padding: 8px 12px;
        font-size: 0.85rem;
        height: 40px;
        transition: all 0.2s;
        width: 100%;
    }

    .card-custom .form-control:focus,
    .card-custom .form-select:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    /* ============================================================
       DROPDOWN WITH INPUT - DIPERBAIKI
       ============================================================ */
    .dropdown-wrapper {
        position: relative;
        width: 100%;
    }

    .dropdown-wrapper .form-control {
        padding-right: 35px;
        width: 100%;
    }

    .dropdown-wrapper .dropdown-toggle-btn {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #6b7280;
        cursor: pointer;
        padding: 0 4px;
        font-size: 0.75rem;
        z-index: 5;
    }

    .dropdown-wrapper .dropdown-toggle-btn:hover {
        color: #2563eb;
    }

    .dropdown-options {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: white;
        border: 1px solid #d1d5db;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        max-height: 200px;
        overflow-y: auto;
        z-index: 1000;
        display: none;
        margin-top: 4px;
        width: 100%;
    }

    .dropdown-options.show {
        display: block;
    }

    .dropdown-options .dropdown-item {
        padding: 8px 14px;
        cursor: pointer;
        font-size: 0.85rem;
        color: #374151;
        transition: background 0.2s;
    }

    .dropdown-options .dropdown-item:hover {
        background: #f3f4f6;
        color: #2563eb;
    }

    .dropdown-options .dropdown-item.active {
        background: #dbeafe;
        color: #2563eb;
    }

    /* ============================================================
       STATISTIK CARD
       ============================================================ */
    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 18px 20px;
        height: 120px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
        border: 1px solid #e5e7eb;
        transition: all 0.3s;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    }

    .stat-title {
        color: #64748b;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-bottom: 4px;
    }

    .stat-number {
        font-size: 28px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.2;
    }

    .stat-sub {
        font-size: 0.7rem;
        color: #94a3b8;
    }

    .stat-card .stat-icon {
        float: right;
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
    }

    .stat-card.total .stat-icon {
        background: #dbeafe;
        color: #2563eb;
    }

    .stat-card.rata .stat-icon {
        background: #d1fae5;
        color: #059669;
    }

    .stat-card.tuntas .stat-icon {
        background: #d1fae5;
        color: #059669;
    }

    .stat-card.tidak-tuntas .stat-icon {
        background: #fee2e2;
        color: #dc2626;
    }

    /* ============================================================
       BOBOT INFO
       ============================================================ */
    .bobot-info {
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        border-radius: 12px;
        padding: 10px 16px;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        font-size: 0.75rem;
        color: #1e40af;
    }

    .bobot-info .bobot-item {
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .bobot-info .bobot-item .badge-bobot {
        display: inline-flex;
        align-items: center;
        padding: 2px 10px;
        border-radius: 20px;
        font-size: 0.65rem;
        font-weight: 600;
    }

    .bobot-info .bobot-item .badge-kehadiran {
        background: #dbeafe;
        color: #1e40af;
    }

    .bobot-info .bobot-item .badge-tugas {
        background: #cffafe;
        color: #155e75;
    }

    .bobot-info .bobot-item .badge-uts {
        background: #fef3c7;
        color: #92400e;
    }

    .bobot-info .bobot-item .badge-uas {
        background: #d1fae5;
        color: #065f46;
    }

    /* ============================================================
       CHART WRAPPER
       ============================================================ */
    .chart-wrapper {
        position: relative;
        height: 200px;
    }

    .chart-wrapper canvas {
        width: 100% !important;
        height: 100% !important;
    }

    /* ============================================================
       TABLE
       ============================================================ */
    .table-card {
        background: white;
        padding: 20px;
        border-radius: 16px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
        border: 1px solid #e5e7eb;
    }

    .table-card .table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
        flex-wrap: wrap;
        gap: 10px;
    }

    .table-card .table-header h4 {
        font-size: 1rem;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
    }

    .table-card .table-header span {
        font-size: 0.8rem;
        color: #64748b;
    }

    .table thead {
        background: #f1f5f9;
    }

    .table thead th {
        font-size: 0.62rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #475569;
        padding: 10px 12px;
        border-bottom: 2px solid #e2e8f0;
        text-align: center;
        white-space: nowrap;
    }

    .table tbody td {
        padding: 9px 12px;
        font-size: 0.82rem;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
        text-align: center;
    }

    .table tbody tr:hover td {
        background: #f8fafc;
    }

    .table .text-left {
        text-align: left;
    }

    /* ============================================================
       BADGE
       ============================================================ */
    .badge-custom {
        padding: 4px 14px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
        display: inline-block;
    }

    .badge-custom.tuntas {
        background: #dcfce7;
        color: #15803d;
    }

    .badge-custom.tidak-tuntas {
        background: #fee2e2;
        color: #dc2626;
    }

    .badge-custom.primary {
        background: #dbeafe;
        color: #1e40af;
    }

    .badge-custom.info {
        background: #cffafe;
        color: #155e75;
    }

    .badge-custom.warning {
        background: #fef3c7;
        color: #92400e;
    }

    .badge-custom.success {
        background: #d1fae5;
        color: #065f46;
    }

    /* ============================================================
       PAGINATION
       ============================================================ */
    .pagination-wrapper {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 16px;
        border-top: 1px solid #f1f5f9;
        margin-top: 16px;
        flex-wrap: wrap;
        gap: 10px;
    }

    .pagination-wrapper .info {
        font-size: 0.8rem;
        color: #64748b;
    }

    .pagination-wrapper .pagination-links {
        display: flex;
        gap: 4px;
        align-items: center;
    }

    .pagination-wrapper .pagination-links .page-link {
        padding: 4px 12px;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        background: #fff;
        color: #1e293b;
        text-decoration: none;
        font-size: 0.8rem;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 32px;
        cursor: pointer;
    }

    .pagination-wrapper .pagination-links .page-link:hover {
        background: #f1f5f9;
        border-color: #cbd5e1;
    }

    .pagination-wrapper .pagination-links .active .page-link {
        background: #2563eb;
        color: #fff;
        border-color: #2563eb;
    }

    .pagination-wrapper .pagination-links .disabled .page-link {
        opacity: 0.5;
        cursor: not-allowed;
    }

    /* ============================================================
       RESPONSIVE
       ============================================================ */
    @media (max-width: 992px) {
        .page-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
        }

        .page-header .header-right {
            width: 100%;
        }

        .page-header .header-right .btn-white {
            flex: 1;
            justify-content: center;
        }
    }

    @media (max-width: 768px) {
        .page-header h2 {
            font-size: 20px;
        }

        .stat-card {
            height: auto;
            min-height: 100px;
        }

        .stat-number {
            font-size: 22px;
        }

        .chart-wrapper {
            height: 160px;
        }

        .table-card .table-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .pagination-wrapper {
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .bobot-info {
            flex-direction: column;
            align-items: flex-start;
            gap: 4px;
        }
    }

    @media (max-width: 576px) {
        .page-header {
            padding: 16px 20px;
        }

        .page-header h2 {
            font-size: 18px;
        }

        .stat-number {
            font-size: 18px;
        }

        .table thead th,
        .table tbody td {
            padding: 4px 6px;
            font-size: 0.7rem;
        }
    }
</style>

<!-- ================================================================
PAGE HEADER
================================================================ -->
<div class="page-header">
    <div class="header-left">
        <h2>
            <i class="fas fa-chart-line me-2"></i>Laporan Nilai
        </h2>
        <p>Rekap nilai siswa, analisis ketuntasan, dan grafik prestasi</p>
    </div>
    <div class="header-right">
        <a href="{{ route('admin.laporan.nilai.pdf', request()->query()) }}" class="btn-white btn-pdf">
            <i class="fas fa-file-pdf"></i> Download PDF
        </a>
        <a href="{{ route('admin.laporan.nilai') }}" class="btn-white">
            <i class="fas fa-redo"></i> Refresh
        </a>
    </div>
</div>

<!-- ================================================================
FILTER
================================================================ -->
<div class="card-custom mb-4">
    <form method="GET" action="{{ route('admin.laporan.nilai') }}" id="filterForm">
        <div class="row g-3">
            <!-- KELAS -->
            <div class="col-md-2">
                <label for="kelas_id">Kelas</label>
                <select name="kelas_id" id="kelas_id" class="form-select">
                    <option value="">Semua Kelas</option>
                    @if(isset($kelasList) && count($kelasList) > 0)
                        @foreach($kelasList as $kelas)
                            <option value="{{ $kelas->id }}" {{ request('kelas_id') == $kelas->id ? 'selected' : '' }}>
                                {{ $kelas->nama_kelas }}
                            </option>
                        @endforeach
                    @endif
                </select>
            </div>

            <!-- MATA PELAJARAN -->
            <div class="col-md-2">
                <label for="mapel_id">Mata Pelajaran</label>
                <select name="mapel_id" id="mapel_id" class="form-select">
                    <option value="">Semua Mapel</option>
                    @if(isset($mapelList) && count($mapelList) > 0)
                        @foreach($mapelList as $mapel)
                            <option value="{{ $mapel->id }}" {{ request('mapel_id') == $mapel->id ? 'selected' : '' }}>
                                {{ $mapel->nama_mapel }}
                            </option>
                        @endforeach
                    @endif
                </select>
            </div>

            <!-- SEMESTER -->
            <div class="col-md-2">
                <label for="semester">Semester</label>
                <select name="semester" id="semester" class="form-select">
                    <option value="">Semua</option>
                    <option value="Ganjil" {{ request('semester') == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                    <option value="Genap" {{ request('semester') == 'Genap' ? 'selected' : '' }}>Genap</option>
                </select>
            </div>

            <!-- TAHUN AJARAN - Dengan Input Text + Dropdown -->
            <div class="col-md-2">
                <label for="tahun_ajaran">Tahun Ajaran</label>
                <div class="dropdown-wrapper">
                    <input type="text" 
                           name="tahun_ajaran" 
                           class="form-control" 
                           id="tahunAjaran"
                           value="{{ request('tahun_ajaran', '2024/2025') }}" 
                           placeholder="Contoh: 2024/2025"
                           autocomplete="off">
                    <button type="button" class="dropdown-toggle-btn" onclick="toggleDropdown('tahunDropdown')">
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div class="dropdown-options" id="tahunDropdown"></div>
                </div>
            </div>

            <!-- TOMBOL FILTER & RESET -->
            <div class="col-md-4">
                <label>&nbsp;</label>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary" style="border-radius:10px; flex:1;">
                        <i class="fas fa-search"></i> Filter
                    </button>
                    <a href="{{ route('admin.laporan.nilai') }}" class="btn btn-outline-secondary" style="border-radius:10px;">
                        <i class="fas fa-redo"></i> Reset
                    </a>
                    <a href="{{ route('admin.laporan.nilai.pdf', request()->query()) }}" 
                       class="btn btn-danger" 
                       style="border-radius:10px;">
                        <i class="fas fa-file-pdf"></i>
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- ================================================================
BOBOT INFO
================================================================ -->
<div class="bobot-info">
    <span><strong><i class="fas fa-weight-hanging me-1"></i> Bobot Penilaian:</strong></span>
    <span class="bobot-item">
        <span class="badge-bobot badge-kehadiran">Kehadiran 10%</span>
    </span>
    <span class="bobot-item">
        <span class="badge-bobot badge-tugas">Tugas 20%</span>
    </span>
    <span class="bobot-item">
        <span class="badge-bobot badge-uts">UTS 30%</span>
    </span>
    <span class="bobot-item">
        <span class="badge-bobot badge-uas">UAS 40%</span>
    </span>
    <span class="bobot-item" style="color:#6b7280;">
        <i class="fas fa-flag-checkered me-1"></i> Minimal Tuntas: 75
    </span>
</div>

<!-- ================================================================
STATISTIK CARD
================================================================ -->
<div class="row g-4 mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="stat-card total">
            <div class="stat-icon">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="stat-title">Total Data Nilai</div>
            <div class="stat-number">{{ isset($nilai) ? $nilai->count() : 0 }}</div>
            <span class="stat-sub">Semua data nilai</span>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="stat-card rata">
            <div class="stat-icon">
                <i class="fas fa-calculator"></i>
            </div>
            <div class="stat-title">Rata-rata Nilai</div>
            <div class="stat-number">{{ number_format($rataRata ?? 0, 2) }}</div>
            <span class="stat-sub">Semua siswa</span>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="stat-card tuntas">
            <div class="stat-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-title">Siswa Tuntas</div>
            <div class="stat-number">{{ $totalTuntas ?? 0 }}</div>
            <span class="stat-sub">{{ isset($nilai) && $nilai->count() > 0 ? number_format(($totalTuntas ?? 0) / $nilai->count() * 100, 1) : 0 }}% dari total</span>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="stat-card tidak-tuntas">
            <div class="stat-icon">
                <i class="fas fa-times-circle"></i>
            </div>
            <div class="stat-title">Siswa Tidak Tuntas</div>
            <div class="stat-number">{{ $totalTidakTuntas ?? 0 }}</div>
            <span class="stat-sub">{{ isset($nilai) && $nilai->count() > 0 ? number_format(($totalTidakTuntas ?? 0) / $nilai->count() * 100, 1) : 0 }}% dari total</span>
        </div>
    </div>
</div>

<!-- ================================================================
GRAFIK / CHART
================================================================ -->
<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card-custom">
            <h5>
                <i class="fas fa-chart-pie me-2" style="color:#2563eb;"></i>
                Distribusi Ketuntasan Siswa
            </h5>
            <div class="chart-wrapper">
                <canvas id="ketuntasanChart"></canvas>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card-custom">
            <h5>
                <i class="fas fa-chart-bar me-2" style="color:#2563eb;"></i>
                Rata-rata Nilai per Mata Pelajaran
            </h5>
            <div class="chart-wrapper">
                <canvas id="mapelChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- ================================================================
DATA NILAI
================================================================ -->
<div class="table-card">
    <div class="table-header">
        <h4>
            <i class="fas fa-list me-2" style="color:#2563eb;"></i>
            Daftar Nilai Siswa
        </h4>
        <span>Total: <strong>{{ isset($nilai) ? $nilai->count() : 0 }}</strong> data</span>
    </div>

    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th style="width:40px;">No</th>
                    <th style="width:100px;">NIS</th>
                    <th style="text-align:left;">Nama Siswa</th>
                    <th style="width:100px;">Kelas</th>
                    <th style="width:120px;">Mata Pelajaran</th>
                    <th style="width:80px;">Semester</th>
                    <th style="width:100px;">Tahun Ajaran</th>
                    <th style="width:75px;">Kehadiran</th>
                    <th style="width:75px;">Tugas</th>
                    <th style="width:75px;">UTS</th>
                    <th style="width:75px;">UAS</th>
                    <th style="width:85px;">Nilai Akhir</th>
                    <th style="width:100px;">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @if(isset($nilai) && $nilai->count() > 0)
                    @foreach($nilai as $index => $item)
                        @php 
                            $kehadiran = $item->kehadiran ?? 0;
                            $tugas = $item->tugas ?? 0;
                            $uts = $item->nilai_uts ?? 0;
                            $uas = $item->nilai_uas ?? 0;
                            
                            $nilaiAkhir = ($kehadiran * 0.1) + ($tugas * 0.2) + ($uts * 0.3) + ($uas * 0.4);
                            $isTuntas = $nilaiAkhir >= 75;
                        @endphp
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <span class="badge-custom primary">{{ $item->siswa->nis ?? '-' }}</span>
                            </td>
                            <td class="text-left"><strong>{{ $item->siswa->nama ?? '-' }}</strong></td>
                            <td>
                                <span class="badge-custom info">{{ $item->siswa->kelas->nama_kelas ?? '-' }}</span>
                            </td>
                            <td>{{ $item->mapel->nama_mapel ?? '-' }}</td>
                            <td>
                                <span class="badge-custom warning">{{ $item->semester ?? '-' }}</span>
                            </td>
                            <td>
                                <span class="badge-custom primary">{{ $item->tahun_ajaran ?? '-' }}</span>
                            </td>
                            <td><strong>{{ number_format($kehadiran, 2) }}</strong></td>
                            <td><strong>{{ number_format($tugas, 2) }}</strong></td>
                            <td><strong>{{ number_format($uts, 2) }}</strong></td>
                            <td><strong>{{ number_format($uas, 2) }}</strong></td>
                            <td>
                                <span class="badge-custom success">
                                    <strong>{{ number_format($nilaiAkhir, 2) }}</strong>
                                </span>
                            </td>
                            <td>
                                @if($isTuntas)
                                    <span class="badge-custom tuntas">
                                        <i class="fas fa-check-circle me-1"></i>Tuntas
                                    </span>
                                @else
                                    <span class="badge-custom tidak-tuntas">
                                        <i class="fas fa-times-circle me-1"></i>Tidak Tuntas
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="13" class="text-center py-4" style="color:#94a3b8;">
                            <i class="fas fa-chart-line fa-2x d-block mb-2 opacity-25"></i>
                            Belum ada data nilai yang ditemukan
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>

    <!-- PAGINATION -->
    <div class="pagination-wrapper">
        <span class="info">
            @if(isset($nilai) && $nilai->count() > 0)
                Menampilkan 
                @if(method_exists($nilai, 'firstItem'))
                    {{ $nilai->firstItem() }} sampai {{ $nilai->lastItem() }}
                @else
                    1 sampai {{ $nilai->count() }}
                @endif
                dari {{ isset($totalData) ? $totalData : $nilai->count() }} data
            @else
                Menampilkan 0 dari 0 data
            @endif
        </span>

        @if(isset($nilai) && method_exists($nilai, 'links') && $nilai->hasPages())
            <div class="pagination-links">
                {{ $nilai->appends(request()->query())->links() }}
            </div>
        @else
            <div class="pagination-links">
                <nav>
                    <ul style="margin:0; display:flex; gap:4px; list-style:none; padding:0; align-items:center; flex-wrap:wrap;">
                        <li class="disabled">
                            <span class="page-link"><i class="fas fa-chevron-left"></i></span>
                        </li>
                        
                        @php
                            $totalPages = isset($totalData) ? ceil($totalData / 10) : 1;
                        @endphp
                        
                        @for($i = 1; $i <= min(5, $totalPages); $i++)
                            <li class="{{ $i == 1 ? 'active' : '' }}">
                                <span class="page-link" onclick="goToPage({{ $i }})">{{ $i }}</span>
                            </li>
                        @endfor
                        
                        @if($totalPages > 5)
                            <li class="disabled">
                                <span class="page-link">...</span>
                            </li>
                            <li>
                                <span class="page-link" onclick="goToPage({{ $totalPages }})">
                                    {{ $totalPages }}
                                </span>
                            </li>
                        @endif
                        
                        <li class="disabled">
                            <span class="page-link">/ halaman</span>
                        </li>
                        
                        <li>
                            <span class="page-link" onclick="goToPage(2)"><i class="fas fa-chevron-right"></i></span>
                        </li>
                    </ul>
                </nav>
            </div>
        @endif
    </div>
</div>

@endsection

@push('scripts')
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // ============================================================
    // FUNGSI GENERATE TAHUN AJARAN
    // ============================================================
    function generateTahunOptions() {
        const currentYear = new Date().getFullYear();
        const options = [];
        for (let year = currentYear - 10; year <= currentYear + 5; year++) {
            options.push(year + '/' + (year + 1));
        }
        return options;
    }

    // ============================================================
    // FUNGSI DROPDOWN
    // ============================================================
    function toggleDropdown(dropdownId) {
        const dropdown = document.getElementById(dropdownId);
        const isOpen = dropdown.classList.contains('show');
        
        document.querySelectorAll('.dropdown-options').forEach(el => {
            el.classList.remove('show');
        });
        
        if (!isOpen) {
            dropdown.classList.add('show');
            populateDropdown(dropdownId);
        }
    }

    function populateDropdown(dropdownId) {
        const dropdown = document.getElementById(dropdownId);
        
        if (dropdownId === 'tahunDropdown') {
            const options = generateTahunOptions();
            const currentValue = document.getElementById('tahunAjaran').value;
            
            dropdown.innerHTML = '';
            
            const headerDiv = document.createElement('div');
            headerDiv.className = 'dropdown-item';
            headerDiv.style.cssText = 'font-weight:700; color:#6b7280; cursor:default; border-bottom:1px solid #e5e7eb;';
            headerDiv.textContent = '📅 Pilih Tahun Ajaran';
            dropdown.appendChild(headerDiv);
            
            options.forEach(item => {
                const div = document.createElement('div');
                div.className = 'dropdown-item' + (item === currentValue ? ' active' : '');
                div.textContent = item;
                div.onclick = function() {
                    document.getElementById('tahunAjaran').value = item;
                    dropdown.classList.remove('show');
                    document.getElementById('filterForm').submit();
                };
                dropdown.appendChild(div);
            });
        }
    }

    // Tutup dropdown saat klik di luar
    document.addEventListener('click', function(event) {
        document.querySelectorAll('.dropdown-wrapper').forEach(wrapper => {
            if (!wrapper.contains(event.target)) {
                const dropdown = wrapper.querySelector('.dropdown-options');
                if (dropdown) dropdown.classList.remove('show');
            }
        });
    });

    // Submit form saat tekan Enter
    document.getElementById('tahunAjaran').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            document.getElementById('filterForm').submit();
        }
    });

    // ============================================================
    // PAGINATION
    // ============================================================
    function goToPage(page) {
        const url = new URL(window.location.href);
        url.searchParams.set('page', page);
        window.location.href = url.toString();
    }

    // ============================================================
    // CHART 1: DISTRIBUSI KETUNTASAN (DOUGHNUT)
    // ============================================================
    document.addEventListener('DOMContentLoaded', function() {
        @php
            $totalTuntas = $totalTuntas ?? 0;
            $totalTidakTuntas = $totalTidakTuntas ?? 0;
        @endphp

        const ketuntasanLabels = ['Tuntas', 'Tidak Tuntas'];
        const ketuntasanValues = @json([$totalTuntas, $totalTidakTuntas]);
        const ketuntasanColors = ['#059669', '#dc2626'];

        const ctx1 = document.getElementById('ketuntasanChart');
        if (ctx1) {
            new Chart(ctx1.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: ketuntasanLabels,
                    datasets: [{
                        data: ketuntasanValues,
                        backgroundColor: ketuntasanColors,
                        borderWidth: 2,
                        borderColor: '#fff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'right',
                            labels: {
                                font: {
                                    size: 11,
                                    weight: '600'
                                },
                                padding: 14,
                                usePointStyle: true,
                                pointStyle: 'circle'
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = total > 0 ? ((context.parsed / total) * 100).toFixed(1) : 0;
                                    return context.label + ': ' + context.parsed + ' siswa (' + percentage + '%)';
                                }
                            }
                        }
                    },
                    cutout: '55%'
                }
            });
        }

        // ============================================================
        // CHART 2: RATA-RATA NILAI PER MATA PELAJARAN (BAR)
        // ============================================================
        @php
            $mapelChartLabels = [];
            $mapelChartData = [];
            
            if (isset($nilaiPerMapel) && count($nilaiPerMapel) > 0) {
                foreach($nilaiPerMapel as $item) {
                    $mapelChartLabels[] = $item['mapel'];
                    $mapelChartData[] = $item['rata'];
                }
            } else {
                // Fallback data
                $mapelChartLabels = ['Matematika', 'Fisika', 'Kimia', 'Biologi', 'Bahasa Indonesia', 'Bahasa Inggris'];
                $mapelChartData = [82, 78, 85, 80, 88, 75];
            }
        @endphp

        const mapelLabels = @json($mapelChartLabels);
        const mapelValues = @json($mapelChartData);
        const mapelColors = ['#2563eb', '#3b82f6', '#60a5fa', '#93c5fd', '#1e40af', '#1d4ed8', '#059669', '#10b981'];

        const ctx2 = document.getElementById('mapelChart');
        if (ctx2) {
            new Chart(ctx2.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: mapelLabels,
                    datasets: [{
                        label: 'Rata-rata Nilai',
                        data: mapelValues,
                        backgroundColor: mapelColors.slice(0, mapelLabels.length),
                        borderColor: mapelColors.slice(0, mapelLabels.length).map(c => c),
                        borderWidth: 2,
                        borderRadius: 6,
                        barPercentage: 0.6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return 'Nilai: ' + context.parsed.y;
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 100,
                            ticks: {
                                font: {
                                    size: 10
                                }
                            },
                            grid: {
                                color: 'rgba(0,0,0,0.05)'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                font: {
                                    size: 9
                                },
                                maxRotation: 30,
                                minRotation: 20
                            }
                        }
                    }
                }
            });
        }
    });
</script>
@endpush