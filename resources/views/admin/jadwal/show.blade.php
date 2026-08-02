@extends('layouts.app')
@section('title', 'Detail Jadwal')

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
        content: '📅';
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
    }
    .bx-primary { background: #dbeafe; color: #1e40af; }
    .bx-success { background: #d1fae5; color: #065f46; }
    .bx-info    { background: #cffafe; color: #155e75; }
    .bx-purple  { background: #ede9fe; color: #5b21b6; }

    .badge-hari {
        display: inline-flex;
        align-items: center;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
    }
    .badge-senin { background: #dbeafe; color: #1e40af; }
    .badge-selasa { background: #d1fae5; color: #065f46; }
    .badge-rabu { background: #fed7aa; color: #9a3412; }
    .badge-kamis { background: #fce7f3; color: #9d174d; }
    .badge-jumat { background: #e0e7ff; color: #3730a3; }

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
        .page-header { padding: 20px; }
        .page-header h1 { font-size: 1.3rem; }
    }
</style>

<!-- Back Link -->
<a href="{{ route('admin.jadwal.index') }}" class="back-link">
    <i class="fas fa-arrow-left"></i> Kembali ke Data Jadwal
</a>

<!-- Page Header - Gradient Blue -->
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1><i class="fas fa-calendar-alt me-2"></i>Detail Jadwal</h1>
            <p>Informasi lengkap jadwal pelajaran</p>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- ===== SIDEBAR STATS ===== -->
    <div class="col-lg-4">
        <div class="sidebar-card">
            <div class="sidebar-card-header">
                <h6><i class="fas fa-chart-simple me-2" style="color:#1a56db;"></i>Informasi Jadwal</h6>
            </div>
            <div class="sidebar-card-body">
                <div class="profile-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <h3 class="mb-2">{{ $jadwal->mapel->nama_mapel ?? '-' }}</h3>
                <p class="text-muted mb-2">{{ $jadwal->kelas->nama_kelas ?? '-' }}</p>
                
                @php
                    $badgeHariClass = '';
                    switch($jadwal->hari ?? '') {
                        case 'Senin': $badgeHariClass = 'badge-senin'; break;
                        case 'Selasa': $badgeHariClass = 'badge-selasa'; break;
                        case 'Rabu': $badgeHariClass = 'badge-rabu'; break;
                        case 'Kamis': $badgeHariClass = 'badge-kamis'; break;
                        case 'Jumat': $badgeHariClass = 'badge-jumat'; break;
                        default: $badgeHariClass = 'badge-senin';
                    }
                @endphp
                <span class="badge-hari {{ $badgeHariClass }}">{{ $jadwal->hari ?? '-' }}</span>

                <ul class="info-list">
                    <li><i class="fas fa-clock"></i> Jam: 
                        <strong>{{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}</strong>
                    </li>
                    <li><i class="fas fa-calendar"></i> Dibuat: {{ $jadwal->created_at->format('d/m/Y H:i') }}</li>
                    <li><i class="fas fa-edit"></i> Diupdate: {{ $jadwal->updated_at->format('d/m/Y H:i') }}</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- ===== MAIN DETAIL ===== -->
    <div class="col-lg-8">
        <div class="detail-card">
            <div class="detail-card-header">
                <i class="fas fa-info-circle"></i>
                <h6>Informasi Jadwal Pelajaran</h6>
            </div>
            <div class="detail-card-body">
                <div class="info-row">
                    <div class="info-label">Kelas</div>
                    <div class="info-value">
                        <span class="bx bx-primary">{{ $jadwal->kelas->nama_kelas ?? '-' }}</span>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label">Mata Pelajaran</div>
                    <div class="info-value">
                        <span class="bx bx-info">{{ $jadwal->mapel->nama_mapel ?? '-' }}</span>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label">Guru Pengajar</div>
                    <div class="info-value">
                        <span class="bx bx-success">{{ $jadwal->guru->nama ?? '-' }}</span>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label">Hari</div>
                    <div class="info-value">
                        <span class="badge-hari {{ $badgeHariClass }}">{{ $jadwal->hari ?? '-' }}</span>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label">Jam Pelajaran</div>
                    <div class="info-value">
                        <span class="bx bx-purple">
                            <i class="fas fa-clock me-1"></i>
                            {{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}
                        </span>
                        <br>
                        <small class="text-muted">
                            Durasi: 
                            @php
                                $start = \Carbon\Carbon::parse($jadwal->jam_mulai);
                                $end = \Carbon\Carbon::parse($jadwal->jam_selesai);
                                $duration = $start->diffInMinutes($end);
                                $hours = floor($duration / 60);
                                $minutes = $duration % 60;
                            @endphp
                            {{ $hours > 0 ? $hours . ' jam ' : '' }}{{ $minutes > 0 ? $minutes . ' menit' : '' }}
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="form-actions">
            <a href="{{ route('admin.jadwal.index') }}" class="btn-back">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <a href="{{ route('admin.jadwal.edit', $jadwal->id) }}" class="btn-edit">
                <i class="fas fa-edit"></i> Edit Jadwal
            </a>
            <button onclick="confirmDelete({{ $jadwal->id }}, '{{ addslashes($jadwal->mapel->nama_mapel ?? 'Jadwal') }}')" class="btn-delete">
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
                <p style="font-size:0.88rem;">Apakah Anda yakin ingin menghapus jadwal
                    <strong id="deleteJadwalName"></strong>?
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

@push('scripts')
<script>
    function confirmDelete(id, name) {
        document.getElementById('deleteJadwalName').innerText = name;
        document.getElementById('deleteForm').action = '/admin/jadwal/' + id;
        new bootstrap.Modal(document.getElementById('deleteModal')).show();
    }
</script>
@endpush
@endsection