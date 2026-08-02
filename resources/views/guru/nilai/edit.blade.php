@extends('layouts.guru')

@section('title', 'Edit Nilai Siswa')

@section('content')
<style>
    /* ===== PAGE HEADER - GREEN THEME ===== */
    .page-header {
        background: linear-gradient(135deg, #1a5c38 0%, #22914f 100%);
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
    .back-link:hover { color: #1a5c38; }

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
        background: #f0fdf4;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .form-card-header h6 {
        font-size: 0.88rem;
        font-weight: 700;
        color: #1a5c38;
        margin: 0;
    }
    .form-card-header i { color: #22914f; font-size: 0.85rem; }
    .form-card-body { padding: 20px; }

    /* ===== FORM CONTROLS ===== */
    .form-label {
        font-size: 0.8rem;
        font-weight: 600;
        color: #374151;
        margin-bottom: 5px;
    }

    .form-control, .form-select {
        border-radius: 8px;
        border: 1px solid #d1d5db;
        padding: 8px 12px;
        font-size: 0.85rem;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .form-control:focus, .form-select:focus {
        border-color: #22914f;
        box-shadow: 0 0 0 2px rgba(34,145,79,0.1);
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
        color: #22914f;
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
        background: #f0fdf4;
        border-bottom: 1px solid #e5e7eb;
    }
    .info-sidebar-header h6 {
        font-size: 0.88rem;
        font-weight: 700;
        color: #1a5c38;
        margin: 0;
    }
    .info-sidebar-body { padding: 24px 20px; text-align: center; }

    .info-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, #f0fdf4, #d1fae5);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 16px;
    }
    .info-icon i {
        font-size: 2rem;
        color: #22914f;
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
    .info-list li i { color: #22914f; margin-top: 2px; flex-shrink: 0; }

    /* ===== PREVIEW NILAI CARD ===== */
    .preview-nilai {
        background: #f0fdf4;
        border-radius: 12px;
        padding: 16px;
        margin-top: 20px;
        text-align: left;
    }
    .preview-nilai p { margin-bottom: 8px; }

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
        background: #f0fdf4;
        color: #1a5c38;
        border: 1px solid #d1fae5;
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
    .btn-detail:hover { background: #d1fae5; color: #0e3d24; }

    .btn-save {
        background: linear-gradient(135deg, #1a5c38, #22914f);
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

    /* ===== BADGES ===== */
    .bx {
        display: inline-flex; align-items: center;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
    }
    .bx-success { background: #d1fae5; color: #065f46; }
    .bx-primary { background: #dbeafe; color: #1e40af; }
    .bx-warning { background: #fef3c7; color: #92400e; }
    .bx-danger { background: #fee2e2; color: #991b1b; }

    /* ===== CUSTOM STYLE UNTUK YEAR INPUT ===== */
    .input-group-year {
        position: relative;
    }
    .input-group-year .form-control {
        padding-right: 100px;
    }
    .input-group-year .dropdown-year {
        position: absolute;
        right: 0;
        top: 0;
        height: 100%;
        border-left: 1px solid #d1d5db;
        background: #f9fafb;
        border-radius: 0 8px 8px 0;
        padding: 0 12px;
        font-size: 0.8rem;
        color: #6b7280;
        display: flex;
        align-items: center;
        cursor: pointer;
        transition: background 0.2s;
    }
    .input-group-year .dropdown-year:hover {
        background: #f3f4f6;
    }
    .year-options-dropdown {
        display: none;
        position: absolute;
        top: 100%;
        right: 0;
        left: 0;
        background: white;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        margin-top: 4px;
        max-height: 200px;
        overflow-y: auto;
        z-index: 1000;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .year-options-dropdown.show {
        display: block;
    }
    .year-options-dropdown .year-option {
        padding: 8px 12px;
        cursor: pointer;
        transition: background 0.2s;
        font-size: 0.85rem;
    }
    .year-options-dropdown .year-option:hover {
        background: #eff6ff;
    }
    .year-options-dropdown .year-option.active {
        background: #dbeafe;
        color: #1a56db;
    }

    @media (max-width: 768px) {
        .form-actions { justify-content: center; }
        .page-header { padding: 20px; }
        .page-header h1 { font-size: 1.3rem; }
    }
</style>

<!-- Back Link -->
<a href="{{ route('guru.nilai.index') }}" class="back-link">
    <i class="fas fa-arrow-left"></i> Kembali ke Input Nilai
</a>

<!-- Page Header - Green Theme -->
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1><i class="fas fa-edit me-2"></i>Edit Nilai Siswa</h1>
            <p>Perbarui data nilai siswa</p>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- ===== MAIN FORM ===== -->
    <div class="col-lg-8">
        <form action="{{ route('guru.nilai.update', $nilai->id) }}" method="POST" id="nilaiForm" novalidate>
            @csrf
            @method('PUT')

            <div class="form-card">
                <div class="form-card-header">
                    <i class="fas fa-chart-line"></i>
                    <h6>Data Nilai Siswa</h6>
                </div>
                <div class="form-card-body">
                    <div class="sec-divider">Informasi Akademik</div>
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Siswa</label>
                            <select name="siswa_id" class="form-select @error('siswa_id') is-invalid @enderror">
                                <option value="">Pilih Siswa</option>
                                @if(isset($siswaList) && $siswaList->count() > 0)
                                    @foreach($siswaList as $s)
                                        <option value="{{ $s->id }}" {{ old('siswa_id', $nilai->siswa_id) == $s->id ? 'selected' : '' }}>
                                            {{ $s->nis }} - {{ $s->nama }} ({{ $s->kelas->nama_kelas ?? '-' }})
                                        </option>
                                    @endforeach
                                @else
                                    <option value="" disabled>Belum ada data siswa</option>
                                @endif
                            </select>
                            @error('siswa_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="form-hint">Pilih siswa jika ingin mengubah</div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Mata Pelajaran</label>
                            <select name="mata_pelajaran_id" class="form-select @error('mata_pelajaran_id') is-invalid @enderror">
                                <option value="">Pilih Mata Pelajaran</option>
                                @if(isset($mapelList) && $mapelList->count() > 0)
                                    @foreach($mapelList as $m)
                                        <option value="{{ $m->id }}" {{ old('mata_pelajaran_id', $nilai->mata_pelajaran_id) == $m->id ? 'selected' : '' }}>
                                            {{ $m->nama_mapel }}
                                        </option>
                                    @endforeach
                                @else
                                    <option value="" disabled>Belum ada data mata pelajaran</option>
                                @endif
                            </select>
                            @error('mata_pelajaran_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="form-hint">Pilih mata pelajaran jika ingin mengubah</div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Semester</label>
                            <select name="semester" class="form-select @error('semester') is-invalid @enderror">
                                <option value="">Pilih Semester</option>
                                <option value="Ganjil" {{ old('semester', $nilai->semester) == 'Ganjil' ? 'selected' : '' }}>Semester Ganjil</option>
                                <option value="Genap" {{ old('semester', $nilai->semester) == 'Genap' ? 'selected' : '' }}>Semester Genap</option>
                            </select>
                            @error('semester')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="form-hint">Pilih semester jika ingin mengubah</div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Tahun Ajaran</label>
                            <div class="input-group-year">
                                <input type="text" 
                                       name="tahun_ajaran" 
                                       id="tahunAjaran"
                                       class="form-control @error('tahun_ajaran') is-invalid @enderror"
                                       value="{{ old('tahun_ajaran', $nilai->tahun_ajaran) }}"
                                       placeholder="Contoh: 2024/2025"
                                       autocomplete="off">
                                <div class="dropdown-year" id="dropdownYearToggle">
                                    <i class="fas fa-chevron-down"></i>
                                </div>
                                <div class="year-options-dropdown" id="yearOptionsDropdown">
                                    <div class="year-option" data-year="2023/2024">2023/2024</div>
                                    <div class="year-option" data-year="2024/2025">2024/2025</div>
                                    <div class="year-option" data-year="2025/2026">2025/2026</div>
                                    <div class="year-option" data-year="2026/2027">2026/2027</div>
                                    <div class="year-option" data-year="2027/2028">2027/2028</div>
                                </div>
                            </div>
                            @error('tahun_ajaran')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="form-hint">Ketik tahun ajaran atau pilih dari dropdown</div>
                        </div>

                        <div class="col-md-12">
                            <div class="sec-divider" style="margin-top: 10px;">Komponen Nilai</div>
                            <div class="alert alert-info" style="background: #f0fdf4; border: 1px solid #d1fae5; border-radius: 8px; padding: 10px 14px; font-size: 0.78rem; color: #065f46;">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Bobot Penilaian:</strong> Kehadiran 10% | Tugas 20% | UTS 30% | UAS 40%
                            </div>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Kehadiran</label>
                            <input type="number" name="kehadiran"
                                   class="form-control @error('kehadiran') is-invalid @enderror"
                                   value="{{ old('kehadiran', $nilai->kehadiran ?? 0) }}" 
                                   step="0.01" min="0" max="100"
                                   placeholder="0-100">
                            @error('kehadiran')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="form-hint">Kosongkan jika tidak diubah</div>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Nilai Tugas</label>
                            <input type="number" name="tugas"
                                   class="form-control @error('tugas') is-invalid @enderror"
                                   value="{{ old('tugas', $nilai->tugas ?? 0) }}" 
                                   step="0.01" min="0" max="100"
                                   placeholder="0-100">
                            @error('tugas')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="form-hint">Kosongkan jika tidak diubah</div>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Nilai UTS</label>
                            <input type="number" name="nilai_uts"
                                   class="form-control @error('nilai_uts') is-invalid @enderror"
                                   value="{{ old('nilai_uts', $nilai->nilai_uts ?? 0) }}" 
                                   step="0.01" min="0" max="100"
                                   placeholder="0-100">
                            @error('nilai_uts')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="form-hint">Kosongkan jika tidak diubah</div>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Nilai UAS</label>
                            <input type="number" name="nilai_uas"
                                   class="form-control @error('nilai_uas') is-invalid @enderror"
                                   value="{{ old('nilai_uas', $nilai->nilai_uas ?? 0) }}" 
                                   step="0.01" min="0" max="100"
                                   placeholder="0-100">
                            @error('nilai_uas')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="form-hint">Kosongkan jika tidak diubah</div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-label">Keterangan</div>
                            <select name="keterangan" class="form-select @error('keterangan') is-invalid @enderror">
                                <option value="">Pilih Keterangan</option>
                                <option value="Tuntas" {{ old('keterangan', $nilai->keterangan) == 'Tuntas' ? 'selected' : '' }}>Tuntas</option>
                                <option value="Tidak Tuntas" {{ old('keterangan', $nilai->keterangan) == 'Tidak Tuntas' ? 'selected' : '' }}>Tidak Tuntas</option>
                            </select>
                            @error('keterangan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="form-hint">Pilih keterangan jika ingin mengubah</div>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="form-actions">
                <a href="{{ route('guru.nilai.index') }}" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <a href="{{ route('guru.nilai.show', $nilai->id) }}" class="btn-detail">
                    <i class="fas fa-eye"></i> Lihat Detail
                </a>
                <button type="submit" class="btn-save">
                    <i class="fas fa-save"></i> Update Nilai
                </button>
            </div>

        </form>
    </div>

    <!-- ===== SIDEBAR INFO ===== -->
    <div class="col-lg-4">
        <div class="info-sidebar">
            <div class="info-sidebar-header">
                <h6><i class="fas fa-info-circle me-2" style="color:#22914f;"></i>Informasi Nilai Saat Ini</h6>
            </div>
            <div class="info-sidebar-body">
                <div class="info-icon">
                    <i class="fas fa-chart-line"></i>
                </div>

                <div class="preview-nilai">
                    @php
                        // Ambil data dari database
                        $kehadiran = $nilai->kehadiran ?? 0;
                        $tugas = $nilai->tugas ?? 0;
                        $uts = $nilai->nilai_uts ?? 0;
                        $uas = $nilai->nilai_uas ?? 0;
                        
                        // Hitung nilai akhir dengan bobot: Kehadiran 10%, Tugas 20%, UTS 30%, UAS 40%
                        $nilaiAkhir = ($kehadiran * 0.1) + ($tugas * 0.2) + ($uts * 0.3) + ($uas * 0.4);
                        $keterangan = $nilaiAkhir >= 75 ? 'Tuntas' : 'Tidak Tuntas';
                    @endphp
                    <p class="mb-2"><strong>Kehadiran:</strong> 
                        <span class="bx bx-primary">{{ number_format($kehadiran, 2) }}%</span>
                    </p>
                    <p class="mb-2"><strong>Nilai Tugas:</strong> 
                        <span class="bx bx-primary">{{ number_format($tugas, 2) }}</span>
                    </p>
                    <p class="mb-2"><strong>Nilai UTS:</strong> 
                        <span class="bx bx-primary">{{ number_format($uts, 2) }}</span>
                    </p>
                    <p class="mb-2"><strong>Nilai UAS:</strong> 
                        <span class="bx bx-primary">{{ number_format($uas, 2) }}</span>
                    </p>
                    <hr style="margin: 10px 0;">
                    <p class="mb-2"><strong>Nilai Akhir:</strong> 
                        <span class="bx bx-primary">{{ number_format($nilaiAkhir, 2) }}</span>
                    </p>
                    <p class="mb-2"><strong>Keterangan:</strong>
                        @if($keterangan == 'Tuntas')
                            <span class="bx bx-success"><i class="fas fa-check-circle me-1"></i>Tuntas</span>
                        @else
                            <span class="bx bx-danger"><i class="fas fa-times-circle me-1"></i>Tidak Tuntas</span>
                        @endif
                    </p>
                    <p class="mb-0"><strong>Terakhir Update:</strong><br>
                        <small>{{ $nilai->updated_at->format('d/m/Y H:i:s') }}</small>
                    </p>
                </div>

                <ul class="info-list">
                    <li><i class="fas fa-chart-line"></i> Nilai akhir dihitung otomatis</li>
                    <li><i class="fas fa-percent"></i> Bobot: Kehadiran 10%, Tugas 20%, UTS 30%, UAS 40%</li>
                    <li><i class="fas fa-flag-checkered"></i> Minimal tuntas: 75</li>
                    <li><i class="fas fa-exclamation-triangle"></i> Kosongkan field yang tidak diubah</li>
                </ul>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // ===== VALIDASI INPUT NILAI =====
        const nilaiInputs = document.querySelectorAll('input[type="number"][name^="nilai_"], input[name="kehadiran"], input[name="tugas"]');
        nilaiInputs.forEach(input => {
            input.addEventListener('change', function() {
                let value = parseFloat(this.value);
                if (this.value !== '' && !isNaN(value)) {
                    if (value > 100) {
                        this.value = 100;
                        Swal.fire('Info', 'Nilai maksimal adalah 100', 'info');
                    } else if (value < 0) {
                        this.value = 0;
                        Swal.fire('Info', 'Nilai minimal adalah 0', 'info');
                    }
                }
            });
        });

        // ===== DROPDOWN TAHUN AJARAN =====
        const tahunInput = document.getElementById('tahunAjaran');
        const dropdownToggle = document.getElementById('dropdownYearToggle');
        const dropdownOptions = document.getElementById('yearOptionsDropdown');
        const yearOptions = document.querySelectorAll('.year-option');

        dropdownToggle.addEventListener('click', function(e) {
            e.stopPropagation();
            dropdownOptions.classList.toggle('show');
        });

        yearOptions.forEach(option => {
            option.addEventListener('click', function() {
                const year = this.dataset.year;
                tahunInput.value = year;
                dropdownOptions.classList.remove('show');
                yearOptions.forEach(opt => opt.classList.remove('active'));
                this.classList.add('active');
                tahunInput.dispatchEvent(new Event('change'));
            });
        });

        document.addEventListener('click', function(e) {
            if (!e.target.closest('.input-group-year')) {
                dropdownOptions.classList.remove('show');
            }
        });

        tahunInput.addEventListener('input', function() {
            const value = this.value;
            yearOptions.forEach(opt => {
                if (opt.dataset.year === value) {
                    opt.classList.add('active');
                } else {
                    opt.classList.remove('active');
                }
            });
        });

        if (tahunInput.value) {
            yearOptions.forEach(opt => {
                if (opt.dataset.year === tahunInput.value) {
                    opt.classList.add('active');
                }
            });
        }

        // ===== FORM SUBMIT =====
        const form = document.getElementById('nilaiForm');
        form.addEventListener('submit', function(e) {
            const allInputs = this.querySelectorAll('input, select');
            allInputs.forEach(input => {
                input.removeAttribute('required');
            });
            return true;
        });

        console.log('Form edit nilai dengan komponen: Kehadiran, Tugas, UTS, UAS');
        console.log('Bobot: Kehadiran 10%, Tugas 20%, UTS 30%, UAS 40%');
    });
</script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endpush
@endsection