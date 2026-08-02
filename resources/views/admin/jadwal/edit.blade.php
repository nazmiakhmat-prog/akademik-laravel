@extends('layouts.app')
@section('title', 'Edit Jadwal')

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

    /* ===== PREVIEW JADWAL CARD ===== */
    .preview-jadwal {
        background: #eff6ff;
        border-radius: 12px;
        padding: 16px;
        margin-top: 20px;
        text-align: left;
    }
    .preview-jadwal p { margin-bottom: 8px; }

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
<a href="{{ route('admin.jadwal.index') }}" class="back-link">
    <i class="fas fa-arrow-left"></i> Kembali ke Data Jadwal
</a>

<!-- Page Header - Gradient Blue -->
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1><i class="fas fa-edit me-2"></i>Edit Jadwal</h1>
            <p>Perbarui informasi jadwal pelajaran</p>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- ===== MAIN FORM ===== -->
    <div class="col-lg-8">
        <form action="{{ route('admin.jadwal.update', $jadwal->id) }}" method="POST" id="jadwalForm" novalidate>
            @csrf
            @method('PUT')

            <div class="form-card">
                <div class="form-card-header">
                    <i class="fas fa-calendar-alt"></i>
                    <h6>Data Jadwal Pelajaran</h6>
                </div>
                <div class="form-card-body">
                    <div class="sec-divider">Informasi Jadwal</div>
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label req">Kelas</label>
                            <select name="kelas_id" class="form-select @error('kelas_id') is-invalid @enderror" required>
                                <option value="">Pilih Kelas</option>
                                @if(isset($kelasList) && $kelasList->count() > 0)
                                    @foreach($kelasList as $kelas)
                                        <option value="{{ $kelas->id }}" {{ old('kelas_id', $jadwal->kelas_id) == $kelas->id ? 'selected' : '' }}>
                                            {{ $kelas->nama_kelas }}
                                        </option>
                                    @endforeach
                                @else
                                    <option value="" disabled>Belum ada data kelas</option>
                                @endif
                            </select>
                            @error('kelas_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label req">Mata Pelajaran</label>
                            <select name="mata_pelajaran_id" class="form-select @error('mata_pelajaran_id') is-invalid @enderror" required>
                                <option value="">Pilih Mata Pelajaran</option>
                                @if(isset($mapelList) && $mapelList->count() > 0)
                                    @foreach($mapelList as $mapel)
                                        <option value="{{ $mapel->id }}" {{ old('mata_pelajaran_id', $jadwal->mata_pelajaran_id) == $mapel->id ? 'selected' : '' }}>
                                            {{ $mapel->nama_mapel }}
                                        </option>
                                    @endforeach
                                @else
                                    <option value="" disabled>Belum ada data mata pelajaran</option>
                                @endif
                            </select>
                            @error('mata_pelajaran_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label req">Guru Pengajar</label>
                            <select name="guru_id" class="form-select @error('guru_id') is-invalid @enderror" required>
                                <option value="">Pilih Guru</option>
                                @if(isset($guruList) && $guruList->count() > 0)
                                    @foreach($guruList as $guru)
                                        <option value="{{ $guru->id }}" {{ old('guru_id', $jadwal->guru_id) == $guru->id ? 'selected' : '' }}>
                                            {{ $guru->nama }}
                                        </option>
                                    @endforeach
                                @else
                                    <option value="" disabled>Belum ada data guru</option>
                                @endif
                            </select>
                            @error('guru_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label req">Hari</label>
                            <select name="hari" class="form-select @error('hari') is-invalid @enderror" required>
                                <option value="">Pilih Hari</option>
                                <option value="Senin" {{ old('hari', $jadwal->hari) == 'Senin' ? 'selected' : '' }}>Senin</option>
                                <option value="Selasa" {{ old('hari', $jadwal->hari) == 'Selasa' ? 'selected' : '' }}>Selasa</option>
                                <option value="Rabu" {{ old('hari', $jadwal->hari) == 'Rabu' ? 'selected' : '' }}>Rabu</option>
                                <option value="Kamis" {{ old('hari', $jadwal->hari) == 'Kamis' ? 'selected' : '' }}>Kamis</option>
                                <option value="Jumat" {{ old('hari', $jadwal->hari) == 'Jumat' ? 'selected' : '' }}>Jumat</option>
                                <option value="Sabtu" {{ old('hari', $jadwal->hari) == 'Sabtu' ? 'selected' : '' }}>Sabtu</option>
                            </select>
                            @error('hari')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label req">Jam Mulai</label>
                            <input type="time" name="jam_mulai" id="jamMulai"
                                   class="form-control @error('jam_mulai') is-invalid @enderror"
                                   value="{{ old('jam_mulai', $jadwal->jam_mulai) }}" required>
                            @error('jam_mulai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label req">Jam Selesai</label>
                            <input type="time" name="jam_selesai" id="jamSelesai"
                                   class="form-control @error('jam_selesai') is-invalid @enderror"
                                   value="{{ old('jam_selesai', $jadwal->jam_selesai) }}" required>
                            @error('jam_selesai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                    </div>
                </div>
            </div>

            <!-- Alert Info -->
            <div class="alert-info-sm">
                <i class="fas fa-exclamation-triangle"></i>
                Perubahan jadwal dapat mempengaruhi data terkait. Pastikan tidak ada bentrok jadwal.
            </div>

            <!-- Actions -->
            <div class="form-actions">
                <a href="{{ route('admin.jadwal.index') }}" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <a href="{{ route('admin.jadwal.show', $jadwal->id) }}" class="btn-detail">
                    <i class="fas fa-eye"></i> Lihat Detail
                </a>
                <button type="submit" class="btn-save" id="btnSubmit">
                    <i class="fas fa-save"></i> Update Jadwal
                </button>
            </div>

        </form>
    </div>

    <!-- ===== SIDEBAR INFO ===== -->
    <div class="col-lg-4">
        <div class="info-sidebar">
            <div class="info-sidebar-header">
                <h6><i class="fas fa-info-circle me-2" style="color:#1a56db;"></i>Informasi Jadwal Saat Ini</h6>
            </div>
            <div class="info-sidebar-body">
                <div class="info-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>

                <div class="preview-jadwal">
                    <p class="mb-2"><strong>Kelas:</strong> 
                        <span class="bx bx-primary">{{ $jadwal->kelas->nama_kelas ?? '-' }}</span>
                    </p>
                    <p class="mb-2"><strong>Mata Pelajaran:</strong> 
                        <span class="bx bx-info">{{ $jadwal->mapel->nama_mapel ?? '-' }}</span>
                    </p>
                    <p class="mb-2"><strong>Guru:</strong> 
                        <span class="bx bx-success">{{ $jadwal->guru->nama ?? '-' }}</span>
                    </p>
                    <p class="mb-2"><strong>Hari & Jam:</strong><br>
                        <span class="bx bx-primary">{{ $jadwal->hari ?? '-' }}</span>
                        <span class="bx bx-info">{{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}</span>
                    </p>
                    <p class="mb-0"><strong>Terakhir Update:</strong><br>
                        <small>{{ $jadwal->updated_at->format('d/m/Y H:i:s') }}</small>
                    </p>
                </div>

                <ul class="info-list">
                    <li><i class="fas fa-exclamation-triangle"></i> Pastikan jadwal tidak bentrok dengan jadwal lain</li>
                    <li><i class="fas fa-clock"></i> Jam selesai harus lebih besar dari jam mulai</li>
                    <li><i class="fas fa-chalkboard-teacher"></i> Satu guru tidak boleh mengajar di dua kelas berbeda pada jam yang sama</li>
                </ul>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const jamMulai = document.getElementById('jamMulai');
        const jamSelesai = document.getElementById('jamSelesai');
        const form = document.getElementById('jadwalForm');
        const btnSubmit = document.getElementById('btnSubmit');

        // Fungsi untuk validasi waktu
        function validateTime() {
            if (jamMulai.value && jamSelesai.value) {
                if (jamSelesai.value <= jamMulai.value) {
                    jamSelesai.setCustomValidity('Jam selesai harus lebih besar dari jam mulai');
                    jamSelesai.style.borderColor = '#ef4444';
                    return false;
                } else {
                    jamSelesai.setCustomValidity('');
                    jamSelesai.style.borderColor = '#d1d5db';
                    return true;
                }
            }
            return true;
        }

        // Hapus atribut required dari jam mulai dan selesai saat form disubmit
        // tapi hanya jika nilai inputnya tidak kosong
        function handleFormSubmit(e) {
            // Cek apakah jam mulai dan selesai sudah terisi
            const jamMulaiValue = jamMulai.value.trim();
            const jamSelesaiValue = jamSelesai.value.trim();

            // Jika kedua field kosong, kita bisa skip validasi time
            if (!jamMulaiValue || !jamSelesaiValue) {
                // Hapus required attribute sementara
                jamMulai.removeAttribute('required');
                jamSelesai.removeAttribute('required');
                
                // Hapus custom validity
                jamMulai.setCustomValidity('');
                jamSelesai.setCustomValidity('');
                
                // Form akan tetap disubmit karena required sudah dihapus
                // Tapi kita akan validasi di server side tetap berjalan
                return true;
            }

            // Jika kedua field terisi, lakukan validasi waktu
            const isValid = validateTime();
            
            if (!isValid) {
                e.preventDefault();
                jamSelesai.focus();
                return false;
            }

            return true;
        }

        // Event listener untuk submit form
        form.addEventListener('submit', function(e) {
            handleFormSubmit(e);
        });

        // Event listener untuk validasi waktu
        jamMulai.addEventListener('change', validateTime);
        jamMulai.addEventListener('input', validateTime);
        jamSelesai.addEventListener('change', validateTime);
        jamSelesai.addEventListener('input', validateTime);

        // Jika ingin submit langsung tanpa validasi client side (hanya server side)
        // Bisa juga menggunakan tombol submit dengan type="button" lalu submit manual
        // Tapi solusi di atas sudah cukup

        // Optional: Reset required attribute jika field kosong saat submit
        // Ini untuk mencegah browser memblokir submit
        const originalSubmit = form.submit;
        form.submit = function() {
            const jamMulaiValue = jamMulai.value.trim();
            const jamSelesaiValue = jamSelesai.value.trim();

            if (!jamMulaiValue || !jamSelesaiValue) {
                jamMulai.removeAttribute('required');
                jamSelesai.removeAttribute('required');
                jamMulai.setCustomValidity('');
                jamSelesai.setCustomValidity('');
            }

            return originalSubmit.call(this);
        };

        console.log('Form edit jadwal siap digunakan');
        console.log('Anda dapat mengubah data selain jam mulai tanpa validasi');
        console.log('Jika jam mulai dan selesai kosong, form tetap bisa disubmit');
        console.log('Validasi jam tetap berjalan di sisi server');
    });
</script>
@endpush
@endsection