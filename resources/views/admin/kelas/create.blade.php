@extends('layouts.app')

@section('title', 'Tambah Kelas')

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

        /* ===== FORM CARD ===== */
        .form-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            overflow: hidden;
            margin-bottom: 20px;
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

        .form-card-header i {
            color: #1a56db;
            font-size: 0.85rem;
        }

        .form-card-body {
            padding: 20px;
        }

        /* ===== FORM CONTROLS ===== */
        .form-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 5px;
        }

        .form-label.req::after {
            content: ' *';
            color: #ef4444;
        }

        .form-control,
        .form-select {
            border-radius: 8px;
            border: 1px solid #d1d5db;
            padding: 8px 12px;
            font-size: 0.85rem;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #1a56db;
            box-shadow: 0 0 0 2px rgba(26, 86, 219, 0.1);
            outline: none;
        }

        .form-control.is-invalid,
        .form-select.is-invalid {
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

        .info-sidebar-body {
            padding: 24px 20px;
            text-align: center;
        }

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

        .info-list li i {
            color: #1a56db;
            margin-top: 2px;
            flex-shrink: 0;
        }

        /* ===== PREVIEW CARD ===== */
        .preview-card {
            background: #f9fafb;
            border-radius: 12px;
            padding: 16px;
            margin-top: 20px;
        }

        .preview-badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
        }

        .preview-badge.vii {
            background: #dbeafe;
            color: #1e40af;
        }

        .preview-badge.viii {
            background: #d1fae5;
            color: #065f46;
        }

        .preview-badge.ix {
            background: #ede9fe;
            color: #5b21b6;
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

        .btn-reset:hover {
            background: #fde68a;
            color: #78350f;
        }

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

        .btn-save:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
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
                <i class="fas fa-plus-circle me-2"></i>Tambah Data Kelas
            </h1>
            <p>Isi formulir berikut untuk menambahkan data kelas baru</p>
        </div>
    </div>

    <div class="row g-3">
        <!-- ===== MAIN FORM ===== -->
        <div class="col-lg-8">
            <form action="{{ route('admin.kelas.store') }}" method="POST" id="kelasForm">
                @csrf

                <div class="form-card">
                    <div class="form-card-header">
                        <i class="fas fa-building"></i>
                        <h6>Data Kelas</h6>
                    </div>
                    <div class="form-card-body">
                        <div class="sec-divider">Informasi Kelas</div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label req">Nama Kelas</label>
                                <input type="text" 
                                       name="nama_kelas" 
                                       id="namaKelasInput" 
                                       class="form-control @error('nama_kelas') is-invalid @enderror" 
                                       value="{{ old('nama_kelas') }}" 
                                       placeholder="Contoh: VII-A, VIII-B, IX-C" 
                                       required>
                                <div class="form-hint">
                                    <i class="fas fa-info-circle me-1"></i>Format: Tingkat + Huruf (contoh: VII-A)
                                </div>
                                @error('nama_kelas')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label req">Tingkat</label>
                                <select name="tingkat" 
                                        id="tingkatSelect" 
                                        class="form-select @error('tingkat') is-invalid @enderror" 
                                        required>
                                    <option value="">Pilih Tingkat</option>
                                    <option value="VII" {{ old('tingkat') == 'VII' ? 'selected' : '' }}>VII (Kelas 7)</option>
                                    <option value="VIII" {{ old('tingkat') == 'VIII' ? 'selected' : '' }}>VIII (Kelas 8)</option>
                                    <option value="IX" {{ old('tingkat') == 'IX' ? 'selected' : '' }}>IX (Kelas 9)</option>
                                </select>
                                @error('tingkat')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Kapasitas Kelas</label>
                                <input type="number" 
                                       name="kapasitas" 
                                       id="kapasitasInput" 
                                       class="form-control @error('kapasitas') is-invalid @enderror" 
                                       value="{{ old('kapasitas', 30) }}" 
                                       min="1" 
                                       max="50">
                                <div class="form-hint">
                                    <i class="fas fa-chair me-1"></i>Jumlah maksimal siswa (default: 30, maks: 50)
                                </div>
                                @error('kapasitas')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Wali Kelas</label>
                                <select name="guru_id" 
                                        id="guruSelect" 
                                        class="form-select @error('guru_id') is-invalid @enderror">
                                    <option value="">Pilih Wali Kelas (Opsional)</option>
                                    @if(isset($guruList) && $guruList->count() > 0)
                                        @foreach($guruList as $guru)
                                            <option value="{{ $guru->id }}" {{ old('guru_id') == $guru->id ? 'selected' : '' }}>
                                                {{ $guru->nama }} - {{ $guru->nuptk ?? '' }}
                                            </option>
                                        @endforeach
                                    @else
                                        <option disabled>Belum ada data guru</option>
                                    @endif
                                </select>
                                <div class="form-hint">
                                    <i class="fas fa-chalkboard-user me-1"></i>Pilih guru sebagai wali kelas (opsional)
                                </div>
                                @error('guru_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="form-actions">
                    <a href="{{ route('admin.kelas.index') }}" class="btn-back">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                    <button type="reset" class="btn-reset" onclick="resetForm()">
                        <i class="fas fa-undo"></i> Reset
                    </button>
                    <button type="submit" class="btn-save">
                        <i class="fas fa-save"></i> Simpan Kelas
                    </button>
                </div>
            </form>
        </div>

        <!-- ===== INFO SIDEBAR ===== -->
        <div class="col-lg-4">
            <div class="info-sidebar">
                <div class="info-sidebar-header">
                    <h6>
                        <i class="fas fa-info-circle me-2" style="color:#1a56db;"></i>Panduan Pengisian
                    </h6>
                </div>
                <div class="info-sidebar-body">
                    <div class="info-icon">
                        <i class="fas fa-building"></i>
                    </div>

                    <div class="preview-card">
                        <div class="text-center">
                            <i class="fas fa-school fa-2x" style="color:#1a56db;"></i>
                            <p class="mt-2 mb-2 small fw-bold">Contoh Penamaan:</p>
                            <div class="d-flex justify-content-center gap-2 flex-wrap">
                                <span class="preview-badge vii">VII-A</span>
                                <span class="preview-badge vii">VII-B</span>
                                <span class="preview-badge viii">VIII-A</span>
                                <span class="preview-badge viii">VIII-B</span>
                                <span class="preview-badge ix">IX-A</span>
                                <span class="preview-badge ix">IX-B</span>
                            </div>
                        </div>
                    </div>

                    <ul class="info-list">
                        <li><i class="fas fa-tag"></i> Nama kelas harus unik dalam satu tingkat</li>
                        <li><i class="fas fa-sort-alpha-down"></i> Format: VII-A, VIII-B, IX-C</li>
                        <li><i class="fas fa-chalkboard-user"></i> Wali kelas bisa diisi nanti</li>
                        <li><i class="fas fa-users"></i> Kapasitas menentukan batas siswa</li>
                        <li><i class="fas fa-magic"></i> Nama kelas akan otomatis mengisi tingkat</li>
                    </ul>
                </div>
            </div>

            <div class="info-sidebar mt-3">
                <div class="info-sidebar-header">
                    <h6>
                        <i class="fas fa-lightbulb me-2" style="color:#1a56db;"></i>Tips
                    </h6>
                </div>
                <div class="info-sidebar-body">
                    <ul class="info-list" style="margin-top:0; border-top:none;">
                        <li><i class="fas fa-lightbulb"></i> Gunakan penamaan yang konsisten</li>
                        <li><i class="fas fa-users-viewfinder"></i> Pastikan kapasitas sesuai ruang</li>
                        <li><i class="fas fa-user-check"></i> Pilih wali kelas yang tepat</li>
                        <li><i class="fas fa-sync-alt"></i> Data dapat diedit kapan saja</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Auto-fill tingkat based on nama kelas
        const namaInput = document.getElementById('namaKelasInput');
        const tingkatSelect = document.getElementById('tingkatSelect');

        if (namaInput && tingkatSelect) {
            namaInput.addEventListener('input', function() {
                const nama = this.value.toUpperCase();
                
                if (nama.startsWith('VII')) {
                    tingkatSelect.value = 'VII';
                } else if (nama.startsWith('VIII')) {
                    tingkatSelect.value = 'VIII';
                } else if (nama.startsWith('IX')) {
                    tingkatSelect.value = 'IX';
                }
            });
        }

        // Reset form function
        function resetForm() {
            document.getElementById('kelasForm').reset();
            document.getElementById('kapasitasInput').value = 30;
        }

        // Validate kapasitas range
        const kapasitas = document.getElementById('kapasitasInput');
        
        if (kapasitas) {
            kapasitas.addEventListener('change', function() {
                let value = parseInt(this.value);
                
                if (value < 1) {
                    this.value = 1;
                }
                
                if (value > 50) {
                    this.value = 50;
                }
            });
        }
    </script>
@endpush