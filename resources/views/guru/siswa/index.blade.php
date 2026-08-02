@extends('layouts.guru')

@section('title', 'Data Siswa')

@section('content')
<style>
    /* ========== HEADER STYLES - GREEN THEME ========== */
    .page-header {
        background: linear-gradient(135deg, #1a5c38 0%, #22914f 100%);
        border-radius: 20px;
        padding: 24px 32px;
        margin-bottom: 32px;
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
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 8px;
    }
    
    .page-header p {
        opacity: 0.9;
        margin-bottom: 0;
    }
    
    /* ========== BUTTON STYLES - GREEN THEME ========== */
    .action-buttons {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    
    .btn-action {
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 0.75rem;
        transition: all 0.2s;
    }
    
    .btn-action:hover {
        transform: translateY(-2px);
    }
    
    .btn-download {
        background: linear-gradient(135deg, #1a5c38 0%, #22914f 100%);
        color: white;
        border: none;
        padding: 8px 20px;
        border-radius: 12px;
        font-weight: 500;
        transition: all 0.2s;
    }
    
    .btn-download:hover {
        background: linear-gradient(135deg, #0e3d24 0%, #1a6e3f 100%);
        transform: translateY(-2px);
        color: white;
    }
    
    .btn-excel {
        background: linear-gradient(135deg, #1e7e34 0%, #28a745 100%);
        color: white;
        border: none;
        padding: 8px 20px;
        border-radius: 12px;
        font-weight: 500;
        transition: all 0.2s;
    }
    
    .btn-excel:hover {
        background: linear-gradient(135deg, #155d2a 0%, #1e7e34 100%);
        transform: translateY(-2px);
        color: white;
    }
    
    /* ========== STATS CARD STYLES - GREEN THEME ========== */
    .stats-card {
        background: white;
        border-radius: 16px;
        padding: 20px;
        border: 1px solid #e2e8f0;
        transition: all 0.3s;
        height: 100%;
    }
    
    .stats-card:hover {
        box-shadow: 0 8px 20px rgba(26, 92, 56, 0.12);
        transform: translateY(-2px);
    }
    
    .stats-number {
        font-size: 2rem;
        font-weight: 800;
        color: #22914f;
        margin-bottom: 4px;
    }
    
    .stats-label {
        font-size: 0.8rem;
        color: #64748b;
        font-weight: 500;
    }
    
    /* ========== FILTER STYLES - GREEN THEME ========== */
    .filter-card {
        background: white;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
        border: 1px solid #e2e8f0;
    }
    
    .search-input {
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        padding: 10px 16px;
        transition: all 0.2s;
    }
    
    .search-input:focus {
        border-color: #22914f;
        box-shadow: 0 0 0 3px rgba(34, 145, 79, 0.1);
        outline: none;
    }
    
    /* ========== TABLE STYLES - GREEN THEME ========== */
    .table-container {
        background: white;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        overflow-x: auto;
        overflow-y: visible;
        position: relative;
    }
    
    .table-container::-webkit-scrollbar {
        height: 8px;
    }
    
    .table-container::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 10px;
    }
    
    .table-container::-webkit-scrollbar-thumb {
        background: #86efac;
        border-radius: 10px;
    }
    
    .table-container::-webkit-scrollbar-thumb:hover {
        background: #22914f;
    }
    
    .table-siswa {
        width: 100%;
        min-width: 800px;
        margin-bottom: 0;
        background: white;
    }
    
    .table-siswa thead th {
        background: #f8fafc;
        padding: 16px 20px;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #64748b;
        border-bottom: 2px solid #e2e8f0;
        white-space: nowrap;
        position: sticky;
        top: 0;
        background: #f8fafc;
        z-index: 10;
    }
    
    .table-siswa tbody td {
        padding: 16px 20px;
        font-size: 0.85rem;
        color: #1e293b;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
        white-space: nowrap;
    }
    
    .table-siswa tbody tr:hover {
        background: #f0fdf4;
    }
    
    .table-siswa th:first-child,
    .table-siswa td:first-child {
        position: sticky;
        left: 0;
        background: white;
        z-index: 5;
    }
    
    .table-siswa th:first-child {
        background: #f8fafc;
        z-index: 15;
    }
    
    .table-siswa tbody tr:hover td:first-child {
        background: #f0fdf4;
    }
    
    .table-siswa th:last-child,
    .table-siswa td:last-child {
        position: sticky;
        right: 0;
        background: white;
        z-index: 5;
    }
    
    .table-siswa th:last-child {
        background: #f8fafc;
        z-index: 15;
    }
    
    .table-siswa tbody tr:hover td:last-child {
        background: #f0fdf4;
    }
    
    /* ========== BADGE STYLES - GREEN THEME ========== */
    .badge-custom {
        display: inline-flex;
        align-items: center;
        padding: 4px 12px;
        border-radius: 30px;
        font-size: 0.7rem;
        font-weight: 600;
        white-space: nowrap;
    }
    
    .badge-primary { background: #d1fae5; color: #065f46; }
    .badge-success { background: #d1fae5; color: #065f46; }
    .badge-info { background: #d1fae5; color: #065f46; }
    .badge-pink { background: #fce7f3; color: #9d174d; }
    .badge-danger { background: #fee2e2; color: #991b1b; }
    .badge-warning { background: #fed7aa; color: #9a3412; }
    .badge-secondary { background: #e2e8f0; color: #475569; }
    
    /* ========== PHOTO STYLES ========== */
    .foto-siswa {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #d1fae5;
    }
    
    .foto-placeholder {
        width: 45px;
        height: 45px;
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .foto-placeholder i {
        font-size: 1.3rem;
        color: #22914f;
    }
    
    /* ========== SCROLL INDICATOR ========== */
    .scroll-indicator {
        text-align: center;
        padding: 8px;
        background: #f0fdf4;
        border-radius: 8px;
        margin-bottom: 12px;
        color: #22914f;
        font-size: 0.75rem;
        display: none;
    }
    
    .scroll-indicator i {
        margin-right: 5px;
    }
    
    /* ========== KELAS GROUP STYLES - GREEN THEME ========== */
    .kelompok-kelas {
        margin-bottom: 32px;
    }
    
    .kelas-header {
        background: #f0fdf4;
        border-radius: 12px;
        padding: 12px 20px;
        margin-bottom: 16px;
        border-left: 4px solid #22914f;
    }
    
    .kelas-header h3 {
        font-size: 1.1rem;
        font-weight: 600;
        margin: 0;
        color: #1a5c38;
    }
    
    .kelas-header p {
        font-size: 0.75rem;
        color: #64748b;
        margin: 4px 0 0 0;
    }
    
    /* ========== EMPTY STATE ========== */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
    }
    
    .empty-state i {
        font-size: 3rem;
        color: #86efac;
        margin-bottom: 16px;
    }
    
    .empty-state p {
        color: #64748b;
        margin-bottom: 8px;
    }
    
    .empty-state small {
        color: #94a3b8;
    }
    
    /* ========== PRIMARY BUTTON - GREEN THEME ========== */
    .btn-primary {
        background: linear-gradient(135deg, #1a5c38 0%, #22914f 100%);
        border: none;
        transition: all 0.2s;
    }
    
    .btn-primary:hover {
        background: linear-gradient(135deg, #0e3d24 0%, #1a6e3f 100%);
        transform: translateY(-1px);
    }
    
    .btn-info {
        background: #d1fae5;
        border: none;
        color: #065f46;
    }
    
    .btn-info:hover {
        background: #a7f3d0;
        color: #065f46;
    }
    
    .btn-warning {
        background: #fed7aa;
        border: none;
        color: #9a3412;
    }
    
    .btn-warning:hover {
        background: #fdba74;
        color: #9a3412;
    }
    
    /* ========== RESPONSIVE STYLES ========== */
    @media (max-width: 768px) {
        .page-header {
            padding: 20px;
        }
        
        .page-header h1 {
            font-size: 1.3rem;
        }
        
        .stats-number {
            font-size: 1.5rem;
        }
        
        .foto-siswa,
        .foto-placeholder {
            width: 35px;
            height: 35px;
        }
        
        .foto-placeholder i {
            font-size: 1rem;
        }
        
        .badge-custom {
            font-size: 0.65rem;
            padding: 3px 8px;
        }
        
        .btn-action {
            padding: 4px 8px;
            font-size: 0.7rem;
        }
        
        .scroll-indicator {
            display: block;
        }
        
        .table-siswa {
            min-width: 700px;
        }
    }
    
    @media (min-width: 769px) and (max-width: 1000px) {
        .scroll-indicator {
            display: block;
        }
    }
    
    @media (min-width: 1001px) {
        .scroll-indicator {
            display: none;
        }
    }
</style>

<div class="container-fluid">
    <!-- Header Section -->
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h1>
                    <i class="fas fa-users me-2"></i>Data Siswa
                </h1>
                <p>Kelola data siswa yang Anda ajar</p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('guru.siswa.create') }}" class="btn btn-light">
                    <i class="fas fa-plus me-2"></i>Tambah Siswa
                </a>
                <a href="{{ route('guru.siswa.export-pdf', request()->all()) }}" class="btn-download" target="_blank">
                    <i class="fas fa-file-pdf me-2"></i>PDF
                </a>
                <a href="{{ route('guru.siswa.export-excel', request()->all()) }}" class="btn-excel" target="_blank">
                    <i class="fas fa-file-excel me-2"></i>Excel
                </a>
            </div>
        </div>
    </div>
    
    <!-- Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="stats-card">
                <div class="stats-number">{{ $totalSiswa ?? 0 }}</div>
                <div class="stats-label">Total Siswa</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stats-card">
                <div class="stats-number">{{ $siswaLaki ?? 0 }}</div>
                <div class="stats-label">Laki-laki</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stats-card">
                <div class="stats-number">{{ $siswaPerempuan ?? 0 }}</div>
                <div class="stats-label">Perempuan</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stats-card">
                <div class="stats-number">{{ $totalKelas ?? 0 }}</div>
                <div class="stats-label">Kelas yang Diajar</div>
            </div>
        </div>
    </div>
    
    <!-- Filter Section -->
    <div class="filter-card">
        <form method="GET" action="{{ route('guru.siswa.index') }}" class="row g-3 align-items-end">
            <div class="col-md-4 col-sm-12">
                <label class="form-label fw-semibold mb-2">
                    <i class="fas fa-search me-1" style="color: #22914f;"></i>
                    Cari Siswa
                </label>
                <input type="text" name="search" class="form-control search-input" 
                       value="{{ request('search') }}" placeholder="Cari nama atau NIS...">
            </div>
            <div class="col-md-4 col-sm-12">
                <label class="form-label fw-semibold mb-2">
                    <i class="fas fa-building me-1" style="color: #22914f;"></i>
                    Filter Kelas
                </label>
                <select name="kelas_id" class="form-select search-input">
                    <option value="">Semua Kelas</option>
                    @if(isset($daftarKelas) && $daftarKelas->count() > 0)
                        @foreach($daftarKelas as $kelas)
                            <option value="{{ $kelas->id }}" {{ request('kelas_id') == $kelas->id ? 'selected' : '' }}>
                                {{ $kelas->nama_kelas }}
                            </option>
                        @endforeach
                    @endif
                </select>
            </div>
            <div class="col-md-2 col-sm-6">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-filter me-1"></i>Filter
                </button>
            </div>
            <div class="col-md-2 col-sm-6">
                <a href="{{ route('guru.siswa.index') }}" class="btn btn-secondary w-100">
                    <i class="fas fa-redo me-1"></i>Reset
                </a>
            </div>
        </form>
    </div>
    
    <!-- Scroll Indicator -->
    <div class="scroll-indicator">
        <i class="fas fa-arrows-alt-h"></i> Geser ke kanan untuk melihat semua kolom 
        <i class="fas fa-arrows-alt-h"></i>
    </div>

    <!-- Main Content: Table Data -->
    @if(isset($siswaByKelas) && $siswaByKelas->count() > 0)
        @foreach($siswaByKelas as $kelasName => $siswaGroup)
            <div class="kelompok-kelas">
                <div class="kelas-header">
                    <h3>
                        <i class="fas fa-building me-2"></i>{{ $kelasName }}
                    </h3>
                    <p>Jumlah Siswa: {{ $siswaGroup->count() }} orang</p>
                </div>
                
                <div class="table-container">
                    <div class="table-responsive">
                        <table class="table table-siswa">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="10%">Foto</th>
                                    <th width="25%">Nama Siswa</th>
                                    <th width="15%">NIS</th>
                                    <th width="15%">Jenis Kelamin</th>
                                    <th width="15%">Kelas</th>
                                    <th width="15%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($siswaGroup as $index => $siswa)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td>
                                        @if($siswa->foto && file_exists(public_path('uploads/siswa/' . $siswa->foto)))
                                            <img src="{{ asset('uploads/siswa/' . $siswa->foto) }}" 
                                                 class="foto-siswa" 
                                                 alt="Foto {{ $siswa->nama }}">
                                        @else
                                            <div class="foto-placeholder">
                                                <i class="fas fa-user-graduate"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <strong>{{ $siswa->nama }}</strong>
                                        <br>
                                        <small class="text-muted">ID: {{ $siswa->id }}</small>
                                    </td>
                                    <td>{{ $siswa->nis ?? '-' }}</td>
                                    <td>
                                        @if($siswa->jenis_kelamin == 'L')
                                            <span class="badge-custom badge-primary">
                                                <i class="fas fa-mars me-1"></i> Laki-laki
                                            </span>
                                        @elseif($siswa->jenis_kelamin == 'P')
                                            <span class="badge-custom badge-pink">
                                                <i class="fas fa-venus me-1"></i> Perempuan
                                            </span>
                                        @else
                                            <span class="badge-custom badge-secondary">
                                                <i class="fas fa-question me-1"></i> -
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($siswa->kelas)
                                            <span class="badge-custom badge-success">
                                                <i class="fas fa-building me-1"></i> {{ $siswa->kelas->nama_kelas }}
                                            </span>
                                        @else
                                            <span class="badge-custom badge-secondary">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="{{ route('guru.siswa.detail', $siswa->id) }}" 
                                               class="btn btn-sm btn-info btn-action" 
                                               title="Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('guru.siswa.edit', $siswa->id) }}" 
                                               class="btn btn-sm btn-warning btn-action" 
                                               title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button onclick="confirmDelete({{ $siswa->id }}, '{{ $siswa->nama }}')" 
                                                    class="btn btn-sm btn-danger btn-action" 
                                                    title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endforeach
    @else
        <div class="table-container">
            <div class="empty-state">
                <i class="fas fa-users"></i>
                <p>Belum ada data siswa</p>
                <small>Anda belum mengajar di kelas manapun atau belum ada siswa yang terdaftar</small>
                <div class="mt-3">
                    <a href="{{ route('guru.siswa.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Tambah Siswa Pertama
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-trash-alt text-danger me-2"></i>Konfirmasi Hapus
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus data siswa <strong id="deleteSiswaName"></strong>?</p>
                <p class="text-muted small">Tindakan ini tidak dapat dibatalkan dan akan menghapus semua data terkait siswa ini!</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-1"></i>Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Konfirmasi hapus data
    function confirmDelete(id, name) {
        document.getElementById('deleteSiswaName').innerText = name;
        document.getElementById('deleteForm').action = '/guru/siswa/' + id;
        
        if (typeof bootstrap !== 'undefined') {
            const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
            modal.show();
        } else {
            $('#deleteModal').modal('show');
        }
    }
    
    // Notifikasi dengan SweetAlert
    @if(session('success'))
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                timer: 3000,
                showConfirmButton: false,
                confirmButtonColor: '#22914f'
            });
        } else {
            alert('{{ session('success') }}');
        }
    @endif
    
    @if(session('error'))
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: '{{ session('error') }}',
                timer: 3000,
                showConfirmButton: false,
                confirmButtonColor: '#22914f'
            });
        } else {
            alert('Error: {{ session('error') }}');
        }
    @endif
    
    @if(session('warning'))
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'warning',
                title: 'Peringatan!',
                text: '{{ session('warning') }}',
                timer: 3000,
                showConfirmButton: false,
                confirmButtonColor: '#22914f'
            });
        } else {
            alert('Warning: {{ session('warning') }}');
        }
    @endif
</script>
@endsection