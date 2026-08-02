@extends('layouts.app')

@section('title', 'Detail Guru')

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
            width: 140px;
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

        /* ===== PROFILE CARD ===== */
        .profile-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            overflow: hidden;
            position: sticky;
            top: 80px;
        }

        .profile-card-header {
            padding: 14px 20px;
            background: #f9fafb;
            border-bottom: 1px solid #e5e7eb;
        }

        .profile-card-header h6 {
            font-size: 0.88rem;
            font-weight: 700;
            color: #111928;
            margin: 0;
        }

        .profile-card-body {
            padding: 24px 20px;
            text-align: center;
        }

        .photo-circle {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #1a56db;
            display: block;
            margin: 0 auto;
        }

        .photo-ph {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: linear-gradient(135deg, #eff6ff, #dbeafe);
            display: flex;
            align-items: center;
            justify-content: center;
            border: 3px solid #1a56db;
            margin: 0 auto;
        }

        .photo-ph i {
            font-size: 2.5rem;
            color: #1a56db;
        }

        .guru-name {
            font-size: 1.1rem;
            font-weight: 700;
            color: #111928;
            margin: 12px 0 4px;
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
            text-decoration: none;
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

            .photo-circle,
            .photo-ph {
                width: 100px;
                height: 100px;
            }
        }
    </style>

    <!-- Back Link -->
    <a href="{{ route('admin.guru.index') }}" class="back-link">
        <i class="fas fa-arrow-left"></i> Kembali ke Data Guru
    </a>

    <!-- Page Header with Gradient Blue -->
    <div class="page-header">
        <div>
            <h1>
                <i class="fas fa-chalkboard-user me-2"></i>Detail Guru
            </h1>
            <p>Informasi lengkap data guru</p>
        </div>
    </div>

    <div class="row g-3">
        <!-- Profile Card -->
        <div class="col-lg-4">
            <div class="profile-card">
                <div class="profile-card-header">
                    <h6>
                        <i class="fas fa-id-card me-2" style="color:#1a56db;"></i>Foto Profil
                    </h6>
                </div>
                <div class="profile-card-body">
                    @php 
                        $fotoPath = $guru->foto && file_exists(public_path('uploads/guru/' . $guru->foto)) 
                            ? asset('uploads/guru/' . $guru->foto) 
                            : null; 
                    @endphp

                    @if($fotoPath)
                        <img src="{{ $fotoPath }}" 
                             class="photo-circle" 
                             alt="Foto {{ $guru->nama }}">
                    @else
                        <div class="photo-ph">
                            <i class="fas fa-chalkboard-user"></i>
                        </div>
                    @endif

                    <div class="guru-name">{{ $guru->nama }}</div>
                    <div class="text-muted small" style="font-family: monospace;">
                        NIP: {{ $guru->nip ?: '-' }}
                    </div>
                    <div class="mt-2">
                        @php
                            $jabatanClass = 'bx-purple';
                            if($guru->jabatan == 'Staff TU') $jabatanClass = 'bx-blue';
                            if($guru->jabatan == 'Operator') $jabatanClass = 'bx-orange';
                        @endphp
                        <span class="bx {{ $jabatanClass }}">{{ $guru->jabatan ?? 'Guru' }}</span>
                    </div>
                    <div class="mt-1">
                        @if($guru->mata_pelajaran)
                            <span class="bx bx-purple">{{ $guru->mata_pelajaran }}</span>
                        @else
                            <span class="bx bx-orange">Tidak memiliki mata pelajaran</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Info Card -->
        <div class="col-lg-8">
            <div class="detail-card">
                <div class="detail-card-header">
                    <i class="fas fa-info-circle"></i>
                    <h6>Informasi Guru</h6>
                </div>
                <div class="detail-card-body">
                    <div class="info-row">
                        <div class="info-label">NIP</div>
                        <div class="info-value">
                            <strong>{{ $guru->nip ?: '-' }}</strong>
                        </div>
                    </div>

                    <div class="info-row">
                        <div class="info-label">Nama Lengkap</div>
                        <div class="info-value">
                            <strong>{{ $guru->nama }}</strong>
                        </div>
                    </div>

                    <div class="info-row">
                        <div class="info-label">Jabatan</div>
                        <div class="info-value">
                            @php
                                $jabatanClass = 'bx-purple';
                                if($guru->jabatan == 'Staff TU') $jabatanClass = 'bx-blue';
                                if($guru->jabatan == 'Operator') $jabatanClass = 'bx-orange';
                            @endphp
                            <span class="bx {{ $jabatanClass }}">{{ $guru->jabatan ?? 'Guru' }}</span>
                        </div>
                    </div>

                    <div class="info-row">
                        <div class="info-label">Mata Pelajaran</div>
                        <div class="info-value">
                            @if($guru->mata_pelajaran)
                                <span class="bx bx-purple">{{ $guru->mata_pelajaran }}</span>
                            @else
                                <span class="text-muted">-</span>
                                <small class="text-muted">(Tidak memiliki mata pelajaran)</small>
                            @endif
                        </div>
                    </div>

                    <div class="info-row">
                        <div class="info-label">No HP</div>
                        <div class="info-value">{{ $guru->no_hp ?: '-' }}</div>
                    </div>

                    <div class="info-row">
                        <div class="info-label">Email</div>
                        <div class="info-value">
                            @if($guru->user)
                                {{ $guru->user->email }}
                            @else
                                -
                            @endif
                        </div>
                    </div>

                    <div class="info-row">
                        <div class="info-label">Tanggal Dibuat</div>
                        <div class="info-value">{{ $guru->created_at->format('d/m/Y H:i') }}</div>
                    </div>

                    <div class="info-row">
                        <div class="info-label">Terakhir Update</div>
                        <div class="info-value">{{ $guru->updated_at->format('d/m/Y H:i') }}</div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="form-actions">
                <a href="{{ route('admin.guru.index') }}" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <a href="{{ route('admin.guru.edit', $guru->id) }}" class="btn-edit">
                    <i class="fas fa-edit"></i> Edit Guru
                </a>
                <button onclick="confirmDelete({{ $guru->id }}, '{{ addslashes($guru->nama) }}')" 
                        class="btn-delete">
                    <i class="fas fa-trash"></i> Hapus
                </button>
            </div>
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
        function confirmDelete(id, name) {
            document.getElementById('deleteGuruName').innerText = name;
            document.getElementById('deleteForm').action = '/admin/guru/' + id;
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        }
    </script>
@endpush