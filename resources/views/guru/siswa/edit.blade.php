{{-- resources/views/guru/siswa/edit.blade.php --}}
@extends('layouts.guru')

@section('title', 'Edit Data Siswa')

@section('content')
<style>
    /* ========== HEADER STYLES - GREEN THEME ========== */
    .page-header {
        background: linear-gradient(135deg, #1a5c38 0%, #22914f 100%);
        border-radius: 20px;
        padding: 24px 32px;
        margin-bottom: 32px;
        color: white;
        position: relative;
        overflow: hidden;
    }
    
    .page-header::before {
        content: '✏️';
        position: absolute;
        right: 20px;
        bottom: 10px;
        font-size: 80px;
        opacity: 0.1;
    }
    
    .page-header h1 {
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 8px;
    }
    
    .page-header p {
        opacity: 0.9;
        margin-bottom: 0;
    }
    
    /* ========== FORM CARD STYLES - GREEN THEME ========== */
    .form-card {
        background: white;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        margin-bottom: 24px;
        transition: all 0.3s;
    }
    
    .form-card:hover {
        box-shadow: 0 8px 20px rgba(26, 92, 56, 0.08);
    }
    
    .form-card-header {
        background: linear-gradient(135deg, #f0fdf4 0%, #d1fae5 100%);
        padding: 20px 24px;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .form-card-header h5 {
        margin: 0;
        font-weight: 700;
        color: #1a5c38;
    }
    
    .form-card-header h5 i {
        color: #22914f;
    }
    
    .form-card-body {
        padding: 28px;
    }
    
    /* ========== FORM STYLES - GREEN THEME ========== */
    .form-label {
        font-weight: 600;
        color: #374151;
        margin-bottom: 8px;
    }
    
    .form-label .required {
        color: #dc2626;
        margin-left: 4px;
    }
    
    .form-control, .form-select {
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        padding: 10px 16px;
        transition: all 0.2s;
        color: #1e293b;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #22914f;
        box-shadow: 0 0 0 3px rgba(34, 145, 79, 0.1);
        outline: none;
    }
    
    .form-control:disabled, .form-control[readonly] {
        background-color: #f8fafc;
        cursor: not-allowed;
    }
    
    /* ========== PHOTO SECTION STYLES ========== */
    .photo-section {
        background: #f0fdf4;
        border-radius: 16px;
        padding: 20px;
        text-align: center;
        border: 1px solid #d1fae5;
    }
    
    .current-photo {
        width: 120px;
        height: 120px;
        object-fit: cover;
        border-radius: 50%;
        border: 3px solid #22914f;
        margin-bottom: 12px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    
    .preview-image {
        width: 120px;
        height: 120px;
        object-fit: cover;
        border-radius: 50%;
        border: 3px solid #22914f;
        margin-top: 12px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    
    /* ========== BUTTON STYLES - GREEN THEME ========== */
    .btn-update {
        background: linear-gradient(135deg, #1a5c38 0%, #22914f 100%);
        border: none;
        border-radius: 12px;
        padding: 12px 32px;
        font-weight: 600;
        transition: all 0.3s;
        color: white;
    }
    
    .btn-update:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(34, 145, 79, 0.3);
        color: white;
    }
    
    .btn-back {
        border-radius: 12px;
        padding: 12px 32px;
        font-weight: 600;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        color: #64748b;
        transition: all 0.3s;
    }
    
    .btn-back:hover {
        background: #e2e8f0;
        transform: translateY(-2px);
    }
    
    /* ========== INFO CARD STYLES - GREEN THEME ========== */
    .info-card {
        background: #f0fdf4;
        border-left: 4px solid #22914f;
        padding: 12px 16px;
        border-radius: 10px;
        margin-bottom: 24px;
    }
    
    .info-card i {
        color: #22914f;
        margin-right: 8px;
    }
    
    .info-card small {
        color: #065f46;
    }
    
    /* ========== VALIDATION STYLES ========== */
    .is-invalid {
        border-color: #dc2626 !important;
        background-color: #fef2f2;
    }
    
    .invalid-feedback {
        color: #dc2626;
        font-size: 0.75rem;
        margin-top: 5px;
    }
    
    /* ========== RESPONSIVE ========== */
    @media (max-width: 768px) {
        .page-header {
            padding: 20px;
        }
        
        .page-header h1 {
            font-size: 1.3rem;
        }
        
        .form-card-body {
            padding: 20px;
        }
        
        .btn-update, .btn-back {
            padding: 10px 20px;
            width: 100%;
        }
        
        .d-flex.gap-3 {
            flex-direction: column;
            gap: 10px !important;
        }
        
        .current-photo, .preview-image {
            width: 100px;
            height: 100px;
        }
    }
    
    /* ========== PRINT STYLES ========== */
    @media print {
        .page-header,
        .btn-update,
        .btn-back,
        .info-card {
            display: none !important;
        }
        
        .form-card {
            border: none;
        }
        
        .form-card-header {
            background: #1a5c38 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        
        .form-card-header h5 {
            color: white !important;
        }
    }
</style>

<div>
    <!-- Header -->
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h1><i class="fas fa-edit me-2"></i>Edit Data Siswa</h1>
                <p>Perbarui informasi data siswa</p>
            </div>
            <div>
                <a href="{{ route('guru.siswa.index') }}" class="btn btn-light">
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                </a>
            </div>
        </div>
    </div>
    
    <!-- Form Card -->
    <div class="form-card">
        <div class="form-card-header">
            <h5><i class="fas fa-user-edit me-2"></i>Formulir Edit Data Siswa</h5>
        </div>
        <div class="form-card-body">
            <div class="info-card">
                <i class="fas fa-info-circle"></i>
                <small>Edit data siswa dengan teliti. Kolom dengan tanda <span class="text-danger">*</span> wajib diisi.</small>
            </div>
            
            <form action="{{ route('guru.siswa.update', $siswa->id) }}" method="POST" enctype="multipart/form-data" id="editForm">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <!-- Foto -->
                    <div class="col-md-12 mb-4">
                        <label class="form-label">Foto Siswa</label>
                        
                        @if($siswa->foto && file_exists(public_path('uploads/siswa/' . $siswa->foto)))
                            <div class="photo-section">
                                <p class="mb-2 text-muted">Foto Saat Ini:</p>
                                <img src="{{ asset('uploads/siswa/' . $siswa->foto) }}" 
                                     class="current-photo" alt="Foto {{ $siswa->nama }}">
                                <div class="mt-2">
                                    <small class="text-muted">
                                        <i class="fas fa-info-circle me-1" style="color: #22914f;"></i>
                                        Upload foto baru jika ingin mengganti
                                    </small>
                                </div>
                            </div>
                        @else
                            <div class="photo-section">
                                <div class="current-photo" style="width: 120px; height: 120px; background: #d1fae5; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                                    <i class="fas fa-user-graduate" style="font-size: 3rem; color: #22914f;"></i>
                                </div>
                                <p class="mt-2 text-muted">Belum ada foto</p>
                                <small class="text-muted">Upload foto untuk menambahkan foto profil</small>
                            </div>
                        @endif
                        
                        <input type="file" name="foto" class="form-control @error('foto') is-invalid @enderror mt-3" 
                               accept="image/*" onchange="previewImage(this)" id="fotoInput">
                        <small class="text-muted mt-1 d-block">
                            <i class="fas fa-image me-1" style="color: #22914f;"></i>
                            Format: JPG, PNG, JPEG. Maksimal 2MB
                        </small>
                        <div id="imagePreview" class="text-center mt-2"></div>
                        @error('foto')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <!-- Nama Lengkap -->
                    <div class="col-md-6 mb-4">
                        <label class="form-label">
                            Nama Lengkap <span class="required">*</span>
                        </label>
                        <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" 
                               value="{{ old('nama', $siswa->nama) }}" placeholder="Masukkan nama lengkap siswa" required>
                        <small class="text-muted">Nama lengkap sesuai ijazah/akta lahir</small>
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <!-- NIS -->
                    <div class="col-md-6 mb-4">
                        <label class="form-label">
                            NIS <span class="required">*</span>
                        </label>
                        <input type="text" name="nis" class="form-control @error('nis') is-invalid @enderror" 
                               value="{{ old('nis', $siswa->nis) }}" placeholder="Masukkan Nomor Induk Siswa" required>
                        <small class="text-muted">Nomor Induk Siswa (unik)</small>
                        @error('nis')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <!-- Jenis Kelamin -->
                    <div class="col-md-6 mb-4">
                        <label class="form-label">
                            Jenis Kelamin <span class="required">*</span>
                        </label>
                        <select name="jenis_kelamin" class="form-select @error('jenis_kelamin') is-invalid @enderror" required>
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="L" {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('jenis_kelamin')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <!-- Kelas (Readonly/Tidak bisa diubah karena dari Admin) -->
                    <div class="col-md-6 mb-4">
                        <label class="form-label">
                            Kelas
                        </label>
                        <input type="text" class="form-control" value="{{ $siswa->kelas->nama_kelas ?? 'Kelas tidak tersedia' }}" readonly disabled>
                        <div class="info-card mt-2" style="background: #fef3c7; border-left-color: #f59e0b; padding: 8px 12px;">
                            <small style="color: #9a3412;">
                                <i class="fas fa-lock me-1"></i>
                                Kelas hanya dapat diubah oleh Administrator
                            </small>
                        </div>
                        <input type="hidden" name="kelas_id" value="{{ $siswa->kelas_id }}">
                    </div>
                </div>
                
                <!-- Buttons -->
                <div class="d-flex gap-3 justify-content-end mt-4 pt-3 border-top">
                    <a href="{{ route('guru.siswa.index') }}" class="btn btn-back">
                        <i class="fas fa-times me-2"></i>Batal
                    </a>
                    <button type="submit" class="btn btn-update" id="submitBtn">
                        <i class="fas fa-save me-2"></i>Update Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function previewImage(input) {
        const preview = document.getElementById('imagePreview');
        
        if (input.files && input.files[0]) {
            // Validasi ukuran file (max 2MB)
            if (input.files[0].size > 2 * 1024 * 1024) {
                Swal.fire({
                    icon: 'error',
                    title: 'Ukuran File Terlalu Besar',
                    text: 'Maksimal ukuran file adalah 2MB',
                    confirmButtonColor: '#22914f'
                });
                input.value = '';
                preview.innerHTML = '';
                return;
            }
            
            // Validasi tipe file
            const fileType = input.files[0].type;
            if (!fileType.match('image.*')) {
                Swal.fire({
                    icon: 'error',
                    title: 'Tipe File Tidak Valid',
                    text: 'Hanya file gambar (JPG, PNG, JPEG) yang diperbolehkan',
                    confirmButtonColor: '#22914f'
                });
                input.value = '';
                preview.innerHTML = '';
                return;
            }
            
            const reader = new FileReader();
            
            reader.onload = function(e) {
                preview.innerHTML = `
                    <div class="photo-section mt-2">
                        <p class="mb-2 text-success">
                            <i class="fas fa-check-circle me-1"></i> Foto Baru Siap Diupload
                        </p>
                        <img src="` + e.target.result + `" class="preview-image" alt="Preview Foto Baru">
                        <p class="mt-2 small text-muted">Preview foto baru</p>
                    </div>
                `;
            }
            
            reader.readAsDataURL(input.files[0]);
        } else {
            preview.innerHTML = '';
        }
    }
    
    // Form submit dengan konfirmasi
    document.getElementById('editForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        
        Swal.fire({
            title: 'Konfirmasi Update Data',
            text: "Apakah Anda yakin ingin menyimpan perubahan data siswa?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#22914f',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Update!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                // Tampilkan loading
                const submitBtn = document.getElementById('submitBtn');
                const originalText = submitBtn.innerHTML;
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="loading-spinner"></span> Menyimpan...';
                
                // Submit form
                this.submit();
            }
        });
    });
    
    // SweetAlert untuk error validasi
    @if($errors->any())
        Swal.fire({
            icon: 'error',
            title: 'Validasi Gagal',
            html: `
                <ul style="text-align: left;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            `,
            confirmButtonColor: '#22914f'
        });
    @endif
    
    // SweetAlert untuk success message
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            timer: 3000,
            showConfirmButton: false,
            confirmButtonColor: '#22914f'
        });
    @endif
    
    // Loading spinner style
    const style = document.createElement('style');
    style.textContent = `
        .loading-spinner {
            display: inline-block;
            width: 16px;
            height: 16px;
            border: 2px solid #f3f3f3;
            border-top: 2px solid #22914f;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            margin-right: 8px;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    `;
    document.head.appendChild(style);
</script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection