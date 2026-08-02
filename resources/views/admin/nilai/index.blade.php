@extends('layouts.app')
@section('title', 'Kelola Nilai')

@section('content')
<style>
    /* ===== PAGE HEADER ===== */
    .page-header {
        background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
        border-radius: 12px;
        padding: 20px 24px;
        margin-bottom: 20px;
        color: white;
        position: relative;
        overflow: hidden;
    }
    
    .page-header::before {
        content: '📊';
        position: absolute;
        right: 20px;
        bottom: 10px;
        font-size: 60px;
        opacity: 0.08;
    }
    
    .page-header h4 {
        font-weight: 700;
        margin-bottom: 2px;
        font-size: 1.1rem;
    }
    
    .page-header p {
        opacity: 0.85;
        margin-bottom: 0;
        font-size: 0.78rem;
    }

    /* ===== FILTER SECTION ===== */
    .filter-section {
        background: #fff;
        border-radius: 10px;
        padding: 16px 20px;
        margin-bottom: 16px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.06);
        border: 1px solid #e5e7eb;
    }
    
    .filter-section .filter-label {
        font-size: 0.65rem;
        font-weight: 700;
        text-transform: uppercase;
        color: #6b7280;
        margin-bottom: 4px;
        letter-spacing: 0.03em;
    }
    
    .filter-section .form-control,
    .filter-section .form-select {
        font-size: 0.78rem;
        border-radius: 6px;
        border: 1px solid #d1d5db;
        padding: 5px 10px;
        height: 32px;
        background: #fff;
    }
    
    .filter-section .form-control:focus,
    .filter-section .form-select:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 2px rgba(37,99,235,0.1);
    }
    
    .filter-row {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        align-items: flex-end;
    }
    
    .filter-group {
        flex: 1;
        min-width: 140px;
    }
    
    .filter-group.filter-action {
        flex: 0.5;
        min-width: 80px;
    }
    
    /* ===== DROPDOWN WITH INPUT ===== */
    .dropdown-wrapper {
        position: relative;
    }
    
    .dropdown-wrapper .form-control {
        padding-right: 30px;
    }
    
    .dropdown-wrapper .dropdown-toggle-btn {
        position: absolute;
        right: 8px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #6b7280;
        cursor: pointer;
        padding: 0 4px;
        font-size: 0.7rem;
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
        border-radius: 6px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        max-height: 200px;
        overflow-y: auto;
        z-index: 1000;
        display: none;
        margin-top: 2px;
    }
    
    .dropdown-options.show {
        display: block;
    }
    
    .dropdown-options .dropdown-item {
        padding: 6px 12px;
        cursor: pointer;
        font-size: 0.78rem;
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

    /* ===== BOBOT INFO ===== */
    .bobot-info {
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 8px 16px;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        font-size: 0.75rem;
    }
    
    .bobot-info .bobot-label {
        font-weight: 700;
        color: #374151;
    }
    
    .bobot-info .bobot-item {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 2px 12px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 0.7rem;
    }
    
    .bobot-info .bobot-item.bg-tugas {
        background: #dbeafe;
        color: #1e40af;
    }
    
    .bobot-info .bobot-item.bg-uts {
        background: #fef3c7;
        color: #92400e;
    }
    
    .bobot-info .bobot-item.bg-uas {
        background: #d1fae5;
        color: #065f46;
    }
    
    .bobot-info .bobot-item.bg-kehadiran {
        background: #cffafe;
        color: #155e75;
    }

    /* ===== BUTTONS ===== */
    .btn-sm-custom {
        padding: 5px 14px;
        font-size: 0.75rem;
        border-radius: 6px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        transition: all 0.2s;
        height: 32px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        text-decoration: none;
    }
    
    .btn-sm-custom:hover {
        transform: translateY(-1px);
        color: #fff;
    }
    
    .btn-primary-sm {
        background: #2563eb;
        color: #fff;
    }
    
    .btn-primary-sm:hover {
        background: #1d4ed8;
        color: #fff;
    }
    
    .btn-outline-sm {
        background: #fff;
        color: #374151;
        border: 1px solid #d1d5db;
    }
    
    .btn-outline-sm:hover {
        background: #f3f4f6;
        color: #111928;
    }
    
    .btn-pdf-sm {
        background: #ef4444;
        color: #fff;
    }
    
    .btn-pdf-sm:hover {
        background: #dc2626;
        color: #fff;
    }
    
    .btn-excel-sm {
        background: #22c55e;
        color: #fff;
    }
    
    .btn-excel-sm:hover {
        background: #16a34a;
        color: #fff;
    }

    /* ===== TABLE PANEL ===== */
    .table-panel {
        background: #fff;
        border-radius: 10px;
        border: 1px solid #e5e7eb;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0,0,0,0.04);
    }
    
    .table-panel .table-header {
        padding: 12px 16px;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        background: #fafbfc;
    }
    
    .table-panel .table-header h6 {
        font-size: 0.82rem;
        font-weight: 700;
        color: #111928;
        margin: 0;
    }

    /* ===== TABLE ===== */
    .nilai-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.78rem;
    }
    
    .nilai-table thead {
        background: #f9fafb;
    }
    
    .nilai-table th {
        padding: 10px 8px;
        font-weight: 700;
        font-size: 0.65rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #6b7280;
        border-bottom: 2px solid #e5e7eb;
        text-align: center;
        vertical-align: middle;
        white-space: nowrap;
    }
    
    .nilai-table th.text-left {
        text-align: left;
    }
    
    .nilai-table td {
        padding: 10px 8px;
        border-bottom: 1px solid #f3f4f6;
        color: #374151;
        vertical-align: middle;
        text-align: center;
    }
    
    .nilai-table td.text-left {
        text-align: left;
    }
    
    .nilai-table tbody tr:hover td {
        background: #fafbfc;
    }
    
    .nilai-table tbody tr:last-child td {
        border-bottom: none;
    }
    
    /* Column Widths */
    .nilai-table .col-no {
        width: 45px;
        min-width: 45px;
        max-width: 45px;
    }
    
    .nilai-table .col-nama {
        width: 18%;
        min-width: 140px;
        text-align: left;
    }
    
    .nilai-table .col-nilai {
        width: 10%;
        min-width: 75px;
    }
    
    .nilai-table .col-akhir {
        width: 11%;
        min-width: 85px;
    }
    
    .nilai-table .col-grade {
        width: 7%;
        min-width: 60px;
    }
    
    .nilai-table .col-aksi {
        width: 9%;
        min-width: 80px;
    }

    /* Sub header untuk bobot */
    .nilai-table .sub-header {
        font-weight: 600;
        font-size: 0.6rem;
        color: #6b7280;
        display: block;
        margin-top: 2px;
        background: #e5e7eb;
        padding: 1px 6px;
        border-radius: 10px;
    }

    /* ===== BADGES ===== */
    .badge-custom {
        display: inline-flex;
        align-items: center;
        padding: 2px 10px;
        border-radius: 12px;
        font-size: 0.65rem;
        font-weight: 600;
        white-space: nowrap;
    }
    
    .badge-custom.bg-green {
        background: #d1fae5;
        color: #065f46;
    }

    /* ===== GRADE BADGE ===== */
    .grade-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        font-weight: 800;
        font-size: 0.75rem;
    }
    
    .grade-badge.grade-a {
        background: #d1fae5;
        color: #065f46;
    }
    
    .grade-badge.grade-b {
        background: #dbeafe;
        color: #1e40af;
    }
    
    .grade-badge.grade-c {
        background: #fef3c7;
        color: #92400e;
    }
    
    .grade-badge.grade-d {
        background: #fee2e2;
        color: #991b1b;
    }

    /* ===== ACTION BUTTONS ===== */
    .action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 26px;
        height: 26px;
        border-radius: 4px;
        border: none;
        font-size: 0.65rem;
        cursor: pointer;
        transition: all 0.2s;
        text-decoration: none;
    }
    
    .action-btn:hover {
        transform: scale(1.1);
    }
    
    .action-btn.btn-edit {
        background: #fef3c7;
        color: #92400e;
    }
    
    .action-btn.btn-delete {
        background: #fee2e2;
        color: #991b1b;
    }
    
    .action-btn.btn-view {
        background: #dbeafe;
        color: #1e40af;
    }

    /* ===== SEARCH BAR ===== */
    .search-wrapper {
        position: relative;
    }
    
    .search-wrapper input {
        padding-left: 30px;
        font-size: 0.78rem;
        border-radius: 6px;
        border: 1px solid #d1d5db;
        height: 32px;
        width: 200px;
        background: #fff;
    }
    
    .search-wrapper input:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 2px rgba(37,99,235,0.1);
        outline: none;
    }
    
    .search-wrapper i {
        position: absolute;
        left: 10px;
        top: 50%;
        transform: translateY(-50%);
        color: #9ca3af;
        font-size: 0.75rem;
    }

    /* ===== PAGINATION ===== */
    .pagination-wrapper {
        padding: 10px 16px;
        border-top: 1px solid #e5e7eb;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        background: #fafbfc;
        font-size: 0.75rem;
        color: #6b7280;
    }
    
    .pagination-wrapper .pagination-links {
        display: flex;
        gap: 4px;
        align-items: center;
        flex-wrap: wrap;
    }
    
    .pagination-wrapper .pagination-links .page-item {
        list-style: none;
        display: inline-block;
    }
    
    .pagination-wrapper .pagination-links .page-link {
        padding: 4px 10px;
        border-radius: 4px;
        border: 1px solid #e5e7eb;
        background: #fff;
        color: #374151;
        text-decoration: none;
        font-size: 0.7rem;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 28px;
        cursor: pointer;
    }
    
    .pagination-wrapper .pagination-links .page-link:hover {
        background: #f3f4f6;
        border-color: #d1d5db;
    }
    
    .pagination-wrapper .pagination-links .active .page-link {
        background: #2563eb;
        color: #fff;
        border-color: #2563eb;
    }
    
    .pagination-wrapper .pagination-links .page-link i {
        font-size: 0.6rem;
    }
    
    .pagination-wrapper .pagination-links .disabled .page-link {
        opacity: 0.5;
        cursor: not-allowed;
    }
    
    .pagination-wrapper .pagination-links .page-text {
        padding: 4px 8px;
        color: #6b7280;
        font-size: 0.7rem;
    }

    /* ===== EMPTY STATE ===== */
    .empty-state {
        text-align: center;
        padding: 40px 16px;
        color: #9ca3af;
    }
    
    .empty-state i {
        font-size: 2rem;
        margin-bottom: 8px;
        opacity: 0.3;
    }
    
    .empty-state p {
        font-size: 0.8rem;
        margin: 0;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 992px) {
        .nilai-table .col-nama {
            width: 15%;
            min-width: 100px;
        }
        .nilai-table .col-nilai {
            min-width: 60px;
        }
    }
    
    @media (max-width: 768px) {
        .filter-row {
            flex-direction: column;
        }
        .filter-group {
            width: 100%;
            min-width: unset;
        }
        .filter-group.filter-action {
            flex: 1;
            min-width: unset;
        }
        .filter-group.filter-action .btn-sm-custom {
            width: 100%;
            justify-content: center;
        }
        .bobot-info {
            flex-direction: column;
            align-items: flex-start;
            gap: 4px;
        }
        .table-panel .table-header {
            flex-direction: column;
            align-items: stretch;
        }
        .search-wrapper input {
            width: 100%;
        }
        .nilai-table {
            font-size: 0.65rem;
        }
        .nilai-table th,
        .nilai-table td {
            padding: 5px 4px;
        }
        .nilai-table .col-nama {
            min-width: 80px;
        }
        .nilai-table .col-nilai {
            min-width: 50px;
        }
        .nilai-table .col-akhir {
            min-width: 60px;
        }
        .nilai-table .col-grade {
            min-width: 40px;
        }
        .nilai-table .col-aksi {
            min-width: 60px;
        }
        .pagination-wrapper {
            flex-direction: column;
            align-items: center;
        }
        .pagination-wrapper .pagination-links {
            flex-wrap: wrap;
            justify-content: center;
        }
    }
    
    @media (max-width: 576px) {
        .nilai-table th,
        .nilai-table td {
            padding: 3px 3px;
            font-size: 0.6rem;
        }
        .grade-badge {
            width: 24px;
            height: 24px;
            font-size: 0.6rem;
        }
        .action-btn {
            width: 20px;
            height: 20px;
            font-size: 0.5rem;
        }
        .nilai-table .col-nama {
            min-width: 60px;
        }
    }
