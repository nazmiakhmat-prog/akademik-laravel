@extends('layouts.guru')

@section('title', 'Jadwal Mengajar')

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
        content: '📅';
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
    
    .btn-group-custom {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }
    
    .btn-filter {
        padding: 8px 16px;
        border-radius: 30px;
        border: 1px solid #e2e8f0;
        background: white;
        color: #64748b;
        font-size: 0.8rem;
        font-weight: 500;
        transition: all 0.2s;
        cursor: pointer;
    }
    
    .btn-filter:hover {
        background: #f0fdf4;
        border-color: #22914f;
        color: #22914f;
    }
    
    .btn-filter.active {
        background: linear-gradient(135deg, #1a5c38 0%, #22914f 100%);
        color: white;
        border-color: #22914f;
    }
    
    .btn-filter i {
        margin-right: 6px;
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
    
    /* Custom scrollbar */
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
    
    .table-jadwal {
        width: 100%;
        min-width: 800px;
        margin-bottom: 0;
        background: white;
    }
    
    .table-jadwal thead th {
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
    
    .table-jadwal tbody td {
        padding: 16px 20px;
        font-size: 0.85rem;
        color: #1e293b;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
        white-space: nowrap;
    }
    
    .table-jadwal tbody tr:hover {
        background: #f0fdf4;
    }
    
    /* Sticky columns */
    .table-jadwal th:first-child,
    .table-jadwal td:first-child {
        position: sticky;
        left: 0;
        background: white;
        z-index: 5;
    }
    
    .table-jadwal th:first-child {
        background: #f8fafc;
        z-index: 15;
    }
    
    .table-jadwal tbody tr:hover td:first-child {
        background: #f0fdf4;
    }
    
    /* ========== BADGE HARI STYLES - GREEN THEME ========== */
    .badge-hari {
        display: inline-flex;
        align-items: center;
        padding: 5px 12px;
        border-radius: 30px;
        font-size: 0.7rem;
        font-weight: 600;
        white-space: nowrap;
    }
    
    .badge-senin { background: #d1fae5; color: #065f46; }
    .badge-selasa { background: #d1fae5; color: #065f46; }
    .badge-rabu { background: #d1fae5; color: #065f46; }
    .badge-kamis { background: #d1fae5; color: #065f46; }
    .badge-jumat { background: #d1fae5; color: #065f46; }
    .badge-sabtu { background: #d1fae5; color: #065f46; }
    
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
    
    .btn-print {
        background: #10b981;
        color: white;
        border: none;
        padding: 8px 20px;
        border-radius: 12px;
        font-weight: 500;
        transition: all 0.2s;
    }
    
    .btn-print:hover {
        background: #059669;
        transform: translateY(-2px);
        color: white;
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
    
    /* ========== ALERT STYLES - GREEN THEME ========== */
    .alert-info {
        background: #d1fae5;
        border: none;
        color: #065f46;
        border-radius: 12px;
    }
    
    .alert-info i {
        color: #22914f;
    }
    
    .alert-success {
        background: #d1fae5;
        border: none;
        color: #065f46;
        border-radius: 12px;
    }
    
    .alert-success i {
        color: #22914f;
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
        
        .scroll-indicator {
            display: block;
        }
        
        .btn-filter {
            padding: 5px 12px;
            font-size: 0.7rem;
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
                    <i class="fas fa-calendar-alt me-2"></i>Jadwal Mengajar
                </h1>
                <p>Kelola dan lihat jadwal mengajar Anda</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('guru.jadwal.export-pdf') }}" class="btn-download" target="_blank">
                    <i class="fas fa-file-pdf me-2"></i>Download PDF
                </a>
                <button onclick="window.print()" class="btn-print">
                    <i class="fas fa-print me-2"></i>Cetak Jadwal
                </button>
            </div>
        </div>
    </div>
    
    <!-- Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="stats-card">
                <div class="stats-number">{{ $jadwal->count() }}</div>
                <div class="stats-label">Total Jadwal</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stats-card">
                <div class="stats-number">
                    @php
                        $uniqueHari = $jadwal->unique('hari')->count();
                    @endphp
                    {{ $uniqueHari }}
                </div>
                <div class="stats-label">Hari Mengajar</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stats-card">
                <div class="stats-number">
                    @php
                        $uniqueKelas = $jadwal->unique('kelas_id')->count();
                    @endphp
                    {{ $uniqueKelas }}
                </div>
                <div class="stats-label">Kelas Diajar</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stats-card">
                <div class="stats-number">{{ $totalJamMengajar ?? $jadwal->count() }}</div>
                <div class="stats-label">Total Jam Mengajar</div>
            </div>
        </div>
    </div>
    
    <!-- Filter Section -->
    <div class="filter-card">
        <div class="row align-items-center">
            <div class="col-md-8 col-sm-12 mb-3 mb-md-0">
                <label class="form-label fw-semibold mb-2">
                    <i class="fas fa-filter me-1" style="color: #22914f;"></i>
                    Filter Berdasarkan Hari
                </label>
                <div class="btn-group-custom">
                    <button type="button" class="btn-filter active" data-filter="all">
                        <i class="fas fa-calendar-week me-1"></i> Semua
                    </button>
                    <button type="button" class="btn-filter" data-filter="senin">
                        <i class="fas fa-sun me-1"></i> Senin
                    </button>
                    <button type="button" class="btn-filter" data-filter="selasa">
                        <i class="fas fa-calendar-day me-1"></i> Selasa
                    </button>
                    <button type="button" class="btn-filter" data-filter="rabu">
                        <i class="fas fa-calendar-day me-1"></i> Rabu
                    </button>
                    <button type="button" class="btn-filter" data-filter="kamis">
                        <i class="fas fa-calendar-day me-1"></i> Kamis
                    </button>
                    <button type="button" class="btn-filter" data-filter="jumat">
                        <i class="fas fa-calendar-day me-1"></i> Jumat
                    </button>
                    <button type="button" class="btn-filter" data-filter="sabtu">
                        <i class="fas fa-calendar-day me-1"></i> Sabtu
                    </button>
                </div>
            </div>
            <div class="col-md-4 col-sm-12 text-md-end">
                <label class="form-label fw-semibold mb-2 d-none d-md-block">&nbsp;</label>
                <div class="d-flex gap-2 justify-content-md-end">
                    <button class="btn btn-primary" onclick="resetFilter()">
                        <i class="fas fa-redo me-1"></i> Reset Filter
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Scroll Indicator -->
    <div class="scroll-indicator">
        <i class="fas fa-arrows-alt-h"></i> Geser ke kanan untuk melihat semua kolom 
        <i class="fas fa-arrows-alt-h"></i>
    </div>

    <!-- Main Content: Table Data -->
    @if($jadwal->count() > 0)
        <div class="table-container">
            <div class="table-responsive">
                <table class="table table-jadwal" id="scheduleTable">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="15%">Hari</th>
                            <th width="20%">Jam</th>
                            <th width="30%">Mata Pelajaran</th>
                            <th width="20%">Kelas</th>
                            <th width="10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jadwal as $index => $j)
                        <tr data-hari="{{ strtolower($j->hari) }}">
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>
                                <span class="badge-hari badge-senin">
                                    <i class="fas fa-calendar-day me-1"></i>
                                    {{ $j->hari }}
                                </span>
                            </td>
                            <td>
                                <strong>
                                    <i class="far fa-clock" style="color: #22914f;"></i>
                                    {{ $j->jam_mulai_formatted ?? ($j->jam_mulai ? date('H:i', strtotime($j->jam_mulai)) : '-') }}
                                </strong>
                                <br>
                                <small class="text-muted">
                                    s/d {{ $j->jam_selesai_formatted ?? ($j->jam_selesai ? date('H:i', strtotime($j->jam_selesai)) : '-') }}
                                </small>
                            </td>
                            <td>
                                <strong>{{ $j->mapel->nama_mapel ?? $j->mataPelajaran->nama_mapel ?? '-' }}</strong>
                                <br>
                                <small class="text-muted">
                                    <i class="fas fa-chalkboard-teacher me-1"></i>
                                    Guru: {{ $j->guru->nama ?? $guru->nama ?? '-' }}
                                </small>
                            </td>
                            <td>
                                <span class="badge" style="background: #d1fae5; color: #065f46; padding: 6px 12px; border-radius: 12px;">
                                    <i class="fas fa-building me-1"></i>
                                    {{ $j->kelas->nama_kelas ?? '-' }}
                                </span>
                                <br>
                                <small class="text-muted">
                                    Kapasitas: {{ $j->kelas->kapasitas ?? '-' }} siswa
                                </small>
                              </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('guru.jadwal.detail', $j->id) }}" 
                                       class="btn btn-sm btn-info btn-action" 
                                       title="Detail Jadwal">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                              </td>
                          </tr>
                        @empty
                          <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="fas fa-calendar-times fa-3x mb-3 d-block" style="color: #86efac;"></i>
                                <p class="text-muted mb-0">Belum ada jadwal mengajar</p>
                                <small class="text-muted">Silakan hubungi admin untuk menambahkan jadwal</small>
                            </td>
                          </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Informasi Tambahan -->
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Informasi:</strong> Jadwal mengajar dapat berubah sewaktu-waktu. Silakan cek secara berkala.
                </div>
            </div>
            <div class="col-md-6">
                <div class="alert alert-success">
                    <i class="fas fa-clock me-2"></i>
                    <strong>Total Jam Mengajar per Minggu:</strong> {{ $totalJamPerMinggu ?? $jadwal->count() }} jam pelajaran
                </div>
            </div>
        </div>
    @else
        <div class="table-container">
            <div class="empty-state">
                <i class="fas fa-calendar-times"></i>
                <p>Belum ada jadwal mengajar</p>
                <small>Anda belum memiliki jadwal mengajar di sistem</small>
            </div>
        </div>
    @endif
</div>

<script>
    // Filter functionality
    const filterButtons = document.querySelectorAll('.btn-filter');
    const tableRows = document.querySelectorAll('#scheduleTable tbody tr');
    
    function filterTable(filterValue) {
        tableRows.forEach(row => {
            if (filterValue === 'all') {
                row.style.display = '';
            } else {
                const hari = row.getAttribute('data-hari');
                if (hari === filterValue) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            }
        });
        
        // Tampilkan pesan jika tidak ada data
        let visibleRows = 0;
        tableRows.forEach(row => {
            if (row.style.display !== 'none') {
                visibleRows++;
            }
        });
        
        // Hapus pesan no data sebelumnya
        const existingNoData = document.querySelector('#noDataMessage');
        if (existingNoData) existingNoData.remove();
        
        if (visibleRows === 0 && tableRows.length > 0) {
            const tbody = document.querySelector('#scheduleTable tbody');
            const noDataRow = document.createElement('tr');
            noDataRow.id = 'noDataMessage';
            noDataRow.innerHTML = `
                <td colspan="6" class="text-center py-5">
                    <i class="fas fa-search fa-3x mb-3 d-block" style="color: #86efac;"></i>
                    <p class="text-muted mb-0">Tidak ada jadwal untuk hari yang dipilih</p>
                    <small class="text-muted">Coba filter hari lain atau reset filter</small>
                </td>
            `;
            tbody.appendChild(noDataRow);
        }
    }
    
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Update active state
            filterButtons.forEach(btn => {
                btn.classList.remove('active');
            });
            this.classList.add('active');
            
            // Get filter value
            const filterValue = this.getAttribute('data-filter');
            filterTable(filterValue);
        });
    });
    
    function resetFilter() {
        // Reset active button to 'Semua'
        filterButtons.forEach(btn => {
            btn.classList.remove('active');
            if (btn.getAttribute('data-filter') === 'all') {
                btn.classList.add('active');
            }
        });
        filterTable('all');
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