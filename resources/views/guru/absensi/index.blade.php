@extends('layouts.guru')

@section('title', 'Absensi Siswa')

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
        content: '📝';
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
    
    /* ========== CARD STYLES - GREEN THEME ========== */
    .card-custom {
        background: white;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        margin-bottom: 24px;
        transition: all 0.3s;
    }
    
    .card-custom:hover {
        box-shadow: 0 8px 20px rgba(26, 92, 56, 0.08);
    }
    
    .card-header-custom {
        background: linear-gradient(135deg, #f0fdf4 0%, #d1fae5 100%);
        padding: 16px 24px;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .card-header-custom h5 {
        font-size: 1.1rem;
        font-weight: 700;
        margin: 0;
        color: #1a5c38;
    }
    
    .card-header-custom i {
        color: #22914f;
    }
    
    .card-body-custom {
        padding: 24px;
    }
    
    /* ========== FORM STYLES - GREEN THEME ========== */
    .form-label {
        font-weight: 600;
        color: #374151;
        margin-bottom: 8px;
    }
    
    .form-select, .form-control {
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        padding: 10px 16px;
        transition: all 0.2s;
        color: #1e293b;
    }
    
    .form-select:focus, .form-control:focus {
        border-color: #22914f;
        box-shadow: 0 0 0 3px rgba(34, 145, 79, 0.1);
        outline: none;
    }
    
    /* ========== BUTTON STYLES - GREEN THEME ========== */
    .btn-success {
        background: linear-gradient(135deg, #1a5c38 0%, #22914f 100%);
        border: none;
        border-radius: 12px;
        padding: 10px 20px;
        font-weight: 600;
        transition: all 0.2s;
    }
    
    .btn-success:hover {
        background: linear-gradient(135deg, #0e3d24 0%, #1a6e3f 100%);
        transform: translateY(-1px);
    }
    
    .btn-light {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 10px 20px;
        font-weight: 500;
        transition: all 0.2s;
    }
    
    .btn-light:hover {
        background: #e2e8f0;
        transform: translateY(-1px);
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
    
    .table-custom {
        width: 100%;
        min-width: 800px;
        margin-bottom: 0;
        background: white;
    }
    
    .table-custom thead th {
        background: #f8fafc;
        padding: 14px 16px;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #64748b;
        border-bottom: 2px solid #e2e8f0;
        white-space: nowrap;
        position: sticky;
        top: 0;
        z-index: 10;
    }
    
    .table-custom tbody td {
        padding: 12px 16px;
        font-size: 0.85rem;
        color: #1e293b;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
    }
    
    .table-custom tbody tr:hover {
        background: #f0fdf4;
    }
    
    /* Sticky columns */
    .table-custom th:first-child,
    .table-custom td:first-child {
        position: sticky;
        left: 0;
        background: white;
        z-index: 5;
    }
    
    .table-custom th:first-child {
        background: #f8fafc;
        z-index: 15;
    }
    
    .table-custom tbody tr:hover td:first-child {
        background: #f0fdf4;
    }
    
    .table-custom th:last-child,
    .table-custom td:last-child {
        position: sticky;
        right: 0;
        background: white;
        z-index: 5;
    }
    
    .table-custom th:last-child {
        background: #f8fafc;
        z-index: 15;
    }
    
    .table-custom tbody tr:hover td:last-child {
        background: #f0fdf4;
    }
    
    /* ========== STATUS BADGE STYLES - GREEN THEME ========== */
    .status-badge {
        cursor: pointer;
        transition: all 0.2s;
        display: inline-block;
    }
    
    .status-badge:hover {
        transform: scale(1.05);
    }
    
    .badge-hadir {
        background: #d1fae5;
        color: #065f46;
        padding: 6px 12px;
        border-radius: 30px;
        font-weight: 600;
        display: inline-block;
    }
    
    .badge-sakit {
        background: #fed7aa;
        color: #9a3412;
        padding: 6px 12px;
        border-radius: 30px;
        font-weight: 600;
        display: inline-block;
    }
    
    .badge-izin {
        background: #dbeafe;
        color: #1e40af;
        padding: 6px 12px;
        border-radius: 30px;
        font-weight: 600;
        display: inline-block;
    }
    
    .badge-alpha {
        background: #fee2e2;
        color: #991b1b;
        padding: 6px 12px;
        border-radius: 30px;
        font-weight: 600;
        display: inline-block;
    }
    
    /* ========== DROPDOWN STYLES ========== */
    .dropdown {
        position: relative;
        display: inline-block;
    }
    
    .dropdown-menu-custom {
        position: absolute;
        top: 100%;
        left: 50%;
        transform: translateX(-50%);
        z-index: 1050;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        min-width: 140px;
        background: white;
        padding: 8px 0;
        margin-top: 5px;
        display: none;
    }
    
    .dropdown-menu-custom.show {
        display: block;
    }
    
    .dropdown-item-custom {
        padding: 8px 16px;
        cursor: pointer;
        transition: all 0.2s;
        display: block;
        font-size: 0.85rem;
        color: #1e293b;
        text-decoration: none;
    }
    
    .dropdown-item-custom:hover {
        background: #f0fdf4;
    }
    
    .dropdown-item-custom.active {
        background: #d1fae5;
        color: #065f46;
    }
    
    /* ========== LOADING SPINNER ========== */
    .loading-spinner {
        display: inline-block;
        width: 40px;
        height: 40px;
        border: 3px solid #d1fae5;
        border-top: 3px solid #22914f;
        border-radius: 50%;
        animation: spin 0.8s linear infinite;
    }
    
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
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
    
    /* ========== ALERT STYLES ========== */
    .alert-info-custom {
        background: #d1fae5;
        border: none;
        color: #065f46;
        border-radius: 12px;
        padding: 12px 20px;
        margin-top: 16px;
    }
    
    .alert-info-custom i {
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
    
    /* ========== RESPONSIVE ========== */
    @media (max-width: 768px) {
        .page-header {
            padding: 20px;
        }
        
        .page-header h1 {
            font-size: 1.3rem;
        }
        
        .card-body-custom {
            padding: 16px;
        }
        
        .table-custom {
            min-width: 650px;
        }
        
        .table-custom td, 
        .table-custom th {
            padding: 8px 12px;
        }
        
        .badge-hadir, .badge-sakit, .badge-izin, .badge-alpha {
            font-size: 0.7rem;
            padding: 4px 8px;
        }
        
        .btn-success, .btn-light {
            padding: 8px 16px;
            font-size: 0.85rem;
        }
        
        .scroll-indicator {
            display: block;
        }
    }
    
    @media (min-width: 769px) and (max-width: 1000px) {
        .scroll-indicator {
            display: block;
        }
    }
    
    /* ========== PRINT STYLES ========== */
    @media print {
        .navbar-top, .sidebar, .btn, .btn-success, .btn-light,
        .page-header .btn, .dropdown, .status-badge, .alert-info-custom,
        .scroll-indicator {
            display: none !important;
        }
        
        .main-wrapper {
            margin-left: 0 !important;
            padding: 0 !important;
        }
        
        .card-custom {
            border: none !important;
            box-shadow: none !important;
        }
        
        .page-header {
            background: #1a5c38 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        
        .table-custom {
            font-size: 10pt;
        }
    }
</style>

<div class="container-fluid">
    <!-- Header Section -->
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h1>
                    <i class="fas fa-fingerprint me-2"></i>Absensi Siswa
                </h1>
                <p>Input dan kelola kehadiran siswa per jadwal mengajar</p>
            </div>
        </div>
    </div>

    <!-- Filter Form -->
    <div class="card-custom">
        <div class="card-header-custom">
            <h5>
                <i class="fas fa-filter me-2"></i>
                Filter Absensi
            </h5>
        </div>
        <div class="card-body-custom">
            <div class="row g-3">
                <div class="col-md-5">
                    <label class="form-label">
                        <i class="fas fa-chalkboard me-1" style="color: #22914f;"></i>
                        Pilih Jadwal Mengajar
                    </label>
                    <select name="jadwal_id" id="jadwalSelect" class="form-select" required>
                        <option value="">-- Pilih Jadwal Mengajar --</option>
                        @foreach($jadwalList as $jadwal)
                            <option value="{{ $jadwal->id }}" 
                                    data-kelas-id="{{ $jadwal->kelas_id }}"
                                    data-kelas-nama="{{ $jadwal->kelas->nama_kelas }}"
                                    data-mapel-nama="{{ $jadwal->mataPelajaran->nama_mapel }}"
                                    {{ request('jadwal_id') == $jadwal->id ? 'selected' : '' }}>
                                {{ $jadwal->mataPelajaran->nama_mapel }} - {{ $jadwal->kelas->nama_kelas }} 
                                ({{ $jadwal->hari }}, {{ date('H:i', strtotime($jadwal->jam_mulai)) }} - {{ date('H:i', strtotime($jadwal->jam_selesai)) }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">
                        <i class="fas fa-calendar-day me-1" style="color: #22914f;"></i>
                        Tanggal Absensi
                    </label>
                    <input type="date" name="tanggal" id="tanggalInput" class="form-control" value="{{ $tanggal ?? date('Y-m-d') }}">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="button" id="loadDataBtn" class="btn btn-success w-100">
                        <i class="fas fa-search me-2"></i> Tampilkan
                    </button>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="button" id="resetBtn" class="btn btn-light w-100">
                        <i class="fas fa-redo me-2"></i> Reset
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Scroll Indicator -->
    <div class="scroll-indicator" id="scrollIndicator" style="display: none;">
        <i class="fas fa-arrows-alt-h"></i> Geser ke kanan untuk melihat semua kolom 
        <i class="fas fa-arrows-alt-h"></i>
    </div>

    <!-- Loading Spinner -->
    <div id="loadingSpinner" class="text-center py-5" style="display: none;">
        <div class="loading-spinner mx-auto"></div>
        <p class="mt-3 text-muted">Memuat data absensi...</p>
    </div>

    <!-- Table Container -->
    <div id="tableContainer" style="display: none;">
        <div class="table-container">
            <div class="card-header-custom" style="border-radius: 20px 20px 0 0;">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <h5 class="mb-0">
                            <i class="fas fa-users me-2"></i>
                            <span id="kelasInfo">-</span>
                        </h5>
                        <p class="text-muted small mt-1 mb-0">
                            <i class="fas fa-book me-1"></i> Mata Pelajaran: <span id="mapelInfo">-</span> | 
                            <i class="fas fa-calendar-alt me-1"></i> Tanggal: <span id="tanggalInfo">-</span>
                        </p>
                    </div>
                    <button type="button" id="saveAllBtn" class="btn btn-success">
                        <i class="fas fa-save me-2"></i> Simpan Semua
                    </button>
                </div>
            </div>
            <div class="card-body-custom">
                <div class="table-responsive">
                    <table class="table table-custom" id="absensiTable">
                        <thead>
                            <tr>
                                <th width="5%" class="text-center">No</th>
                                <th width="10%">NIS</th>
                                <th width="20%">Nama Siswa</th>
                                <th width="8%" class="text-center">JK</th>
                                <th width="20%" class="text-center">Status Kehadiran</th>
                                <th width="37%">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody id="absensiTableBody">
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="empty-state">
                                        <i class="fas fa-info-circle"></i>
                                        <p>Silakan pilih jadwal dan tanggal terlebih dahulu</p>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Informasi Tambahan -->
    <div class="alert alert-info-custom">
        <i class="fas fa-info-circle me-2"></i>
        <strong>Informasi:</strong> Klik pada badge status untuk mengubah kehadiran siswa. Keterangan opsional dapat diisi untuk memberikan catatan tambahan.
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
// Memastikan jQuery tersedia
if (typeof jQuery === 'undefined') {
    console.error('jQuery tidak tersedia!');
}

$(document).ready(function() {
    console.log('Document ready - Absensi page loaded');
    
    let currentData = [];
    let currentKelasId = null;

    // Check scroll indicator
    function checkScrollIndicator() {
        const container = $('.table-container');
        if (container.length && container[0] && container[0].scrollWidth > container[0].clientWidth) {
            $('#scrollIndicator').show();
        } else {
            $('#scrollIndicator').hide();
        }
    }

    // ==================== HELPER FUNCTIONS ====================
    
    // Fungsi untuk show notification
    function showNotification(title, message, isError = false) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: isError ? 'error' : 'success',
                title: title,
                text: message,
                timer: 2000,
                showConfirmButton: false,
                confirmButtonColor: '#22914f'
            });
        } else {
            alert(message);
        }
    }

    // Fungsi untuk get status badge HTML
    function getStatusBadge(status) {
        const statusMap = {
            'hadir': '<span class="badge-hadir"><i class="fas fa-check-circle me-1"></i> Hadir</span>',
            'sakit': '<span class="badge-sakit"><i class="fas fa-thermometer-half me-1"></i> Sakit</span>',
            'izin': '<span class="badge-izin"><i class="fas fa-envelope-open-text me-1"></i> Izin</span>',
            'alpha': '<span class="badge-alpha"><i class="fas fa-times-circle me-1"></i> Alpha</span>'
        };
        return statusMap[status] || '<span class="badge-secondary" style="background: #e2e8f0; color: #475569; padding: 6px 12px; border-radius: 30px;"><i class="fas fa-question-circle me-1"></i> Pilih Status</span>';
    }

    // Escape HTML untuk mencegah XSS
    function escapeHtml(text) {
        if (!text) return '';
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return text.replace(/[&<>"']/g, function(m) { return map[m]; });
    }

    // Close all dropdowns
    function closeAllDropdowns() {
        $('.dropdown-menu-custom').removeClass('show');
    }

    // Fungsi untuk update tabel
    function updateTable(data) {
        console.log('Updating table with data:', data);
        const tbody = $('#absensiTableBody');
        tbody.empty();
        currentData = data.data || [];
        
        $('#kelasInfo').text(data.kelas || '-');
        $('#mapelInfo').text(data.mapel || '-');
        $('#tanggalInfo').text(data.tanggal || '-');
        
        // Simpan kelas_id dari data yang diterima
        if (data.kelas_id) {
            currentKelasId = data.kelas_id;
        } else {
            // Ambil dari select option
            const selectedOption = $('#jadwalSelect option:selected');
            currentKelasId = selectedOption.data('kelas-id');
        }
        
        if (!currentData || currentData.length === 0) {
            tbody.html(`
                <tr>
                    <td colspan="6" class="text-center py-5">
                        <div class="empty-state">
                            <i class="fas fa-users-slash"></i>
                            <p>Tidak ada siswa di kelas ini</p>
                        </div>
                    </td>
                </tr>
            `);
            checkScrollIndicator();
            return;
        }
        
        $.each(currentData, function(index, item) {
            const row = $(`
                <tr data-siswa-id="${item.siswa_id}">
                    <td class="text-center">${index + 1}</td>
                    <td class="fw-semibold">${escapeHtml(item.nis)}</td>
                    <td class="fw-semibold" style="color: #1e293b;">${escapeHtml(item.nama)}</td>
                    <td class="text-center">
                        ${item.jenis_kelamin == 'L' ? 
                            '<span class="badge-custom" style="background: #d1fae5; color: #065f46; padding: 4px 12px; border-radius: 30px; font-size: 0.7rem;"><i class="fas fa-mars me-1"></i> L</span>' : 
                            '<span class="badge-custom" style="background: #fce7f3; color: #9d174d; padding: 4px 12px; border-radius: 30px; font-size: 0.7rem;"><i class="fas fa-venus me-1"></i> P</span>'}
                    </td>
                    <td class="text-center">
                        <div class="dropdown">
                            <span class="status-badge" data-bs-toggle="dropdown" aria-expanded="false">
                                ${getStatusBadge(item.status)}
                            </span>
                            <ul class="dropdown-menu-custom">
                                <li><a class="dropdown-item-custom ${item.status === 'hadir' ? 'active' : ''}" data-status="hadir"><i class="fas fa-check-circle me-2" style="color: #065f46;"></i>Hadir</a></li>
                                <li><a class="dropdown-item-custom ${item.status === 'sakit' ? 'active' : ''}" data-status="sakit"><i class="fas fa-thermometer-half me-2" style="color: #9a3412;"></i>Sakit</a></li>
                                <li><a class="dropdown-item-custom ${item.status === 'izin' ? 'active' : ''}" data-status="izin"><i class="fas fa-envelope-open-text me-2" style="color: #1e40af;"></i>Izin</a></li>
                                <li><a class="dropdown-item-custom ${item.status === 'alpha' ? 'active' : ''}" data-status="alpha"><i class="fas fa-times-circle me-2" style="color: #991b1b;"></i>Alpha</a></li>
                            </ul>
                        </div>
                    </td>
                    <td>
                        <input type="text" class="form-control form-control-sm keterangan-input" value="${escapeHtml(item.keterangan || '')}" placeholder="Keterangan (opsional)" style="border-radius: 10px;">
                    </td>
                </tr>
            `);
            tbody.append(row);
        });
        
        // Bind event untuk status option
        $('.dropdown-item-custom').off('click').on('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const status = $(this).data('status');
            const row = $(this).closest('tr');
            const badgeSpan = row.find('.status-badge');
            badgeSpan.html(getStatusBadge(status));
            
            // Update current data
            const siswaId = row.data('siswa-id');
            const item = currentData.find(d => d.siswa_id == siswaId);
            if (item) item.status = status;
            
            // Close dropdown
            $(this).closest('.dropdown').find('.dropdown-menu-custom').removeClass('show');
        });
        
        // Toggle dropdown on click
        $('.status-badge').off('click').on('click', function(e) {
            e.stopPropagation();
            closeAllDropdowns();
            $(this).siblings('.dropdown-menu-custom').toggleClass('show');
        });
        
        // Bind event untuk keterangan
        $('.keterangan-input').off('change').on('change', function() {
            const row = $(this).closest('tr');
            const siswaId = row.data('siswa-id');
            const item = currentData.find(d => d.siswa_id == siswaId);
            if (item) item.keterangan = $(this).val();
        });
        
        // Close dropdown when clicking outside
        $(document).off('click.dropdown').on('click.dropdown', function(e) {
            if (!$(e.target).closest('.dropdown').length) {
                closeAllDropdowns();
            }
        });
        
        checkScrollIndicator();
    }

    // ==================== LOAD DATA FUNCTION ====================
    function loadData() {
        const jadwalId = $('#jadwalSelect').val();
        const tanggal = $('#tanggalInput').val();
        
        console.log('Load data called - jadwalId:', jadwalId, 'tanggal:', tanggal);
        
        if (!jadwalId) {
            showNotification('Peringatan', 'Silakan pilih jadwal terlebih dahulu', true);
            return;
        }
        
        if (!tanggal) {
            showNotification('Peringatan', 'Silakan pilih tanggal terlebih dahulu', true);
            return;
        }
        
        // Ambil kelas_id dari option yang dipilih
        const selectedOption = $('#jadwalSelect option:selected');
        const kelasId = selectedOption.data('kelas-id');
        currentKelasId = kelasId;
        
        $('#loadingSpinner').show();
        $('#tableContainer').hide();
        
        // Dapatkan URL dari data attribute atau gunakan route
        const url = '{{ route("guru.absensi.get-data") }}';
        console.log('AJAX URL:', url);
        
        $.ajax({
            url: url,
            method: 'GET',
            data: {
                jadwal_id: jadwalId,
                tanggal: tanggal
            },
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            success: function(response) {
                console.log('AJAX Success:', response);
                if (response.success) {
                    // Tambahkan kelas_id ke response jika belum ada
                    if (!response.kelas_id && kelasId) {
                        response.kelas_id = kelasId;
                    }
                    updateTable(response);
                    $('#tableContainer').show();
                    showNotification('Berhasil', 'Data absensi berhasil dimuat.');
                } else {
                    showNotification('Gagal', response.message || 'Gagal memuat data', true);
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', {xhr, status, error});
                let errorMsg = 'Terjadi kesalahan saat memuat data';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                } else if (xhr.status === 404) {
                    errorMsg = 'Endpoint tidak ditemukan. Periksa route guru.absensi.get-data';
                } else if (xhr.status === 500) {
                    errorMsg = 'Terjadi kesalahan pada server';
                }
                showNotification('Error', errorMsg, true);
            },
            complete: function() {
                $('#loadingSpinner').hide();
            }
        });
    }

    // ==================== EVENT HANDLERS ====================
    
    // Load data button click - menggunakan event delegation
    $('#loadDataBtn').off('click').on('click', function(e) {
        e.preventDefault();
        console.log('Tampilkan button clicked');
        loadData();
    });
    
    // Reset button
    $('#resetBtn').off('click').on('click', function(e) {
        e.preventDefault();
        console.log('Reset button clicked');
        $('#jadwalSelect').val('');
        $('#tanggalInput').val('{{ date("Y-m-d") }}');
        $('#tableContainer').hide();
        currentKelasId = null;
        closeAllDropdowns();
        $('#absensiTableBody').html(`
            <tr>
                <td colspan="6" class="text-center py-5">
                    <div class="empty-state">
                        <i class="fas fa-info-circle"></i>
                        <p>Silakan pilih jadwal dan tanggal terlebih dahulu</p>
                    </div>
                </td>
            </tr>
        `);
        $('#scrollIndicator').hide();
    });

    // Save all
    $('#saveAllBtn').off('click').on('click', function(e) {
        e.preventDefault();
        console.log('Save button clicked');
        
        const jadwalId = $('#jadwalSelect').val();
        const tanggal = $('#tanggalInput').val();
        
        if (!jadwalId || !tanggal) {
            showNotification('Peringatan', 'Data tidak lengkap', true);
            return;
        }
        
        // Pastikan currentKelasId tersedia
        let kelasId = currentKelasId;
        if (!kelasId) {
            const selectedOption = $('#jadwalSelect option:selected');
            kelasId = selectedOption.data('kelas-id');
        }
        
        if (!kelasId) {
            showNotification('Error', 'Kelas ID tidak ditemukan. Silakan muat ulang data.', true);
            return;
        }
        
        const absensiData = [];
        $('#absensiTableBody tr[data-siswa-id]').each(function() {
            const row = $(this);
            const siswaId = row.data('siswa-id');
            const badgeHtml = row.find('.status-badge').html();
            let status = 'hadir';
            
            if (badgeHtml.includes('Hadir')) status = 'hadir';
            else if (badgeHtml.includes('Sakit')) status = 'sakit';
            else if (badgeHtml.includes('Izin')) status = 'izin';
            else if (badgeHtml.includes('Alpha')) status = 'alpha';
            
            const keterangan = row.find('.keterangan-input').val();
            
            if (siswaId && status) {
                absensiData.push({
                    siswa_id: siswaId,
                    status: status,
                    keterangan: keterangan || null
                });
            }
        });
        
        if (absensiData.length === 0) {
            showNotification('Peringatan', 'Tidak ada data absensi untuk disimpan', true);
            return;
        }
        
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Simpan Absensi?',
                html: `Anda akan menyimpan <strong>${absensiData.length}</strong> data absensi`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#22914f',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Simpan!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    saveAbsensi(kelasId, tanggal, absensiData);
                }
            });
        } else {
            if (confirm(`Simpan ${absensiData.length} data absensi?`)) {
                saveAbsensi(kelasId, tanggal, absensiData);
            }
        }
    });
    
    function saveAbsensi(kelasId, tanggal, absensiData) {
        const saveBtn = $('#saveAllBtn');
        saveBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span> Menyimpan...');
        
        const postData = {
            kelas_id: kelasId,
            tanggal: tanggal,
            absensi: absensiData
        };
        
        console.log('Menyimpan data:', postData);
        
        $.ajax({
            url: '{{ route("guru.absensi.store") }}',
            method: 'POST',
            data: JSON.stringify(postData),
            contentType: 'application/json',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            success: function(response) {
                console.log('Save success:', response);
                if (response.success) {
                    showNotification('Berhasil', response.message);
                    // Refresh data
                    loadData();
                } else {
                    showNotification('Gagal', response.message || 'Gagal menyimpan data', true);
                }
            },
            error: function(xhr) {
                console.error('Save error:', xhr);
                let errorMsg = 'Terjadi kesalahan saat menyimpan data';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                }
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    const errors = xhr.responseJSON.errors;
                    errorMsg = Object.values(errors).flat().join(', ');
                }
                showNotification('Error', errorMsg, true);
            },
            complete: function() {
                saveBtn.prop('disabled', false).html('<i class="fas fa-save me-2"></i> Simpan Semua');
            }
        });
    }

    // Window resize handler for scroll indicator
    $(window).on('resize', function() {
        if ($('#tableContainer').is(':visible')) {
            checkScrollIndicator();
        }
    });

    // Auto-load jika ada parameter di URL
    @if(request()->has('jadwal_id') && request('jadwal_id'))
        setTimeout(function() {
            console.log('Auto-loading from URL parameter');
            $('#loadDataBtn').click();
        }, 500);
    @endif
    
    // Trigger load on Enter key in date input
    $('#tanggalInput').on('keypress', function(e) {
        if (e.which === 13) {
            e.preventDefault();
            $('#loadDataBtn').click();
        }
    });
});
</script>
@endsection