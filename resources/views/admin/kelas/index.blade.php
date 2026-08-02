@extends('layouts.app')

@section('title', 'Data Kelas')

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
            content: '🏛️';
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

        .stat-mini-card.total-kelas .stat-mini-icon {
            background: #dbeafe;
            color: #1a56db;
        }

        .stat-mini-card.total-siswa .stat-mini-icon {
            background: #d1fae5;
            color: #0e9f6e;
        }

        .stat-mini-card.rata-rata .stat-mini-icon {
            background: #fef3c7;
            color: #e3a008;
        }

        .stat-mini-card.kapasitas .stat-mini-icon {
            background: #ede9fe;
            color: #7e3af2;
        }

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
            box-shadow: 0 0 0 2px rgba(26, 86, 219, 0.1);
        }

        .filter-bar .fg {
            flex: 1;
            min-width: 160px;
        }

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

        .btn-reset:hover {
            background: #e5e7eb;
        }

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

        .btn-add:hover {
            color: white;
            opacity: 0.9;
            transform: translateY(-1px);
        }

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

        .btn-pdf:hover {
            background: #fee2e2;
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
        }

        .tbl-panel-header h6 {
            font-size: 0.9rem;
            font-weight: 700;
            color: #111928;
            margin: 0;
        }

        /* ===== TABLE ===== */
        .ktable {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }

        .ktable thead tr {
            background: #f9fafb;
            border-bottom: 2px solid #e5e7eb;
        }

        .ktable th {
            padding: 11px 16px;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #6b7280;
            white-space: nowrap;
        }

        .ktable td {
            padding: 12px 16px;
            font-size: 0.84rem;
            border-bottom: 1px solid #f3f4f6;
            vertical-align: middle;
        }

        .ktable tbody tr:last-child td {
            border-bottom: none;
        }

        .ktable tbody tr:hover td {
            background: #f9fafb;
        }

        /* ===== KOLOM DENGAN TEKS HITAM (TANPA BADGE) ===== */
        .text-black-cell {
            color: #000000 !important;
            font-weight: 500;
        }

        /* Nama Kelas, Wali Kelas, Kapasitas - TEKS HITAM */
        .kelas-nama {
            color: #000000;
            font-weight: 600;
        }
        
        .kelas-wali,
        .kelas-kapasitas {
            color: #000000;
            font-weight: 500;
        }

        /* Progress bar tetap dipertahankan */
        .kapasitas-bar {
            width: 80px;
            height: 5px;
            background: #e5e7eb;
            border-radius: 10px;
            overflow: hidden;
            margin-top: 6px;
        }

        .kapasitas-fill {
            height: 100%;
            border-radius: 10px;
            transition: width 0.5s ease;
        }

        /* ===== BADGES UNTUK TINGKAT (TETAP SEPERTI SEMULA) ===== */
        .bx {
            display: inline-flex;
            align-items: center;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
            white-space: nowrap;
        }

        .bx-primary {
            background: #dbeafe;
            color: #1e40af;
        }

        .bx-success {
            background: #d1fae5;
            color: #065f46;
        }

        .bx-warning {
            background: #fef3c7;
            color: #92400e;
        }

        .bx-danger {
            background: #fee2e2;
            color: #991b1b;
        }

        .bx-purple {
            background: #ede9fe;
            color: #5b21b6;
        }

        .bx-teal {
            background: #ccfbf1;
            color: #0f766e;
        }

        .badge-vii {
            background: #dbeafe;
            color: #1e40af;
        }

        .badge-viii {
            background: #d1fae5;
            color: #065f46;
        }

        .badge-ix {
            background: #ede9fe;
            color: #5b21b6;
        }

        /* ===== ACTION BUTTONS ===== */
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

        .act-btn:hover {
            transform: translateY(-1px);
            opacity: 0.85;
        }

        .act-edit {
            background: #fef3c7;
            color: #92400e;
        }

        .act-del {
            background: #fee2e2;
            color: #991b1b;
        }

        .act-view {
            background: #dbeafe;
            color: #1e40af;
        }

        .action-buttons {
            display: flex;
            gap: 5px;
            justify-content: center;
        }

        .action-cell {
            white-space: nowrap;
            min-width: 100px;
            text-align: center;
        }

        /* ===== EMPTY STATE ===== */
        .empty-st {
            text-align: center;
            padding: 48px 16px;
            color: #9ca3af;
        }

        .empty-st i {
            font-size: 2.5rem;
            margin-bottom: 10px;
            opacity: 0.4;
        }

        .empty-st p {
            font-size: 0.85rem;
            margin: 0 0 12px;
        }

        /* ===== INFO ROW ===== */
        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
            background: #f9fafb;
            border-top: 1px solid #e5e7eb;
            font-size: 0.78rem;
            color: #6b7280;
            flex-wrap: wrap;
            gap: 10px;
        }

        /* ===== SCROLL INDICATOR ===== */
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

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .filter-bar {
                flex-direction: column;
            }

            .filter-bar .fg {
                min-width: 100%;
            }

            .ktable {
                min-width: 700px;
            }

            .stats-mini {
                flex-direction: column;
            }

            .scroll-indicator {
                display: block;
            }

            .page-header {
                padding: 20px;
            }

            .page-header h1 {
                font-size: 1.3rem;
            }
        }

        @media (min-width: 769px) and (max-width: 1000px) {
            .scroll-indicator {
                display: block;
            }

            .ktable {
                min-width: 750px;
            }
        }

        @media (min-width: 1001px) {
            .scroll-indicator {
                display: none;
            }
        }
    </style>

    <!-- Page Header - Gradient Blue -->
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h1>
                    <i class="fas fa-building me-2"></i>Data Kelas
                </h1>
                <p>Kelola data kelas dan rombongan belajar</p>
            </div>
            <div class="d-flex gap-2">
                <button onclick="downloadPDF()" class="btn-pdf">
                    <i class="fas fa-file-pdf"></i> Download PDF
                </button>
                <a href="{{ route('admin.kelas.create') }}" class="btn-add">
                    <i class="fas fa-plus"></i> Tambah Kelas
                </a>
            </div>
        </div>
    </div>

    <!-- Stats Mini Cards -->
    <div class="stats-mini">
        <div class="stat-mini-card total-kelas">
            <div class="stat-mini-icon">
                <i class="fas fa-building"></i>
            </div>
            <div class="stat-mini-info">
                <h3>{{ $totalKelas ?? 0 }}</h3>
                <span>Total Kelas</span>
            </div>
        </div>

        <div class="stat-mini-card total-siswa">
            <div class="stat-mini-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-mini-info">
                <h3>{{ $totalSiswa ?? 0 }}</h3>
                <span>Total Siswa</span>
            </div>
        </div>

        <div class="stat-mini-card rata-rata">
            <div class="stat-mini-icon">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="stat-mini-info">
                <h3>{{ $rataRataSiswa ?? 0 }}</h3>
                <span>Rata-rata/Kelas</span>
            </div>
        </div>

        <div class="stat-mini-card kapasitas">
            <div class="stat-mini-icon">
                <i class="fas fa-chair"></i>
            </div>
            <div class="stat-mini-info">
                <h3>{{ $totalKapasitas ?? 0 }}</h3>
                <span>Total Kapasitas</span>
            </div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="filter-bar">
        <div class="fg">
            <label class="form-label">
                <i class="fas fa-search me-1"></i>Cari Kelas
            </label>
            <input type="text" 
                   id="searchInput" 
                   class="form-control" 
                   placeholder="Cari nama kelas...">
        </div>

        <div class="fg">
            <label class="form-label">
                <i class="fas fa-layer-group me-1"></i>Filter Tingkat
            </label>
            <select id="tingkatFilter" class="form-select">
                <option value="">Semua Tingkat</option>
                <option value="VII">VII (Kelas 7)</option>
                <option value="VIII">VIII (Kelas 8)</option>
                <option value="IX">IX (Kelas 9)</option>
            </select>
        </div>

        <div>
            <button onclick="resetFilters()" class="btn-reset">
                <i class="fas fa-redo"></i> Reset
            </button>
        </div>
    </div>

    <!-- Scroll Indicator -->
    <div class="scroll-indicator">
        <i class="fas fa-arrows-alt-h"></i> 
        Geser ke kanan untuk melihat semua kolom 
        <i class="fas fa-arrows-alt-h"></i>
    </div>

    <!-- Table Panel -->
    <div class="tbl-panel">
        <div class="tbl-panel-header">
            <h6>
                <i class="fas fa-list me-2" style="color:#1a56db;"></i>Daftar Kelas
            </h6>
            <span style="font-size:0.78rem; color:#6b7280;">
                Total: <strong>{{ $totalKelas ?? 0 }}</strong> kelas
            </span>
        </div>

        <div class="table-responsive">
            <table class="ktable" id="kelasTable">
                <thead>
                    <tr>
                        <th style="width:8%;">No</th>
                        <th style="width:27%;">Nama Kelas</th>
                        <th style="width:15%;">Tingkat</th>
                        <th style="width:25%;">Wali Kelas</th>
                        <th style="width:15%;">Kapasitas</th>
                        <th style="width:10%; text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @if(isset($kelas) && $kelas->count() > 0)
                        @foreach($kelas as $index => $k)
                            @php
                                $jumlahSiswa = $k->siswa_count ?? $k->siswa->count();
                                $persentase = $k->kapasitas > 0 ? ($jumlahSiswa / $k->kapasitas) * 100 : 0;
                                $warnaBar = $persentase >= 90 
                                    ? '#ef4444' 
                                    : ($persentase >= 70 ? '#e3a008' : '#0e9f6e');
                                
                                if ($k->tingkat == 'VII') {
                                    $badgeClass = 'badge-vii';
                                    $tingkatLabel = 'Kelas VII';
                                } elseif ($k->tingkat == 'VIII') {
                                    $badgeClass = 'badge-viii';
                                    $tingkatLabel = 'Kelas VIII';
                                } elseif ($k->tingkat == 'IX') {
                                    $badgeClass = 'badge-ix';
                                    $tingkatLabel = 'Kelas IX';
                                } else {
                                    $badgeClass = 'badge-vii';
                                    $tingkatLabel = $k->tingkat;
                                }
                            @endphp
                            <tr>
                                <td class="text-black-cell">{{ $kelas->firstItem() + $index }}</td>
                                <td>
                                    <div class="kelas-nama">{{ $k->nama_kelas }}</div>
                                    <div class="kapasitas-bar">
                                        <div class="kapasitas-fill" 
                                             style="width: {{ $persentase }}%; background: {{ $warnaBar }};">
                                        </div>
                                    </div>
                                    <small class="text-muted">
                                        {{ $jumlahSiswa }}/{{ $k->kapasitas }} Siswa
                                    </small>
                                </td>
                                <td>
                                    <span class="bx {{ $badgeClass }}">{{ $tingkatLabel }}</span>
                                </td>
                                <td>
                                    @if($k->guru)
                                        <span class="kelas-wali">{{ $k->guru->nama }}</span>
                                    @else
                                        <span class="bx bx-warning">
                                            <i class="fas fa-user-slash me-1"></i>Belum diisi
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <span class="kelas-kapasitas">{{ $k->kapasitas }} Kursi</span>
                                </td>
                                <td class="action-cell">
                                    <div class="action-buttons">
                                        <a href="{{ route('admin.kelas.show', $k->id) }}" 
                                           class="act-btn act-view" 
                                           title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.kelas.edit', $k->id) }}" 
                                           class="act-btn act-edit" 
                                           title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button onclick="confirmDelete({{ $k->id }}, '{{ addslashes($k->nama_kelas) }}')"
                                                class="act-btn act-del" 
                                                title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="6">
                                <div class="empty-st">
                                    <i class="fas fa-building"></i>
                                    <p>Belum ada data kelas</p>
                                    <a href="{{ route('admin.kelas.create') }}" 
                                       class="btn-add">
                                        Tambah Kelas Pertama
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        @if(isset($kelas) && $kelas->count() > 0 && method_exists($kelas, 'links'))
            <div class="info-row">
                <span>
                    Menampilkan {{ $kelas->firstItem() }} - {{ $kelas->lastItem() }} 
                    dari {{ $kelas->total() }} data
                </span>
                <div>
                    {{ $kelas->appends(request()->query())->links() }}
                </div>
            </div>
        @endif
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius:14px;">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold">
                        <i class="fas fa-trash-alt text-danger me-2"></i>Konfirmasi Hapus
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>
                        Apakah Anda yakin ingin menghapus data kelas 
                        <strong id="deleteKelasName"></strong>?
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
@endsection

