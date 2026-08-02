@extends('layouts.app')
@section('title', 'Detail Mata Pelajaran')

@section('content')
<style>
    /* ===== PAGE HEADER ===== */
    .page-title {
        font-size: 1.2rem;
        font-weight: 700;
        color: #111928;
        margin: 0 0 4px;
    }
    .page-sub {
        font-size: 0.8rem;
        color: #6b7280;
        margin: 0;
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
    .back-link:hover { color: #1a56db; }

    /* ===== DETAIL CARD ===== */
    .detail-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        overflow: hidden;
        margin-bottom: 20px;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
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
    .detail-card-header i { color: #1a56db; font-size: 0.85rem; }
    .detail-card-body { padding: 20px; }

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

    /* ===== SIDEBAR CARD ===== */
    .sidebar-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        overflow: hidden;
        position: sticky;
        top: 80px;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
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
    .sidebar-card-body { padding: 24px 20px; text-align: center; }

    .profile-icon {
        width: 100px;
        height: 100px;
        background: linear-gradient(135deg, #eff6ff, #dbeafe);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 16px;
        font-size: 2.5rem;
        color: #1a56db;
    }

    /* ===== BADGES ===== */
    .bx {
        display: inline-flex; align-items: center;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
        white-space: nowrap;
    }
    .bx-primary { background: #dbeafe; color: #1e40af; }
    .bx-success { background: #d1fae5; color: #065f46; }
    .bx-info    { background: #cffafe; color: #155e75; }
    .bx-warning { background: #fef3c7; color: #92400e; }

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
    .btn-back:hover { background: #e5e7eb; color: #111928; }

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
    .btn-edit:hover { background: #fde68a; color: #78350f; }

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
    .btn-delete:hover { background: #fecaca; }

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
    .info-list li i { color: #1a56db; margin-top: 2px; flex-shrink: 0; }

    /* ===== PAGE HEADER GRADIENT ===== */
    .page-header {
        background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
        border-radius: 16px;
        padding: 20px 24px;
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
        font-size: 60px;
        opacity: 0.1;
    }
    .page-header .page-title {
        color: white;
        font-size: 1.3rem;
    }
    .page-header .page-sub {
        color: rgba(255,255,255,0.85);
    }

    @media (max-width: 768px) {
        .info-row {
            flex-direction: column;
        }
        .info-label {
            width: 100%;
            margin-bottom: 4px;
        }
        .info-value {
            width: 100%;
        }
        .form-actions {
            justify-content: center;
        }
    }
</style>

<!-- Back Link -->
<a href="{{ route('admin.mapel.index') }}" class="back-link">
    <i class="fas fa-arrow-left"></i> Kembali ke Data Mapel
</a>

<!-- Page Header -->
<div class="page-header mb-4">
    <div>
        <h4 class="page-title"><i class="fas fa-book me-2"></i>Detail Mata Pelajaran</h4>
        <p class="page-sub">Informasi lengkap data mata pelajaran</p>
    </div>
</div>

<div class="row g-3">
    <!-- ===== SIDEBAR STATS ===== -->
    <div class="col-lg-4">
        <div class="sidebar-card">
            <div class="sidebar-card-header">
                <h6><i class="fas fa-chart-simple me-2" style="color:#1a56db;"></i>Informasi Mapel</h6>
            </div>
            <div class="sidebar-card-body">
                <div class="profile-icon">
                    <i class="fas fa-book"></i>
                </div>
                <h3 class="mb-2">{{ $mapel->nama_mapel }}</h3>
                <span class="bx bx-info">
                    <i class="fas fa-clock me-1"></i>{{ $mapel->jam_per_minggu }} Jam/Minggu
                </span>

                <ul class="info-list">
                    <li><i class="fas fa-calendar"></i> Dibuat: {{ $mapel->created_at->format('d/m/Y H:i') }}</li>
                    <li><i class="fas fa-edit"></i> Diupdate: {{ $mapel->updated_at->format('d/m/Y H:i') }}</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- ===== MAIN DETAIL ===== -->
    <div class="col-lg-8">
        <div class="detail-card">
            <div class="detail-card-header">
                <i class="fas fa-info-circle"></i>
                <h6>Informasi Mata Pelajaran</h6>
            </div>
            <div class="detail-card-body">
                <div class="info-row">
                    <div class="info-label">Nama Mapel</div>
                    <div class="info-value">
                        <strong>{{ $mapel->nama_mapel }}</strong>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label">Jam per Minggu</div>
                    <div class="info-value">
                        <span class="bx bx-info">
                            <i class="fas fa-clock me-1"></i>{{ $mapel->jam_per_minggu }} Jam Pelajaran
                        </span>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label">Guru Pengajar</div>
                    <div class="info-value">
                        @if($mapel->guru)
                            <span class="bx bx-success">
                                <i class="fas fa-chalkboard-user me-1"></i>
                                {{ $mapel->guru->nama }}
                            </span>
                        @else
                            <span class="bx bx-warning">
                                <i class="fas fa-user-slash me-1"></i>
                                Belum ditentukan
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="form-actions">
            <a href="{{ route('admin.mapel.index') }}" class="btn-back">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <a href="{{ route('admin.mapel.edit', $mapel->id) }}" class="btn-edit">
                <i class="fas fa-edit"></i> Edit Mapel
            </a>
            <button onclick="confirmDelete({{ $mapel->id }}, '{{ addslashes($mapel->nama_mapel) }}')" class="btn-delete">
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
                <p style="font-size:0.88rem;">Apakah Anda yakin ingin menghapus mata pelajaran
                    <strong id="deleteMapelName"></strong>?
                </p>
                <small class="text-muted">Tindakan ini tidak dapat dibatalkan dan akan mempengaruhi data jadwal & nilai terkait!</small>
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
        document.getElementById('deleteMapelName').innerText = name;
        document.getElementById('deleteForm').action = '/admin/mapel/' + id;
        new bootstrap.Modal(document.getElementById('deleteModal')).show();
    }
</script>
@endpush
@endsection