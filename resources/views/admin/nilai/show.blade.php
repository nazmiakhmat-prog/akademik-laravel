@extends('layouts.app')
@section('title', 'Detail Nilai')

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
        content: '📊';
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
        flex-shrink: 0;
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
    .sidebar-card-body { padding: 24px 20px; }

    .info-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, #eff6ff, #dbeafe);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 16px;
    }
    .info-icon i {
        font-size: 2rem;
        color: #1a56db;
    }

    /* ===== NILAI CARD ===== */
    .nilai-card {
        background: #f9fafb;
        border-radius: 12px;
        padding: 14px 16px;
        text-align: center;
        margin-bottom: 12px;
        border: 1px solid #e5e7eb;
        transition: all 0.2s;
    }
    .nilai-card:hover {
        border-color: #bfdbfe;
        background: #eff6ff;
    }
    .nilai-card .nilai-label {
        font-size: 0.7rem;
        color: #6b7280;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }
    .nilai-card .nilai-angka {
        font-size: 1.5rem;
        font-weight: 800;
        color: #1a56db;
        margin-top: 4px;
    }
    .nilai-card .nilai-bobot {
        font-size: 0.65rem;
        color: #9ca3af;
        margin-top: 2px;
    }

    .nilai-card.kehadiran .nilai-angka { color: #1e40af; }
    .nilai-card.tugas .nilai-angka { color: #155e75; }
    .nilai-card.uts .nilai-angka { color: #92400e; }
    .nilai-card.uas .nilai-angka { color: #065f46; }
    .nilai-card.akhir .nilai-angka { color: #1a56db; font-size: 1.8rem; }

    /* ===== BADGES ===== */
    .bx {
        display: inline-flex; align-items: center;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
    }
    .bx-success { background: #d1fae5; color: #065f46; }
    .bx-danger  { background: #fee2e2; color: #991b1b; }
    .bx-primary { background: #dbeafe; color: #1e40af; }
    .bx-warning { background: #fef3c7; color: #92400e; }
    .bx-info    { background: #cffafe; color: #155e75; }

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

    /* ===== BOBOT INFO ===== */
    .bobot-info {
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        border-radius: 8px;
        padding: 8px 14px;
        margin-top: 16px;
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        font-size: 0.7rem;
        color: #1e40af;
    }
    .bobot-info .bobot-item {
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .bobot-info .bobot-item .bx {
        font-size: 0.65rem;
        padding: 2px 8px;
    }

    /* ===== STATUS BADGE BESAR ===== */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 20px;
        border-radius: 30px;
        font-size: 0.85rem;
        font-weight: 700;
    }
    .status-badge.tuntas {
        background: #d1fae5;
        color: #065f46;
    }
    .status-badge.tidak-tuntas {
        background: #fee2e2;
        color: #991b1b;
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
        .page-header { padding: 20px; }
        .page-header h1 { font-size: 1.3rem; }
        .nilai-card .nilai-angka { font-size: 1.2rem; }
        .nilai-card.akhir .nilai-angka { font-size: 1.5rem; }
    }
</style>

<!-- Back Link -->
<a href="{{ route('admin.nilai.index') }}" class="back-link">
    <i class="fas fa-arrow-left"></i> Kembali ke Data Nilai
</a>

<!-- Page Header - Gradient Blue -->
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1><i class="fas fa-chart-line me-2"></i>Detail Nilai Siswa</h1>
            <p>Informasi lengkap nilai siswa</p>
        </div>
        <div>
            @php
                $kehadiran = $nilai->kehadiran ?? 0;
                $tugas = $nilai->tugas ?? 0;
                $uts = $nilai->nilai_uts ?? 0;
                $uas = $nilai->nilai_uas ?? 0;
                $nilaiAkhir = ($kehadiran * 0.1) + ($tugas * 0.2) + ($uts * 0.3) + ($uas * 0.4);
                $isTuntas = $nilaiAkhir >= 75;
            @endphp
            <span class="status-badge {{ $isTuntas ? 'tuntas' : 'tidak-tuntas' }}">
                <i class="fas {{ $isTuntas ? 'fa-check-circle' : 'fa-times-circle' }}"></i>
                {{ $isTuntas ? 'Tuntas' : 'Tidak Tuntas' }}
            </span>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- ===== SIDEBAR STATS ===== -->
    <div class="col-lg-4">
        <div class="sidebar-card">
            <div class="sidebar-card-header">
                <h6><i class="fas fa-chart-simple me-2" style="color:#1a56db;"></i>Rincian Nilai</h6>
            </div>
            <div class="sidebar-card-body">
                <div class="info-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>

                <!-- Kehadiran -->
                <div class="nilai-card kehadiran">
                    <div class="nilai-label">Kehadiran</div>
                    <div class="nilai-angka">{{ number_format($kehadiran, 2) }}</div>
                    <div class="nilai-bobot">Bobot 10%</div>
                </div>

                <!-- Tugas -->
                <div class="nilai-card tugas">
                    <div class="nilai-label">Tugas</div>
                    <div class="nilai-angka">{{ number_format($tugas, 2) }}</div>
                    <div class="nilai-bobot">Bobot 20%</div>
                </div>

                <!-- UTS -->
                <div class="nilai-card uts">
                    <div class="nilai-label">UTS</div>
                    <div class="nilai-angka">{{ number_format($uts, 2) }}</div>
                    <div class="nilai-bobot">Bobot 30%</div>
                </div>

                <!-- UAS -->
                <div class="nilai-card uas">
                    <div class="nilai-label">UAS</div>
                    <div class="nilai-angka">{{ number_format($uas, 2) }}</div>
                    <div class="nilai-bobot">Bobot 40%</div>
                </div>

                <!-- Nilai Akhir -->
                <div class="nilai-card akhir" style="background: #eff6ff; border-color: #bfdbfe;">
                    <div class="nilai-label">Nilai Akhir</div>
                    <div class="nilai-angka">{{ number_format($nilaiAkhir, 2) }}</div>
                    <div class="nilai-bobot">
                        <i class="fas fa-flag-checkered me-1"></i>
                        Minimal Tuntas: 75
                    </div>
                </div>

                <!-- Bobot Info -->
                <div class="bobot-info">
                    <span><strong>Bobot:</strong></span>
                    <span class="bobot-item"><span class="bx bx-primary">Kehadiran 10%</span></span>
                    <span class="bobot-item"><span class="bx bx-info">Tugas 20%</span></span>
                    <span class="bobot-item"><span class="bx bx-warning">UTS 30%</span></span>
                    <span class="bobot-item"><span class="bx bx-success">UAS 40%</span></span>
                </div>

                <!-- Info Tambahan -->
                <ul class="info-list">
                    <li><i class="fas fa-calendar"></i> Dibuat: {{ $nilai->created_at->format('d/m/Y H:i') }}</li>
                    <li><i class="fas fa-edit"></i> Diupdate: {{ $nilai->updated_at->format('d/m/Y H:i') }}</li>
                    <li><i class="fas fa-user"></i> ID Nilai: #{{ $nilai->id }}</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- ===== MAIN DETAIL ===== -->
    <div class="col-lg-8">
        <div class="detail-card">
            <div class="detail-card-header">
                <i class="fas fa-info-circle"></i>
                <h6>Informasi Akademik</h6>
            </div>
            <div class="detail-card-body">
                <div class="info-row">
                    <div class="info-label">NIS</div>
                    <div class="info-value"><strong>{{ $nilai->siswa->nis ?? '-' }}</strong></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Nama Siswa</div>
                    <div class="info-value"><strong>{{ $nilai->siswa->nama ?? '-' }}</strong></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Kelas</div>
                    <div class="info-value"><span class="bx bx-info">{{ $nilai->siswa->kelas->nama_kelas ?? '-' }}</span></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Mata Pelajaran</div>
                    <div class="info-value"><strong>{{ $nilai->mapel->nama_mapel ?? '-' }}</strong></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Semester</div>
                    <div class="info-value"><span class="bx bx-warning">{{ $nilai->semester ?? '-' }}</span></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Tahun Ajaran</div>
                    <div class="info-value"><span class="bx bx-primary">{{ $nilai->tahun_ajaran ?? '-' }}</span></div>
                </div>
            </div>
        </div>

        <!-- Detail Nilai -->
        <div class="detail-card">
            <div class="detail-card-header">
                <i class="fas fa-chart-bar"></i>
                <h6>Detail Nilai</h6>
            </div>
            <div class="detail-card-body">
                <div class="row g-3">
                    <div class="col-md-3 col-6">
                        <div style="text-align:center; padding:12px; background:#f9fafb; border-radius:10px;">
                            <small style="color:#6b7280; font-size:0.7rem;">Kehadiran</small>
                            <div style="font-size:1.2rem; font-weight:700; color:#1e40af;">{{ number_format($kehadiran, 2) }}</div>
                            <small style="color:#9ca3af; font-size:0.6rem;">10%</small>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div style="text-align:center; padding:12px; background:#f9fafb; border-radius:10px;">
                            <small style="color:#6b7280; font-size:0.7rem;">Tugas</small>
                            <div style="font-size:1.2rem; font-weight:700; color:#155e75;">{{ number_format($tugas, 2) }}</div>
                            <small style="color:#9ca3af; font-size:0.6rem;">20%</small>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div style="text-align:center; padding:12px; background:#f9fafb; border-radius:10px;">
                            <small style="color:#6b7280; font-size:0.7rem;">UTS</small>
                            <div style="font-size:1.2rem; font-weight:700; color:#92400e;">{{ number_format($uts, 2) }}</div>
                            <small style="color:#9ca3af; font-size:0.6rem;">30%</small>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div style="text-align:center; padding:12px; background:#f9fafb; border-radius:10px;">
                            <small style="color:#6b7280; font-size:0.7rem;">UAS</small>
                            <div style="font-size:1.2rem; font-weight:700; color:#065f46;">{{ number_format($uas, 2) }}</div>
                            <small style="color:#9ca3af; font-size:0.6rem;">40%</small>
                        </div>
                    </div>
                </div>

                <div style="margin-top:16px; padding:14px; background:#eff6ff; border-radius:10px; text-align:center; border:1px solid #bfdbfe;">
                    <span style="font-size:0.75rem; color:#6b7280;">Nilai Akhir</span>
                    <div style="font-size:1.8rem; font-weight:800; color:#1a56db;">{{ number_format($nilaiAkhir, 2) }}</div>
                    <span class="status-badge {{ $isTuntas ? 'tuntas' : 'tidak-tuntas' }}" style="font-size:0.75rem; padding:4px 16px; margin-top:4px;">
                        <i class="fas {{ $isTuntas ? 'fa-check-circle' : 'fa-times-circle' }}"></i>
                        {{ $isTuntas ? 'Tuntas' : 'Tidak Tuntas' }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="form-actions">
            <a href="{{ route('admin.nilai.index') }}" class="btn-back">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <a href="{{ route('admin.nilai.edit', $nilai->id) }}" class="btn-edit">
                <i class="fas fa-edit"></i> Edit Nilai
            </a>
            <button onclick="confirmDelete({{ $nilai->id }}, '{{ addslashes($nilai->siswa->nama ?? 'Nilai') }}')" class="btn-delete">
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
                <p style="font-size:0.88rem;">Apakah Anda yakin ingin menghapus nilai siswa
                    <strong id="deleteNilaiName"></strong>?
                </p>
                <small class="text-muted">Tindakan ini tidak dapat dibatalkan!</small>
            </div>
            <div class="modal-footer border-top-0">
                <button class="btn btn-secondary btn-sm" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>Batal
                </button>
                <form id="deleteForm" method="POST" action="{{ route('admin.nilai.destroy', $nilai->id) }}">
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
        document.getElementById('deleteNilaiName').innerText = name;
        // Form action sudah di-set di HTML
        new bootstrap.Modal(document.getElementById('deleteModal')).show();
    }
</script>
@endpush
@endsection