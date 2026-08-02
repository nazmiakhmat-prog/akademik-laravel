@extends('layouts.app')
@section('title', 'Edit Mata Pelajaran')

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
        content: '📚';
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

    /* ===== FORM CARD ===== */
    .form-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        overflow: hidden;
        margin-bottom: 20px;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
    }
    .form-card-header {
        padding: 14px 20px;
        background: #f9fafb;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .form-card-header h6 {
        font-size: 0.88rem;
        font-weight: 700;
        color: #111928;
        margin: 0;
    }
    .form-card-header i { color: #1a56db; font-size: 0.85rem; }
    .form-card-body { padding: 20px; }

    /* ===== FORM CONTROLS ===== */
    .form-label {
        font-size: 0.8rem;
        font-weight: 600;
        color: #374151;
        margin-bottom: 5px;
    }
    .form-label.req::after { content: ' *'; color: #ef4444; }

    .form-control, .form-select {
        border-radius: 8px;
        border: 1px solid #d1d5db;
        padding: 8px 12px;
        font-size: 0.85rem;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .form-control:focus, .form-select:focus {
        border-color: #1a56db;
        box-shadow: 0 0 0 2px rgba(26,86,219,0.1);
        outline: none;
    }
    .form-control.is-invalid, .form-select.is-invalid {
        border-color: #ef4444;
    }
    .invalid-feedback {
        font-size: 0.73rem;
        color: #ef4444;
        margin-top: 4px;
    }

    .form-hint {
        font-size: 0.73rem;
        color: #9ca3af;
        margin-top: 3px;
    }

    /* ===== ALERT INFO ===== */
    .alert-info-sm {
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        border-radius: 8px;
        padding: 9px 14px;
        font-size: 0.78rem;
        color: #1e40af;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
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

    /* ===== INFO SIDEBAR ===== */
    .info-sidebar {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        overflow: hidden;
        position: sticky;
        top: 80px;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
    }
    .info-sidebar-header {
        padding: 14px 20px;
        background: #f9fafb;
        border-bottom: 1px solid #e5e7eb;
    }
    .info-sidebar-header h6 {
        font-size: 0.88rem;
        font-weight: 700;
        color: #111928;
        margin: 0;
    }
    .info-sidebar-body { padding: 24px 20px; text-align: center; }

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

    .btn-detail {
        background: #eff6ff;
        color: #1a56db;
        border: 1px solid #bfdbfe;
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
    .btn-detail:hover { background: #dbeafe; color: #1e40af; }

    .btn-save {
        background: linear-gradient(135deg, #1a56db, #1e429f);
        color: white;
        border: none;
        border-radius: 8px;
        padding: 8px 18px;
        font-size: 0.83rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        transition: opacity 0.2s, transform 0.2s;
    }
    .btn-save:hover { opacity: 0.9; transform: translateY(-1px); }

    @media (max-width: 768px) {
        .form-actions { justify-content: center; }
        .page-header { padding: 20px; }
        .page-header h1 { font-size: 1.3rem; }
    }
</style>

<!-- Back Link -->
<a href="{{ route('admin.mapel.index') }}" class="back-link">
    <i class="fas fa-arrow-left"></i> Kembali ke Data Mapel
</a>

<!-- Page Header - Gradient Blue -->
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1><i class="fas fa-edit me-2"></i>Edit Mata Pelajaran</h1>
            <p>Perbarui informasi mata pelajaran</p>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- ===== MAIN FORM ===== -->
    <div class="col-lg-8">
        <form action="{{ route('admin.mapel.update', $mapel->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-card">
                <div class="form-card-header">
                    <i class="fas fa-book"></i>
                    <h6>Data Mata Pelajaran</h6>
                </div>
                <div class="form-card-body">
                    <div class="sec-divider">Informasi Mapel</div>
                    <div class="row g-3">

                        <div class="col-md-12">
                            <label class="form-label req">Nama Mata Pelajaran</label>
                            <input type="text" name="nama_mapel" id="namaMapelInput"
                                   class="form-control @error('nama_mapel') is-invalid @enderror"
                                   value="{{ old('nama_mapel', $mapel->nama_mapel) }}" required>
                            <div class="form-hint">Nama lengkap mata pelajaran</div>
                            @error('nama_mapel')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label req">Jam Pelajaran per Minggu</label>
                            <input type="number" name="jam_per_minggu"
                                   class="form-control @error('jam_per_minggu') is-invalid @enderror"
                                   value="{{ old('jam_per_minggu', $mapel->jam_per_minggu) }}" min="1" max="40" required>
                            <div class="form-hint"><i class="fas fa-clock me-1"></i>Jumlah jam pelajaran dalam satu minggu (min 1, max 40)</div>
                            @error('jam_per_minggu')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Guru Pengajar</label>
                            <select name="guru_id" id="guruSelect"
                                    class="form-select @error('guru_id') is-invalid @enderror">
                                <option value="">Pilih Guru Pengajar (Opsional)</option>
                                @if(isset($guruList) && $guruList->count() > 0)
                                    @foreach($guruList as $guru)
                                        <option value="{{ $guru->id }}" 
                                            {{ old('guru_id', $mapel->guru_id) == $guru->id ? 'selected' : '' }}>
                                            {{ $guru->nama }}
                                        </option>
                                    @endforeach
                                @else
                                    <option value="" disabled>Belum ada data guru</option>
                                @endif
                            </select>
                            <div class="form-hint"><i class="fas fa-chalkboard-user me-1"></i>Guru yang mengajar mata pelajaran ini (opsional)</div>
                            @error('guru_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                    </div>
                </div>
            </div>

            <!-- Alert Info -->
            <div class="alert-info-sm">
                <i class="fas fa-exclamation-triangle"></i>
                Perubahan data akan mempengaruhi jadwal pelajaran dan nilai yang terkait.
            </div>

            <!-- Actions -->
            <div class="form-actions">
                <a href="{{ route('admin.mapel.index') }}" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <a href="{{ route('admin.mapel.show', $mapel->id) }}" class="btn-detail">
                    <i class="fas fa-eye"></i> Lihat Detail
                </a>
                <button type="submit" class="btn-save">
                    <i class="fas fa-save"></i> Update Mapel
                </button>
            </div>

        </form>
    </div>

    <!-- ===== SIDEBAR INFO ===== -->
    <div class="col-lg-4">
        <div class="info-sidebar">
            <div class="info-sidebar-header">
                <h6><i class="fas fa-info-circle me-2" style="color:#1a56db;"></i>Informasi Mapel</h6>
            </div>
            <div class="info-sidebar-body">
                <div class="info-icon">
                    <i class="fas fa-book"></i>
                </div>

                <ul class="info-list">
                    <li><i class="fas fa-tag"></i> Nama: <strong>{{ $mapel->nama_mapel }}</strong></li>
                    <li><i class="fas fa-clock"></i> Jam/Minggu: <strong>{{ $mapel->jam_per_minggu }} Jam</strong></li>
                    <li><i class="fas fa-calendar"></i> Dibuat: <strong>{{ $mapel->created_at->format('d/m/Y H:i') }}</strong></li>
                    <li><i class="fas fa-edit"></i> Diupdate: <strong>{{ $mapel->updated_at->format('d/m/Y H:i') }}</strong></li>
                </ul>

                <div class="alert-info-sm mt-3" style="margin-bottom: 0;">
                    <i class="fas fa-lightbulb"></i>
                    <small>Pastikan data yang diisi sudah benar sebelum menyimpan.</small>
                </div>
            </div>
        </div>

        <!-- Card Tips -->
        <div class="info-sidebar mt-3">
            <div class="info-sidebar-header">
                <h6><i class="fas fa-lightbulb me-2" style="color:#1a56db;"></i>Tips Pengisian</h6>
            </div>
            <div class="info-sidebar-body">
                <ul class="info-list" style="margin-top: 0; border-top: none;">
                    <li><i class="fas fa-chalkboard-user"></i> Pilih guru yang sesuai dengan bidangnya</li>
                    <li><i class="fas fa-clock"></i> Sesuaikan jam pelajaran dengan kurikulum</li>
                    <li><i class="fas fa-sync-alt"></i> Data dapat diedit kapan saja</li>
                    <li><i class="fas fa-database"></i> Perubahan akan otomatis tersimpan</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection