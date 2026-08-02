@extends('layouts.app')
@section('title', 'Tambah Nilai')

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
        content: '➕';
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
    .bx-warning { background: #fef3c7; color: #92400e; }
    .bx-info    { background: #cffafe; color: #155e75; }

    @media (max-width: 768px) {
        .form-actions { justify-content: center; }
        .page-header { padding: 20px; }
        .page-header h1 { font-size: 1.3rem; }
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
            <h1><i class="fas fa-plus me-2"></i>Tambah Nilai Siswa</h1>
            <p>Input data nilai siswa baru</p>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- ===== MAIN FORM ===== -->
    <div class="col-lg-8">
        <form action="{{ route('admin.nilai.store') }}" method="POST" id="nilaiForm">
            @csrf

            <div class="form-card">
                <div class="form-card-header">
                    <i class="fas fa-chart-line"></i>
                    <h6>Data Nilai Siswa</h6>
                </div>
                <div class="form-card-body">
                    <div class="sec-divider">Informasi Akademik</div>
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label req">Siswa</label>
                            <select name="siswa_id" class="form-select @error('siswa_id') is-invalid @enderror" required>
                                <option value="">Pilih Siswa</option>
                                @if(isset($siswa) && $siswa->count() > 0)
                                    @foreach($siswa as $s)
                                        <option value="{{ $s->id }}" {{ old('siswa_id') == $s->id ? 'selected' : '' }}>
                                            {{ $s->nis }} - {{ $s->nama }} ({{ $s->kelas->nama_kelas ?? '-' }})
                                        </option>
                                    @endforeach
                                @else
                                    <option value="" disabled>Belum ada data siswa</option>
                                @endif
                            </select>
                            @error('siswa_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label req">Mata Pelajaran</label>
                            <select name="mata_pelajaran_id" class="form-select @error('mata_pelajaran_id') is-invalid @enderror" required>
                                <option value="">Pilih Mata Pelajaran</option>
                                @if(isset($mapel) && $mapel->count() > 0)
                                    @foreach($mapel as $m)
                                        <option value="{{ $m->id }}" {{ old('mata_pelajaran_id') == $m->id ? 'selected' : '' }}>
                                            {{ $m->nama_mapel }}
                                        </option>
                                    @endforeach
                                @else
                                    <option value="" disabled>Belum ada data mata pelajaran</option>
                                @endif
                            </select>
                            @error('mata_pelajaran_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label req">Semester</label>
                            <select name="semester" class="form-select @error('semester') is-invalid @enderror" required>
                                <option value="">Pilih Semester</option>
                                <option value="Ganjil" {{ old('semester') == 'Ganjil' ? 'selected' : '' }}>Semester Ganjil</option>
                                <option value="Genap" {{ old('semester') == 'Genap' ? 'selected' : '' }}>Semester Genap</option>
                            </select>
                            @error('semester')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label req">Tahun Ajaran</label>
                            <input type="text" name="tahun_ajaran" 
                                   class="form-control @error('tahun_ajaran') is-invalid @enderror"
                                   value="{{ old('tahun_ajaran', date('Y') . '/' . (date('Y') + 1)) }}"
                                   placeholder="Contoh: 2024/2025" required>
                            @error('tahun_ajaran')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="form-hint">Format: YYYY/YYYY (contoh: 2024/2025)</div>
                        </div>

                        <div class="col-md-12">
                            <div class="sec-divider" style="margin-top: 10px;">Komponen Nilai</div>
                            <div class="alert alert-info" style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 8px; padding: 10px 14px; font-size: 0.78rem; color: #1e40af;">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Bobot Penilaian:</strong> Kehadiran 10% | Tugas 20% | UTS 30% | UAS 40%
                            </div>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label req">Kehadiran</label>
                            <input type="number" name="kehadiran"
                                   class="form-control @error('kehadiran') is-invalid @enderror"
                                   value="{{ old('kehadiran') }}" 
                                   step="0.01" min="0" max="100" 
                                   placeholder="0-100" required>
                            @error('kehadiran')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="form-hint">Persentase kehadiran 0-100%</div>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label req">Nilai Tugas</label>
                            <input type="number" name="tugas"
                                   class="form-control @error('tugas') is-invalid @enderror"
                                   value="{{ old('tugas') }}" 
                                   step="0.01" min="0" max="100" 
                                   placeholder="0-100" required>
                            @error('tugas')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="form-hint">Rata-rata nilai tugas 0-100</div>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label req">Nilai UTS</label>
                            <input type="number" name="nilai_uts"
                                   class="form-control @error('nilai_uts') is-invalid @enderror"
                                   value="{{ old('nilai_uts') }}" 
                                   step="0.01" min="0" max="100" 
                                   placeholder="0-100" required>
                            @error('nilai_uts')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="form-hint">Nilai UTS 0-100</div>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label req">Nilai UAS</label>
                            <input type="number" name="nilai_uas"
                                   class="form-control @error('nilai_uas') is-invalid @enderror"
                                   value="{{ old('nilai_uas') }}" 
                                   step="0.01" min="0" max="100" 
                                   placeholder="0-100" required>
                            @error('nilai_uas')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="form-hint">Nilai UAS 0-100</div>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="form-actions">
                <a href="{{ route('admin.nilai.index') }}" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <button type="submit" class="btn-save">
                    <i class="fas fa-save"></i> Simpan Nilai
                </button>
            </div>

        </form>
    </div>

    <!-- ===== SIDEBAR INFO ===== -->
    <div class="col-lg-4">
        <div class="info-sidebar">
            <div class="info-sidebar-header">
                <h6><i class="fas fa-info-circle me-2" style="color:#1a56db;"></i>Panduan Penilaian</h6>
            </div>
            <div class="info-sidebar-body">
                <div class="info-icon">
                    <i class="fas fa-calculator"></i>
                </div>

                <div style="text-align: left; padding: 0 10px;">
                    <h6 style="font-size: 0.85rem; font-weight: 700; color: #111928; margin-bottom: 12px;">
                        <i class="fas fa-weight me-2" style="color: #1a56db;"></i>Bobot Penilaian
                    </h6>
                    <div style="margin-bottom: 12px;">
                        <div style="display: flex; justify-content: space-between; padding: 4px 0; border-bottom: 1px solid #f3f4f6; font-size: 0.78rem;">
                            <span>Kehadiran</span>
                            <span><strong>10%</strong></span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding: 4px 0; border-bottom: 1px solid #f3f4f6; font-size: 0.78rem;">
                            <span>Nilai Tugas</span>
                            <span><strong>20%</strong></span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding: 4px 0; border-bottom: 1px solid #f3f4f6; font-size: 0.78rem;">
                            <span>Nilai UTS</span>
                            <span><strong>30%</strong></span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding: 4px 0; font-size: 0.78rem;">
                            <span>Nilai UAS</span>
                            <span><strong>40%</strong></span>
                        </div>
                    </div>

                    <div style="background: #eff6ff; border-radius: 8px; padding: 12px; margin-top: 12px;">
                        <p style="font-size: 0.75rem; color: #1e40af; margin: 0;">
                            <i class="fas fa-calculator me-1"></i>
                            <strong>Rumus:</strong><br>
                            (Kehadiran × 0.1) + (Tugas × 0.2) + (UTS × 0.3) + (UAS × 0.4)
                        </p>
                    </div>

                    <div style="background: #fef3c7; border-radius: 8px; padding: 12px; margin-top: 12px;">
                        <p style="font-size: 0.75rem; color: #92400e; margin: 0;">
                            <i class="fas fa-flag-checkered me-1"></i>
                            <strong>Kriteria Kelulusan:</strong><br>
                            Nilai Akhir ≥ 75 = <strong>Tuntas</strong><br>
                            Nilai Akhir &lt; 75 = <strong>Tidak Tuntas</strong>
                        </p>
                    </div>
                </div>

                <ul class="info-list">
                    <li><i class="fas fa-user-graduate"></i> Siswa yang rajin hadir dan mengerjakan tugas akan mendapat nilai baik</li>
                    <li><i class="fas fa-tasks"></i> Tugas dikumpulkan tepat waktu dan berkualitas</li>
                    <li><i class="fas fa-pencil-alt"></i> UTS dan UAS dikerjakan dengan sungguh-sungguh</li>
                    <li><i class="fas fa-chart-line"></i> Nilai akhir akan dihitung otomatis oleh sistem</li>
                </ul>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Validasi input nilai
        const inputs = document.querySelectorAll('input[type="number"]');
        inputs.forEach(input => {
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

        // Preview perhitungan nilai
        const kehadiran = document.querySelector('input[name="kehadiran"]');
        const tugas = document.querySelector('input[name="tugas"]');
        const uts = document.querySelector('input[name="nilai_uts"]');
        const uas = document.querySelector('input[name="nilai_uas"]');
        
        function previewNilai() {
            const k = parseFloat(kehadiran.value) || 0;
            const t = parseFloat(tugas.value) || 0;
            const u = parseFloat(uts.value) || 0;
            const a = parseFloat(uas.value) || 0;
            
            if (k > 0 || t > 0 || u > 0 || a > 0) {
                const nilaiAkhir = (k * 0.1) + (t * 0.2) + (u * 0.3) + (a * 0.4);
                const status = nilaiAkhir >= 75 ? 'Tuntas ✅' : 'Tidak Tuntas ❌';
                console.log(`Preview: ${nilaiAkhir.toFixed(2)} - ${status}`);
            }
        }
        
        [kehadiran, tugas, uts, uas].forEach(input => {
            if (input) {
                input.addEventListener('input', previewNilai);
            }
        });
    });
</script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endpush
@endsection