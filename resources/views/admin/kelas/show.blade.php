@extends('layouts.app')

@section('title', 'Detail Kelas')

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
            font-size: 0.85rem;
        }

        /* ===== BACK LINK ===== */
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.82rem;
            font-weight: 600;
            color: #6b7280;
            text-decoration: none;
            margin-bottom: 16px;
            transition: color 0.2s;
        }

        .back-link:hover {
            color: #1a56db;
        }

        /* ===== DETAIL CARD ===== */
        .detail-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            overflow: hidden;
            margin-bottom: 20px;
        }

        .detail-card-header {
            padding: 14px 20px;
            background: #f9fafb;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .detail-card-header h6 {
            font-size: 0.88rem;
            font-weight: 700;
            color: #111928;
            margin: 0;
        }

        .detail-card-header i {
            color: #1a56db;
            font-size: 0.85rem;
        }

        .detail-card-body {
            padding: 20px;
        }

        /* ===== INFO ROW ===== */
        .info-row {
            display: flex;
            padding: 10px 0;
            border-bottom: 1px solid #f3f4f6;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            width: 130px;
            font-size: 0.78rem;
            font-weight: 600;
            color: #6b7280;
        }

        .info-value {
            flex: 1;
            font-size: 0.85rem;
            color: #374151;
        }

        /* ===== SECTION DIVIDER ===== */
        .sec-divider {
            font-size: 0.78rem;
            font-weight: 700;
            color: #1a56db;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 14px;
        }

        .sec-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e5e7eb;
        }

        /* ===== SIDEBAR CARD ===== */
        .sidebar-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            overflow: hidden;
            position: sticky;
            top: 80px;
        }

        .sidebar-card-header {
            padding: 14px 20px;
            background: #f9fafb;
            border-bottom: 1px solid #e5e7eb;
        }

        .sidebar-card-header h6 {
            font-size: 0.88rem;
            font-weight: 700;
            color: #111928;
            margin: 0;
        }

        .sidebar-card-body {
            padding: 24px 20px;
            text-align: center;
        }

        /* ===== PROGRESS CAPACITY ===== */
        .progress-capacity {
            height: 8px;
            border-radius: 10px;
            background: #e5e7eb;
            overflow: hidden;
            margin: 10px 0;
        }

        .progress-fill {
            height: 100%;
            border-radius: 10px;
            transition: width 0.5s ease;
        }

        /* ===== BADGES ===== */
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

        .bx-purple {
            background: #ede9fe;
            color: #5b21b6;
        }

        .bx-warning {
            background: #fef3c7;
            color: #92400e;
        }

        /* ===== STUDENT TABLE ===== */
        .student-table {
            width: 100%;
            border-collapse: collapse;
        }

        .student-table th {
            padding: 10px 12px;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            background: #f9fafb;
            border-bottom: 1px solid #e5e7eb;
        }

        .student-table td {
            padding: 10px 12px;
            font-size: 0.83rem;
            border-bottom: 1px solid #f3f4f6;
        }

        .student-table tr:hover td {
            background: #f9fafb;
        }

        /* ===== EMPTY STATE ===== */
        .empty-st {
            text-align: center;
            padding: 32px 16px;
            color: #9ca3af;
        }

        .empty-st i {
            font-size: 2rem;
            margin-bottom: 8px;
            opacity: 0.45;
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
        }

        .btn-add:hover {
            color: white;
            opacity: 0.9;
            transform: translateY(-1px);
        }

        /* ===== INFO LIST ===== */
        .info-list {
            text-align: left;
            margin-top: 16px;
            border-top: 1px solid #e5e7eb;
            padding-top: 14px;
        }

        .info-list li {
            font-size: 0.75rem;
            color: #6b7280;
            padding: 4px 0;
            list-style: none;
            display: flex;
            align-items: flex-start;
            gap: 7px;
        }

        .info-list li i {
            color: #1a56db;
            margin-top: 2px;
            flex-shrink: 0;
        }

        /* ===== ACTION BUTTONS ===== */
        .form-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 20px;
            padding-top: 18px;
            border-top: 1px solid #e5e7eb;
            flex-wrap: wrap;
        }

        .btn-back {
            background: #f3f4f6;
            color: #374151;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            padding: 8px 16px;
            font-size: 0.83rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: background 0.2s;
        }

        .btn-back:hover {
            background: #e5e7eb;
            color: #111928;
        }

        .btn-edit {
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fde68a;
            border-radius: 8px;
            padding: 8px 16px;
            font-size: 0.83rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: background 0.2s;
        }

        .btn-edit:hover {
            background: #fde68a;
            color: #78350f;
        }

        .btn-delete {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
            border-radius: 8px;
            padding: 8px 16px;
            font-size: 0.83rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-delete:hover {
            background: #fecaca;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .info-row {
                flex-direction: column;
            }

            .info-label {
                width: 100%;
                margin-bottom: 4px;
            }

            .form-actions {
                justify-content: center;
            }

            .page-header {
                padding: 20px;
            }

            .page-header h1 {
                font-size: 1.3rem;
            }
        }
    </style>

    <!-- Back Link -->
    <a href="{{ route('admin.kelas.index') }}" class="back-link">
        <i class="fas fa-arrow-left"></i> Kembali ke Data Kelas
    </a>

    <!-- Page Header with Gradient Blue -->
    <div class="page-header">
        <div>
            <h1>
                <i class="fas fa-building me-2"></i>Detail Kelas
            </h1>
            <p>Informasi lengkap data kelas</p>
        </div>
    </div>

    <div class="row g-3">
        <!-- Sidebar Stats -->
        <div class="col-lg-4">
            <div class="sidebar-card">
                <div class="sidebar-card-header">
                    <h6>
                        <i class="fas fa-chart-simple me-2" style="color:#1a56db;"></i>Statistik Kelas
                    </h6>
                </div>
                <div class="sidebar-card-body">
                    @php
                        $tingkatLabel = '';
                        $tingkatClass = 'bx-primary';
                        
                        if ($kelas->tingkat == 'VII') {
                            $tingkatLabel = 'Kelas VII';
                            $tingkatClass = 'bx-primary';
                        } elseif ($kelas->tingkat == 'VIII') {
                            $tingkatLabel = 'Kelas VIII';
                            $tingkatClass = 'bx-success';
                        } elseif ($kelas->tingkat == 'IX') {
                            $tingkatLabel = 'Kelas IX';
                            $tingkatClass = 'bx-purple';
                        }
                        
                        $jumlahSiswa = $kelas->siswa->count();
                        $persentase = $kelas->kapasitas > 0 ? ($jumlahSiswa / $kelas->kapasitas) * 100 : 0;
                        $warnaBar = $persentase >= 90 ? '#ef4444' : ($persentase >= 70 ? '#e3a008' : '#0e9f6e');
                    @endphp

                    <h3 class="mb-2">{{ $kelas->nama_kelas }}</h3>
                    <span class="bx {{ $tingkatClass }}">{{ $tingkatLabel }}</span>

                    <div class="row mt-3">
                        <div class="col-6">
                            <h4>{{ $jumlahSiswa }}</h4>
                            <small class="text-muted">Jumlah Siswa</small>
                        </div>
                        <div class="col-6">
                            <h4>{{ $kelas->kapasitas }}</h4>
                            <small class="text-muted">Kapasitas</small>
                        </div>
                    </div>

                    <div class="progress-capacity">
                        <div class="progress-fill" 
                             style="width: {{ $persentase }}%; background: {{ $warnaBar }};">
                        </div>
                    </div>
                    <small class="text-muted">
                        {{ number_format($persentase, 1) }}% dari kapasitas terisi
                    </small>

                    <ul class="info-list">
                        <li>
                            <i class="fas fa-calendar"></i> 
                            Dibuat: {{ $kelas->created_at->format('d/m/Y H:i') }}
                        </li>
                        <li>
                            <i class="fas fa-edit"></i> 
                            Diupdate: {{ $kelas->updated_at->format('d/m/Y H:i') }}
                        </li>
                        <li>
                            <i class="fas fa-tag"></i> 
                            Nama Kelas: {{ $kelas->nama_kelas }}
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-lg-8">
            <!-- Informasi Kelas -->
            <div class="detail-card">
                <div class="detail-card-header">
                    <i class="fas fa-info-circle"></i>
                    <h6>Informasi Kelas</h6>
                </div>
                <div class="detail-card-body">
                    <div class="info-row">
                        <div class="info-label">Nama Kelas</div>
                        <div class="info-value">
                            <strong>{{ $kelas->nama_kelas }}</strong>
                        </div>
                    </div>

                    <div class="info-row">
                        <div class="info-label">Tingkat</div>
                        <div class="info-value">{{ $tingkatLabel }}</div>
                    </div>

                    <div class="info-row">
                        <div class="info-label">Kapasitas</div>
                        <div class="info-value">{{ $kelas->kapasitas }} Kursi</div>
                    </div>

                    <div class="info-row">
                        <div class="info-label">Jumlah Siswa</div>
                        <div class="info-value">{{ $jumlahSiswa }} Siswa</div>
                    </div>

                    <div class="info-row">
                        <div class="info-label">Wali Kelas</div>
                        <div class="info-value">
                            @if($kelas->guru)
                                <span class="bx bx-success">
                                    <i class="fas fa-chalkboard-user me-1"></i>{{ $kelas->guru->nama }}
                                </span>
                            @else
                                <span class="bx bx-warning">
                                    <i class="fas fa-user-slash me-1"></i>Belum ditentukan
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Daftar Siswa -->
            <div class="detail-card">
                <div class="detail-card-header">
                    <i class="fas fa-user-graduate"></i>
                    <h6>Daftar Siswa ({{ $jumlahSiswa }})</h6>
                </div>
                <div class="detail-card-body">
                    @if($kelas->siswa && $kelas->siswa->count() > 0)
                        <div class="table-responsive">
                            <table class="student-table">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>NIS</th>
                                        <th>Nama Siswa</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($kelas->siswa as $index => $siswa)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>
                                                <span class="bx bx-primary">{{ $siswa->nis }}</span>
                                            </td>
                                            <td>
                                                <strong>{{ $siswa->nama }}</strong>
                                            </td>
                                            <td>
                                                <span class="bx bx-success">Aktif</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="empty-st">
                            <i class="fas fa-user-graduate"></i>
                            <p>Belum ada siswa yang terdaftar</p>
                            <a href="{{ route('admin.siswa.create') }}?kelas_id={{ $kelas->id }}" 
                               class="btn-add">
                                <i class="fas fa-plus"></i> Tambah Siswa
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="form-actions">
                <a href="{{ route('admin.kelas.index') }}" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <a href="{{ route('admin.kelas.edit', $kelas->id) }}" class="btn-edit">
                    <i class="fas fa-edit"></i> Edit Kelas
                </a>
                <button onclick="confirmDelete({{ $kelas->id }}, '{{ addslashes($kelas->nama_kelas) }}', {{ $jumlahSiswa }})" 
                        class="btn-delete">
                    <i class="fas fa-trash"></i> Hapus
                </button>
            </div>
        </div>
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
                    <p class="text-muted small" id="deleteWarning"></p>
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
        function confirmDelete(id, name, jumlahSiswa) {
            document.getElementById('deleteKelasName').innerText = name;
            document.getElementById('deleteForm').action = '/admin/kelas/' + id;
            
            const warningEl = document.getElementById('deleteWarning');
            
            if (jumlahSiswa > 0) {
                warningEl.innerHTML = '<i class="fas fa-exclamation-triangle me-2" style="color:#e3a008;"></i>' +
                                      'Kelas ini memiliki <strong>' + jumlahSiswa + '</strong> siswa! ' +
                                      'Menghapus kelas akan membuat siswa kehilangan kelas.';
                warningEl.style.color = '#92400e';
            } else {
                warningEl.innerHTML = 'Tindakan ini tidak dapat dibatalkan!';
                warningEl.style.color = '#6b7280';
            }
            
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        }
    </script>
@endpush