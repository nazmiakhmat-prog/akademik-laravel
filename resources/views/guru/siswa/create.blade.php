{{-- resources/views/guru/siswa/create.blade.php --}}
@extends('layouts.guru')

@section('title', 'Tambah Data Siswa')

@section('content')
<style>
    .page-header {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border-radius: 20px;
        padding: 24px 32px;
        margin-bottom: 32px;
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
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 8px;
    }
    
    .page-header p {
        opacity: 0.9;
        margin-bottom: 0;
    }
    
    .form-card {
        background: white;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        margin-bottom: 24px;
    }
    
    .form-card-header {
        background: #f8fafc;
        padding: 20px 24px;
        border-bottom: 2px solid #e2e8f0;
    }
    
    .form-card-header h5 {
        margin: 0;
        font-weight: 600;
        color: #1e293b;
    }
    
    .form-card-body {
        padding: 24px;
    }
    
    .form-label {
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 8px;
    }
    
    .form-label .required {
        color: #ef4444;
        margin-left: 4px;
    }
    
    .form-control, .form-select {
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        padding: 10px 16px;
        transition: all 0.2s;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #10b981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
        outline: none;
    }
    
    .preview-image {
        width: 150px;
        height: 150px;
        object-fit: cover;
        border-radius: 12px;
        border: 2px solid #e2e8f0;
        margin-top: 12px;
    }
    
    .btn-submit {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border: none;
        border-radius: 12px;
        padding: 12px 32px;
        font-weight: 600;
        transition: all 0.3s;
    }
    
    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
    }
    
    .btn-back {
        border-radius: 12px;
        padding: 12px 32px;
        font-weight: 600;
    }
    
    .info-text {
        background: #f0fdf4;
        border-left: 4px solid #10b981;
        padding: 12px 16px;
        border-radius: 8px;
        margin-bottom: 20px;
    }
    
    .info-text i {
        color: #10b981;
        margin-right: 8px;
    }
</style>

<div>
    <!-- Header -->
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h1><i class="fas fa-user-plus me-2"></i>Tambah Data Siswa</h1>
                <p>Isi formulir berikut untuk menambahkan data siswa baru</p>
            </div>
        </div>
    </div>
    
    <!-- Form Card -->
    <div class="form-card">
        <div class="form-card-header">
            <h5><i class="fas fa-edit me-2"></i>Formulir Data Siswa</h5>
        </div>
        <div class="form-card-body">
            <!-- Info Text -->
            <div class="info-text">
                <i class="fas fa-info-circle"></i>
                <small>Kolom dengan tanda <span class="text-danger">*</span> wajib diisi.</small>
            </div>
            
            <form action="{{ route('guru.siswa.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="row">
                    <!-- Foto -->
                    <div class="col-md-12 mb-4">
                        <label class="form-label">Foto Siswa</label>
                        <input type="file" name="foto" class="form-control @error('foto') is-invalid @enderror" 
                               accept="image/*" onchange="previewImage(this)">
                        <small class="text-muted">Format: JPG, PNG, JPEG. Maksimal 2MB</small>
                        <div id="imagePreview"></div>
                        @error('foto')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <!-- Nama Lengkap -->
                    <div class="col-md-6 mb-4">
                        <label class="form-label">
                            Nama Lengkap <span class="required">*</span>
                        </label>
                        <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" 
                               value="{{ old('nama') }}" placeholder="Masukkan nama lengkap siswa" required>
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
                               value="{{ old('nis') }}" placeholder="Masukkan Nomor Induk Siswa" required>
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
                            <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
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
                        <input type="text" class="form-control" value="{{ isset($kelasSiswa) ? $kelasSiswa : 'Ditentukan oleh Admin' }}" readonly disabled>
                        <small class="text-muted">Kelas ditentukan oleh Administrator</small>
                        <input type="hidden" name="kelas_id" value="{{ isset($kelasId) ? $kelasId : '' }}">
                    </div>
                </div>
                
                <!-- Buttons -->
                <div class="d-flex gap-3 justify-content-end mt-4">
                    <a href="{{ route('guru.siswa.index') }}" class="btn btn-secondary btn-back">
                        <i class="fas fa-arrow-left me-2"></i>Batal
                    </a>
                    <button type="submit" class="btn btn-primary btn-submit">
                        <i class="fas fa-save me-2"></i>Simpan Data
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
            const reader = new FileReader();
            
            reader.onload = function(e) {
                preview.innerHTML = '<img src="' + e.target.result + '" class="preview-image" alt="Preview Foto">';
            }
            
            reader.readAsDataURL(input.files[0]);
        } else {
            preview.innerHTML = '';
        }
    }
    
    @if($errors->any())
        Swal.fire({
            icon: 'error',
            title: 'Validasi Gagal',
            text: 'Mohon periksa kembali data yang Anda masukkan',
            timer: 3000
        });
    @endif
</script>
@endsection