@extends('layouts.guru')

@section('title', 'Rekap Nilai Siswa - SIAKAD')

@push('styles')
<style>
    /* ============================================
       CUSTOM STYLES FOR REKAP NILAI PAGE
    ============================================ */
    .page-header {
        background: linear-gradient(135deg, #1a5c38, #22914f);
        border-radius: 20px;
        padding: 24px 30px;
        margin-bottom: 28px;
        color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        box-shadow: 0 4px 20px rgba(26, 92, 56, 0.3);
    }

    .page-header h4 {
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .page-header h4 i {
        font-size: 1.5rem;
        opacity: 0.9;
    }

    .page-header .badge-guru {
        background: rgba(255, 255, 255, 0.2);
        padding: 8px 18px;
        border-radius: 40px;
        font-weight: 500;
        font-size: 0.9rem;
        backdrop-filter: blur(10px);
    }

    /* ===== FILTER SECTION ===== */
    .filter-section {
        background: white;
        border-radius: 16px;
        padding: 20px 24px;
        margin-bottom: 24px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
        border: 1px solid #eef2f6;
    }

    .filter-section .form-label {
        font-weight: 600;
        font-size: 0.85rem;
        color: #475569;
        margin-bottom: 4px;
    }

    .filter-section .form-select,
    .filter-section .form-control {
        border-radius: 10px;
        border: 1.5px solid #e2e8f0;
        padding: 8px 14px;
        font-size: 0.9rem;
        transition: all 0.2s;
        background-color: #f8fafc;
    }

    .filter-section .form-select:focus,
    .filter-section .form-control:focus {
        border-color: #22914f;
        box-shadow: 0 0 0 4px rgba(34, 145, 79, 0.15);
        background-color: white;
    }

    .filter-section .btn-filter {
        background: linear-gradient(135deg, #1a5c38, #22914f);
        color: white;
        border: none;
        border-radius: 10px;
        padding: 8px 28px;
        font-weight: 600;
        transition: all 0.2s;
        margin-top: 20px;
    }

    .filter-section .btn-filter:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 16px rgba(26, 92, 56, 0.35);
    }

    .filter-section .btn-filter:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }

    .filter-section .btn-reset {
        background: #f1f5f9;
        color: #475569;
        border: none;
        border-radius: 10px;
        padding: 8px 20px;
        font-weight: 600;
        margin-top: 20px;
        transition: all 0.2s;
    }

    .filter-section .btn-reset:hover {
        background: #e2e8f0;
    }

    /* ===== STATS CARD ===== */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }

    .stat-card {
        background: white;
        border-radius: 14px;
        padding: 16px 20px;
        border: 1px solid #eef2f6;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        transition: all 0.2s;
    }

    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
    }

    .stat-card .stat-label {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #94a3b8;
        font-weight: 600;
    }

    .stat-card .stat-value {
        font-size: 1.6rem;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.2;
    }

    .stat-card .stat-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
    }

    .stat-card .stat-icon.green {
        background: #dcfce7;
        color: #16a34a;
    }

    .stat-card .stat-icon.blue {
        background: #dbeafe;
        color: #2563eb;
    }

    .stat-card .stat-icon.orange {
        background: #fef3c7;
        color: #d97706;
    }

    .stat-card .stat-icon.purple {
        background: #ede9fe;
        color: #7c3aed;
    }

    .stat-card .stat-icon.red {
        background: #fee2e2;
        color: #dc2626;
    }

    /* ===== TABLE SECTION ===== */
    .table-wrapper {
        background: white;
        border-radius: 16px;
        padding: 0;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
        border: 1px solid #eef2f6;
        overflow: hidden;
    }

    .table-wrapper .table-header {
        padding: 16px 24px;
        border-bottom: 1px solid #eef2f6;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        background: #fafcfc;
    }

    .table-wrapper .table-header h5 {
        font-weight: 700;
        font-size: 1rem;
        margin: 0;
        color: #0f172a;
    }

    .table-wrapper .table-header .table-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .table-wrapper .table-responsive {
        padding: 0 4px 4px 4px;
    }

    .table-rekap {
        margin-bottom: 0;
        font-size: 0.9rem;
    }

    .table-rekap thead th {
        background: #f8fafc;
        color: #475569;
        font-weight: 600;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        padding: 12px 14px;
        border-bottom: 2px solid #e2e8f0;
        white-space: nowrap;
        position: sticky;
        top: 0;
        z-index: 10;
    }

    .table-rekap tbody td {
        padding: 10px 14px;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
        background: white;
    }

    .table-rekap tbody tr:hover td {
        background: #fafcfc;
    }

    .table-rekap tbody tr:last-child td {
        border-bottom: none;
    }

    .table-rekap .siswa-info {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .table-rekap .siswa-avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 0.75rem;
        color: #475569;
        flex-shrink: 0;
    }

    .table-rekap .siswa-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
    }

    .table-rekap .nis-text {
        font-size: 0.75rem;
        color: #94a3b8;
        font-weight: 500;
    }

    /* ===== BADGE NILAI ===== */
    .badge-nilai {
        padding: 4px 12px;
        border-radius: 40px;
        font-weight: 700;
        font-size: 0.8rem;
        display: inline-block;
        min-width: 50px;
        text-align: center;
    }

    .badge-nilai.sangat-baik {
        background: #dcfce7;
        color: #15803d;
    }

    .badge-nilai.baik {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .badge-nilai.cukup {
        background: #fef3c7;
        color: #b45309;
    }

    .badge-nilai.kurang {
        background: #fee2e2;
        color: #dc2626;
    }

    .badge-nilai.empty {
        background: #f1f5f9;
        color: #94a3b8;
    }

    /* ===== BUTTONS ===== */
    .btn-export-pdf {
        background: #dc2626;
        color: white;
        border: none;
        border-radius: 10px;
        padding: 8px 18px;
        font-weight: 600;
        font-size: 0.85rem;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
    }

    .btn-export-pdf:hover {
        background: #b91c1c;
        transform: translateY(-2px);
        box-shadow: 0 4px 16px rgba(220, 38, 38, 0.4);
        color: white;
        text-decoration: none;
    }

    .btn-export-excel {
        background: #16a34a;
        color: white;
        border: none;
        border-radius: 10px;
        padding: 8px 18px;
        font-weight: 600;
        font-size: 0.85rem;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
    }

    .btn-export-excel:hover {
        background: #15803d;
        transform: translateY(-2px);
        box-shadow: 0 4px 16px rgba(22, 163, 74, 0.4);
        color: white;
        text-decoration: none;
    }

    /* ===== EMPTY STATE ===== */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #94a3b8;
    }

    .empty-state i {
        font-size: 3rem;
        color: #cbd5e1;
        margin-bottom: 16px;
    }

    .empty-state h5 {
        font-weight: 600;
        color: #475569;
        margin-bottom: 8px;
    }

    .empty-state p {
        font-size: 0.9rem;
        max-width: 400px;
        margin: 0 auto;
    }

    /* ===== ANIMASI ===== */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .fade-in-up {
        animation: fadeInUp 0.3s ease forwards;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
        .page-header {
            padding: 18px 20px;
        }

        .page-header h4 {
            font-size: 1.1rem;
        }

        .filter-section {
            padding: 16px;
        }

        .filter-section .row > div {
            margin-bottom: 12px;
        }

        .filter-section .btn-filter,
        .filter-section .btn-reset {
            width: 100%;
            margin-top: 6px;
        }

        .table-rekap thead th {
            font-size: 0.7rem;
            padding: 8px 10px;
        }

        .table-rekap tbody td {
            padding: 8px 10px;
            font-size: 0.8rem;
        }

        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }

        .stat-card .stat-value {
            font-size: 1.3rem;
        }

        .table-wrapper .table-header {
            padding: 12px 16px;
        }

        .table-wrapper .table-header .table-actions {
            width: 100%;
        }

        .btn-export-pdf,
        .btn-export-excel {
            width: 100%;
            justify-content: center;
        }
    }

    @media (max-width: 480px) {
        .stats-grid {
            grid-template-columns: 1fr 1fr;
        }

        .stat-card {
            padding: 12px 14px;
        }
    }

    .table-responsive {
        max-height: 600px;
        overflow-y: auto;
    }

    .table-responsive::-webkit-scrollbar {
        width: 4px;
        height: 4px;
    }

    .table-responsive::-webkit-scrollbar-track {
        background: #f1f5f9;
    }

    .table-responsive::-webkit-scrollbar-thumb {
        background: #94a3b8;
        border-radius: 10px;
    }

    /* ===== PRINT STYLES ===== */
    @media print {
        .filter-section {
            display: none;
        }
        .page-header .badge-guru {
            display: none;
        }
        .table-wrapper .table-header .table-actions {
            display: none;
        }
        .btn-export-pdf,
        .btn-export-excel {
            display: none;
        }
        .table-rekap thead th {
            background: #e2e8f0 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .badge-nilai {
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .stat-card {
            border: 1px solid #e2e8f0 !important;
        }
    }
</style>
@endpush

@section('content')
<!-- ============================================ -->
<!-- PAGE HEADER -->
<!-- ============================================ -->
<div class="page-header">
    <h4>
        <i class="fas fa-file-alt"></i>
        Rekap Nilai Siswa
    </h4>
    <div class="d-flex align-items-center gap-3">
        <span class="badge-guru">
            <i class="fas fa-user me-2"></i>
            {{ auth()->user()->guru->nama ?? auth()->user()->name }}
        </span>
        <span class="badge-guru">
            <i class="fas fa-calendar-alt me-2"></i>
            {{ date('d F Y') }}
        </span>
    </div>
</div>

<!-- ============================================ -->
<!-- FILTER SECTION -->
<!-- ============================================ -->
<div class="filter-section">
    <form id="filterForm" method="GET" action="{{ route('guru.nilai.rekap') }}">
        <div class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label">
                    <i class="fas fa-layer-group me-1"></i> Kelas
                </label>
                <select name="kelas_id" id="filterKelas" class="form-select">
                    <option value="">-- Pilih Kelas --</option>
                    <option value="all" {{ request('kelas_id') == 'all' ? 'selected' : '' }}>Semua Kelas</option>
                    @foreach($kelasList as $kelas)
                        <option value="{{ $kelas->id }}" {{ request('kelas_id') == $kelas->id ? 'selected' : '' }}>
                            {{ $kelas->nama_kelas }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">
                    <i class="fas fa-book me-1"></i> Mata Pelajaran
                </label>
                <select name="mata_pelajaran_id" id="filterMapel" class="form-select">
                    <option value="">-- Pilih Mapel --</option>
                    <option value="all" {{ request('mata_pelajaran_id') == 'all' ? 'selected' : '' }}>Semua Mapel</option>
                    @foreach($mapelList as $mapel)
                        <option value="{{ $mapel->id }}" {{ request('mata_pelajaran_id') == $mapel->id ? 'selected' : '' }}>
                            {{ $mapel->nama_mapel }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label">
                    <i class="fas fa-clock me-1"></i> Semester
                </label>
                <select name="semester" id="filterSemester" class="form-select">
                    <option value="">-- Semester --</option>
                    <option value="all" {{ request('semester') == 'all' ? 'selected' : '' }}>Semua Semester</option>
                    <option value="Ganjil" {{ request('semester') == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                    <option value="Genap" {{ request('semester') == 'Genap' ? 'selected' : '' }}>Genap</option>
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label">
                    <i class="fas fa-calendar me-1"></i> Tahun Ajaran
                </label>
                <select name="tahun_ajaran" id="filterTahun" class="form-select">
                    <option value="">-- Tahun Ajaran --</option>
                    <option value="all" {{ request('tahun_ajaran') == 'all' ? 'selected' : '' }}>Semua Tahun</option>
                    @foreach($tahunAjaranList as $tahun)
                        <option value="{{ $tahun }}" {{ request('tahun_ajaran') == $tahun ? 'selected' : '' }}>
                            {{ $tahun }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn-filter" id="btnFilter">
                        <i class="fas fa-search me-1"></i> Tampilkan
                    </button>
                    <a href="{{ route('guru.nilai.rekap') }}" class="btn-reset">
                        <i class="fas fa-undo me-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- ============================================ -->
<!-- STATS CARDS -->
<!-- ============================================ -->
@if(isset($rekapData) && $rekapData->count() > 0)
    @php
        $totalSiswa = $rekapData->count();
        $totalTuntas = $rekapData->filter(function($item) {
            return $item['keterangan'] == 'Tuntas';
        })->count();
        $totalTidakTuntas = $rekapData->filter(function($item) {
            return $item['keterangan'] == 'Tidak Tuntas';
        })->count();
        $totalBelumDinilai = $rekapData->filter(function($item) {
            return $item['keterangan'] == 'Belum Dinilai';
        })->count();
        $rataRata = $rekapData->filter(function($item) {
            return is_numeric($item['nilai_akhir']);
        })->avg('nilai_akhir') ?? 0;
        $nilaiTertinggi = $rekapData->filter(function($item) {
            return is_numeric($item['nilai_akhir']);
        })->max('nilai_akhir') ?? 0;
        $nilaiTerendah = $rekapData->filter(function($item) {
            return is_numeric($item['nilai_akhir']);
        })->min('nilai_akhir') ?? 0;
    @endphp

    <div class="stats-grid">
        <div class="stat-card d-flex justify-content-between align-items-center">
            <div>
                <div class="stat-label">Total Siswa</div>
                <div class="stat-value">{{ $totalSiswa }}</div>
            </div>
            <div class="stat-icon blue">
                <i class="fas fa-users"></i>
            </div>
        </div>

        <div class="stat-card d-flex justify-content-between align-items-center">
            <div>
                <div class="stat-label">Tuntas</div>
                <div class="stat-value text-success">{{ $totalTuntas }}</div>
            </div>
            <div class="stat-icon green">
                <i class="fas fa-check-circle"></i>
            </div>
        </div>

        <div class="stat-card d-flex justify-content-between align-items-center">
            <div>
                <div class="stat-label">Tidak Tuntas</div>
                <div class="stat-value text-danger">{{ $totalTidakTuntas }}</div>
            </div>
            <div class="stat-icon red">
                <i class="fas fa-times-circle"></i>
            </div>
        </div>

        <div class="stat-card d-flex justify-content-between align-items-center">
            <div>
                <div class="stat-label">Belum Dinilai</div>
                <div class="stat-value text-warning">{{ $totalBelumDinilai }}</div>
            </div>
            <div class="stat-icon orange">
                <i class="fas fa-clock"></i>
            </div>
        </div>

        <div class="stat-card d-flex justify-content-between align-items-center">
            <div>
                <div class="stat-label">Rata-rata</div>
                <div class="stat-value text-primary">{{ number_format($rataRata, 2) }}</div>
            </div>
            <div class="stat-icon purple">
                <i class="fas fa-calculator"></i>
            </div>
        </div>

        <div class="stat-card d-flex justify-content-between align-items-center">
            <div>
                <div class="stat-label">Nilai Tertinggi</div>
                <div class="stat-value text-success">{{ $nilaiTertinggi > 0 ? number_format($nilaiTertinggi, 2) : '-' }}</div>
            </div>
            <div class="stat-icon green">
                <i class="fas fa-arrow-up"></i>
            </div>
        </div>

        <div class="stat-card d-flex justify-content-between align-items-center">
            <div>
                <div class="stat-label">Nilai Terendah</div>
                <div class="stat-value text-danger">{{ $nilaiTerendah > 0 ? number_format($nilaiTerendah, 2) : '-' }}</div>
            </div>
            <div class="stat-icon red">
                <i class="fas fa-arrow-down"></i>
            </div>
        </div>
    </div>
@endif

<!-- ============================================ -->
<!-- TABLE SECTION -->
<!-- ============================================ -->
<div class="table-wrapper">
    <div class="table-header">
        <h5>
            <i class="fas fa-table me-2 text-success"></i>
            Rekap Nilai Siswa
            @if(isset($rekapData) && $rekapData->count() > 0)
                <span class="badge bg-light text-dark ms-2">
                    {{ $rekapData->count() }} Siswa
                </span>
            @endif
        </h5>
        <div class="table-actions">
            @if(isset($rekapData) && $rekapData->count() > 0 && request('kelas_id') && request('kelas_id') != 'all' && request('mata_pelajaran_id') && request('mata_pelajaran_id') != 'all')
                {{--
                    ============================================================
                    TOMBOL DOWNLOAD PDF - MENGGUNAKAN ROUTE guru.nilai.download-pdf
                    ============================================================
                --}}
                <a href="{{ route('guru.nilai.download-pdf', [
                    'kelas_id' => request('kelas_id'),
                    'mata_pelajaran_id' => request('mata_pelajaran_id'),
                    'semester' => request('semester') && request('semester') != 'all' ? request('semester') : 'Ganjil',
                    'tahun_ajaran' => request('tahun_ajaran') && request('tahun_ajaran') != 'all' ? request('tahun_ajaran') : date('Y').'/'.(date('Y')+1)
                ]) }}" 
                   class="btn-export-pdf" 
                   target="_blank">
                    <i class="fas fa-file-pdf"></i> Download PDF
                </a>
                
                <a href="{{ route('guru.nilai.download-excel', [
                    'kelas_id' => request('kelas_id'),
                    'mata_pelajaran_id' => request('mata_pelajaran_id'),
                    'semester' => request('semester') && request('semester') != 'all' ? request('semester') : 'Ganjil',
                    'tahun_ajaran' => request('tahun_ajaran') && request('tahun_ajaran') != 'all' ? request('tahun_ajaran') : date('Y').'/'.(date('Y')+1)
                ]) }}" 
                   class="btn-export-excel" 
                   target="_blank">
                    <i class="fas fa-file-excel"></i> Download Excel
                </a>
            @elseif(isset($rekapData) && $rekapData->count() > 0)
                <button class="btn-export-pdf" disabled style="opacity:0.5; cursor:not-allowed;">
                    <i class="fas fa-file-pdf"></i> Pilih Kelas & Mapel
                </button>
            @endif
        </div>
    </div>

    <div class="table-responsive">
        @if(isset($rekapData) && $rekapData->count() > 0)
            <table class="table table-rekap" id="rekapTable">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th style="min-width: 180px;">Nama Siswa</th>
                        <th style="min-width: 100px;">NIS</th>
                        <th style="width: 110px;">
                            Kehadiran <br>
                            <small class="text-muted fw-normal">(10%)</small>
                        </th>
                        <th style="width: 110px;">
                            Tugas <br>
                            <small class="text-muted fw-normal">(20%)</small>
                        </th>
                        <th style="width: 110px;">
                            UTS <br>
                            <small class="text-muted fw-normal">(30%)</small>
                        </th>
                        <th style="width: 110px;">
                            UAS <br>
                            <small class="text-muted fw-normal">(40%)</small>
                        </th>
                        <th style="width: 110px;">Nilai Akhir</th>
                        <th style="width: 120px;">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rekapData as $index => $item)
                        <tr class="fade-in-up" style="animation-delay: {{ $index * 0.03 }}s">
                            <td class="text-center fw-bold text-muted">{{ $loop->iteration }}</td>
                            <td>
                                <div class="siswa-info">
                                    <div class="siswa-avatar">
                                        @if($item['siswa']->user && $item['siswa']->user->foto)
                                            <img src="{{ asset('storage/' . $item['siswa']->user->foto) }}" alt="{{ $item['siswa']->nama }}">
                                        @else
                                            {{ strtoupper(substr($item['siswa']->nama, 0, 2)) }}
                                        @endif
                                    </div>
                                    <div>
                                        <div class="fw-semibold">{{ $item['siswa']->nama }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="nis-text">{{ $item['siswa']->nis ?? '-' }}</span>
                            </td>
                            <td>
                                <span class="fw-semibold">
                                    {{ $item['kehadiran'] !== '-' ? $item['kehadiran'] : '-' }}
                                </span>
                            </td>
                            <td>
                                <span class="fw-semibold">
                                    {{ $item['tugas'] !== '-' ? $item['tugas'] : '-' }}
                                </span>
                            </td>
                            <td>
                                <span class="fw-semibold">
                                    {{ $item['uts'] !== '-' ? $item['uts'] : '-' }}
                                </span>
                            </td>
                            <td>
                                <span class="fw-semibold">
                                    {{ $item['uas'] !== '-' ? $item['uas'] : '-' }}
                                </span>
                            </td>
                            <td>
                                @php
                                    $nilaiAkhir = is_numeric($item['nilai_akhir']) ? $item['nilai_akhir'] : null;
                                @endphp
                                <span class="badge-nilai {{ $nilaiAkhir !== null ? ($nilaiAkhir >= 85 ? 'sangat-baik' : ($nilaiAkhir >= 70 ? 'baik' : ($nilaiAkhir >= 55 ? 'cukup' : 'kurang'))) : 'empty' }}">
                                    {{ $nilaiAkhir !== null ? number_format($nilaiAkhir, 2) : '-' }}
                                </span>
                            </td>
                            <td>
                                <span class="badge {{ $item['keterangan'] == 'Tuntas' ? 'bg-success' : ($item['keterangan'] == 'Tidak Tuntas' ? 'bg-danger' : 'bg-secondary') }} 
                                             px-3 py-2 fw-semibold">
                                    {{ $item['keterangan'] }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="empty-state">
                <i class="fas fa-file-alt"></i>
                <h5>Belum Ada Data Rekap</h5>
                <p>
                    Silakan pilih kelas, mata pelajaran, dan tahun ajaran untuk menampilkan rekap nilai siswa.
                </p>
                @if(!request('kelas_id') || !request('mata_pelajaran_id') || !request('tahun_ajaran'))
                    <p class="text-muted mt-3">
                        <i class="fas fa-arrow-up me-1"></i> Gunakan filter di atas untuk menampilkan data.
                    </p>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // ============================================
    // FILTER AUTO SUBMIT
    // ============================================
    $('#filterKelas, #filterSemester, #filterTahun').on('change', function() {
        const kelas = $('#filterKelas').val();
        const mapel = $('#filterMapel').val();
        const tahun = $('#filterTahun').val();
        if (kelas && mapel && tahun) {
            $('#filterForm').submit();
        }
    });

    $('#filterMapel').on('change', function() {
        const kelas = $('#filterKelas').val();
        const tahun = $('#filterTahun').val();
        if (kelas && $(this).val() && tahun) {
            $('#filterForm').submit();
        }
    });

    $('#filterTahun').on('change', function() {
        const kelas = $('#filterKelas').val();
        const mapel = $('#filterMapel').val();
        if (kelas && mapel && $(this).val()) {
            $('#filterForm').submit();
        }
    });

    // ============================================
    // TOOLTIP
    // ============================================
    if ($('[data-bs-toggle="tooltip"]').length) {
        $('[data-bs-toggle="tooltip"]').tooltip();
    }
});
</script>
@endpush