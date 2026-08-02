@extends('layouts.app')

@section('title', 'Laporan Jadwal')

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
    }

    .page-header::before {
        content: '📅';
        position: absolute;
        right: 20px;
        bottom: 10px;
        font-size: 60px;
        opacity: 0.08;
    }

    .page-header h2 {
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .page-header p {
        margin: 0;
        opacity: 0.85;
        font-size: 0.9rem;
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
    }

    .card-custom .form-control:focus,
    .card-custom .form-select:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    /* ============================================================
       DROPDOWN WITH INPUT
       ============================================================ */
    .dropdown-wrapper {
        position: relative;
    }

    .dropdown-wrapper .form-control {
        padding-right: 35px;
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

    .stat-card.kelas .stat-icon {
        background: #d1fae5;
        color: #059669;
    }

    .stat-card.guru .stat-icon {
        background: #fef3c7;
        color: #d97706;
    }

    .stat-card.mapel .stat-icon {
        background: #cffafe;
        color: #0891b2;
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
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #475569;
        padding: 10px 14px;
        border-bottom: 2px solid #e2e8f0;
        text-align: center;
    }

    .table tbody td {
        padding: 10px 14px;
        font-size: 0.85rem;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
        text-align: center;
    }

    .table tbody tr:hover td {
        background: #f8fafc;
    }

    /* ============================================================
       MATRIX TABLE
       ============================================================ */
    .matrix-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.85rem;
    }

    .matrix-table th {
        background: #f1f5f9;
        padding: 12px 14px;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        color: #475569;
        border: 1px solid #e2e8f0;
        text-align: center;
    }

    .matrix-table td {
        padding: 10px 14px;
        border: 1px solid #e2e8f0;
        text-align: center;
        vertical-align: middle;
        min-height: 50px;
    }

    .matrix-table .jam-cell {
        background: #f8fafc;
        font-weight: 700;
        color: #1e293b;
        width: 80px;
    }

    .matrix-table .jadwal-cell {
        font-size: 0.8rem;
    }

    .matrix-table .jadwal-cell .mapel-name {
        font-weight: 700;
        color: #1e293b;
    }

    .matrix-table .jadwal-cell .guru-name {
        font-size: 0.7rem;
        color: #64748b;
    }

    .matrix-table .jadwal-cell .kelas-name {
        font-size: 0.7rem;
        color: #64748b;
    }

    .matrix-table .empty-cell {
        color: #cbd5e1;
        font-size: 0.8rem;
    }

    /* ============================================================
       BADGE
       ============================================================ */
    .badge-status {
        padding: 4px 14px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
        display: inline-block;
    }

    .badge-status.aktif {
        background: #dcfce7;
        color: #15803d;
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

        .matrix-table {
            font-size: 0.75rem;
        }

        .matrix-table th,
        .matrix-table td {
            padding: 6px 8px;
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
            padding: 6px 8px;
            font-size: 0.75rem;
        }
    }
</style>

<!-- ================================================================
PAGE HEADER
================================================================ -->
<div class="page-header">
    <h2>
        <i class="fas fa-calendar-alt me-2"></i>Laporan Jadwal
    </h2>
    <p>Jadwal pelajaran per kelas, jadwal mengajar guru, dan rekap jam mengajar</p>
</div>

<!-- ================================================================
FILTER
================================================================ -->
<div class="card-custom mb-4">
    <form method="GET" action="{{ route('admin.laporan.jadwal') }}" id="filterForm">
        <div class="row g-3">
            <!-- KELAS -->
            <div class="col-md-3">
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

            <!-- GURU - Dengan Input Text + Dropdown -->
            <div class="col-md-3">
                <label for="guru_id">Guru</label>
                <div class="dropdown-wrapper">
                    <input type="text" 
                           name="guru_nama" 
                           class="form-control" 
                           id="guruInput"
                           value="{{ request('guru_nama', '') }}" 
                           placeholder="Cari atau ketik nama guru"
                           autocomplete="off">
                    <button type="button" class="dropdown-toggle-btn" onclick="toggleDropdown('guruDropdown')">
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div class="dropdown-options" id="guruDropdown">
                        <div class="dropdown-item" style="font-weight:700; color:#6b7280; cursor:default; border-bottom:1px solid #e5e7eb;">
                            <i class="fas fa-chalkboard-user me-1"></i> Daftar Guru
                        </div>
                        @if(isset($guruList) && count($guruList) > 0)
                            @foreach($guruList as $guru)
                                <div class="dropdown-item {{ request('guru_nama') == $guru->nama ? 'active' : '' }}" 
                                     onclick="selectGuru('{{ addslashes($guru->nama) }}', '{{ $guru->id }}')">
                                    {{ $guru->nama }}
                                    <small style="color:#94a3b8; font-size:0.7rem;">({{ $guru->mata_pelajaran ?? '-' }})</small>
                                </div>
                            @endforeach
                        @else
                            <div class="dropdown-item" style="color:#94a3b8; cursor:default;">
                                <i class="fas fa-exclamation-circle me-1"></i> Tidak ada data guru
                            </div>
                        @endif
                    </div>
                    <input type="hidden" name="guru_id" id="guruId" value="{{ request('guru_id', '') }}">
                </div>
            </div>

            <!-- HARI - Sampai Sabtu -->
            <div class="col-md-2">
                <label for="hari">Hari</label>
                <select name="hari" id="hari" class="form-select">
                    <option value="">Semua Hari</option>
                    <option value="Senin" {{ request('hari') == 'Senin' ? 'selected' : '' }}>Senin</option>
                    <option value="Selasa" {{ request('hari') == 'Selasa' ? 'selected' : '' }}>Selasa</option>
                    <option value="Rabu" {{ request('hari') == 'Rabu' ? 'selected' : '' }}>Rabu</option>
                    <option value="Kamis" {{ request('hari') == 'Kamis' ? 'selected' : '' }}>Kamis</option>
                    <option value="Jumat" {{ request('hari') == 'Jumat' ? 'selected' : '' }}>Jumat</option>
                    <option value="Sabtu" {{ request('hari') == 'Sabtu' ? 'selected' : '' }}>Sabtu</option>
                </select>
            </div>

            <!-- TOMBOL FILTER & RESET -->
            <div class="col-md-4">
                <label>&nbsp;</label>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary" style="border-radius:10px; flex:1;">
                        <i class="fas fa-search"></i> Filter
                    </button>
                    <a href="{{ route('admin.laporan.jadwal') }}" class="btn btn-outline-secondary" style="border-radius:10px;">
                        <i class="fas fa-redo"></i> Reset
                    </a>
                    <a href="{{ route('admin.laporan.jadwal.pdf', request()->query()) }}" 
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
STATISTIK CARD
================================================================ -->
<div class="row g-4 mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="stat-card total">
            <div class="stat-icon">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <div class="stat-title">Total Jadwal</div>
            <div class="stat-number">{{ $totalJadwal ?? 0 }}</div>
            <span class="stat-sub">Semua jadwal</span>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="stat-card kelas">
            <div class="stat-icon">
                <i class="fas fa-building"></i>
            </div>
            <div class="stat-title">Kelas Terisi</div>
            <div class="stat-number">{{ $totalKelasTerisi ?? 0 }}</div>
            <span class="stat-sub">Kelas dengan jadwal</span>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="stat-card guru">
            <div class="stat-icon">
                <i class="fas fa-chalkboard-user"></i>
            </div>
            <div class="stat-title">Guru Mengajar</div>
            <div class="stat-number">{{ $totalGuruMengajar ?? 0 }}</div>
            <span class="stat-sub">Guru aktif mengajar</span>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="stat-card mapel">
            <div class="stat-icon">
                <i class="fas fa-book"></i>
            </div>
            <div class="stat-title">Mata Pelajaran</div>
            <div class="stat-number">{{ $totalMapelJadwal ?? 0 }}</div>
            <span class="stat-sub">Mapel dijadwalkan</span>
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
                Distribusi Jadwal per Hari
            </h5>
            <div class="chart-wrapper">
                <canvas id="hariChart"></canvas>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card-custom">
            <h5>
                <i class="fas fa-chart-bar me-2" style="color:#2563eb;"></i>
                Jumlah Jadwal per Kelas
            </h5>
            <div class="chart-wrapper">
                <canvas id="kelasChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- ================================================================
MATRIKS JADWAL KELAS (Jika ada filter kelas)
================================================================ -->
@if(request('kelas_id') && isset($matrixJadwal) && count($matrixJadwal) > 0)
    <div class="table-card mb-4">
        <div class="table-header">
            <h4>
                <i class="fas fa-table me-2" style="color:#2563eb;"></i>
                Matriks Jadwal Kelas
            </h4>
            <span>
                @php
                    $kelasNama = isset($kelasList) ? $kelasList->firstWhere('id', request('kelas_id'))->nama_kelas ?? '-' : '-';
                @endphp
                Kelas: <strong>{{ $kelasNama }}</strong>
            </span>
        </div>
        <div class="table-responsive">
            <table class="matrix-table">
                <thead>
                    <tr>
                        <th style="width:80px;">Jam</th>
                        <th>Senin</th>
                        <th>Selasa</th>
                        <th>Rabu</th>
                        <th>Kamis</th>
                        <th>Jumat</th>
                        <th>Sabtu</th>
                    </tr>
                </thead>
                <tbody>
                    @php 
                        $jamList = ['07:00', '07:45', '08:30', '09:15', '10:00', '10:45', '11:30', '12:15', '13:00', '13:45', '14:30'];
                    @endphp

                    @foreach($jamList as $jam)
                        <tr>
                            <td class="jam-cell">{{ $jam }}</td>

                            @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $hari)
                                @php 
                                    $jadwalJam = isset($matrixJadwal[$hari]) ? $matrixJadwal[$hari]->firstWhere('jam_mulai', $jam) : null;
                                @endphp

                                <td>
                                    @if($jadwalJam)
                                        <div class="jadwal-cell">
                                            <div class="mapel-name">{{ $jadwalJam->mapel->nama_mapel ?? '-' }}</div>
                                            <div class="guru-name">{{ $jadwalJam->guru->nama ?? '-' }}</div>
                                        </div>
                                    @else
                                        <span class="empty-cell">-</span>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif

