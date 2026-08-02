@extends('layouts.app')
@section('title', 'Data Mata Pelajaran')

@section('content')
<style>
    /* ===== GLOBAL STYLE ===== */
    * {
        font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
    }

    /* ===== PAGE HEADER ===== */
    .page-header {
        background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
        border-radius: 16px;
        padding: 24px 28px;
        margin-bottom: 24px;
        color: white;
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    
    .page-header::before {
        content: '📚';
        position: absolute;
        right: 20px;
        bottom: 10px;
        font-size: 80px;
        opacity: 0.1;
    }
    
    .page-header h1 {
        font-size: 1.4rem;
        font-weight: 700;
        margin-bottom: 6px;
        letter-spacing: -0.3px;
    }
    
    .page-header p {
        opacity: 0.85;
        margin-bottom: 0;
        font-size: 0.85rem;
    }

    /* ===== FILTER BAR ===== */
    .filter-bar {
        background: white;
        border: 1px solid #e9eef3;
        border-radius: 14px;
        padding: 16px 20px;
        margin-bottom: 20px;
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        align-items: flex-end;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }
    .filter-bar .form-label {
        font-size: 0.7rem;
        font-weight: 600;
        color: #5a6e8a;
        margin-bottom: 6px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .filter-bar .form-control {
        font-size: 0.85rem;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        padding: 8px 14px;
        height: 40px;
        background: #fafbfc;
        transition: all 0.2s ease;
    }
    .filter-bar .form-control:focus {
        border-color: #2563eb;
        background: white;
        box-shadow: 0 0 0 3px rgba(37,99,235,0.1);
        outline: none;
    }
    .filter-bar .fg { flex: 1; min-width: 220px; }

    /* ===== BUTTONS ===== */
    .btn-reset {
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 8px 18px;
        font-size: 0.8rem;
        font-weight: 600;
        cursor: pointer;
        height: 40px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s ease;
    }
    .btn-reset:hover { 
        background: #e2e8f0; 
        color: #1e293b;
        transform: translateY(-1px);
    }

    .btn-add {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        color: white;
        border: none;
        border-radius: 10px;
        padding: 9px 20px;
        font-size: 0.8rem;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s ease;
        white-space: nowrap;
        box-shadow: 0 2px 4px rgba(37,99,235,0.2);
    }
    .btn-add:hover { 
        color: white; 
        opacity: 0.9; 
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(37,99,235,0.25);
    }

    .btn-pdf {
        background: white;
        color: #dc2626;
        border: 1px solid #fecaca;
        border-radius: 10px;
        padding: 8px 18px;
        font-size: 0.8rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        transition: all 0.2s ease;
        background: #fef2f2;
    }
    .btn-pdf:hover { 
        background: #fee2e2; 
        transform: translateY(-1px);
    }

    /* ===== STATS CARDS ===== */
    .stats-mini {
        display: flex;
        gap: 20px;
        margin-bottom: 28px;
        flex-wrap: wrap;
    }
    .stat-mini-card {
        background: white;
        border: 1px solid #eef2f6;
        border-radius: 16px;
        padding: 16px 24px;
        display: flex;
        align-items: center;
        gap: 16px;
        flex: 1;
        min-width: 160px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.04);
        transition: all 0.2s ease;
    }
    .stat-mini-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        border-color: #d1dbe8;
    }
    .stat-mini-card.total-mapel .stat-mini-icon { 
        background: linear-gradient(135deg, #e0e7ff, #c7d2fe); 
        color: #4338ca; 
    }
    .stat-mini-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
    }
    .stat-mini-info h3 {
        font-size: 1.5rem;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
        line-height: 1.2;
    }
    .stat-mini-info span {
        font-size: 0.7rem;
        color: #64748b;
        font-weight: 500;
        letter-spacing: 0.3px;
    }

    /* ===== TABLE PANEL ===== */
    .tbl-panel {
        background: white;
        border: 1px solid #eef2f6;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0,0,0,0.04);
    }

    .tbl-panel-header {
        padding: 16px 24px;
        border-bottom: 1px solid #f0f2f5;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        background: #fafcff;
    }
    .tbl-panel-header h6 {
        font-size: 0.9rem;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
        letter-spacing: -0.2px;
    }

    /* ===== TABLE ===== */
    .table-responsive {
        overflow-x: auto;
    }
    
    .mtable {
        width: 100%;
        border-collapse: collapse;
        min-width: 500px;
    }
    .mtable thead tr {
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
    }
    .mtable th {
        padding: 14px 20px;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: #64748b;
        text-align: left;
    }
    .mtable td {
        padding: 16px 20px;
        font-size: 0.85rem;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    .mtable tbody tr:last-child td { border-bottom: none; }
    .mtable tbody tr:hover td { background: #fafcff; }

    /* ===== NAMA MAPEL - TEKS HITAM ===== */
    .nama-mapel {
        color: #000000;
        font-size: 0.85rem;
        font-weight: 500;
        font-family: inherit;
    }
    .guru-mapel {
        color: #000000;
        font-size: 0.85rem;
        font-family: inherit;
    }
    .jam-mapel {
        color: #000000;
        font-size: 0.85rem;
        font-family: inherit;
    }

    /* Nomor urut */
    .nomor-urut {
        color: #000000;
        font-weight: 500;
    }

    /* ===== ACTION BUTTONS ===== */
    .action-cell {
        white-space: nowrap;
        min-width: 120px;
    }
    .action-buttons {
        display: inline-flex;
        gap: 8px;
        justify-content: flex-start;
        align-items: center;
        flex-direction: row;
        flex-wrap: nowrap;
    }
    .act-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border-radius: 10px;
        border: none;
        font-size: 0.8rem;
        cursor: pointer;
        transition: all 0.2s ease;
        text-decoration: none;
        flex-shrink: 0;
    }
    .act-btn:hover { transform: translateY(-2px); filter: brightness(0.95); }
    .act-edit  { background: #fef3c7; color: #b45309; }
    .act-del   { background: #fee2e2; color: #dc2626; }
    .act-view  { background: #dbeafe; color: #2563eb; }

    /* ===== EMPTY STATE ===== */
    .empty-st {
        text-align: center;
        padding: 56px 24px;
        color: #94a3b8;
    }
    .empty-st i { 
        font-size: 3rem; 
        margin-bottom: 16px; 
        opacity: 0.5; 
    }
    .empty-st p { 
        font-size: 0.9rem; 
        margin: 0 0 16px; 
        color: #64748b;
    }
    .empty-st .btn-add {
        display: inline-block;
    }

    /* ===== PAGINATION ===== */
    .info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 14px 24px;
        background: #fafcff;
        border-top: 1px solid #f0f2f5;
        font-size: 0.78rem;
        color: #5a6e8a;
        flex-wrap: wrap;
        gap: 12px;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
        .filter-bar { flex-direction: column; }
        .filter-bar .fg { min-width: 100%; }
        .stats-mini { flex-direction: column; }
        .page-header { padding: 18px 20px; }
        .page-header h1 { font-size: 1.2rem; }
        .action-buttons { gap: 6px; }
        .act-btn { width: 30px; height: 30px; }
        .mtable th, .mtable td { padding: 10px 12px; }
        .tbl-panel-header { padding: 12px 16px; }
        .info-row { flex-direction: column; text-align: center; }
    }
</style>

<!-- Page Header -->
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1><i class="fas fa-book me-2"></i>Data Mata Pelajaran</h1>
            <p>Kelola data mata pelajaran dan kurikulum sekolah</p>
        </div>
        <div class="d-flex gap-2">
            <button onclick="downloadPDF()" class="btn-pdf">
                <i class="fas fa-file-pdf"></i> Download PDF
            </button>
            <a href="{{ route('admin.mapel.create') }}" class="btn-add">
                <i class="fas fa-plus"></i> Tambah Mapel
            </a>
        </div>
    </div>
</div>

<!-- Stats Mini Cards -->
<div class="stats-mini">
    <div class="stat-mini-card total-mapel">
        <div class="stat-mini-icon">
            <i class="fas fa-book-open"></i>
        </div>
        <div class="stat-mini-info">
            <h3>{{ $totalMapel ?? 0 }}</h3>
            <span>Total Mata Pelajaran</span>
        </div>
    </div>
</div>

<!-- Filter Bar -->
<div class="filter-bar">
    <div class="fg">
        <label class="form-label"><i class="fas fa-search me-1"></i> Pencarian</label>
        <input type="text" id="searchInput" class="form-control"
               placeholder="Cari berdasarkan nama mata pelajaran...">
    </div>
    <div>
        <button onclick="resetFilters()" class="btn-reset">
            <i class="fas fa-redo-alt"></i> Reset Filter
        </button>
    </div>
</div>

<!-- Table Panel -->
<div class="tbl-panel">
    <div class="tbl-panel-header">
        <h6><i class="fas fa-list me-2" style="color:#2563eb;"></i>Daftar Mata Pelajaran</h6>
        <span style="font-size:0.75rem; background:#f1f5f9; padding:5px 12px; border-radius:20px;">
            Total: <strong style="color:#0f172a;">{{ $totalMapel ?? 0 }}</strong> mapel
        </span>
    </div>

    <div class="table-responsive">
        <table class="mtable" id="mapelTable">
            <thead>
                <tr>
                    <th style="width:10%;">No</th>
                    <th style="width:50%;">Nama Mata Pelajaran</th>
                    <th style="width:25%;">Jam/Minggu</th>
                    <th style="width:15%; text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @if(isset($mapel) && $mapel->count() > 0)
                    @foreach($mapel as $index => $m)
                    <tr>
                        <td class="nomor-urut">{{ $mapel->firstItem() + $index }}</td>
                        <td class="nama-mapel">{{ $m->nama_mapel }}</td>
                        <td class="jam-mapel">{{ $m->jam_per_minggu }} Jam</td>
                        <td class="action-cell">
                            <div class="action-buttons">
                                <a href="{{ route('admin.mapel.show', $m->id) }}" class="act-btn act-view" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.mapel.edit', $m->id) }}" class="act-btn act-edit" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button onclick="confirmDelete({{ $m->id }}, '{{ addslashes($m->nama_mapel) }}')"
                                        class="act-btn act-del" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="4">
                            <div class="empty-st">
                                <i class="fas fa-book"></i>
                                <p>Belum ada data mata pelajaran</p>
                                <a href="{{ route('admin.mapel.create') }}" class="btn-add">
                                    <i class="fas fa-plus"></i> Tambah Mapel Pertama
                                </a>
                            </div>
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>

    @if(isset($mapel) && $mapel->count() > 0 && method_exists($mapel, 'links'))
    <div class="info-row">
        <span>Menampilkan {{ $mapel->firstItem() }} - {{ $mapel->lastItem() }} dari {{ $mapel->total() }} data</span>
        <div>{{ $mapel->appends(request()->query())->links() }}</div>
    </div>
    @endif
</div>

<!-- Modal Konfirmasi Hapus -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:16px; border:none; box-shadow:0 20px 35px -10px rgba(0,0,0,0.2);">
            <div class="modal-header border-bottom-0 pb-0" style="padding: 20px 24px 0 24px;">
                <h5 class="modal-title fw-bold" style="font-size:1rem; color:#1e293b;">
                    <i class="fas fa-trash-alt text-danger me-2"></i>Konfirmasi Hapus
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" style="padding: 20px 24px;">
                <p style="font-size:0.9rem; color:#334155;">Apakah Anda yakin ingin menghapus mata pelajaran
                    <strong id="deleteMapelName" style="color:#0f172a;"></strong>?
                </p>
                <small class="text-muted" style="font-size:0.75rem;">Tindakan ini tidak dapat dibatalkan!</small>
            </div>
            <div class="modal-footer border-top-0" style="padding: 0 24px 20px 24px;">
                <button class="btn btn-secondary btn-sm" data-bs-dismiss="modal" style="border-radius:8px;">
                    <i class="fas fa-times me-1"></i>Batal
                </button>
                <form id="deleteForm" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" style="border-radius:8px;">
                        <i class="fas fa-trash me-1"></i>Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function filterTable() {
        const search = document.getElementById('searchInput').value.toLowerCase();
        const rows = document.querySelectorAll('#mapelTable tbody tr');

        rows.forEach(row => {
            if (row.querySelector('td[colspan]')) return;
            const cells = row.querySelectorAll('td');
            if (cells.length < 4) return;

            const namaMapel = cells[1]?.innerText.toLowerCase() || '';

            let show = true;
            if (search && !namaMapel.includes(search)) {
                show = false;
            }

            row.style.display = show ? '' : 'none';
        });
    }

    function resetFilters() {
        document.getElementById('searchInput').value = '';
        filterTable();
    }

    function confirmDelete(id, name) {
        document.getElementById('deleteMapelName').innerText = name;
        document.getElementById('deleteForm').action = '/admin/mapel/' + id;
        new bootstrap.Modal(document.getElementById('deleteModal')).show();
    }

    function downloadPDF() {
        window.location.href = "{{ route('admin.mapel.pdf') }}";
    }

    document.getElementById('searchInput').addEventListener('keyup', filterTable);
</script>
@endpush
@endsection