</style>

<div>
    <!-- Page Header -->
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h4><i class="fas fa-chart-line me-2"></i>Kelola Nilai</h4>
                <p>Kelola dan input nilai siswa</p>
            </div>
            <div class="d-flex gap-2">
                <button onclick="downloadAllPDF()" class="btn-sm-custom btn-pdf-sm">
                    <i class="fas fa-file-pdf"></i> PDF
                </button>
                <button onclick="downloadAllExcel()" class="btn-sm-custom btn-excel-sm">
                    <i class="fas fa-file-excel"></i> Excel
                </button>
                <a href="{{ route('admin.nilai.create') }}" class="btn-sm-custom btn-primary-sm">
                    <i class="fas fa-plus"></i> Input Nilai
                </a>
            </div>
        </div>
    </div>
    
    <!-- Filter Section -->
    <div class="filter-section">
        <form method="GET" action="{{ route('admin.nilai.index') }}" id="filterForm">
            <div class="filter-row">
                <!-- TAHUN AJARAN -->
                <div class="filter-group">
                    <div class="filter-label"><i class="fas fa-calendar me-1"></i>TAHUN AJARAN</div>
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
                
                <!-- KELAS -->
                <div class="filter-group">
                    <div class="filter-label"><i class="fas fa-school me-1"></i>Kelas</div>
                    <select name="kelas_id" class="form-select">
                        <option value="">Semua Kelas</option>
                        @if(isset($kelasList) && count($kelasList) > 0)
                            @foreach($kelasList as $kelas)
                                <option value="{{ $kelas->id }}" {{ request('kelas_id') == $kelas->id ? 'selected' : '' }}>
                                    {{ $kelas->nama_kelas }}
                                </option>
                            @endforeach
                        @else
                            <option value="1" {{ request('kelas_id') == '1' ? 'selected' : '' }}>VII A</option>
                            <option value="2" {{ request('kelas_id') == '2' ? 'selected' : '' }}>VII B</option>
                            <option value="3" {{ request('kelas_id') == '3' ? 'selected' : '' }}>VIII A</option>
                            <option value="4" {{ request('kelas_id') == '4' ? 'selected' : '' }}>VIII B</option>
                            <option value="5" {{ request('kelas_id') == '5' ? 'selected' : '' }}>IX A</option>
                            <option value="6" {{ request('kelas_id') == '6' ? 'selected' : '' }}>IX B</option>
                        @endif
                    </select>
                </div>
                
                <!-- MATA PELAJARAN - DENGAN DATA LENGKAP UNTUK SMP -->
                <div class="filter-group">
                    <div class="filter-label"><i class="fas fa-book me-1"></i>MATA PELAJARAN</div>
                    <div class="dropdown-wrapper">
                        <input type="text" 
                               name="mapel" 
                               class="form-control" 
                               id="mapelInput"
                               value="{{ request('mapel', '') }}" 
                               placeholder="Cari atau ketik mapel"
                               autocomplete="off">
                        <button type="button" class="dropdown-toggle-btn" onclick="toggleDropdown('mapelDropdown')">
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        <div class="dropdown-options" id="mapelDropdown">
                            <!-- Daftar Mata Pelajaran SMP Lengkap -->
                            @php
                                $mapelSMP = [
                                    'Semua Mata Pelajaran',
                                    'Pendidikan Agama Islam',
                                    'Pendidikan Pancasila dan Kewarganegaraan',
                                    'Bahasa Indonesia',
                                    'Matematika',
                                    'Ilmu Pengetahuan Alam (IPA)',
                                    'Ilmu Pengetahuan Sosial (IPS)',
                                    'Bahasa Inggris',
                                    'Seni Budaya',
                                    'Pendidikan Jasmani, Olahraga dan Kesehatan',
                                    'Prakarya',
                                    'Informatika',
                                    'Bahasa Daerah',
                                    'Muatan Lokal'
                                ];
                            @endphp
                            
                            @foreach($mapelSMP as $mapel)
                                <div class="dropdown-item {{ request('mapel') == $mapel ? 'active' : '' }}" 
                                     onclick="selectMapel('{{ addslashes($mapel) }}')">
                                    @if($loop->first)
                                        <i class="fas fa-list me-1"></i> 
                                    @endif
                                    {{ $mapel }}
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                
                <!-- SEMESTER -->
                <div class="filter-group">
                    <div class="filter-label"><i class="fas fa-calendar-alt me-1"></i>Semester</div>
                    <select name="semester" class="form-select">
                        <option value="">Semua Semester</option>
                        <option value="Ganjil" {{ request('semester') == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                        <option value="Genap" {{ request('semester') == 'Genap' ? 'selected' : '' }}>Genap</option>
                    </select>
                </div>
                
                <!-- FILTER BUTTON -->
                <div class="filter-group filter-action">
                    <div class="filter-label">&nbsp;</div>
                    <button type="submit" class="btn-sm-custom btn-primary-sm w-100">
                        <i class="fas fa-search"></i> Filter
                    </button>
                </div>
                
                <!-- RESET BUTTON -->
                <div class="filter-group filter-action">
                    <div class="filter-label">&nbsp;</div>
                    <a href="{{ route('admin.nilai.index') }}" class="btn-sm-custom btn-outline-sm w-100" style="justify-content:center;">
                        <i class="fas fa-redo"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
    
    <!-- Bobot Info (Ringkasan) -->
    <div class="bobot-info">
        <span class="bobot-label"><i class="fas fa-weight-hanging me-1"></i>Bobot Nilai</span>
        <span class="bobot-item bg-tugas">Tugas 20%</span>
        <span class="bobot-item bg-uts">UTS 30%</span>
        <span class="bobot-item bg-uas">UAS 40%</span>
        <span class="bobot-item bg-kehadiran">Kehadiran 10%</span>
        <span class="bobot-item" style="background: #e5e7eb; color: #374151;">Total 100%</span>
    </div>
    
    <!-- Table Panel -->
    <div class="table-panel">
        <div class="table-header">
            <h6><i class="fas fa-list me-2" style="color:#2563eb;"></i>Daftar Nilai</h6>
            <div class="d-flex align-items-center gap-3 flex-wrap">
                <div class="search-wrapper">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Cari siswa..." id="searchStudent" onkeyup="searchTable()">
                </div>
            </div>
        </div>
        
        <div class="table-responsive">
            <table class="nilai-table" id="nilaiTable">
                <thead>
                    <tr>
                        <th class="col-no">No</th>
                        <th class="col-nama text-left">Nama Siswa</th>
                        <th class="col-nilai">
                            Tugas
                            <span class="sub-header">20%</span>
                        </th>
                        <th class="col-nilai">
                            UTS
                            <span class="sub-header">30%</span>
                        </th>
                        <th class="col-nilai">
                            UAS
                            <span class="sub-header">40%</span>
                        </th>
                        <th class="col-nilai">
                            Kehadiran
                            <span class="sub-header">10%</span>
                        </th>
                        <th class="col-akhir">Nilai Akhir</th>
                        <th class="col-grade">Grade</th>
                        <th class="col-aksi">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @if(isset($nilai) && count($nilai) > 0)
                        @foreach($nilai as $index => $item)
                        @php
                            $kehadiran = $item->kehadiran ?? 0;
                            $tugas = $item->tugas ?? 0;
                            $uts = $item->nilai_uts ?? 0;
                            $uas = $item->nilai_uas ?? 0;
                            
                            $nilaiAkhir = ($kehadiran * 0.1) + ($tugas * 0.2) + ($uts * 0.3) + ($uas * 0.4);
                            
                            if ($nilaiAkhir >= 85) {
                                $grade = 'A';
                                $gradeClass = 'grade-a';
                            } elseif ($nilaiAkhir >= 75) {
                                $grade = 'B';
                                $gradeClass = 'grade-b';
                            } elseif ($nilaiAkhir >= 60) {
                                $grade = 'C';
                                $gradeClass = 'grade-c';
                            } else {
                                $grade = 'D';
                                $gradeClass = 'grade-d';
                            }
                        @endphp
                        <tr>
                            <td class="col-no">{{ $loop->iteration }}</td>
                            <td class="col-nama text-left"><strong>{{ isset($item->siswa) ? $item->siswa->nama : '-' }}</strong></td>
                            <td class="col-nilai"><strong>{{ number_format($tugas, 2) }}</strong></td>
                            <td class="col-nilai"><strong>{{ number_format($uts, 2) }}</strong></td>
                            <td class="col-nilai"><strong>{{ number_format($uas, 2) }}</strong></td>
                            <td class="col-nilai"><strong>{{ number_format($kehadiran, 2) }}</strong></td>
                            <td class="col-akhir">
                                <span class="badge-custom bg-green"><strong>{{ number_format($nilaiAkhir, 2) }}</strong></span>
                            </td>
                            <td class="col-grade">
                                <span class="grade-badge {{ $gradeClass }}">{{ $grade }}</span>
                            </td>
                            <td class="col-aksi">
                                <div style="display:flex; gap:3px; justify-content:center;">
                                    <a href="{{ route('admin.nilai.show', $item->id) }}" class="action-btn btn-view" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.nilai.edit', $item->id) }}" class="action-btn btn-edit" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button onclick="confirmDelete({{ $item->id }}, '{{ isset($item->siswa) ? addslashes($item->siswa->nama) : 'Nilai' }}')"
                                            class="action-btn btn-delete" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="9">
                                <div class="empty-state">
                                    <i class="fas fa-chart-line"></i>
                                    <p>Belum ada data nilai</p>
                                    <a href="{{ route('admin.nilai.create') }}" class="btn-sm-custom btn-primary-sm" style="margin-top:10px;">
                                        <i class="fas fa-plus"></i> Tambah Nilai
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="pagination-wrapper">
            <span>
                @if(isset($nilai) && count($nilai) > 0)
                    @if(method_exists($nilai, 'total'))
                        Menampilkan {{ $nilai->firstItem() }} sampai {{ $nilai->lastItem() }} dari {{ $nilai->total() }} data
                    @else
                        Menampilkan 1 sampai {{ count($nilai) }} dari {{ count($nilai) }} data
                    @endif
                @else
                    Menampilkan 0 dari 0 data
                @endif
            </span>
            <div class="pagination-links">
                @if(isset($nilai) && count($nilai) > 0 && method_exists($nilai, 'links') && $nilai->hasPages())
                    {{ $nilai->appends(request()->query())->links() }}
                @else
                    <nav>
                        <ul class="pagination" style="margin:0; display:flex; gap:4px; list-style:none; padding:0; align-items:center; flex-wrap:wrap;">
                            <li class="page-item disabled">
                                <span class="page-link"><i class="fas fa-chevron-left"></i></span>
                            </li>
                            
                            @for($i = 1; $i <= 10; $i++)
                                <li class="page-item {{ $i == 1 ? 'active' : '' }}">
                                    <span class="page-link" onclick="goToPage({{ $i }})">{{ $i }}</span>
                                </li>
                            @endfor
                            
                            <li class="page-item disabled">
                                <span class="page-text">/ halaman</span>
                            </li>
                            
                            <li class="page-item">
                                <span class="page-link" onclick="goToPage(2)"><i class="fas fa-chevron-right"></i></span>
                            </li>
                        </ul>
                    </nav>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content" style="border-radius:10px; border:none;">
            <div class="modal-header border-bottom-0 pb-0">
                <h6 class="modal-title fw-bold" style="font-size:0.85rem;">
                    <i class="fas fa-trash-alt text-danger me-2"></i>Konfirmasi Hapus
                </h6>
                <button type="button" class="btn-close btn-sm" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p style="font-size:0.8rem; margin-bottom:4px;">Yakin hapus nilai siswa</p>
                <p class="fw-bold" style="font-size:0.9rem;" id="deleteNilaiName"></p>
                <small class="text-muted" style="font-size:0.7rem;">Data tidak dapat dikembalikan!</small>
            </div>
            <div class="modal-footer border-top-0">
                <button class="btn btn-sm btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>Batal
                </button>
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">
                        <i class="fas fa-trash me-1"></i>Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // ===== DROPDOWN FUNCTIONS =====
    function generateTahunOptions() {
        const currentYear = new Date().getFullYear();
        const options = [];
        for (let year = currentYear - 10; year <= currentYear + 5; year++) {
            options.push(year + '/' + (year + 1));
        }
        return options;
    }
    
    // Fungsi untuk memilih mata pelajaran dari dropdown
    function selectMapel(mapel) {
        document.getElementById('mapelInput').value = mapel;
        document.getElementById('mapelDropdown').classList.remove('show');
        document.getElementById('filterForm').submit();
    }
    
    function toggleDropdown(dropdownId) {
        const dropdown = document.getElementById(dropdownId);
        const isOpen = dropdown.classList.contains('show');
        
        // Tutup semua dropdown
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
        // Mapel dropdown sudah diisi dari server (blade), tidak perlu dipopulate ulang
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
        if (e.key === 'Enter') document.getElementById('filterForm').submit();
    });
    document.getElementById('mapelInput').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') document.getElementById('filterForm').submit();
    });
    
    // ===== PAGINATION FUNCTIONS =====
    function goToPage(page) {
        const url = new URL(window.location.href);
        url.searchParams.set('page', page);
        window.location.href = url.toString();
    }
    
    // ===== DELETE CONFIRMATION =====
    function confirmDelete(id, name) {
        document.getElementById('deleteNilaiName').innerText = name;
        document.getElementById('deleteForm').action = '/admin/nilai/' + id;
        new bootstrap.Modal(document.getElementById('deleteModal')).show();
    }
    
    // ===== SEARCH TABLE =====
    function searchTable() {
        const input = document.getElementById('searchStudent');
        const filter = input.value.toLowerCase();
        const table = document.getElementById('nilaiTable');
        const rows = table.getElementsByTagName('tr');
        
        for (let i = 1; i < rows.length; i++) {
            const row = rows[i];
            const nameCell = row.getElementsByTagName('td')[1];
            if (nameCell) {
                const textValue = nameCell.textContent || nameCell.innerText;
                row.style.display = textValue.toLowerCase().indexOf(filter) > -1 ? '' : 'none';
            }
        }
    }
    
    // ===== DOWNLOAD PDF =====
    function downloadAllPDF() {
        window.location.href = "{{ route('admin.nilai.pdf') }}";
    }
    
    // ===== DOWNLOAD EXCEL =====
    function downloadAllExcel() {
        window.location.href = "{{ route('admin.nilai.excel') }}";
    }
</script>
@endpush
@endsection