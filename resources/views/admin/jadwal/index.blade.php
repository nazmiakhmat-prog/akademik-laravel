@extends('layouts.app')
@section('title', 'Data Jadwal')

@section('content')
<style>
    /* ===== PAGE HEADER ===== */
    .page-header {
        background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
        border-radius: 20px;
        padding: 28px 32px;
        margin-bottom: 28px;
        color: white;
        position: relative;
        overflow: hidden;
    }
    
    .page-header::before {
        content: '📅';
        position: absolute;
        right: 20px;
        bottom: 10px;
        font-size: 80px;
        opacity: 0.1;
    }
    
    .page-header h1 {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 6px;
    }
    
    .page-header p {
        opacity: 0.9;
        margin-bottom: 0;
        font-size: 0.85rem;
    }

    /* ===== STATS CARDS MINI ===== */
    .stats-mini {
        display: flex;
        gap: 16px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    .stat-mini-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 12px 20px;
        display: flex;
        align-items: center;
        gap: 12px;
        flex: 1;
        min-width: 140px;
    }
    .stat-mini-card.total-jadwal .stat-mini-icon { background: #dbeafe; color: #1a56db; }
    .stat-mini-card.total-kelas .stat-mini-icon { background: #d1fae5; color: #0e9f6e; }
    .stat-mini-card.total-mapel .stat-mini-icon { background: #fef3c7; color: #e3a008; }
    .stat-mini-card.total-guru .stat-mini-icon { background: #ede9fe; color: #7e3af2; }

    .stat-mini-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }
    .stat-mini-info h3 {
        font-size: 1.3rem;
        font-weight: 800;
        color: #111928;
        margin: 0;
        line-height: 1.2;
    }
    .stat-mini-info span {
        font-size: 0.7rem;
        color: #6b7280;
    }

    /* ===== FILTER BAR ===== */
    .filter-bar {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 16px 20px;
        margin-bottom: 20px;
    }
    .filter-bar .form-label {
        font-size: 0.75rem;
        font-weight: 600;
        color: #374151;
        margin-bottom: 4px;
    }
    .filter-bar .form-control,
    .filter-bar .form-select {
        font-size: 0.83rem;
        border-radius: 8px;
        border: 1px solid #d1d5db;
        padding: 7px 12px;
        height: 36px;
    }
    .filter-bar .form-control:focus,
    .filter-bar .form-select:focus {
        border-color: #1a56db;
        box-shadow: 0 0 0 2px rgba(26,86,219,0.1);
    }

    .filter-row {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        align-items: flex-end;
    }
    .filter-group {
        flex: 1;
        min-width: 160px;
    }

    /* ===== BUTTONS ===== */
    .btn-primary-custom {
        background: linear-gradient(135deg, #1a56db, #1e429f);
        color: white;
        border: none;
        border-radius: 8px;
        padding: 7px 18px;
        font-size: 0.83rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        transition: all 0.2s;
        height: 36px;
    }
    .btn-primary-custom:hover { opacity: 0.9; transform: translateY(-1px); color: white; }

    .btn-secondary-custom {
        background: #f3f4f6;
        color: #374151;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        padding: 7px 14px;
        font-size: 0.83rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        cursor: pointer;
        transition: background 0.2s;
        height: 36px;
        text-decoration: none;
    }
    .btn-secondary-custom:hover { background: #e5e7eb; color: #111928; }

    .btn-add {
        background: linear-gradient(135deg, #1a56db, #1e429f);
        color: white;
        border: none;
        border-radius: 8px;
        padding: 8px 16px;
        font-size: 0.83rem;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s;
        white-space: nowrap;
    }
    .btn-add:hover { color: white; opacity: 0.9; transform: translateY(-1px); }

    .btn-pdf {
        background: white;
        color: #ef4444;
        border: 1px solid #fca5a5;
        border-radius: 8px;
        padding: 7px 14px;
        font-size: 0.83rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        transition: all 0.2s;
    }
    .btn-pdf:hover { background: #fee2e2; }

    /* ===== TABLE PANEL ===== */
    .tbl-panel {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        overflow: hidden;
    }

    .tbl-panel-header {
        padding: 14px 20px;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }
    .tbl-panel-header h6 {
        font-size: 0.9rem;
        font-weight: 700;
        color: #111928;
        margin: 0;
    }

    /* ===== TABLE DENGAN SCROLL HORIZONTAL ===== */
    .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    
    .j-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 800px;
    }
    .j-table thead tr {
        background: #f9fafb;
        border-bottom: 2px solid #e5e7eb;
    }
    .j-table th {
        padding: 11px 12px;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #6b7280;
        white-space: nowrap;
    }
    .j-table td {
        padding: 10px 12px;
        font-size: 0.82rem;
        border-bottom: 1px solid #f3f4f6;
        vertical-align: middle;
        white-space: nowrap;
    }
    .j-table tbody tr:last-child td { border-bottom: none; }
    .j-table tbody tr:hover td { background: #f9fafb; }

    /* ===== KOLOM DENGAN TEKS HITAM (TANPA BADGE) ===== */
    .text-black-cell {
        color: #000000 !important;
        font-weight: 500;
    }
    
    /* Kelas, Mata Pelajaran, Guru, Hari, Jam Pelajaran - TEKS HITAM */
    .jadwal-kelas,
    .jadwal-mapel,
    .jadwal-guru,
    .jadwal-hari,
    .jadwal-jam {
        color: #000000;
        font-weight: 500;
    }

    /* ===== BADGES UNTUK HARI (TETAP SEPERTI SEMULA) ===== */
    .badge-senin { background: #dbeafe; color: #1e40af; }
    .badge-selasa { background: #d1fae5; color: #065f46; }
    .badge-rabu { background: #fed7aa; color: #9a3412; }
    .badge-kamis { background: #fce7f3; color: #9d174d; }
    .badge-jumat { background: #e0e7ff; color: #3730a3; }

    /* ===== ACTION BUTTONS ===== */
    .action-cell {
        white-space: nowrap;
        min-width: 100px;
        text-align: center;
    }
    .action-buttons {
        display: inline-flex;
        gap: 6px;
        justify-content: center;
        align-items: center;
        flex-direction: row;
        flex-wrap: nowrap;
    }
    .act-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        border-radius: 6px;
        border: none;
        font-size: 0.7rem;
        cursor: pointer;
        transition: all 0.2s;
        text-decoration: none;
        flex-shrink: 0;
    }
    .act-btn:hover { transform: translateY(-1px); opacity: 0.85; }
    .act-edit  { background: #fef3c7; color: #92400e; }
    .act-del   { background: #fee2e2; color: #991b1b; }
    .act-view  { background: #dbeafe; color: #1e40af; }

    /* ===== EMPTY STATE ===== */
    .empty-st {
        text-align: center;
        padding: 48px 16px;
        color: #9ca3af;
    }
    .empty-st i { font-size: 2.5rem; margin-bottom: 10px; opacity: 0.4; }
    .empty-st p { font-size: 0.85rem; margin: 0 0 12px; }

    /* ===== PAGINATION ===== */
    .info-row {
        display: flex; justify-content: space-between; align-items: center;
        padding: 10px 20px;
        background: #f9fafb;
        border-top: 1px solid #e5e7eb;
        font-size: 0.78rem;
        color: #6b7280;
        flex-wrap: wrap;
        gap: 10px;
    }

    /* Scroll Indicator */
    .scroll-indicator {
        display: none;
        text-align: center;
        padding: 8px;
        background: #f8fafc;
        border-radius: 8px;
        margin-bottom: 12px;
        color: #64748b;
        font-size: 0.75rem;
    }
    .scroll-indicator i {
        margin-right: 5px;
    }

    @media (max-width: 768px) {
        .filter-row { flex-direction: column; }
        .filter-group { width: 100%; }
        .stats-mini { flex-direction: column; }
        .scroll-indicator { display: block; }
        .page-header { padding: 20px; }
        .page-header h1 { font-size: 1.3rem; }
        .action-buttons { gap: 4px; }
        .act-btn { width: 26px; height: 26px; }
        .action-cell { min-width: 90px; }
        .j-table { min-width: 700px; }
    }
    
    @media (min-width: 769px) and (max-width: 1000px) {
        .scroll-indicator { display: block; }
        .j-table { min-width: 800px; }
    }
    
    @media (min-width: 1001px) {
        .scroll-indicator { display: none; }
    }
</style>

<div>
    <!-- Header (BIRU - TETAP) -->
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h1><i class="fas fa-calendar-alt me-2"></i>Data Jadwal Pelajaran</h1>
                <p>Kelola jadwal pelajaran untuk semua kelas</p>
            </div>
            <div class="d-flex gap-2">
                <button onclick="downloadPDF()" class="btn-pdf">
                    <i class="fas fa-file-pdf"></i> Download PDF
                </button>
                <a href="{{ route('admin.jadwal.create') }}" class="btn-add">
                    <i class="fas fa-plus"></i> Tambah Jadwal
                </a>
            </div>
        </div>
    </div>

    <!-- Stats Mini Cards -->
    <div class="stats-mini">
        <div class="stat-mini-card total-jadwal">
            <div class="stat-mini-icon">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <div class="stat-mini-info">
                <h3>{{ $totalJadwal ?? 0 }}</h3>
                <span>Total Jadwal</span>
            </div>
        </div>
        <div class="stat-mini-card total-kelas">
            <div class="stat-mini-icon">
                <i class="fas fa-building"></i>
            </div>
            <div class="stat-mini-info">
                <h3>{{ $totalKelas ?? 0 }}</h3>
                <span>Total Kelas</span>
            </div>
        </div>
        <div class="stat-mini-card total-mapel">
            <div class="stat-mini-icon">
                <i class="fas fa-book"></i>
            </div>
            <div class="stat-mini-info">
                <h3>{{ $totalMapel ?? 0 }}</h3>
                <span>Mata Pelajaran</span>
            </div>
        </div>
        <div class="stat-mini-card total-guru">
            <div class="stat-mini-icon">
                <i class="fas fa-chalkboard-user"></i>
            </div>
            <div class="stat-mini-info">
                <h3>{{ $totalGuru ?? 0 }}</h3>
                <span>Total Guru</span>
            </div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="filter-bar">
        <form method="GET" action="{{ route('admin.jadwal.index') }}" id="filterForm">
            <div class="filter-row">
                <div class="filter-group">
                    <label class="form-label"><i class="fas fa-search me-1"></i>Cari Jadwal</label>
                    <input type="text" name="search" class="form-control" 
                           value="{{ request('search') }}" placeholder="Cari kelas, mapel, atau guru...">
                </div>
                <div class="filter-group">
                    <label class="form-label"><i class="fas fa-calendar-day me-1"></i>Filter Hari</label>
                    <select name="hari" class="form-select">
                        <option value="">Semua Hari</option>
                        <option value="Senin" {{ request('hari') == 'Senin' ? 'selected' : '' }}>Senin</option>
                        <option value="Selasa" {{ request('hari') == 'Selasa' ? 'selected' : '' }}>Selasa</option>
                        <option value="Rabu" {{ request('hari') == 'Rabu' ? 'selected' : '' }}>Rabu</option>
                        <option value="Kamis" {{ request('hari') == 'Kamis' ? 'selected' : '' }}>Kamis</option>
                        <option value="Jumat" {{ request('hari') == 'Jumat' ? 'selected' : '' }}>Jumat</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label class="form-label"><i class="fas fa-building me-1"></i>Filter Kelas</label>
                    <select name="kelas_id" class="form-select">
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
                <div class="filter-group">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn-primary-custom w-100">
                        <i class="fas fa-search"></i> Cari
                    </button>
                </div>
                <div class="filter-group">
                    <label class="form-label">&nbsp;</label>
                    <a href="{{ route('admin.jadwal.index') }}" class="btn-secondary-custom w-100" style="display: flex; justify-content: center;">
                        <i class="fas fa-redo"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Scroll Indicator -->
    <div class="scroll-indicator">
        <i class="fas fa-arrows-alt-h"></i> Geser ke kanan untuk melihat semua kolom <i class="fas fa-arrows-alt-h"></i>
    </div>

    <!-- Table Panel -->
    <div class="tbl-panel">
        <div class="tbl-panel-header">
            <h6><i class="fas fa-list me-2" style="color:#1a56db;"></i>Daftar Jadwal Pelajaran</h6>
            <span style="font-size:0.78rem; color:#6b7280;">
                Total: <strong style="color:#111928;">{{ $totalJadwal ?? 0 }}</strong> jadwal
            </span>
        </div>

        <div class="table-responsive">
            <table class="j-table" id="jadwalTable">
                <thead>
                    <tr>
                        <th style="width:6%;">No</th>
                        <th style="width:18%;">Kelas</th>
                        <th style="width:20%;">Mata Pelajaran</th>
                        <th style="width:20%;">Guru</th>
                        <th style="width:10%;">Hari</th>
                        <th style="width:15%;">Jam Pelajaran</th>
                        <th style="width:11%; text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @if(isset($jadwal) && $jadwal->count() > 0)
                        @foreach($jadwal as $index => $item)
                        @php
                            $badgeHariClass = '';
                            switch($item->hari) {
                                case 'Senin': $badgeHariClass = 'badge-senin'; break;
                                case 'Selasa': $badgeHariClass = 'badge-selasa'; break;
                                case 'Rabu': $badgeHariClass = 'badge-rabu'; break;
                                case 'Kamis': $badgeHariClass = 'badge-kamis'; break;
                                case 'Jumat': $badgeHariClass = 'badge-jumat'; break;
                                default: $badgeHariClass = 'badge-senin';
                            }
                        @endphp
                        <tr>
                            <td class="text-black-cell">{{ $jadwal->firstItem() + $index }}</td>
                            <td class="jadwal-kelas">{{ isset($item->kelas) ? $item->kelas->nama_kelas : '-' }}</td>
                            <td class="jadwal-mapel">{{ isset($item->mapel) ? $item->mapel->nama_mapel : '-' }}</td>
                            <td class="jadwal-guru">{{ isset($item->guru) ? $item->guru->nama : '-' }}</td>
                            <td class="jadwal-hari">{{ $item->hari }}</td>
                            <td class="jadwal-jam">{{ \Carbon\Carbon::parse($item->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($item->jam_selesai)->format('H:i') }}</td>
                            <td class="action-cell">
                                <div class="action-buttons">
                                    <a href="{{ route('admin.jadwal.show', $item->id) }}" class="act-btn act-view" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.jadwal.edit', $item->id) }}" class="act-btn act-edit" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button onclick="confirmDelete({{ $item->id }}, '{{ isset($item->mapel) ? addslashes($item->mapel->nama_mapel) : 'Jadwal' }}')"
                                            class="act-btn act-del" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="7">
                                <div class="empty-st">
                                    <i class="fas fa-calendar-times"></i>
                                    <p>Belum ada data jadwal</p>
                                    <a href="{{ route('admin.jadwal.create') }}" class="btn-add" style="margin: 0 auto;">
                                        <i class="fas fa-plus"></i> Tambah Jadwal Pertama
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        @if(isset($jadwal) && $jadwal->count() > 0 && method_exists($jadwal, 'links'))
        <div class="info-row">
            <span>Menampilkan {{ $jadwal->firstItem() }} - {{ $jadwal->lastItem() }} dari {{ $jadwal->total() }} data</span>
            <div>{{ $jadwal->appends(request()->query())->links() }}</div>
        </div>
        @endif
    </div>
</div>

<!-- Modal Konfirmasi Hapus -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:14px; border:none;">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold" style="font-size:0.95rem;">
                    <i class="fas fa-trash-alt text-danger me-2"></i>Konfirmasi Hapus
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p style="font-size:0.88rem;">Apakah Anda yakin ingin menghapus jadwal
                    <strong id="deleteJadwalName"></strong>?
                </p>
                <small class="text-muted">Tindakan ini tidak dapat dibatalkan!</small>
            </div>
            <div class="modal-footer border-top-0">
                <button class="btn btn-secondary btn-sm" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>Batal
                </button>
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="fas fa-trash me-1"></i>Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function confirmDelete(id, name) {
        document.getElementById('deleteJadwalName').innerText = name;
        document.getElementById('deleteForm').action = '/admin/jadwal/' + id;
        new bootstrap.Modal(document.getElementById('deleteModal')).show();
    }
    
    function downloadPDF() {
        window.location.href = "{{ route('admin.jadwal.pdf') }}";
    }
</script>
@endpush
@endsection