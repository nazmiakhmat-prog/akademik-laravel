@extends('layouts.siswa')

@section('title', 'Edit Profil Siswa')

@section('content')
<style>
    /* ========== PAGE HEADER STYLES - GREEN THEME ========== */
    .page-header {
        background: linear-gradient(135deg, #1a5c38 0%, #22914f 100%);
        border-radius: 20px;
        padding: 30px;
        margin-bottom: 30px;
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
    
    .page-header h2 {
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 8px;
        color: white;
    }
    
    .page-header p {
        opacity: 0.9;
        margin-bottom: 0;
        color: white;
    }
    
    /* ========== WELCOME BOX - GREEN THEME ========== */
    .welcome-box {
        background: linear-gradient(135deg, #ffffff 0%, #f0fdf4 100%);
        border: 1px solid #bbf7d0;
        border-radius: 20px;
        padding: 25px 30px;
        margin-bottom: 30px;
        display: flex;
        align-items: center;
        gap: 25px;
        transition: all 0.3s ease;
    }
    
    .welcome-box:hover {
        box-shadow: 0 5px 15px rgba(26, 92, 56, 0.1);
    }
    
    .avatar-big {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: linear-gradient(135deg, #22914f, #1a5c38);
        border: 4px solid white;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        overflow: hidden;
    }
    
    .avatar-big img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .avatar-big i {
        font-size: 3rem;
        color: white;
    }
    
    .welcome-text h5 {
        font-size: 1.2rem;
        font-weight: 700;
        color: #1a5c38;
        margin-bottom: 8px;
    }
    
    .welcome-text p {
        font-size: 0.9rem;
        color: #1e293b;
        margin: 0;
    }
    
    .welcome-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
        color: #1a5c38;
        border-radius: 30px;
        padding: 5px 15px;
        font-size: 0.75rem;
        font-weight: 600;
        margin-top: 10px;
    }
    
    @media (max-width: 576px) {
        .welcome-box {
            flex-direction: column;
            text-align: center;
        }
    }
    
    /* ========== CARD STYLES - GREEN THEME ========== */
    .info-card {
        background: white;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        transition: all 0.3s ease;
    }
    
    .info-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(26, 92, 56, 0.08);
    }
    
    .info-card-header {
        background: linear-gradient(135deg, #f0fdf4 0%, #d1fae5 100%);
        padding: 16px 24px;
        border-bottom: 1px solid #bbf7d0;
    }
    
    .info-card-header h5 {
        margin: 0;
        font-weight: 700;
        color: #1a5c38;
    }
    
    .info-card-header h5 i {
        color: #22914f;
        margin-right: 8px;
    }
    
    /* ========== FORM STYLES ========== */
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-label {
        font-weight: 600;
        color: #374151;
        margin-bottom: 8px;
        display: block;
        font-size: 0.85rem;
    }
    
    .form-label i {
        color: #22914f;
        margin-right: 8px;
        width: 20px;
    }
    
    .form-label .required {
        color: #dc2626;
        margin-left: 4px;
    }
    
    .form-control {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 10px 16px;
        width: 100%;
        transition: all 0.3s;
        font-size: 0.9rem;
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
    
    select.form-control {
        cursor: pointer;
        background: white;
    }
    
    .invalid-feedback {
        color: #dc2626;
        font-size: 0.75rem;
        margin-top: 5px;
    }
    
    hr {
        margin: 20px 0;
        border-color: #e2e8f0;
    }
    
    /* ========== PHOTO PREVIEW ========== */
    .photo-preview {
        text-align: center;
        margin-bottom: 20px;
    }
    
    .photo-preview img {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #22914f;
        padding: 3px;
        background: white;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }
    
    .photo-placeholder {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        border: 4px solid #22914f;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }
    
    .photo-placeholder i {
        font-size: 60px;
        color: #1a5c38;
    }
    
    .btn-upload {
        background: #f1f5f9;
        color: #64748b;
        border: 1px solid #e2e8f0;
        padding: 8px 20px;
        border-radius: 12px;
        font-size: 0.8rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-upload:hover {
        background: #e2e8f0;
        transform: translateY(-2px);
        color: #1e293b;
    }
    
    /* ========== SECTION TITLE ========== */
    .section-title {
        font-size: 1rem;
        font-weight: 700;
        color: #1a5c38;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #d1fae5;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .section-title i {
        color: #22914f;
        font-size: 1.1rem;
    }
    
    /* ========== PASSWORD NOTE ========== */
    .password-note {
        background: #f0fdf4;
        border-left: 4px solid #22914f;
        padding: 12px 16px;
        border-radius: 12px;
        margin-bottom: 20px;
        font-size: 0.8rem;
        color: #1e293b;
    }
    
    .password-note i {
        margin-right: 8px;
        color: #22914f;
    }
    
    /* ========== BUTTONS ========== */
    .btn-save {
        background: linear-gradient(135deg, #1a5c38 0%, #22914f 100%);
        color: white;
        border: none;
        padding: 12px 32px;
        border-radius: 12px;
        font-size: 0.9rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(34, 145, 79, 0.3);
        color: white;
    }
    
    .btn-cancel {
        background: #f1f5f9;
        color: #64748b;
        border: 1px solid #e2e8f0;
        padding: 12px 32px;
        border-radius: 12px;
        font-size: 0.9rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
    }
    
    .btn-cancel:hover {
        background: #e2e8f0;
        color: #1e293b;
        transform: translateY(-2px);
    }
    
    /* ========== RESPONSIVE ========== */
    @media (max-width: 768px) {
        .page-header {
            padding: 20px;
        }
        
        .page-header h2 {
            font-size: 1.3rem;
        }
        
        .btn-save, .btn-cancel {
            width: 100%;
            justify-content: center;
            margin-bottom: 10px;
        }
        
        .text-center .ms-2 {
            margin-left: 0 !important;
        }
    }
    
    /* ========== ANIMATION ========== */
    @keyframes fadeUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .edit-profile-wrap {
        animation: fadeUp 0.5s ease;
    }
    
    /* ========== PASSWORD MATCH ========== */
    #passwordMatchMsg {
        font-size: 0.7rem;
        margin-top: 5px;
        display: block;
    }
</style>

<div class="edit-profile-wrap">
    <!-- Header Section -->
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h2>
                    <i class="fas fa-user-edit me-2"></i>
                    Edit Profil
                </h2>
                <p>Perbarui informasi data diri Anda sebagai siswa</p>
            </div>
            <div>
                <a href="{{ route('siswa.profile.index') }}" class="btn btn-outline-secondary" style="background: rgba(255,255,255,0.2); border: none; color: white; border-radius: 12px; padding: 8px 20px; text-decoration: none;">
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                </a>
            </div>
        </div>
    </div>

    <!-- Welcome Box -->
    <div class="welcome-box">
        @php
            $fotoSiswa = null;
            if ($siswa && $siswa->foto) {
                if (Storage::disk('public')->exists($siswa->foto)) {
                    $fotoSiswa = Storage::url($siswa->foto);
                } elseif (file_exists(public_path('uploads/siswa/' . $siswa->foto))) {
                    $fotoSiswa = asset('uploads/siswa/' . $siswa->foto);
                }
            }
        @endphp
        
        <div class="avatar-big">
            @if($fotoSiswa)
                <img src="{{ $fotoSiswa }}" alt="Foto Siswa">
            @else
                <i class="fas fa-user-graduate"></i>
            @endif
        </div>
        
        <div class="welcome-text">
            <h5>
                <i class="fas fa-edit me-2" style="color:#22914f;"></i> 
                Edit Profil
            </h5>
            <p>Halo, <strong>{{ $siswa->nama ?? $user->name ?? 'Siswa' }}</strong></p>
            <p>Silakan perbarui data diri Anda di bawah ini</p>
            <div class="welcome-badge">
                <i class="fas fa-shield-alt"></i>
                Data akan diperbarui secara sistem
            </div>
        </div>
    </div>

    <!-- Form Edit Profil -->
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-8">
            <div class="info-card">
                <div class="info-card-header">
                    <h5>
                        <i class="fas fa-user-edit me-2"></i>
                        Form Edit Profil
                    </h5>
                </div>
                
                <div class="p-4">
                    <form action="{{ route('siswa.profile.update') }}" method="POST" enctype="multipart/form-data" id="editProfileForm">
                        @csrf
                        @method('PUT')
                        
                        <!-- Foto Profil -->
                        <div class="photo-preview">
                            <div id="photoPreview">
                                @php
                                    $currentFotoUrl = null;
                                    if ($siswa && $siswa->foto) {
                                        if (Storage::disk('public')->exists($siswa->foto)) {
                                            $currentFotoUrl = Storage::url($siswa->foto);
                                        } elseif (file_exists(public_path('uploads/siswa/' . $siswa->foto))) {
                                            $currentFotoUrl = asset('uploads/siswa/' . $siswa->foto);
                                        }
                                    }
                                @endphp
                                
                                @if($currentFotoUrl)
                                    <img src="{{ $currentFotoUrl }}" alt="Foto Profil" id="currentPhoto">
                                @else
                                    <div class="photo-placeholder" id="currentPhoto">
                                        <i class="fas fa-user-graduate"></i>
                                    </div>
                                @endif
                            </div>
                            
                            <div class="mt-3">
                                <small class="text-muted">
                                    <i class="fas fa-info-circle me-1"></i>Format: JPG, PNG, JPEG. Maksimal 2MB
                                </small>
                                <input type="file" name="foto" id="fotoInput" class="form-control mt-2" accept="image/*" style="display: none;">
                                <button type="button" class="btn-upload mt-2" onclick="document.getElementById('fotoInput').click()">
                                    <i class="fas fa-camera me-1"></i> Ganti Foto
                                </button>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <!-- Informasi Akun -->
                        <div class="section-title">
                            <i class="fas fa-laptop"></i>
                            Informasi Akun
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fas fa-user-tag"></i>
                                        Username <span class="required">*</span>
                                    </label>
                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                           value="{{ old('name', $user->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fas fa-envelope"></i>
                                        Email <span class="required">*</span>
                                    </label>
                                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                                           value="{{ old('email', $user->email) }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <!-- Ubah Password -->
                        <div class="section-title mt-4">
                            <i class="fas fa-key"></i>
                            Ubah Password
                        </div>
                        
                        <div class="password-note">
                            <i class="fas fa-info-circle"></i>
                            Kosongkan kolom password jika tidak ingin mengubah password.
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fas fa-lock"></i>
                                        Password Baru
                                    </label>
                                    <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" 
                                           placeholder="Masukkan password baru" autocomplete="new-password">
                                    <small class="text-muted">Minimal 8 karakter</small>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fas fa-check-circle"></i>
                                        Konfirmasi Password Baru
                                    </label>
                                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" 
                                           placeholder="Ulangi password baru" autocomplete="new-password">
                                    <span id="passwordMatchMsg"></span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Informasi Pribadi -->
                        <div class="section-title mt-4">
                            <i class="fas fa-id-card"></i>
                            Informasi Pribadi
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-user"></i>
                                Nama Lengkap <span class="required">*</span>
                            </label>
                            <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" 
                                   value="{{ old('nama', $siswa->nama) }}" required>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fas fa-venus-mars"></i>
                                        Jenis Kelamin <span class="required">*</span>
                                    </label>
                                    <select name="jenis_kelamin" class="form-control @error('jenis_kelamin') is-invalid @enderror" required>
                                        <option value="">Pilih Jenis Kelamin</option>
                                        <option value="L" {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="P" {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                                    </select>
                                    @error('jenis_kelamin')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fas fa-calendar-alt"></i>
                                        Tanggal Lahir
                                    </label>
                                    <input type="date" name="tanggal_lahir" class="form-control @error('tanggal_lahir') is-invalid @enderror" 
                                           value="{{ old('tanggal_lahir', $siswa->tanggal_lahir) }}">
                                    @error('tanggal_lahir')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-map-marker-alt"></i>
                                Alamat
                            </label>
                            <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror" rows="3" 
                                      placeholder="Masukkan alamat lengkap">{{ old('alamat', $siswa->alamat) }}</textarea>
                            @error('alamat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <hr>
                        
                        <div class="text-center">
                            <button type="submit" class="btn-save" id="submitBtn">
                                <i class="fas fa-save me-2"></i> Simpan Perubahan
                            </button>
                            <a href="{{ route('siswa.profile.index') }}" class="btn-cancel ms-2">
                                <i class="fas fa-times me-2"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Preview foto sebelum upload
    document.getElementById('fotoInput')?.addEventListener('change', function(e) {
        const file = e.target.files[0];
        
        if (file) {
            // Validasi ukuran file
            if (file.size > 2 * 1024 * 1024) {
                Swal.fire({
                    icon: 'error',
                    title: 'Ukuran File Terlalu Besar',
                    text: 'Maksimal ukuran file adalah 2MB',
                    confirmButtonColor: '#22914f'
                });
                this.value = '';
                return;
            }
            
            // Validasi tipe file
            const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];
            if (!allowedTypes.includes(file.type)) {
                Swal.fire({
                    icon: 'error',
                    title: 'Tipe File Tidak Valid',
                    text: 'Hanya file JPG, JPEG, PNG yang diperbolehkan',
                    confirmButtonColor: '#22914f'
                });
                this.value = '';
                return;
            }
            
            const reader = new FileReader();
            reader.onload = function(event) {
                const photoPreview = document.getElementById('currentPhoto');
                if (photoPreview.tagName === 'IMG') {
                    photoPreview.src = event.target.result;
                } else {
                    const img = document.createElement('img');
                    img.src = event.target.result;
                    img.style.width = '150px';
                    img.style.height = '150px';
                    img.style.borderRadius = '50%';
                    img.style.objectFit = 'cover';
                    img.style.border = '4px solid #22914f';
                    img.style.padding = '3px';
                    img.id = 'currentPhoto';
                    photoPreview.parentNode.replaceChild(img, photoPreview);
                }
            };
            reader.readAsDataURL(file);
        }
    });
    
    // Validasi password match secara realtime
    const password = document.getElementById('password');
    const passwordConfirmation = document.getElementById('password_confirmation');
    const passwordMatchMsg = document.getElementById('passwordMatchMsg');
    
    function validatePasswordMatch() {
        if (password.value !== '' || passwordConfirmation.value !== '') {
            if (password.value === passwordConfirmation.value && password.value !== '') {
                passwordMatchMsg.innerHTML = '<i class="fas fa-check-circle" style="color: #10b981;"></i> Password cocok';
                passwordMatchMsg.style.color = '#10b981';
                return true;
            } else if (password.value === passwordConfirmation.value && password.value === '') {
                passwordMatchMsg.innerHTML = '';
                return true;
            } else {
                passwordMatchMsg.innerHTML = '<i class="fas fa-times-circle" style="color: #ef4444;"></i> Password tidak cocok';
                passwordMatchMsg.style.color = '#ef4444';
                return false;
            }
        } else {
            passwordMatchMsg.innerHTML = '';
            return true;
        }
    }
    
    if (passwordConfirmation) {
        password.addEventListener('keyup', validatePasswordMatch);
        passwordConfirmation.addEventListener('keyup', validatePasswordMatch);
    }
    
    // Form submit dengan konfirmasi
    document.getElementById('editProfileForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Validasi password match
        if (!validatePasswordMatch()) {
            Swal.fire({
                icon: 'error',
                title: 'Validasi Gagal',
                text: 'Konfirmasi password tidak sesuai!',
                confirmButtonColor: '#22914f'
            });
            return;
        }
        
        Swal.fire({
            title: 'Konfirmasi Update Profil',
            text: "Apakah Anda yakin ingin menyimpan perubahan?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#22914f',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Simpan!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                const submitBtn = document.getElementById('submitBtn');
                const originalText = submitBtn.innerHTML;
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Menyimpan...';
                this.submit();
            }
        });
    });
    
    // Animasi fade in
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.info-card, .welcome-box').forEach((el, i) => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            setTimeout(() => {
                el.style.transition = 'all 0.5s ease';
                el.style.opacity = '1';
                el.style.transform = 'translateY(0)';
            }, i * 100);
        });
    });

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
    
    @if($errors->any())
        Swal.fire({
            icon: 'error',
            title: 'Validasi Gagal!',
            html: '<ul style="text-align: left;">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>',
            confirmButtonColor: '#22914f'
        });
    @endif
</script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endpush
@endsection