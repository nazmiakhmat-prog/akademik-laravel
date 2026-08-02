@extends('layouts.siswa')

@section('title', 'Nilai Saya - SIAKAD')

@push('styles')
<style>
    /* ============================================
       CUSTOM STYLES FOR SISWA NILAI PAGE
    ============================================ */
    /* ===== FONT ===== */
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');
    * { font-family: 'Poppins', sans-serif; }

    /* ===== PAGE HEADER GRADIENT HIJAU ===== */
    .page-header {
        background: linear-gradient(135deg, #1a5c2a 0%, #2e8b4a 55%, #4caf70 100%);
        border-radius: 18px;
        padding: 28px 32px;
        margin-bottom: 28px;
        color: white;
        position: relative;
        overflow: hidden;
        box-shadow: 0 8px 28px rgba(26,92,42,0.28);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
    }

    .page-header::before {
        content: '';
        position: absolute;
        width: 200px; height: 200px;
        border-radius: 50%;
        background: rgba(255,255,255,0.08);
        top: -60px; right: -40px;
    }

    .page-header::after {
        content: '';
        position: absolute;
        width: 120px; height: 120px;
        border-radius: 50%;
        background: rgba(255,255,255,0.05);
        bottom: -35px; right: 80px;
    }

    .page-header h4 {
        font-size: 1.6rem;
        font-weight: 700;
        margin: 0;
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .page-header h4 i {
        font-size: 1.5rem;
        opacity: 0.9;
    }

    .page-header .badge-siswa {
        background: rgba(255, 255, 255, 0.2);
        padding: 8px 18px;
        border-radius: 40px;
        font-weight: 500;
        font-size: 0.9rem;
        backdrop-filter: blur(10px);
        position: relative;
        z-index: 1;
        display: inline-flex;
        align-items: center;
        gap: 8px;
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
        border-color: #2e8b4a;
        box-shadow: 0 0 0 4px rgba(46, 139, 74, 0.15);
        background-color: white;
    }

    .filter-section .btn-filter {
        background: linear-gradient(135deg, #1a5c2a, #2e8b4a);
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
        box-shadow: 0 4px 16px rgba(26, 92, 42, 0.35);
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

    .table-nilai {
        margin-bottom: 0;
        font-size: 0.9rem;
    }

    .table-nilai thead th {
        background: linear-gradient(135deg, #1a5c2a 0%, #2e8b4a 100%);
        color: white;
        font-weight: 600;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        padding: 12px 14px;
        border-bottom: 2px solid #2e8b4a;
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
        background: #f0fdf4;
    }

    .table-nilai tbody tr:last-child td {
        border-bottom: none;
    }

    /* ===== BADGE STYLES ===== */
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

    .badge-semester {
        padding: 4px 14px;
        border-radius: 40px;
        font-weight: 600;
        font-size: 0.75rem;
    }

    .badge-semester.ganjil {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .badge-semester.genap {
        background: #fce4ec;
        color: #dc2626;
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

    /* ===== MODAL ===== */
    .modal-content {
        border-radius: 16px;
        border: none;
    }

    .modal-header {
        border-bottom: 2px solid #f1f5f9;
        padding: 20px 24px;
    }

    .modal-header .modal-title {
        font-weight: 700;
        color: #0f172a;
    }

    .modal-body {
        padding: 24px;
    }

    .modal-footer {
        border-top: 2px solid #f1f5f9;
        padding: 16px 24px;
    }

    .detail-item {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .detail-item:last-child {
        border-bottom: none;
    }

    .detail-item .label {
        color: #64748b;
        font-weight: 500;
    }

    .detail-item .value {
        font-weight: 600;
        color: #0f172a;
    }

    /* ===== PRINT BUTTON ===== */
    .btn-print {
        background: #f1f5f9;
        color: #475569;
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        padding: 8px 18px;
        font-weight: 600;
        font-size: 0.85rem;
        transition: all 0.2s;
    }

    .btn-print:hover {
        background: #e2e8f0;
        color: #0f172a;
    }

    .btn-detail {
        background: #f1f5f9;
        color: #475569;
        border: none;
        border-radius: 8px;
        padding: 4px 12px;
        font-size: 0.8rem;
        transition: all 0.2s;
    }

    .btn-detail:hover {
        background: #e2e8f0;
        color: #0f172a;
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

    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(18px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .dash-wrap {
        animation: fadeUp 0.5s ease;
    }
</style>
@endpush

@section('content')
<div class="dash-wrap">
    <!-- ============================================ -->
    <!-- PAGE HEADER GRADIENT HIJAU -->
    <!-- ============================================ -->
    <div class="page-header">
        <h4>
            <i class="fas fa-graduation-cap"></i>
            Nilai Saya
        </h4>
        <div class="d-flex align-items-center gap-3">
            <span class="badge-siswa">
                <i class="fas fa-user me-2"></i>
                {{ $siswa->nama ?? auth()->user()->name }}
            </span>
            <span class="badge-siswa">
                <i class="fas fa-calendar-alt me-2"></i>
                {{ date('d F Y') }}
            </span>
        </div>
    </div>

    <!-- ============================================ -->
    <!-- FILTER SECTION -->
    <!-- ============================================ -->
    <div class="filter-section">
        <form id="filterForm" method="GET" action="{{ route('siswa.nilai.index') }}">
            <div class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">
                        <i class="fas fa-book me-1"></i> Mata Pelajaran
                    </label>
                    <select name="mata_pelajaran_id" id="filterMapel" class="form-select">
                        <option value="all" {{ request('mata_pelajaran_id') == 'all' ? 'selected' : '' }}>Semua Mapel</option>
                        @foreach($mapelList as $mapel)
                            <option value="{{ $mapel->id }}" {{ request('mata_pelajaran_id') == $mapel->id ? 'selected' : '' }}>
                                {{ $mapel->nama_mapel }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">
                        <i class="fas fa-clock me-1"></i> Semester
                    </label>
                    <select name="semester" id="filterSemester" class="form-select">
                        <option value="all" {{ request('semester') == 'all' ? 'selected' : '' }}>Semua Semester</option>
                        @foreach($semesters as $semester)
                            <option value="{{ $semester }}" {{ request('semester') == $semester ? 'selected' : '' }}>
                                {{ $semester }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">
                        <i class="fas fa-calendar me-1"></i> Tahun Ajaran
                    </label>
                    <select name="tahun_ajaran" id="filterTahun" class="form-select">
                        <option value="all" {{ request('tahun_ajaran') == 'all' ? 'selected' : '' }}>Semua Tahun</option>
                        @foreach($tahunAjaranList as $tahun)
                            <option value="{{ $tahun }}" {{ request('tahun_ajaran') == $tahun ? 'selected' : '' }}>
                                {{ $tahun }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn-filter">
                            <i class="fas fa-search me-1"></i> Tampilkan
                        </button>
                        <a href="{{ route('siswa.nilai.index') }}" class="btn-reset">
                            <i class="fas fa-undo me-1"></i>
                        </a>
                        <button type="button" class="btn-print" onclick="window.print()">
                            <i class="fas fa-print me-1"></i>
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- ============================================ -->
    <!-- STATS CARDS -->
    <!-- ============================================ -->
    @php
        $totalNilai = 0;
        $nilaiValid = 0;
        $rataRata = 0;
        $nilaiTertinggi = 0;
        $nilaiTerendah = 100;
        $tuntas = 0;

        foreach($nilaiList as $tahun => $items) {
            foreach($items as $nilai) {
                if ($nilai->nilai_akhir !== null && $nilai->nilai_akhir > 0) {
                    $totalNilai++;
                    $nilaiValid++;
                    $rataRata += $nilai->nilai_akhir;
                    $nilaiTertinggi = max($nilaiTertinggi, $nilai->nilai_akhir);
                    $nilaiTerendah = min($nilaiTerendah, $nilai->nilai_akhir);
                    if ($nilai->nilai_akhir >= 70) {
                        $tuntas++;
                    }
                }
            }
        }

        $rataRata = $nilaiValid > 0 ? round($rataRata / $nilaiValid, 2) : 0;
        $nilaiTerendah = $nilaiValid > 0 ? $nilaiTerendah : 0;
        $persentaseTuntas = $nilaiValid > 0 ? round(($tuntas / $nilaiValid) * 100) : 0;
    @endphp

    @if($totalNilai > 0)
        <div class="stats-grid">
            <div class="stat-card d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">Total Nilai</div>
                    <div class="stat-value">{{ $totalNilai }}</div>
                </div>
                <div class="stat-icon blue">
                    <i class="fas fa-file-alt"></i>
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
                    <div class="stat-value text-success">{{ number_format($nilaiTertinggi, 2) }}</div>
                </div>
                <div class="stat-icon green">
                    <i class="fas fa-arrow-up"></i>
                </div>
            </div>

            <div class="stat-card d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">Nilai Terendah</div>
                    <div class="stat-value text-danger">{{ number_format($nilaiTerendah, 2) }}</div>
                </div>
                <div class="stat-icon red">
                    <i class="fas fa-arrow-down"></i>
                </div>
            </div>

            <div class="stat-card d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">Tuntas (≥70)</div>
                    <div class="stat-value text-success">{{ $tuntas }}</div>
                </div>
                <div class="stat-icon green">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>

            <div class="stat-card d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">Persentase Tuntas</div>
                    <div class="stat-value text-primary">{{ $persentaseTuntas }}%</div>
                </div>
                <div class="stat-icon blue">
                    <i class="fas fa-percentage"></i>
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
                Daftar Nilai
                @if($totalNilai > 0)
                    <span class="badge bg-light text-dark ms-2">
                        {{ $totalNilai }} Mata Pelajaran
                    </span>
                @endif
            </h5>
            <div class="table-actions">
                @if($totalNilai > 0)
                    <a href="{{ route('siswa.nilai.download-pdf', request()->all()) }}" 
                       class="btn-print" 
                       target="_blank">
                        <i class="fas fa-file-pdf text-danger me-1"></i> Cetak PDF
                    </a>
                @endif
            </div>
        </div>

        <div class="table-responsive">
            @if($totalNilai > 0)
                <table class="table table-nilai" id="nilaiTable">
                    <thead>
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th style="min-width: 200px;">Mata Pelajaran</th>
                            <th style="width: 120px;">Semester</th>
                            <th style="width: 140px;">Tahun Ajaran</th>
                            <th style="width: 100px;">
                                Kehadiran <br>
                                <small style="color: rgba(255,255,255,0.7);">(10%)</small>
                            </th>
                            <th style="width: 100px;">
                                Tugas <br>
                                <small style="color: rgba(255,255,255,0.7);">(20%)</small>
                            </th>
                            <th style="width: 100px;">
                                UTS <br>
                                <small style="color: rgba(255,255,255,0.7);">(30%)</small>
                            </th>
                            <th style="width: 100px;">
                                UAS <br>
                                <small style="color: rgba(255,255,255,0.7);">(40%)</small>
                            </th>
                            <th style="width: 100px;">Nilai Akhir</th>
                            <th style="width: 70px;">Grade</th>
                            <th style="width: 120px;">Keterangan</th>
                            <th style="width: 80px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $no = 1; @endphp
                        @foreach($nilaiList as $tahun => $items)
                            @foreach($items as $nilai)
                                <tr class="fade-in-up" style="animation-delay: {{ $loop->index * 0.03 }}s">
                                    <td class="text-center fw-bold text-muted">{{ $no++ }}</td>
                                    <td>
                                        <div class="fw-semibold">
                                            {{ $nilai->mataPelajaran->nama_mapel ?? 'Tidak Diketahui' }}
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge-semester {{ strtolower($nilai->semester) }}">
                                            {{ $nilai->semester }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="text-muted">{{ $nilai->tahun_ajaran }}</span>
                                    </td>
                                    <td class="text-center">
                                        {{ $nilai->kehadiran ?? 0 }}
                                    </td>
                                    <td class="text-center">
                                        {{ $nilai->tugas ?? 0 }}
                                    </td>
                                    <td class="text-center">
                                        {{ $nilai->nilai_uts ?? 0 }}
                                    </td>
                                    <td class="text-center">
                                        {{ $nilai->nilai_uas ?? 0 }}
                                    </td>
                                    <td>
                                        <span class="badge-nilai {{ $nilai->nilai_akhir ? ($nilai->nilai_akhir >= 85 ? 'sangat-baik' : ($nilai->nilai_akhir >= 70 ? 'baik' : ($nilai->nilai_akhir >= 55 ? 'cukup' : 'kurang'))) : 'empty' }}">
                                            {{ $nilai->nilai_akhir ? number_format($nilai->nilai_akhir, 2) : '-' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge-grade {{ $nilai->grade ? 'grade-' . strtolower($nilai->grade) : 'empty' }}">
                                            {{ $nilai->grade ?? '-' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge {{ $nilai->keterangan == 'Tuntas' ? 'bg-success' : ($nilai->keterangan == 'Tidak Tuntas' ? 'bg-danger' : 'bg-secondary') }} 
                                                     px-3 py-2 fw-semibold">
                                            {{ $nilai->keterangan ?? 'Belum Dinilai' }}
                                        </span>
                                    </td>
                                    <td>
                                        <button type="button" 
                                                class="btn-detail" 
                                                data-nilai-id="{{ $nilai->id }}"
                                                data-bs-toggle="modal" 
                                                data-bs-target="#detailModal">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="empty-state">
                    <i class="fas fa-file-alt"></i>
                    <h5>Belum Ada Data Nilai</h5>
                    <p>
                        Belum ada data nilai yang tersedia untuk Anda.
                        @if(request('mata_pelajaran_id') || request('semester') || request('tahun_ajaran'))
                            <br>Coba ubah filter untuk melihat data lainnya.
                        @endif
                    </p>
                    @if(!request('mata_pelajaran_id') && !request('semester') && !request('tahun_ajaran'))
                        <p class="text-muted mt-3">
                            <i class="fas fa-info-circle me-1"></i> Nilai akan muncul setelah guru menginput nilai.
                        </p>
                    @endif
                </div>
            @endif
        </div>
    </div>

    <!-- ============================================ -->
    <!-- DETAIL MODAL -->
    <!-- ============================================ -->
    <div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-info-circle text-success me-2"></i>
                        Detail Nilai
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="detailBody">
                    <div class="text-center py-4">
                        <div class="spinner-border text-success" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2 text-muted">Memuat data...</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    // ============================================
    // DETAIL MODAL
    // ============================================
    $('#detailModal').on('show.bs.modal', function(e) {
        const button = $(e.relatedTarget);
        const nilaiId = button.data('nilai-id');
        const modalBody = $('#detailBody');
        
        // Show loading
        modalBody.html(`
            <div class="text-center py-4">
                <div class="spinner-border text-success" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2 text-muted">Memuat data...</p>
            </div>
        `);

        // Fetch data
        $.ajax({
            url: '{{ url("siswa/nilai/detail") }}/' + nilaiId,
            method: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    const data = response.data;
                    
                    // Get grade class for display
                    const gradeClass = data.grade && data.grade !== '-' ? 'grade-' + data.grade.toLowerCase() : 'empty';
                    
                    modalBody.html(`
                        <div class="detail-item">
                            <span class="label">Mata Pelajaran</span>
                            <span class="value">${data.mata_pelajaran}</span>
                        </div>
                        <div class="detail-item">
                            <span class="label">Semester</span>
                            <span class="value">${data.semester}</span>
                        </div>
                        <div class="detail-item">
                            <span class="label">Tahun Ajaran</span>
                            <span class="value">${data.tahun_ajaran}</span>
                        </div>
                        <hr>
                        <div class="detail-item">
                            <span class="label">Kehadiran (10%)</span>
                            <span class="value">${data.kehadiran}</span>
                        </div>
                        <div class="detail-item">
                            <span class="label">Tugas (20%)</span>
                            <span class="value">${data.tugas}</span>
                        </div>
                        <div class="detail-item">
                            <span class="label">UTS (30%)</span>
                            <span class="value">${data.nilai_uts}</span>
                        </div>
                        <div class="detail-item">
                            <span class="label">UAS (40%)</span>
                            <span class="value">${data.nilai_uas}</span>
                        </div>
                        <hr>
                        <div class="detail-item">
                            <span class="label">Nilai Akhir</span>
                            <span class="value">
                                <span class="badge-nilai ${data.nilai_akhir >= 85 ? 'sangat-baik' : (data.nilai_akhir >= 70 ? 'baik' : (data.nilai_akhir >= 55 ? 'cukup' : 'kurang'))}">
                                    ${data.nilai_akhir.toFixed(2)}
                                </span>
                            </span>
                        </div>
                        <div class="detail-item">
                            <span class="label">Grade</span>
                            <span class="value">
                                <span class="badge-grade ${gradeClass}">
                                    ${data.grade}
                                </span>
                            </span>
                        </div>
                        <div class="detail-item">
                            <span class="label">Keterangan</span>
                            <span class="value">
                                <span class="badge ${data.keterangan == 'Tuntas' ? 'bg-success' : (data.keterangan == 'Tidak Tuntas' ? 'bg-danger' : 'bg-secondary')} px-3 py-2">
                                    ${data.keterangan}
                                </span>
                            </span>
                        </div>
                        <hr>
                        <div class="detail-item">
                            <span class="label">Dibuat</span>
                            <span class="value">${data.created_at}</span>
                        </div>
                        <div class="detail-item">
                            <span class="label">Diperbarui</span>
                            <span class="value">${data.updated_at}</span>
                        </div>
                    `);
                } else {
                    modalBody.html(`
                        <div class="text-center py-4">
                            <i class="fas fa-exclamation-circle text-danger" style="font-size: 2rem;"></i>
                            <p class="mt-2 text-danger">${response.message || 'Gagal memuat data.'}</p>
                        </div>
                    `);
                }
            },
            error: function(xhr) {
                let errorMsg = 'Terjadi kesalahan saat memuat data.';
                try {
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    }
                } catch (e) {}
                
                modalBody.html(`
                    <div class="text-center py-4">
                        <i class="fas fa-exclamation-circle text-danger" style="font-size: 2rem;"></i>
                        <p class="mt-2 text-danger">${errorMsg}</p>
                    </div>
                `);
            }
        });
    });

    // ============================================
    // FILTER AUTO SUBMIT
    // ============================================
    $('#filterMapel, #filterSemester, #filterTahun').on('change', function() {
        $('#filterForm').submit();
    });

    // ============================================
    // PRINT FUNCTION
    // ============================================
    window.print = function() {
        // Custom print styles
        const styles = `
            @media print {
                .page-header { background: linear-gradient(135deg, #1a5c2a 0%, #2e8b4a 55%, #4caf70 100%) !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
                .badge-nilai, .badge-grade, .badge-semester, .badge { 
                    -webkit-print-color-adjust: exact; 
                    print-color-adjust: exact; 
                }
                .stat-card { break-inside: avoid; }
                .table-wrapper { break-inside: auto; }
                .filter-section, .btn-print, .btn-detail, .btn-filter, .btn-reset, .table-actions { display: none !important; }
                .page-header .badge-siswa { background: rgba(255,255,255,0.2) !important; }
                .table-nilai thead th { background: #1a5c2a !important; color: white !important; }
            }
        `;
        
        const styleTag = document.createElement('style');
        styleTag.textContent = styles;
        document.head.appendChild(styleTag);
        
        window.print();
        
        // Remove style after print
        setTimeout(() => {
            styleTag.remove();
        }, 1000);
    };
});
</script>
@endpush