<!-- ================================================================
DATA JADWAL
================================================================ -->
<div class="table-card">
    <div class="table-header">
        <h4>
            <i class="fas fa-list me-2" style="color:#2563eb;"></i>
            Daftar Jadwal
        </h4>
        <span>Total: <strong>{{ isset($jadwal) ? $jadwal->count() : 0 }}</strong> jadwal</span>
    </div>

    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th style="width:50px;">No</th>
                    <th style="width:100px;">Kelas</th>
                    <th>Mata Pelajaran</th>
                    <th style="width:150px;">Guru</th>
                    <th style="width:80px;">Hari</th>
                    <th style="width:80px;">Jam Mulai</th>
                    <th style="width:80px;">Jam Selesai</th>
                </tr>
            </thead>
            <tbody>
                @if(isset($jadwal) && $jadwal->count() > 0)
                    @foreach($jadwal as $index => $j)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><strong>{{ $j->kelas->nama_kelas ?? '-' }}</strong></td>
                            <td><strong>{{ $j->mapel->nama_mapel ?? '-' }}</strong></td>
                            <td>{{ $j->guru->nama ?? '-' }}</td>
                            <td><span class="badge-status aktif">{{ $j->hari ?? '-' }}</span></td>
                            <td>{{ $j->jam_mulai ? \Carbon\Carbon::parse($j->jam_mulai)->format('H:i') : '-' }}</td>
                            <td>{{ $j->jam_selesai ? \Carbon\Carbon::parse($j->jam_selesai)->format('H:i') : '-' }}</td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="7" class="text-center py-4" style="color:#94a3b8;">
                            <i class="fas fa-calendar-times fa-2x d-block mb-2 opacity-25"></i>
                            Belum ada data jadwal yang ditemukan
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>

    <!-- PAGINATION -->
    <div class="pagination-wrapper">
        <span class="info">
            @if(isset($jadwal) && $jadwal->count() > 0)
                Menampilkan 
                @if(method_exists($jadwal, 'firstItem'))
                    {{ $jadwal->firstItem() }} sampai {{ $jadwal->lastItem() }}
                @else
                    1 sampai {{ $jadwal->count() }}
                @endif
                dari {{ isset($totalJadwal) ? $totalJadwal : $jadwal->count() }} data
            @else
                Menampilkan 0 dari 0 data
            @endif
        </span>

        @if(isset($jadwal) && method_exists($jadwal, 'links') && $jadwal->hasPages())
            <div class="pagination-links">
                {{ $jadwal->appends(request()->query())->links() }}
            </div>
        @else
            <div class="pagination-links">
                <nav>
                    <ul style="margin:0; display:flex; gap:4px; list-style:none; padding:0; align-items:center; flex-wrap:wrap;">
                        <li class="disabled">
                            <span class="page-link"><i class="fas fa-chevron-left"></i></span>
                        </li>
                        
                        @php
                            $totalPages = isset($totalJadwal) ? ceil($totalJadwal / 10) : 1;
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
    // FUNGSI GURU DROPDOWN
    // ============================================================
    function toggleDropdown(dropdownId) {
        const dropdown = document.getElementById(dropdownId);
        const isOpen = dropdown.classList.contains('show');
        
        document.querySelectorAll('.dropdown-options').forEach(el => {
            el.classList.remove('show');
        });
        
        if (!isOpen) {
            dropdown.classList.add('show');
        }
    }

    function selectGuru(nama, id) {
        document.getElementById('guruInput').value = nama;
        document.getElementById('guruId').value = id;
        document.getElementById('guruDropdown').classList.remove('show');
        document.getElementById('filterForm').submit();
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

    // Submit form saat tekan Enter pada input guru
    document.getElementById('guruInput').addEventListener('keypress', function(e) {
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
    // CHART 1: DISTRIBUSI JADWAL PER HARI (DOUGHNUT)
    // ============================================================
    document.addEventListener('DOMContentLoaded', function() {
        @php
            $hariData = [];
            $hariLabels = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            $hariColors = ['#2563eb', '#3b82f6', '#60a5fa', '#93c5fd', '#1e40af', '#1d4ed8'];
            
            if (isset($jadwalPerHari) && count($jadwalPerHari) > 0) {
                foreach($hariLabels as $h) {
                    $hariData[] = $jadwalPerHari[$h] ?? 0;
                }
            } else {
                $hariData = [5, 6, 4, 5, 3, 2];
            }
        @endphp

        const hariLabels = @json($hariLabels);
        const hariValues = @json($hariData);
        const hariColors = @json($hariColors);

        const ctx1 = document.getElementById('hariChart');
        if (ctx1) {
            new Chart(ctx1.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: hariLabels,
                    datasets: [{
                        data: hariValues,
                        backgroundColor: hariColors,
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
                                    return context.label + ': ' + context.parsed + ' jadwal (' + percentage + '%)';
                                }
                            }
                        }
                    },
                    cutout: '55%'
                }
            });
        }

        // ============================================================
        // CHART 2: JUMLAH JADWAL PER KELAS (BAR)
        // ============================================================
        @php
            $kelasChartLabels = [];
            $kelasChartData = [];
            
            if (isset($jadwalPerKelas) && count($jadwalPerKelas) > 0) {
                foreach($jadwalPerKelas as $item) {
                    $kelasChartLabels[] = $item['kelas'];
                    $kelasChartData[] = $item['jumlah'];
                }
            } else {
                // Fallback data
                $kelasChartLabels = ['VII A', 'VII B', 'VIII A', 'VIII B', 'IX A', 'IX B'];
                $kelasChartData = [8, 7, 9, 6, 8, 5];
            }
        @endphp

        const kelasLabels = @json($kelasChartLabels);
        const kelasValues = @json($kelasChartData);
        const kelasColors = ['#2563eb', '#3b82f6', '#60a5fa', '#93c5fd', '#1e40af', '#1d4ed8'];

        const ctx2 = document.getElementById('kelasChart');
        if (ctx2) {
            new Chart(ctx2.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: kelasLabels,
                    datasets: [{
                        label: 'Jumlah Jadwal',
                        data: kelasValues,
                        backgroundColor: kelasColors.slice(0, kelasLabels.length),
                        borderColor: kelasColors.slice(0, kelasLabels.length).map(c => c),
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
                                    return context.parsed.y + ' jadwal';
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1,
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
                                    size: 10
                                }
                            }
                        }
                    }
                }
            });
        }
    });
</script>
@endpush