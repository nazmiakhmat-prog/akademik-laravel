@extends('layouts.guru')

@section('title', 'Edit Profil')

@section('content')
<style>
    /* ========== PAGE HEADER STYLES - GREEN THEME ========== */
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
    
    /* ========== CARD STYLES - GREEN THEME ========== */
    .card-custom {
        background: white;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        transition: all 0.3s;
    }
    
    .card-custom:hover {
        box-shadow: 0 8px 20px rgba(26, 92, 56, 0.08);
    }
    
    .card-header-custom {
        background: linear-gradient(135deg, #f0fdf4 0%, #d1fae5 100%);
        padding: 16px 24px;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .card-header-custom h5 {
        margin: 0;
        font-weight: 700;
        color: #1a5c38;
    }
    
    .card-header-custom h5 i {
        color: #22914f;
        margin-right: 8px;
    }
    
    .card-body-custom {
        padding: 28px;
    }
    
    /* ========== FORM STYLES - GREEN THEME ========== */
    .section-title {
        font-size: 1rem;
        font-weight: 700;
        color: #1a5c38;
        margin-bottom: 20px;
        padding-bottom: 8px;
        border-bottom: 2px solid #d1fae5;
    }
    
    .section-title i {
        color: #22914f;
        margin-right: 8px;
    }
    
    .form-label {
        font-weight: 600;
        color: #374151;
        margin-bottom: 8px;
    }
    
    .form-label .required {
        color: #dc2626;
        margin-left: 4px;
    }
    
    .form-control {
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        padding: 10px 16px;
        transition: all 0.2s;
        color: #1e293b;
    }
    
    .form-control:focus {
        border-color: #22914f;
        box-shadow: 0 0 0 3px rgba(34, 145, 79, 0.1);
        outline: none;
    }
    
    textarea.form-control {
        resize: vertical;
        min-height: 80px;
    }
    
    /* ========== ALERT STYLES - GREEN THEME ========== */
    .alert-info-custom {
        background: #f0fdf4;
        border-left: 4px solid #22914f;
        border-radius: 12px;
        color: #065f46;
        padding: 12px 16px;
        margin-bottom: 20px;
    }
    
    .alert-info-custom i {
        color: #22914f;
        margin-right: 8px;
    }
    
    /* ========== BUTTON STYLES - GREEN THEME ========== */
    .btn-primary {
        background: linear-gradient(135deg, #1a5c38 0%, #22914f 100%);
        border: none;
        border-radius: 12px;
        padding: 12px 24px;
        font-weight: 600;
        transition: all 0.2s;
    }
    
    .btn-primary:hover {
        background: linear-gradient(135deg, #0e3d24 0%, #1a6e3f 100%);
        transform: translateY(-2px);
    }
    
    .btn-secondary {
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 10px 20px;
        font-weight: 500;
        color: #64748b;
        transition: all 0.2s;
    }
    
    .btn-secondary:hover {
        background: #e2e8f0;
        transform: translateY(-2px);
        color: #1e293b;
    }
    
    /* ========== RESPONSIVE ========== */
    @media (max-width: 768px) {
        .page-header {
            padding: 20px;
        }
        
        .page-header h1 {
            font-size: 1.3rem;
        }
        
        .card-body-custom {
            padding: 20px;
        }
        
        .btn-primary, .btn-secondary {
            width: 100%;
            text-align: center;
        }
        
        .d-flex.gap-2 {
            flex-direction: column;
            gap: 10px !important;
        }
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
    
    /* Foto Preview */
    .current-photo {
        background: #f8fafc;
        border-radius: 12px;
        padding: 12px;
        margin-top: 10px;
        text-align: center;
    }
    
    .current-photo img {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: 50%;
        border: 2px solid #22914f;
    }
</style>

<div>
    <!-- Header Section -->
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h1>
                    <i class="fas fa-user-edit me-2"></i>Edit Profil
                </h1>
                <p>Perbarui informasi data diri Anda sebagai guru</p>
            </div>
            <div>
                <a href="{{ route('guru.profile.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card-custom">
                <div class="card-header-custom">
                    <h5>
                        <i class="fas fa-edit"></i>
                        Form Edit Profil
                    </h5>
                </div>
                <div class="card-body-custom">
                    <form action="{{ route('guru.profile.update') }}" method="POST" enctype="multipart/form-data" id="editProfileForm">
                        @csrf
                        @method('PUT')

                        <!-- Informasi Akun -->
                        <div class="section-title">
                            <i class="fas fa-user-circle"></i>
                            Informasi Akun
                        </div>
                        
                        <div class="mb-3">
                            <label for="name" class="form-label">
                                Nama Pengguna (Username) <span class="required">*</span>
                            </label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name', $user->name ?? '') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">
                                Email <span class="required">*</span>
                            </label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ old('email', $user->email ?? '') }}" required>
                            <small class="text-muted">Email akan digunakan untuk login dan notifikasi</small>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Informasi Guru -->
                        <div class="section-title mt-4">
                            <i class="fas fa-chalkboard-user"></i>
                            Informasi Guru
                        </div>

                        <div class="mb-3">
                            <label for="nama" class="form-label">
                                Nama Lengkap <span class="required">*</span>
                            </label>
                            <input type="text" class="form-control @error('nama') is-invalid @enderror" 
                                   id="nama" name="nama" value="{{ old('nama', $guru->nama ?? '') }}" required>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="no_hp" class="form-label">No. Telepon</label>
                            <input type="text" class="form-control @error('no_hp') is-invalid @enderror" 
                                   id="no_hp" name="no_hp" value="{{ old('no_hp', $guru->no_hp ?? '') }}" 
                                   placeholder="Contoh: 081234567890">
                            <small class="text-muted">Nomor telepon aktif untuk komunikasi</small>
                            @error('no_hp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="foto" class="form-label">Foto Profil</label>
                            <input type="file" class="form-control @error('foto') is-invalid @enderror" 
                                   id="foto" name="foto" accept="image/*" onchange="previewImage(this)">
                            <small class="text-muted">Format: JPG, PNG, JPEG. Maksimal 2MB</small>
                            
                            @if(isset($guru->foto) && $guru->foto && file_exists(public_path('uploads/guru/' . $guru->foto)))
                                <div class="current-photo">
                                    <p class="mb-2">Foto Saat Ini:</p>
                                    <img src="{{ asset('uploads/guru/' . $guru->foto) }}" alt="Foto {{ $guru->nama }}">
                                </div>
                            @endif
                            
                            <div id="imagePreview"></div>
                            @error('foto')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Ganti Password -->
                        <div class="section-title mt-4">
                            <i class="fas fa-key"></i>
                            Ganti Password <span class="text-muted small">(Opsional)</span>
                        </div>
                        
                        <div class="alert-info-custom">
                            <i class="fas fa-info-circle"></i>
                            Kosongkan jika tidak ingin mengubah password.
                        </div>

                        <div class="mb-3">
                            <label for="current_password" class="form-label">Password Saat Ini</label>
                            <input type="password" class="form-control @error('current_password') is-invalid @enderror" 
                                   id="current_password" name="current_password" placeholder="Masukkan password saat ini">
                            @error('current_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="new_password" class="form-label">Password Baru</label>
                            <input type="password" class="form-control @error('new_password') is-invalid @enderror" 
                                   id="new_password" name="new_password" placeholder="Minimal 6 karakter">
                            <small class="text-muted">Password minimal 6 karakter</small>
                            @error('new_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="new_password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                            <input type="password" class="form-control" 
                                   id="new_password_confirmation" name="new_password_confirmation" 
                                   placeholder="Ulangi password baru">
                        </div>

                        <div class="d-flex gap-2 justify-content-end mt-4 pt-3 border-top">
                            <a href="{{ route('guru.profile.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>Batal
                            </a>
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <i class="fas fa-save me-2"></i>Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Preview image function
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
                    <div class="current-photo">
                        <p class="mb-2">Foto Baru:</p>
                        <img src="${e.target.result}" style="width: 100px; height: 100px; object-fit: cover; border-radius: 50%; border: 2px solid #22914f;">
                        <p class="small text-success mt-2 mb-0"><i class="fas fa-check-circle me-1"></i> Foto baru siap diupload</p>
                    </div>
                `;
            }
            
            reader.readAsDataURL(input.files[0]);
        } else {
            preview.innerHTML = '';
        }
    }
    
    // Form submit dengan konfirmasi
    document.getElementById('editProfileForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Validasi password jika diisi
        const currentPassword = document.getElementById('current_password').value;
        const newPassword = document.getElementById('new_password').value;
        const confirmPassword = document.getElementById('new_password_confirmation').value;
        
        if (newPassword || confirmPassword) {
            if (!currentPassword) {
                Swal.fire({
                    icon: 'error',
                    title: 'Validasi Gagal',
                    text: 'Password saat ini harus diisi untuk mengubah password!',
                    confirmButtonColor: '#22914f'
                });
                return;
            }
            
            if (newPassword !== confirmPassword) {
                Swal.fire({
                    icon: 'error',
                    title: 'Validasi Gagal',
                    text: 'Konfirmasi password baru tidak sesuai!',
                    confirmButtonColor: '#22914f'
                });
                return;
            }
            
            if (newPassword && newPassword.length < 6) {
                Swal.fire({
                    icon: 'error',
                    title: 'Validasi Gagal',
                    text: 'Password baru minimal 6 karakter!',
                    confirmButtonColor: '#22914f'
                });
                return;
            }
        }
        
        Swal.fire({
            title: 'Konfirmasi Update Profil',
            text: "Apakah Anda yakin ingin menyimpan perubahan profil?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#22914f',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Simpan!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                // Tampilkan loading
                const submitBtn = document.getElementById('submitBtn');
                const originalText = submitBtn.innerHTML;
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Menyimpan...';
                
                // Submit form
                this.submit();
            }
        });
    });
    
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
    
    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: '{{ session('error') }}',
            confirmButtonColor: '#22914f'
        });
    @endif
    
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
</script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endpush
@endsection