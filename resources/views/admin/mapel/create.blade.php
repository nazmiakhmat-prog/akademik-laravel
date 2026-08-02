@extends('layouts.app')
@section('title', 'Tambah Mata Pelajaran')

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

    /* ===== PREVIEW CARD ===== */
    .preview-card {
        background: #f9fafb;
        border-radius: 12px;
        padding: 16px;
        margin-top: 20px;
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
    .btn-back:hover { background: #e5e7eb; color: #111928; }

    .btn-reset {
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
        cursor: pointer;
        transition: background 0.2s;
    }
    .btn-reset:hover { background: #fde68a; color: #78350f; }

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

    /* Badge */
    .bx {
        display: inline-flex;
        align-items: center;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
        white-space: nowrap;
    }
    .bx-primary { background: #dbeafe; color: #1e40af; }
    .bx-success { background: #d1fae5; color: #065f46; }
    .bx-info { background: #cffafe; color: #155e75; }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
        .form-actions {
            justify-content: center;
        }
    }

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
</style>

<!-- Back Link -->
<a href="{{ route('admin.mapel.index') }}" class="back-link">
    <i class="fas fa-arrow-left"></i> Kembali ke Data Mapel
</a>

<!-- Page Header -->
<div class="page-header mb-4">
    <div>
        <h4 class="page-title"><i class="fas fa-plus-circle me-2"></i>Tambah Mata Pelajaran</h4>
        <p class="page-sub">Isi formulir berikut untuk menambahkan data mata pelajaran baru</p>
    </div>
</div>

<div class="row g-3">
    <!-- ===== MAIN FORM ===== -->
    <div class="col-lg-8">
        <form action="{{ route('admin.mapel.store') }}" method="POST" id="mapelForm">
            @csrf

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
                                   value="{{ old('nama_mapel') }}"
                                   placeholder="Contoh: Matematika, Bahasa Indonesia" required>
                            <div class="form-hint">Nama lengkap mata pelajaran</div>
                            @error('nama_mapel')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label req">Jam Pelajaran per Minggu</label>
                            <input type="number" name="jam_per_minggu" id="jamPerMinggu"
                                   class="form-control @error('jam_per_minggu') is-invalid @enderror"
                                   value="{{ old('jam_per_minggu', 4) }}" min="1" max="40" required>
                            <div class="form-hint"><i class="fas fa-clock me-1"></i>Jumlah jam pelajaran dalam satu minggu (min 1, max 40)</div>
                            @error('jam_per_minggu')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Guru Pengajar</label>
                            <select name="guru_id" id="guruSelect"
                                    class="form-select @error('guru_id') is-invalid @enderror">
                                <option value="">Pilih Guru Pengajar (Opsional)</option>
                                @if(isset($guruList) && count($guruList) > 0)
                                    @foreach($guruList as $guru)
                                        <option value="{{ $guru->id }}" {{ old('guru_id') == $guru->id ? 'selected' : '' }}>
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

            <!-- Actions -->
            <div class="form-actions">
                <a href="{{ route('admin.mapel.index') }}" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <button type="reset" class="btn-reset" onclick="resetForm()">
                    <i class="fas fa-undo"></i> Reset
                </button>
                <button type="submit" class="btn-save">
                    <i class="fas fa-save"></i> Simpan Mapel
                </button>
            </div>

        </form>
    </div>

    <!-- ===== SIDEBAR INFO ===== -->
    <div class="col-lg-4">
        <div class="info-sidebar">
            <div class="info-sidebar-header">
                <h6><i class="fas fa-info-circle me-2" style="color:#1a56db;"></i>Panduan Pengisian</h6>
            </div>
            <div class="info-sidebar-body">
                <div class="info-icon">
                    <i class="fas fa-book"></i>
                </div>

                <div class="preview-card">
                    <div class="text-center">
                        <i class="fas fa-school fa-2x" style="color: #1a56db;"></i>
                        <p class="mt-2 mb-2 small fw-bold">Live Preview:</p>
                        <div class="text-start small">
                            <span class="bx bx-success" id="previewNama">Nama: -</span><br>
                            <span class="bx bx-info" id="previewJam">Jam: -</span>
                        </div>
                    </div>
                </div>

                <ul class="info-list">
                    <li><i class="fas fa-book"></i> Nama mata pelajaran (contoh: Matematika, Bahasa Indonesia)</li>
                    <li><i class="fas fa-clock"></i> Jam per minggu (1-40 jam)</li>
                    <li><i class="fas fa-chalkboard-user"></i> Guru pengajar bisa diisi nanti</li>
                    <li><i class="fas fa-database"></i> Data akan tersimpan secara permanen</li>
                </ul>
            </div>
        </div>

        <!-- Card Tips -->
        <div class="info-sidebar mt-3">
            <div class="info-sidebar-header">
                <h6><i class="fas fa-lightbulb me-2" style="color:#1a56db;"></i>Tips</h6>
            </div>
            <div class="info-sidebar-body">
                <ul class="info-list" style="margin-top: 0; border-top: none;">
                    <li><i class="fas fa-chalkboard-user"></i> Pilih guru yang sesuai dengan bidangnya</li>
                    <li><i class="fas fa-clock"></i> Sesuaikan jam pelajaran dengan kurikulum</li>
                    <li><i class="fas fa-save"></i> Data akan otomatis tersimpan</li>
                </ul>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Live Preview
    const namaInput = document.getElementById('namaMapelInput');
    const jamInput = document.getElementById('jamPerMinggu');
    
    const previewNama = document.getElementById('previewNama');
    const previewJam = document.getElementById('previewJam');

    if (namaInput) {
        namaInput.addEventListener('input', function() {
            previewNama.innerHTML = this.value ? 'Nama: ' + this.value : 'Nama: -';
        });
    }

    if (jamInput) {
        jamInput.addEventListener('input', function() {
            previewJam.innerHTML = this.value ? 'Jam: ' + this.value + ' Jam/Minggu' : 'Jam: -';
        });
    }

    // Reset form function
    function resetForm() {
        document.getElementById('mapelForm').reset();
        const jamField = document.getElementById('jamPerMinggu');
        if (jamField) jamField.value = 4;
        
        // Reset preview
        previewNama.innerHTML = 'Nama: -';
        previewJam.innerHTML = 'Jam: -';
    }

    // Validasi jam per minggu
    const jamField = document.querySelector('input[name="jam_per_minggu"]');
    if (jamField) {
        jamField.addEventListener('change', function() {
            let value = parseInt(this.value);
            if (isNaN(value)) this.value = 4;
            if (value < 1) this.value = 1;
            if (value > 40) this.value = 40;
        });
    }
</script>
@endpush
@endsection