@extends('layouts.app')
@section('title', 'Data Siswa')

@section('content')
<style>
    /* ===== PAGE HEADER - GRADIENT BLUE ===== */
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
        content: '👨‍🎓';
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

    /* ===== FILTER BAR ===== */
    .filter-bar {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 14px 18px;
        margin-bottom: 16px;
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        align-items: flex-end;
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
    .filter-bar .fg { flex: 1; min-width: 160px; }

    /* ===== BUTTONS ===== */
    .btn-reset {
        background: #f3f4f6;
        color: #374151;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        padding: 7px 14px;
        font-size: 0.83rem;
        font-weight: 600;
        cursor: pointer;
        height: 36px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: background 0.2s;
    }
    .btn-reset:hover { background: #e5e7eb; }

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
    .stat-mini-card.total-siswa .stat-mini-icon { background: #dbeafe; color: #1a56db; }
    .stat-mini-card.total-laki .stat-mini-icon { background: #d1fae5; color: #0e9f6e; }
    .stat-mini-card.total-perempuan .stat-mini-icon { background: #fce7f3; color: #db2777; }
    .stat-mini-card.total-kelas .stat-mini-icon { background: #fef3c7; color: #e3a008; }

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

    /* ===== TABLE ===== */
    .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    
    .stable {
        width: 100%;
        border-collapse: collapse;
        min-width: 900px;
    }
    .stable thead tr {
        background: #f9fafb;
        border-bottom: 2px solid #e5e7eb;
    }
    .stable th {
        padding: 12px 12px;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #6b7280;
        white-space: nowrap;
        text-align: left;
    }
    .stable td {
        padding: 12px 12px;
        font-size: 0.84rem;
        border-bottom: 1px solid #f3f4f6;
        vertical-align: middle;
    }
    .stable tbody tr:last-child td { border-bottom: none; }
    .stable tbody tr:hover td { background: #f9fafb; }

    /* ===== KOLOM DENGAN TEKS HITAM ===== */
    .text-black {
        color: #000000 !important;
    }
    
    .siswa-nis,
    .siswa-nama,
    .siswa-jk,
    .siswa-tanggal,
    .siswa-kelas {
        color: #000000;
    }

    /* ===== AVATAR ===== */
    .s-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #e5e7eb;
    }
    .s-avatar-ph {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: linear-gradient(135deg, #eff6ff, #dbeafe);
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid #e5e7eb;
    }
    .s-avatar-ph i { font-size: 0.9rem; color: #1a56db; }

    /* ===== BADGES (untuk status khusus) ===== */
    .bx {
        display: inline-flex;
        align-items: center;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
        white-space: nowrap;
    }
    .bx-danger {
        background: #fee2e2;
        color: #991b1b;
    }

    /* ===== ACTION BUTTONS ===== */
    .action-buttons {
        display: flex;
        gap: 6px;
        justify-content: center;
        align-items: center;
    }
    .act-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        border-radius: 7px;
        border: none;
        font-size: 0.75rem;
        cursor: pointer;
        transition: all 0.2s;
        text-decoration: none;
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
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 20px;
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

    @media (max-width: 768px) {
        .filter-bar { flex-direction: column; }
        .filter-bar .fg { min-width: 100%; }
        .stable { min-width: 800px; }
        .stats-mini { flex-direction: column; }
        .scroll-indicator { display: block; }
        .page-header { padding: 20px; }
        .page-header h1 { font-size: 1.3rem; }
    }
    
    @media (min-width: 769px) and (max-width: 1000px) {
        .scroll-indicator { display: block; }
        .stable { min-width: 850px; }
    }
    
    @media (min-width: 1001px) {
        .scroll-indicator { display: none; }
    }
</style>

<!-- Page Header - Gradient Blue -->
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1><i class="fas fa-users me-2"></i>Data Siswa</h1>
            <p>Kelola data siswa dan informasi akademik</p>
        </div>
        <div class="d-flex gap-2">
            <button onclick="downloadPDF()" class="btn-pdf">
                <i class="fas fa-file-pdf"></i> Download PDF
            </button>
            <a href="{{ route('admin.siswa.create') }}" class="btn-add">
                <i class="fas fa-plus"></i> Tambah Siswa
            </a>
        </div>
    </div>
</div>

<!-- Stats Mini Cards -->
<div class="stats-mini">
    <div class="stat-mini-card total-siswa">
        <div class="stat-mini-icon"><i class="fas fa-users"></i></div>
        <div class="stat-mini-info">
            <h3>{{ $totalSiswa ?? 0 }}</h3>
            <span>Total Siswa</span>
        </div>
    </div>
    <div class="stat-mini-card total-laki">
        <div class="stat-mini-icon"><i class="fas fa-mars"></i></div>
        <div class="stat-mini-info">
            <h3>{{ $totalLaki ?? 0 }}</h3>
            <span>Laki-laki</span>
        </div>
    </div>
    <div class="stat-mini-card total-perempuan">
        <div class="stat-mini-icon"><i class="fas fa-venus"></i></div>
        <div class="stat-mini-info">
            <h3>{{ $totalPerempuan ?? 0 }}</h3>
            <span>Perempuan</span>
        </div>
    </div>
    <div class="stat-mini-card total-kelas">
        <div class="stat-mini-icon"><i class="fas fa-building"></i></div>
        <div class="stat-mini-info">
            <h3>{{ $totalKelas ?? 0 }}</h3>
            <span>Total Kelas</span>
        </div>
    </div>
</div>

<!-- Filter Bar -->
<form method="GET" action="{{ route('admin.siswa.index') }}" id="filterForm">
    <div class="filter-bar">
        <div class="fg">
            <label class="form-label"><i class="fas fa-search me-1"></i>Cari Siswa</label>
            <input type="text" id="searchInput" name="search" class="form-control" 
                   placeholder="Cari nama atau NIS..." value="{{ request('search') }}">
        </div>
        <div class="fg">
            <label class="form-label"><i class="fas fa-building me-1"></i>Filter Kelas</label>
            <select id="kelasFilter" name="kelas_id" class="form-select">
                <option value="">Semua Kelas</option>
                @if(isset($kelasList) && $kelasList->count() > 0)
                    @foreach($kelasList as $kelas)
                        <option value="{{ $kelas->id }}" {{ request('kelas_id') == $kelas->id ? 'selected' : '' }}>
                            {{ $kelas->nama_kelas }}
                        </option>
                    @endforeach
                @endif
            </select>
        </div>
        <div class="fg">
            <label class="form-label"><i class="fas fa-venus-mars me-1"></i>Filter Jenis Kelamin</label>
            <select id="genderFilter" name="gender" class="form-select">
                <option value="">Semua</option>
                <option value="L" {{ request('gender') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                <option value="P" {{ request('gender') == 'P' ? 'selected' : '' }}>Perempuan</option>
            </select>
        </div>
        <div>
            <button type="submit" class="btn-add" style="height:36px; padding: 0 16px;">
                <i class="fas fa-filter"></i> Filter
            </button>
            <a href="{{ route('admin.siswa.index') }}" class="btn-reset">
                <i class="fas fa-redo"></i> Reset
            </a>
        </div>
    </div>
</form>

<!-- Scroll Indicator -->
<div class="scroll-indicator">
    <i class="fas fa-arrows-alt-h"></i> Geser ke kanan untuk melihat semua kolom <i class="fas fa-arrows-alt-h"></i>
</div>

<!-- Table Panel -->
<div class="tbl-panel">
    <div class="tbl-panel-header">
        <h6><i class="fas fa-list me-2" style="color:#1a56db;"></i>Daftar Siswa</h6>
        <span>Total: <strong>{{ $totalSiswa ?? 0 }}</strong> siswa</span>
    </div>

    <div class="table-responsive">
        <table class="stable" id="siswaTable">
            <thead>
                <tr>
                    <th style="width:5%;">No</th>
                    <th style="width:8%;">Foto</th>
                    <th style="width:15%;">NIS</th>
                    <th style="width:22%;">Nama Siswa</th>
                    <th style="width:12%;">Jenis Kelamin</th>
                    <th style="width:15%;">Tanggal Lahir</th>
                    <th style="width:13%;">Kelas</th>
                    <th style="width:10%; text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @if(isset($siswa) && $siswa->count() > 0)
                    @foreach($siswa as $index => $s)
                    <tr>
                        <td class="text-black">{{ $siswa->firstItem() + $index }}</td>
                        <td>
                            @if($s->foto && file_exists(public_path('uploads/siswa/' . $s->foto)))
                                <img src="{{ asset('uploads/siswa/' . $s->foto) }}" class="s-avatar" alt="{{ $s->nama }}">
                            @else
                                <div class="s-avatar-ph">
                                    <i class="fas fa-user-graduate"></i>
                                </div>
                            @endif
                        </td>
                        <td class="siswa-nis">{{ $s->nis }}</td>
                        <td class="siswa-nama"><strong>{{ $s->nama }}</strong></td>
                        <td class="siswa-jk">{{ $s->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                        <td class="siswa-tanggal">{{ $s->tanggal_lahir ? \Carbon\Carbon::parse($s->tanggal_lahir)->format('d/m/Y') : '-' }}</td>
                        <td class="siswa-kelas">
                            @if($s->kelas)
                                {{ $s->kelas->nama_kelas }}
                            @else
                                <span class="bx bx-danger">Belum kelas</span>
                            @endif
                        </td>
                        <td style="text-align:center;">
                            <div class="action-buttons">
                                <a href="{{ route('admin.siswa.show', $s->id) }}" class="act-btn act-view" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.siswa.edit', $s->id) }}" class="act-btn act-edit" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button onclick="confirmDelete({{ $s->id }}, '{{ addslashes($s->nama) }}')"
                                        class="act-btn act-del" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="8">
                            <div class="empty-st">
                                <i class="fas fa-users"></i>
                                <p>Belum ada data siswa</p>
                                <a href="{{ route('admin.siswa.create') }}" class="btn-add" style="margin: 0 auto;">
                                    <i class="fas fa-plus"></i> Tambah Siswa Pertama
                                </a>
                            </div>
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>

    @if(isset($siswa) && $siswa->count() > 0 && method_exists($siswa, 'links'))
    <div class="info-row">
        <span>Menampilkan {{ $siswa->firstItem() }} - {{ $siswa->lastItem() }} dari {{ $siswa->total() }} data</span>
        <div>{{ $siswa->appends(request()->query())->links() }}</div>
    </div>
    @endif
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
                <p style="font-size:0.88rem;">Apakah Anda yakin ingin menghapus data siswa
                    <strong id="deleteSiswaName"></strong>?
                </p>
                <small class="text-muted">Tindakan ini tidak dapat dibatalkan dan akan menghapus semua data terkait!</small>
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
        document.getElementById('deleteSiswaName').innerText = name;
        document.getElementById('deleteForm').action = '/admin/siswa/' + id;
        new bootstrap.Modal(document.getElementById('deleteModal')).show();
    }

    function downloadPDF() {
        window.location.href = "{{ route('admin.siswa.pdf') }}";
    }

    // Auto submit form when select changes
    document.getElementById('kelasFilter').addEventListener('change', function() {
        document.getElementById('filterForm').submit();
    });

    document.getElementById('genderFilter').addEventListener('change', function() {
        document.getElementById('filterForm').submit();
    });

    // Search with debounce
    let searchTimeout;
    document.getElementById('searchInput').addEventListener('keyup', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            document.getElementById('filterForm').submit();
        }, 500);
    });
</script>
@endpush
@endsection