@push('scripts')
    <script>
        function filterTable() {
            const search = document.getElementById('searchInput').value.toLowerCase();
            const tingkat = document.getElementById('tingkatFilter').value;
            const rows = document.querySelectorAll('#kelasTable tbody tr');

            rows.forEach(row => {
                if (row.querySelector('td[colspan]')) return;

                const cells = row.querySelectorAll('td');
                if (cells.length < 6) return;

                const nama = cells[1]?.innerText.toLowerCase() || '';
                const tingkatText = cells[2]?.innerText || '';

                let show = true;

                if (search && !nama.includes(search)) {
                    show = false;
                }

                if (tingkat) {
                    let tingkatValue = '';
                    
                    if (tingkatText.includes('Kelas VII')) {
                        tingkatValue = 'VII';
                    } else if (tingkatText.includes('Kelas VIII')) {
                        tingkatValue = 'VIII';
                    } else if (tingkatText.includes('Kelas IX')) {
                        tingkatValue = 'IX';
                    }

                    if (tingkatValue !== tingkat) {
                        show = false;
                    }
                }

                row.style.display = show ? '' : 'none';
            });
        }

        function resetFilters() {
            document.getElementById('searchInput').value = '';
            document.getElementById('tingkatFilter').value = '';
            filterTable();
        }

        function confirmDelete(id, name) {
            document.getElementById('deleteKelasName').innerText = name;
            document.getElementById('deleteForm').action = '/admin/kelas/' + id;
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        }

        function downloadPDF() {
            window.location.href = "{{ route('admin.kelas.pdf') }}";
        }

        // Event listeners
        document.getElementById('searchInput').addEventListener('keyup', filterTable);
        document.getElementById('tingkatFilter').addEventListener('change', filterTable);
    </script>
@endpush