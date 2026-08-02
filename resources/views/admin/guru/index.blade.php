@extends('layouts.app')

@section('title', 'Data Guru')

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
            content: '👨‍🏫';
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

        .stat-mini-card.total-guru .stat-mini-icon {
            background: #dbeafe;
            color: #1a56db;
        }

        .stat-mini-card.total-mapel .stat-mini-icon {
            background: #d1fae5;
            color: #0e9f6e;
        }

        .stat-mini-card.total-user .stat-mini-icon {
            background: #fef3c7;
            color: #e3a008;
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
        .gtable {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
        }

        .gtable thead tr {
            background: #f9fafb;
            border-bottom: 2px solid #e5e7eb;
        }

        .gtable th {
            padding: 11px 16px;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #6b7280;
            white-space: nowrap;
        }

        .gtable td {
            padding: 12px 16px;
            font-size: 0.84rem;
            border-bottom: 1px solid #f3f4f6;
            vertical-align: middle;
        }

        .gtable tbody tr:last-child td {
            border-bottom: none;
        }

        .gtable tbody tr:hover td {
            background: #f9fafb;
        }

        /* ===== KOLOM DENGAN TEKS HITAM ===== */
        .text-black-cell {
            color: #000000 !important;
            font-weight: 500;
        }

        .guru-nama {
            color: #000000;
            font-weight: 600;
        }

        .guru-nip {
            color: #000000;
            font-weight: 500;
        }

        .guru-mapel {
            color: #000000;
            font-weight: 500;
        }

        .guru-jabatan {
            color: #000000;
            font-weight: 500;
        }

        /* ===== AVATAR ===== */
        .g-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #e5e7eb;
        }

        .g-avatar-ph {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: linear-gradient(135deg, #eff6ff, #dbeafe);
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #e5e7eb;
        }

        .g-avatar-ph i {
            font-size: 0.9rem;
            color: #1a56db;
        }

        /* ===== BADGES UNTUK FILTER (TETAP) ===== */
        .bx {
            display: inline-flex;
            align-items: center;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
            white-space: nowrap;
        }

        .bx-purple {
            background: #ede9fe;
            color: #5b21b6;
        }

        .bx-blue {
            background: #dbeafe;
            color: #1e40af;
        }

        .bx-orange {
            background: #fed7aa;
            color: #9a3412;
        }

        .bx-green {
            background: #d1fae5;
            color: #0e9f6e;
        }

        .bx-gray {
            background: #f3f4f6;
            color: #6b7280;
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
            .filter-bar {
                flex-direction: column;
            }

            .filter-bar .fg {
                min-width: 100%;
            }

            .gtable {
                min-width: 650px;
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

            .gtable {
                min-width: 700px;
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
                    <i class="fas fa-chalkboard-user me-2"></i>Data Guru
                </h1>
                <p>Kelola data guru dan tenaga pengajar</p>
            </div>
            <div class="d-flex gap-2">
                <button onclick="downloadPDF()" class="btn-pdf">
                    <i class="fas fa-file-pdf"></i> Download PDF
                </button>
                <a href="{{ route('admin.guru.create') }}" class="btn-add">
                    <i class="fas fa-plus"></i> Tambah Guru
                </a>
            </div>
        </div>
    </div>

    <!-- Stats Mini Cards -->
    <div class="stats-mini">
        <div class="stat-mini-card total-guru">
            <div class="stat-mini-icon">
                <i class="fas fa-chalkboard-user"></i>
            </div>
            <div class="stat-mini-info">
                <h3>{{ $totalGuru ?? (isset($guru) ? $guru->total() : 0) }}</h3>
                <span>Total Guru</span>
            </div>
        </div>
        <div class="stat-mini-card total-mapel">
            <div class="stat-mini-icon">
                <i class="fas fa-book"></i>
            </div>
            <div class="stat-mini-info">
                <h3>{{ $totalMapel ?? $mapelCount ?? 0 }}</h3>
                <span>Mata Pelajaran</span>
            </div>
        </div>
        <div class="stat-mini-card total-user">
            <div class="stat-mini-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-mini-info">
                <h3>{{ $totalUser ?? (isset($guru) ? $guru->whereNotNull('user_id')->count() : 0) }}</h3>
                <span>Akun Terdaftar</span>
            </div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="filter-bar">
        <div class="fg">
            <label class="form-label">
                <i class="fas fa-search me-1"></i>Cari Guru
            </label>
            <input type="text" id="searchInput" class="form-control"
                   placeholder="Cari nama atau NIP...">
        </div>
        <div class="fg">
            <label class="form-label">
                <i class="fas fa-book me-1"></i>Filter Mapel
            </label>
            <select id="mapelFilter" class="form-select">
                <option value="">Semua Mapel</option>
                @php
                    $mapelList = App\Models\Guru::select('mata_pelajaran')
                        ->distinct()
                        ->whereNotNull('mata_pelajaran')
                        ->where('mata_pelajaran', '!=', '')
                        ->pluck('mata_pelajaran');
                @endphp
                @foreach($mapelList as $mp)
                    <option value="{{ $mp }}">{{ $mp }}</option>
                @endforeach
            </select>
        </div>
        <div class="fg">
            <label class="form-label">
                <i class="fas fa-briefcase me-1"></i>Filter Jabatan
            </label>
            <select id="jabatanFilter" class="form-select">
                <option value="">Semua Jabatan</option>
                <option value="Guru">Guru</option>
                <option value="Staff TU">Staff TU</option>
                <option value="Operator">Operator</option>
                <option value="Kepala Sekolah">Kepala Sekolah</option>
                <option value="Wakil Kepala">Wakil Kepala</option>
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
        <i class="fas fa-arrows-alt-h"></i> Geser ke kanan untuk melihat semua kolom 
        <i class="fas fa-arrows-alt-h"></i>
    </div>

    <!-- Table Panel -->
    <div class="tbl-panel">
        <div class="tbl-panel-header">
            <h6>
                <i class="fas fa-list me-2" style="color:#1a56db;"></i>Daftar Guru
            </h6>
            <span style="font-size:0.78rem; color:#6b7280;">
                Total: <strong style="color:#111928;">
                    {{ isset($guru) ? $guru->total() : 0 }}
                </strong> guru
            </span>
        </div>

        <div class="table-responsive">
            <table class="gtable" id="guruTable">
                <thead>
                    <tr>
                        <th style="width:5%;">No</th>
                        <th style="width:8%;">Foto</th>
                        <th style="width:25%;">Nama Guru</th>
                        <th style="width:18%;">NIP</th>
                        <th style="width:22%;">Mata Pelajaran</th>
                        <th style="width:12%;">Jabatan</th>
                        <th style="width:10%; text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @if(isset($guru) && $guru->count() > 0)
                        @foreach($guru as $index => $g)
                            <tr>
                                <td class="text-black-cell">{{ $guru->firstItem() + $index }}</td>
                                <td>
                                    @if($g->foto && file_exists(public_path('uploads/guru/' . $g->foto)))
                                        <img src="{{ asset('uploads/guru/' . $g->foto) }}"
                                             class="g-avatar" alt="{{ $g->nama }}">
                                    @else
                                        <div class="g-avatar-ph">
                                            <i class="fas fa-user-graduate"></i>
                                        </div>
                                    @endif
                                </td>
                                <td class="guru-nama">{{ $g->nama }}</td>
                                <td class="guru-nip">{{ $g->nip ?: '-' }}</td>
                                <td>
                                    @if($g->mata_pelajaran)
                                        <span class="guru-mapel">{{ $g->mata_pelajaran }}</span>
                                    @else
                                        <span class="guru-mapel">-</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="guru-jabatan">{{ $g->jabatan ?? 'Guru' }}</span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('admin.guru.show', $g->id) }}" 
                                           class="act-btn act-view" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.guru.edit', $g->id) }}" 
                                           class="act-btn act-edit" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button onclick="confirmDelete({{ $g->id }}, '{{ addslashes($g->nama) }}')"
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
                                    <i class="fas fa-chalkboard-user"></i>
                                    <p>Belum ada data guru</p>
                                    <a href="{{ route('admin.guru.create') }}" 
                                       class="btn-add" style="margin: 0 auto;">
                                        <i class="fas fa-plus"></i> Tambah Guru Pertama
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        @if(isset($guru) && $guru->count() > 0 && method_exists($guru, 'links'))
            <div class="info-row">
                <span>
                    Menampilkan {{ $guru->firstItem() }} - {{ $guru->lastItem() }} 
                    dari {{ $guru->total() }} data
                </span>
                <div>
                    {{ $guru->appends(request()->query())->links() }}
                </div>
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
                    <p style="font-size:0.88rem;">
                        Apakah Anda yakin ingin menghapus data guru
                        <strong id="deleteGuruName"></strong>?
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
            const mapelF = document.getElementById('mapelFilter').value;
            const jabatanF = document.getElementById('jabatanFilter').value;
            const rows = document.querySelectorAll('#guruTable tbody tr');

            rows.forEach(row => {
                if (row.querySelector('td[colspan]')) return;
                
                const cells = row.querySelectorAll('td');
                if (cells.length < 7) return;

                const nama = cells[2]?.innerText.toLowerCase() || '';
                const nip = cells[3]?.innerText.toLowerCase() || '';
                const mapel = cells[4]?.innerText || '';
                const jabatan = cells[5]?.innerText || '';

                let show = true;
                
                if (search && !nama.includes(search) && !nip.includes(search)) {
                    show = false;
                }
                
                if (mapelF && mapelF !== 'Semua Mapel' && !mapel.includes(mapelF)) {
                    show = false;
                }
                
                if (jabatanF && jabatanF !== 'Semua Jabatan' && !jabatan.includes(jabatanF)) {
                    show = false;
                }

                row.style.display = show ? '' : 'none';
            });
        }

        function resetFilters() {
            document.getElementById('searchInput').value = '';
            document.getElementById('mapelFilter').value = '';
            document.getElementById('jabatanFilter').value = '';
            filterTable();
        }

        function confirmDelete(id, name) {
            document.getElementById('deleteGuruName').innerText = name;
            document.getElementById('deleteForm').action = '/admin/guru/' + id;
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        }

        function downloadPDF() {
            window.location.href = "{{ route('admin.guru.pdf') }}";
        }

        // Event listeners
        const searchInput = document.getElementById('searchInput');
        const mapelFilter = document.getElementById('mapelFilter');
        const jabatanFilter = document.getElementById('jabatanFilter');
        
        if (searchInput) searchInput.addEventListener('keyup', filterTable);
        if (mapelFilter) mapelFilter.addEventListener('change', filterTable);
        if (jabatanFilter) jabatanFilter.addEventListener('change', filterTable);
    </script>
@endpush