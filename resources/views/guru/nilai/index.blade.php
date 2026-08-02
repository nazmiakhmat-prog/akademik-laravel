@extends('layouts.guru')

@section('title', 'Input Nilai Siswa - SIAKAD')

@push('styles')
<style>
    /* ============================================
       CUSTOM STYLES FOR NILAI PAGE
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

    .table-nilai {
        margin-bottom: 0;
        font-size: 0.9rem;
    }

    .table-nilai thead th {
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

    .table-nilai tbody td {
        padding: 10px 14px;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
        background: white;
    }

    .table-nilai tbody tr:hover td {
        background: #fafcfc;
    }

    .table-nilai tbody tr:last-child td {
        border-bottom: none;
    }

    .table-nilai .siswa-info {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .table-nilai .siswa-avatar {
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

    .table-nilai .siswa-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
    }

    .table-nilai .nis-text {
        font-size: 0.75rem;
        color: #94a3b8;
        font-weight: 500;
    }

    /* ===== INPUT NILAI ===== */
    .nilai-input {
        width: 70px;
        padding: 6px 8px;
        border: 1.5px solid #e2e8f0;
        border-radius: 8px;
        text-align: center;
        font-size: 0.85rem;
        font-weight: 600;
        transition: all 0.2s;
        background: #f8fafc;
    }

    .nilai-input:focus {
        border-color: #22914f;
        box-shadow: 0 0 0 4px rgba(34, 145, 79, 0.12);
        background: white;
        outline: none;
    }

    .nilai-input.is-invalid {
        border-color: #ef4444;
        box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.12);
    }

    .nilai-input.is-valid {
        border-color: #22c55e;
        box-shadow: 0 0 0 4px rgba(34, 197, 94, 0.12);
    }

    .nilai-input:disabled {
        background: #f1f5f9;
        cursor: not-allowed;
        opacity: 0.7;
    }

    /* ===== BADGE NILAI & GRADE ===== */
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

    /* ===== GRADE BADGE ===== */
    .badge-grade {
        padding: 4px 12px;
        border-radius: 40px;
        font-weight: 700;
        font-size: 0.85rem;
        display: inline-block;
        min-width: 35px;
        text-align: center;
    }

    .badge-grade.grade-a {
        background: #dcfce7;
        color: #15803d;
    }

    .badge-grade.grade-b {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .badge-grade.grade-c {
        background: #fef3c7;
        color: #b45309;
    }

    .badge-grade.grade-d {
        background: #fef3c7;
        color: #b45309;
    }

    .badge-grade.grade-e {
        background: #fee2e2;
        color: #dc2626;
    }

    .badge-grade.empty {
        background: #f1f5f9;
        color: #94a3b8;
    }

    /* ===== BUTTONS ===== */
    .btn-save-all {
        background: linear-gradient(135deg, #16a34a, #22c55e);
        color: white;
        border: none;
        border-radius: 10px;
        padding: 10px 28px;
        font-weight: 600;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-save-all:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 16px rgba(34, 197, 94, 0.4);
        color: white;
    }

    .btn-save-all:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }

    .btn-export-excel {
        background: #f1f5f9;
        color: #475569;
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        padding: 8px 18px;
        font-weight: 600;
        font-size: 0.85rem;
        transition: all 0.2s;
    }

    .btn-export-excel:hover {
        background: #e2e8f0;
        color: #0f172a;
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

    /* ===== LOADING ===== */
    .loading-spinner {
        display: none;
        align-items: center;
        gap: 8px;
        color: #64748b;
        font-weight: 500;
        font-size: 0.9rem;
    }

    .loading-spinner.show {
        display: flex;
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

        .table-nilai thead th {
            font-size: 0.7rem;
            padding: 8px 10px;
        }

        .table-nilai tbody td {
            padding: 8px 10px;
            font-size: 0.8rem;
        }

        .nilai-input {
            width: 60px;
            padding: 4px 6px;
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

        .btn-save-all {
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
</style>
@endpush

@section('content')
<!-- ============================================ -->
<!-- PAGE HEADER -->
<!-- ============================================ -->
<div class="page-header">
    <h4>
        <i class="fas fa-chart-line"></i>
        Input Nilai Siswa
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
    <form id="filterForm" method="GET" action="{{ route('guru.nilai.index') }}">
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
                    <a href="{{ route('guru.nilai.index') }}" class="btn-reset">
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
@if(isset($siswaList) && $siswaList->count() > 0)
    @php
        $totalSiswa = $siswaList->count();
        $sudahDinilai = $siswaList->filter(function($s) {
            return isset($s->nilai_akhir) && $s->nilai_akhir !== null;
        })->count();
        $belumDinilai = $totalSiswa - $sudahDinilai;
        $rataRata = $siswaList->filter(function($s) {
            return isset($s->nilai_akhir) && $s->nilai_akhir !== null;
        })->avg('nilai_akhir') ?? 0;
        
        // Hitung distribusi grade
        $gradeCounts = [
            'A' => 0, 'B' => 0, 'C' => 0, 'D' => 0, 'E' => 0
        ];
        $siswaList->filter(function($s) {
            return isset($s->grade) && $s->grade !== null && $s->grade !== '-';
        })->each(function($s) use (&$gradeCounts) {
            if (isset($gradeCounts[$s->grade])) {
                $gradeCounts[$s->grade]++;
            }
        });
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
                <div class="stat-label">Sudah Dinilai</div>
                <div class="stat-value text-success">{{ $sudahDinilai }}</div>
            </div>
            <div class="stat-icon green">
                <i class="fas fa-check-circle"></i>
            </div>
        </div>

        <div class="stat-card d-flex justify-content-between align-items-center">
            <div>
                <div class="stat-label">Belum Dinilai</div>
                <div class="stat-value text-warning">{{ $belumDinilai }}</div>
            </div>
            <div class="stat-icon orange">
                <i class="fas fa-clock"></i>
            </div>
        </div>

        <div class="stat-card d-flex justify-content-between align-items-center">
            <div>
                <div class="stat-label">Rata-rata Kelas</div>
                <div class="stat-value text-primary">{{ number_format($rataRata, 2) }}</div>
            </div>
            <div class="stat-icon purple">
                <i class="fas fa-calculator"></i>
            </div>
        </div>
    </div>

    <!-- Grade Distribution -->
    <div class="stats-grid" style="grid-template-columns: repeat(5, 1fr);">
        @foreach(['A', 'B', 'C', 'D', 'E'] as $grade)
            <div class="stat-card d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">Grade {{ $grade }}</div>
                    <div class="stat-value" style="font-size: 1.3rem;">
                        {{ $gradeCounts[$grade] ?? 0 }}
                        <span style="font-size: 0.7rem; color: #94a3b8; font-weight: 400;">
                            ({{ $sudahDinilai > 0 ? round(($gradeCounts[$grade] / $sudahDinilai) * 100) : 0 }}%)
                        </span>
                    </div>
                </div>
                <div class="stat-icon {{ $grade == 'A' ? 'green' : ($grade == 'E' ? 'orange' : 'blue') }}">
                    <i class="fas fa-{{ $grade == 'A' ? 'star' : ($grade == 'E' ? 'exclamation-triangle' : 'circle') }}"></i>
                </div>
            </div>
        @endforeach
    </div>
@endif

<!-- ============================================ -->
<!-- TABLE SECTION -->
<!-- ============================================ -->
<div class="table-wrapper">
    <div class="table-header">
        <h5>
            <i class="fas fa-table me-2 text-success"></i>
            Daftar Nilai Siswa
            @if(isset($siswaList) && $siswaList->count() > 0)
                <span class="badge bg-light text-dark ms-2">
                    {{ $siswaList->count() }} Siswa
                </span>
            @endif
        </h5>
        <div class="table-actions">
            <span class="loading-spinner" id="loadingSpinner">
                <i class="fas fa-spinner fa-spin"></i>
                Menyimpan...
            </span>
            @if(isset($siswaList) && $siswaList->count() > 0 && request('kelas_id') && request('kelas_id') != 'all' && request('mata_pelajaran_id') && request('mata_pelajaran_id') != 'all' && request('tahun_ajaran') && request('tahun_ajaran') != 'all')
                <a href="{{ route('guru.nilai.download-excel', [
                    'kelas_id' => request('kelas_id'),
                    'mata_pelajaran_id' => request('mata_pelajaran_id'),
                    'semester' => request('semester') && request('semester') != 'all' ? request('semester') : 'Ganjil',
                    'tahun_ajaran' => request('tahun_ajaran') && request('tahun_ajaran') != 'all' ? request('tahun_ajaran') : date('Y').'/'.(date('Y')+1)
                ]) }}" 
                   class="btn-export-excel" 
                   target="_blank">
                    <i class="fas fa-file-excel text-success me-1"></i> Export Excel
                </a>
                <button type="button" class="btn-save-all" id="btnSaveAll">
                    <i class="fas fa-save"></i> Simpan Semua
                </button>
            @endif
        </div>
    </div>

    <div class="table-responsive">
        @if(isset($siswaList) && $siswaList->count() > 0)
            <table class="table table-nilai" id="nilaiTable">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th style="min-width: 180px;">Siswa</th>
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
                        <th style="width: 100px;">Nilai Akhir</th>
                        <th style="width: 70px;">Grade</th>
                        <th style="width: 120px;">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($siswaList as $index => $siswa)
                        <tr class="fade-in-up" style="animation-delay: {{ $index * 0.03 }}s">
                            <td class="text-center fw-bold text-muted">{{ $loop->iteration }}</td>
                            <td>
                                <div class="siswa-info">
                                    <div class="siswa-avatar">
                                        @if($siswa->user && $siswa->user->foto)
                                            <img src="{{ asset('storage/' . $siswa->user->foto) }}" alt="{{ $siswa->nama }}">
                                        @else
                                            {{ strtoupper(substr($siswa->nama, 0, 2)) }}
                                        @endif
                                    </div>
                                    <div>
                                        <div class="fw-semibold">{{ $siswa->nama }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="nis-text">{{ $siswa->nis ?? '-' }}</span>
                            </td>
                            <td>
                                <input type="number" 
                                       class="nilai-input nilai-kehadiran" 
                                       data-siswa="{{ $siswa->id }}"
                                       value="{{ old('kehadiran.' . $siswa->id, $siswa->kehadiran ?? '') }}"
                                       min="0" max="100"
                                       placeholder="0-100"
                                       autocomplete="off">
                            </td>
                            <td>
                                <input type="number" 
                                       class="nilai-input nilai-tugas" 
                                       data-siswa="{{ $siswa->id }}"
                                       value="{{ old('tugas.' . $siswa->id, $siswa->tugas ?? '') }}"
                                       min="0" max="100"
                                       placeholder="0-100"
                                       autocomplete="off">
                            </td>
                            <td>
                                <input type="number" 
                                       class="nilai-input nilai-uts" 
                                       data-siswa="{{ $siswa->id }}"
                                       value="{{ old('uts.' . $siswa->id, $siswa->nilai_uts ?? '') }}"
                                       min="0" max="100"
                                       placeholder="0-100"
                                       autocomplete="off">
                            </td>
                            <td>
                                <input type="number" 
                                       class="nilai-input nilai-uas" 
                                       data-siswa="{{ $siswa->id }}"
                                       value="{{ old('uas.' . $siswa->id, $siswa->nilai_uas ?? '') }}"
                                       min="0" max="100"
                                       placeholder="0-100"
                                       autocomplete="off">
                            </td>
                            <td>
                                <span class="badge-nilai {{ $siswa->nilai_akhir ? ($siswa->nilai_akhir >= 85 ? 'sangat-baik' : ($siswa->nilai_akhir >= 70 ? 'baik' : ($siswa->nilai_akhir >= 55 ? 'cukup' : 'kurang'))) : 'empty' }}" 
                                      id="nilaiAkhir_{{ $siswa->id }}">
                                    {{ $siswa->nilai_akhir ? number_format($siswa->nilai_akhir, 2) : '-' }}
                                </span>
                            </td>
                            <td>
                                <span class="badge-grade {{ $siswa->grade ? 'grade-' . strtolower($siswa->grade) : 'empty' }}" 
                                      id="grade_{{ $siswa->id }}">
                                    {{ $siswa->grade ?? '-' }}
                                </span>
                            </td>
                            <td>
                                <span class="badge {{ $siswa->keterangan == 'Tuntas' ? 'bg-success' : ($siswa->keterangan == 'Tidak Tuntas' ? 'bg-danger' : 'bg-secondary') }} 
                                             px-3 py-2 fw-semibold" 
                                      id="keterangan_{{ $siswa->id }}">
                                    {{ $siswa->keterangan ?? 'Belum Dinilai' }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="empty-state">
                <i class="fas fa-users-slash"></i>
                <h5>Belum Ada Data Siswa</h5>
                <p>
                    Silakan pilih kelas, mata pelajaran, dan tahun ajaran untuk menampilkan daftar siswa.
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

<!-- ============================================ -->
<!-- HIDDEN FORM FOR SAVE ALL -->
<!-- ============================================ -->
@if(isset($siswaList) && $siswaList->count() > 0 && request('kelas_id') && request('kelas_id') != 'all' && request('mata_pelajaran_id') && request('mata_pelajaran_id') != 'all' && request('tahun_ajaran') && request('tahun_ajaran') != 'all')
    <form id="saveAllForm" method="POST" action="{{ route('guru.nilai.save-all') }}">
        @csrf
        <input type="hidden" name="kelas_id" value="{{ request('kelas_id') }}">
        <input type="hidden" name="mata_pelajaran_id" value="{{ request('mata_pelajaran_id') }}">
        <input type="hidden" name="semester" value="{{ request('semester') && request('semester') != 'all' ? request('semester') : 'Ganjil' }}">
        <input type="hidden" name="tahun_ajaran" value="{{ request('tahun_ajaran') && request('tahun_ajaran') != 'all' ? request('tahun_ajaran') : date('Y').'/'.(date('Y')+1) }}">
        <input type="hidden" name="nilai_data" id="nilaiDataInput">
    </form>
@endif
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    // ============================================
    // AUTO CALCULATE NILAI AKHIR & GRADE
    // ============================================
    function getGrade(nilaiAkhir) {
        if (nilaiAkhir === null || isNaN(nilaiAkhir)) return '-';
        if (nilaiAkhir >= 90) return 'A';
        if (nilaiAkhir >= 80) return 'B';
        if (nilaiAkhir >= 70) return 'C';
        if (nilaiAkhir >= 60) return 'D';
        return 'E';
    }

    function getGradeClass(grade) {
        if (!grade || grade === '-') return 'empty';
        return 'grade-' + grade.toLowerCase();
    }

    function hitungNilaiAkhir(row) {
        const kehadiran = parseFloat(row.find('.nilai-kehadiran').val()) || 0;
        const tugas = parseFloat(row.find('.nilai-tugas').val()) || 0;
        const uts = parseFloat(row.find('.nilai-uts').val()) || 0;
        const uas = parseFloat(row.find('.nilai-uas').val()) || 0;
        const siswaId = row.find('.nilai-kehadiran').data('siswa');

        // Formula: (Kehadiran x 10%) + (Tugas x 20%) + (UTS x 30%) + (UAS x 40%)
        const nilaiAkhir = (kehadiran * 0.10) + (tugas * 0.20) + (uts * 0.30) + (uas * 0.40);
        const rounded = Math.round(nilaiAkhir * 100) / 100;

        const badge = $('#nilaiAkhir_' + siswaId);
        const gradeBadge = $('#grade_' + siswaId);
        const keterangan = $('#keterangan_' + siswaId);

        if (kehadiran === 0 && tugas === 0 && uts === 0 && uas === 0) {
            badge.text('-');
            badge.removeClass('sangat-baik baik cukup kurang empty').addClass('empty');
            gradeBadge.text('-');
            gradeBadge.removeClass('grade-a grade-b grade-c grade-d grade-e empty').addClass('empty');
            keterangan.text('Belum Dinilai');
            keterangan.removeClass('bg-success bg-danger').addClass('bg-secondary');
            return;
        }

        // Update Nilai Akhir
        badge.text(rounded.toFixed(2));
        badge.removeClass('sangat-baik baik cukup kurang empty');
        if (rounded >= 85) {
            badge.addClass('sangat-baik');
        } else if (rounded >= 70) {
            badge.addClass('baik');
        } else if (rounded >= 55) {
            badge.addClass('cukup');
        } else {
            badge.addClass('kurang');
        }

        // Update Grade
        const grade = getGrade(rounded);
        gradeBadge.text(grade);
        gradeBadge.removeClass('grade-a grade-b grade-c grade-d grade-e empty');
        if (grade !== '-') {
            gradeBadge.addClass(getGradeClass(grade));
        } else {
            gradeBadge.addClass('empty');
        }

        // Update Keterangan
        if (rounded >= 70) {
            keterangan.text('Tuntas');
            keterangan.removeClass('bg-secondary bg-danger').addClass('bg-success');
        } else {
            keterangan.text('Tidak Tuntas');
            keterangan.removeClass('bg-secondary bg-success').addClass('bg-danger');
        }

        // Validate inputs
        const inputs = row.find('.nilai-input');
        inputs.each(function() {
            const val = parseFloat($(this).val());
            if ($(this).val() !== '' && (isNaN(val) || val < 0 || val > 100)) {
                $(this).addClass('is-invalid').removeClass('is-valid');
            } else if ($(this).val() !== '' && val >= 0 && val <= 100) {
                $(this).removeClass('is-invalid').addClass('is-valid');
            } else {
                $(this).removeClass('is-invalid is-valid');
            }
        });
    }

    $(document).on('input', '.nilai-input', function() {
        const row = $(this).closest('tr');
        hitungNilaiAkhir(row);

        $(this).css('background', '#fef9c3');
        setTimeout(() => {
            $(this).css('background', '');
        }, 800);
    });

    $('#nilaiTable tbody tr').each(function() {
        hitungNilaiAkhir($(this));
    });

    // ============================================
    // SAVE ALL NILAI
    // ============================================
    $('#btnSaveAll').on('click', function(e) {
        e.preventDefault();
        
        const btn = $(this);
        const spinner = $('#loadingSpinner');
        const form = $('#saveAllForm');

        const nilaiData = {};
        let hasError = false;
        let hasData = false;

        $('#nilaiTable tbody tr').each(function() {
            const siswaId = $(this).find('.nilai-kehadiran').data('siswa');
            const kehadiran = $(this).find('.nilai-kehadiran').val();
            const tugas = $(this).find('.nilai-tugas').val();
            const uts = $(this).find('.nilai-uts').val();
            const uas = $(this).find('.nilai-uas').val();

            if (kehadiran || tugas || uts || uas) {
                hasData = true;
            }

            const inputs = $(this).find('.nilai-input');
            inputs.each(function() {
                const val = $(this).val();
                if (val !== '' && (isNaN(val) || val < 0 || val > 100)) {
                    $(this).addClass('is-invalid');
                    hasError = true;
                } else {
                    $(this).removeClass('is-invalid');
                }
            });

            nilaiData[siswaId] = {
                kehadiran: kehadiran || '',
                tugas: tugas || '',
                uts: uts || '',
                uas: uas || ''
            };
        });

        if (hasError) {
            Swal.fire({
                icon: 'error',
                title: 'Validasi Gagal',
                text: 'Ada nilai yang tidak valid. Pastikan semua nilai antara 0-100.',
                confirmButtonColor: '#dc2626',
                confirmButtonText: 'Perbaiki'
            });
            return;
        }

        if (!hasData) {
            Swal.fire({
                icon: 'warning',
                title: 'Tidak Ada Data',
                text: 'Silakan isi minimal satu nilai terlebih dahulu.',
                confirmButtonColor: '#d97706',
                confirmButtonText: 'OK'
            });
            return;
        }

        Swal.fire({
            title: 'Simpan Semua Nilai?',
            text: 'Apakah Anda yakin ingin menyimpan semua nilai yang telah diinput?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#16a34a',
            cancelButtonColor: '#64748b',
            confirmButtonText: '<i class="fas fa-save me-1"></i> Ya, Simpan Semua',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $('#nilaiDataInput').val(JSON.stringify(nilaiData));

                btn.prop('disabled', true);
                spinner.addClass('show');

                $.ajax({
                    url: form.attr('action'),
                    method: 'POST',
                    data: form.serialize(),
                    dataType: 'json',
                    timeout: 30000,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    success: function(response) {
                        console.log('Response:', response);
                        if (response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: response.message || 'Semua nilai berhasil disimpan.',
                                confirmButtonColor: '#16a34a',
                                timer: 3000,
                                showConfirmButton: true
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: response.message || 'Terjadi kesalahan saat menyimpan data.',
                                confirmButtonColor: '#dc2626'
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX Error:', status, error);
                        console.error('Response:', xhr.responseText);
                        
                        let errorMsg = 'Terjadi kesalahan pada server.';
                        try {
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                errorMsg = xhr.responseJSON.message;
                            } else if (xhr.responseText) {
                                const jsonResponse = JSON.parse(xhr.responseText);
                                if (jsonResponse.message) {
                                    errorMsg = jsonResponse.message;
                                }
                            }
                        } catch (e) {
                            errorMsg = xhr.statusText || 'Terjadi kesalahan pada server.';
                        }
                        
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: errorMsg,
                            confirmButtonColor: '#dc2626'
                        });
                    },
                    complete: function() {
                        btn.prop('disabled', false);
                        spinner.removeClass('show');
                    }
                });
            }
        });
    });

    // ============================================
    // SHORTCUT: CTRL + S untuk save all
    // ============================================
    $(document).on('keydown', function(e) {
        if ((e.ctrlKey || e.metaKey) && e.key === 's') {
            e.preventDefault();
            if ($('#btnSaveAll').length && !$('#btnSaveAll').prop('disabled')) {
                $('#btnSaveAll').click();
            }
        }
    });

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
});
</script>
@endpush