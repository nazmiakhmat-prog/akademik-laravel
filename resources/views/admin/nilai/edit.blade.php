@extends('layouts.app')
@section('title', 'Edit Nilai')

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

    /* ===== PREVIEW NILAI CARD ===== */
    .preview-nilai {
        background: #eff6ff;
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
    .bx-info { background: #cffafe; color: #155e75; }

    .btn-danger-custom {
        background: #ef4444;
        color: white;
        border: none;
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
    .btn-danger-custom:hover { background: #dc2626; color: white; }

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
            <h1><i class="fas fa-edit me-2"></i>Edit Nilai Siswa</h1>
            <p>Perbarui data nilai siswa</p>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- ===== MAIN FORM ===== -->
    <div class="col-lg-8">
        <form action="{{ route('admin.nilai.update', $nilai->id) }}" method="POST" id="nilaiForm">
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
                            <label class="form-label req">Siswa</label>
                            <select name="siswa_id" class="form-select @error('siswa_id') is-invalid @enderror" required>
                                <option value="">Pilih Siswa</option>
                                @if(isset($siswa) && $siswa->count() > 0)
                                    @foreach($siswa as $s)
                                        <option value="{{ $s->id }}" {{ old('siswa_id', $nilai->siswa_id) == $s->id ? 'selected' : '' }}>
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
                                        <option value="{{ $m->id }}" {{ old('mata_pelajaran_id', $nilai->mata_pelajaran_id) == $m->id ? 'selected' : '' }}>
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
                                <option value="Ganjil" {{ old('semester', $nilai->semester) == 'Ganjil' ? 'selected' : '' }}>Semester Ganjil</option>
                                <option value="Genap" {{ old('semester', $nilai->semester) == 'Genap' ? 'selected' : '' }}>Semester Genap</option>
                            </select>
                            @error('semester')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label req">Tahun Ajaran</label>
                            <select name="tahun_ajaran" class="form-select @error('tahun_ajaran') is-invalid @enderror" required>
                                <option value="">Pilih Tahun Ajaran</option>
                                <option value="2023/2024" {{ old('tahun_ajaran', $nilai->tahun_ajaran) == '2023/2024' ? 'selected' : '' }}>2023/2024</option>
                                <option value="2024/2025" {{ old('tahun_ajaran', $nilai->tahun_ajaran) == '2024/2025' ? 'selected' : '' }}>2024/2025</option>
                                <option value="2025/2026" {{ old('tahun_ajaran', $nilai->tahun_ajaran) == '2025/2026' ? 'selected' : '' }}>2025/2026</option>
                            </select>
                            @error('tahun_ajaran')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <!-- KOMPONEN NILAI SESUAI INDEX -->
                        <div class="col-md-3">
                            <label class="form-label req">Kehadiran</label>
                            <input type="number" name="kehadiran"
                                   class="form-control @error('kehadiran') is-invalid @enderror"
                                   value="{{ old('kehadiran', $nilai->kehadiran ?? 0) }}" 
                                   step="0.01" min="0" max="100" required>
                            <div class="form-hint">Bobot 10%</div>
                            @error('kehadiran')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-3">
                            <label class="form-label req">Tugas</label>
                            <input type="number" name="tugas"
                                   class="form-control @error('tugas') is-invalid @enderror"
                                   value="{{ old('tugas', $nilai->tugas ?? 0) }}" 
                                   step="0.01" min="0" max="100" required>
                            <div class="form-hint">Bobot 20%</div>
                            @error('tugas')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-3">
                            <label class="form-label req">Nilai UTS</label>
                            <input type="number" name="nilai_uts"
                                   class="form-control @error('nilai_uts') is-invalid @enderror"
                                   value="{{ old('nilai_uts', $nilai->nilai_uts ?? 0) }}" 
                                   step="0.01" min="0" max="100" required>
                            <div class="form-hint">Bobot 30%</div>
                            @error('nilai_uts')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-3">
                            <label class="form-label req">Nilai UAS</label>
                            <input type="number" name="nilai_uas"
                                   class="form-control @error('nilai_uas') is-invalid @enderror"
                                   value="{{ old('nilai_uas', $nilai->nilai_uas ?? 0) }}" 
                                   step="0.01" min="0" max="100" required>
                            <div class="form-hint">Bobot 40%</div>
                            @error('nilai_uas')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="form-actions">
                <a href="{{ route('admin.nilai.index') }}" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <a href="{{ route('admin.nilai.show', $nilai->id) }}" class="btn-detail">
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
                <h6><i class="fas fa-info-circle me-2" style="color:#1a56db;"></i>Informasi Nilai Saat Ini</h6>
            </div>
            <div class="info-sidebar-body">
                <div class="info-icon">
                    <i class="fas fa-chart-line"></i>
                </div>

                <div class="preview-nilai">
                    <p class="mb-2"><strong>Nilai Akhir:</strong> 
                        <span class="bx bx-primary">
                            @php
                                $kehadiran = $nilai->kehadiran ?? 0;
                                $tugas = $nilai->tugas ?? 0;
                                $uts = $nilai->nilai_uts ?? 0;
                                $uas = $nilai->nilai_uas ?? 0;
                                $nilaiAkhir = ($kehadiran * 0.1) + ($tugas * 0.2) + ($uts * 0.3) + ($uas * 0.4);
                                echo number_format($nilaiAkhir, 2);
                            @endphp
                        </span>
                    </p>
                    <p class="mb-2"><strong>Keterangan:</strong>
                        @php
                            $isTuntas = ($kehadiran * 0.1 + $tugas * 0.2 + $uts * 0.3 + $uas * 0.4) >= 75;
                        @endphp
                        @if($isTuntas)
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
                    <li><i class="fas fa-exclamation-triangle"></i> Semua field wajib diisi</li>
                </ul>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // ===== VALIDASI INPUT NILAI =====
        const nilaiInputs = document.querySelectorAll('input[type="number"][name^="nilai_"], input[type="number"][name="kehadiran"], input[type="number"][name="tugas"]');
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
    });
</script>
@endpush
@endsection