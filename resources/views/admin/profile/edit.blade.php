@extends('layouts.app')

@section('title', 'Edit Profil')

@section('content')
<style>
    /* ===== PAGE HEADER ===== */
    .page-header {
        margin-bottom: 24px;
    }
    .page-header h4 {
        font-size: 1.25rem;
        font-weight: 700;
        color: #111928;
        margin: 0;
    }
    .page-header p {
        color: #6b7280;
        font-size: 0.82rem;
        margin: 4px 0 0;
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

    /* ===== CARD ===== */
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

    textarea.form-control {
        resize: vertical;
        min-height: 80px;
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

    /* ===== PREVIEW IMAGE ===== */
    .preview-image {
        width: 120px;
        height: 120px;
        object-fit: cover;
        border-radius: 50%;
        border: 3px solid #1a56db;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .current-image {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: 50%;
        border: 2px solid #e5e7eb;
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

    /* ===== INFO LIST ===== */
    .info-list {
        margin-top: 16px;
        padding-top: 14px;
        border-top: 1px solid #e5e7eb;
    }
    .info-list li {
        font-size: 0.75rem;
        color: #6b7280;
        padding: 4px 0;
        list-style: none;
        display: flex;
        align-items: flex-start;
        gap: 8px;
    }
    .info-list li i {
        color: #1a56db;
        margin-top: 2px;
        font-size: 0.7rem;
        flex-shrink: 0;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
        .form-actions {
            justify-content: center;
        }
        .preview-image, .current-image {
            width: 90px;
            height: 90px;
        }
    }
</style>

<!-- Back Link -->
<a href="{{ route('admin.profile.index') }}" class="back-link">
    <i class="fas fa-arrow-left"></i> Kembali ke Profil
</a>

<!-- Page Header -->
<div class="page-header">
    <h4><i class="fas fa-edit me-2" style="color:#e3a008;"></i>Edit Profil</h4>
    <p>Perbarui informasi akun dan data pribadi Anda</p>
</div>

<div class="row g-3">
    <!-- Kolom Informasi (Form Utama) -->
    <div class="col-lg-8">
        <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Informasi Akun -->
            <div class="form-card">
                <div class="form-card-header">
                    <i class="fas fa-laptop"></i>
                    <h6>Informasi Akun</h6>
                </div>
                <div class="form-card-body">
                    <div class="alert-info-sm">
                        <i class="fas fa-info-circle"></i>
                        Data ini digunakan untuk login ke sistem.
                    </div>

                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label req">Nama Pengguna (Username)</label>
                            <input type="text" name="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $user->name ?? '') }}"
                                   placeholder="Masukkan username" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label req">Email</label>
                            <input type="email" name="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email', $user->email ?? '') }}"
                                   placeholder="email@sekolah.sch.id" required>
                            <div class="form-hint text-muted small mt-1">Email akan digunakan sebagai username login</div>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informasi Pribadi (jika ada relasi admin) -->
            @if(isset($admin) && $admin)
            <div class="form-card">
                <div class="form-card-header">
                    <i class="fas fa-address-card"></i>
                    <h6>Informasi Pribadi</h6>
                </div>
                <div class="form-card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama"
                                   class="form-control @error('nama') is-invalid @enderror"
                                   value="{{ old('nama', $admin->nama ?? '') }}"
                                   placeholder="Nama lengkap Anda">
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Jenis Kelamin</label>
                            <select name="jenis_kelamin"
                                    class="form-select @error('jenis_kelamin') is-invalid @enderror">
                                <option value="">Pilih Jenis Kelamin</option>
                                <option value="L" {{ old('jenis_kelamin', $admin->jenis_kelamin ?? '') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ old('jenis_kelamin', $admin->jenis_kelamin ?? '') == 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                            @error('jenis_kelamin')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir"
                                   class="form-control @error('tanggal_lahir') is-invalid @enderror"
                                   value="{{ old('tanggal_lahir', $admin->tanggal_lahir ?? '') }}">
                            @error('tanggal_lahir')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">No. Telepon</label>
                            <input type="text" name="no_hp"
                                   class="form-control @error('no_hp') is-invalid @enderror"
                                   value="{{ old('no_hp', $admin->no_hp ?? '') }}"
                                   placeholder="08123456789">
                            <div class="form-hint text-muted small mt-1">Opsional</div>
                            @error('no_hp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label">Alamat</label>
                            <textarea name="alamat"
                                      class="form-control @error('alamat') is-invalid @enderror"
                                      rows="3"
                                      placeholder="Alamat lengkap Anda">{{ old('alamat', $admin->alamat ?? '') }}</textarea>
                            @error('alamat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Foto Profil -->
            <div class="form-card">
                <div class="form-card-header">
                    <i class="fas fa-camera"></i>
                    <h6>Foto Profil</h6>
                </div>
                <div class="form-card-body">
                    @php
                        $currentFoto = null;
                        if ($user && $user->foto) {
                            if (Storage::disk('public')->exists($user->foto)) {
                                $currentFoto = asset('storage/' . $user->foto);
                            } elseif (file_exists(public_path('uploads/admin/' . $user->foto))) {
                                $currentFoto = asset('uploads/admin/' . $user->foto);
                            } elseif (file_exists(public_path('uploads/' . $user->foto))) {
                                $currentFoto = asset('uploads/' . $user->foto);
                            }
                        }
                    @endphp

                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Upload Foto Baru</label>
                            <input type="file" name="foto" id="fotoInput"
                                   class="form-control @error('foto') is-invalid @enderror"
                                   accept="image/jpeg,image/png,image/jpg,image/webp,image/gif"
                                   onchange="previewImage(this)">
                            <div class="form-hint text-muted small mt-1">
                                Format: JPG, JPEG, PNG, GIF, WEBP. Maksimal 10MB. Kosongkan jika tidak ingin mengubah foto.
                            </div>
                            @error('foto')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        @if($currentFoto)
                        <div class="col-12">
                            <div class="p-3 bg-light rounded" style="background: #f9fafb !important;">
                                <label class="form-label fw-bold mb-2" style="font-size: 0.78rem;">
                                    <i class="fas fa-image me-1"></i> Foto Saat Ini:
                                </label>
                                <div>
                                    <img src="{{ $currentFoto }}" class="current-image" alt="Foto Profil">
                                </div>
                            </div>
                        </div>
                        @endif

                        <div class="col-12" id="previewContainer" style="display: none;">
                            <div class="p-3 rounded" style="background: #eff6ff;">
                                <label class="form-label fw-bold mb-2" style="font-size: 0.78rem;">
                                    <i class="fas fa-eye me-1"></i> Preview Foto Baru:
                                </label>
                                <div>
                                    <img id="previewImage" class="preview-image" alt="Preview Foto">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div class="form-actions">
                <a href="{{ route('admin.profile.index') }}" class="btn-back">
                    <i class="fas fa-times"></i> Batal
                </a>
                <button type="submit" class="btn-save">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    <!-- Kolom Sidebar Informasi -->
    <div class="col-lg-4">
        <div class="form-card">
            <div class="form-card-header">
                <i class="fas fa-info-circle"></i>
                <h6>Informasi</h6>
            </div>
            <div class="form-card-body">
                <ul class="info-list" style="margin-top: 0; border-top: none;">
                    <li><i class="fas fa-shield-alt"></i> Data akun digunakan untuk login ke sistem</li>
                    <li><i class="fas fa-envelope"></i> Email harus valid untuk keperluan administrasi</li>
                    <li><i class="fas fa-image"></i> Upload foto dengan ukuran maksimal 10MB</li>
                    <li><i class="fas fa-lock"></i> Untuk keamanan, foto profil akan ditampilkan di sistem</li>
                    <li><i class="fas fa-phone"></i> No telepon bersifat opsional</li>
                    <li><i class="fas fa-save"></i> Klik Simpan Perubahan untuk menyimpan data</li>
                </ul>

                <div class="alert-info-sm mt-3" style="margin-bottom: 0;">
                    <i class="fas fa-lightbulb"></i>
                    <small>Pastikan data yang diisi sudah benar sebelum menyimpan.</small>
                </div>
            </div>
        </div>

        <!-- Card Tips -->
        <div class="form-card">
            <div class="form-card-header">
                <i class="fas fa-tips"></i>
                <h6>Tips Keamanan</h6>
            </div>
            <div class="form-card-body">
                <ul class="info-list" style="margin-top: 0; border-top: none;">
                    <li><i class="fas fa-key"></i> Gunakan password yang kuat dan unik</li>
                    <li><i class="fas fa-eye-slash"></i> Jangan bagikan password dengan siapapun</li>
                    <li><i class="fas fa-sync"></i> Perbarui password secara berkala</li>
                    <li><i class="fas fa-sign-out-alt"></i> Selalu logout setelah selesai menggunakan sistem</li>
                </ul>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function previewImage(input) {
        const previewContainer = document.getElementById('previewContainer');
        const previewImage = document.getElementById('previewImage');
        
        if (input.files && input.files[0]) {
            // Validasi ukuran file (max 10MB)
            const maxSize = 10 * 1024 * 1024;
            if (input.files[0].size > maxSize) {
                alert('Ukuran file terlalu besar! Maksimal 10MB.');
                input.value = '';
                previewContainer.style.display = 'none';
                return;
            }
            
            // Validasi tipe file
            const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
            if (!allowedTypes.includes(input.files[0].type)) {
                alert('Format file tidak didukung! Silakan pilih file gambar (JPG, PNG, GIF, WEBP)');
                input.value = '';
                previewContainer.style.display = 'none';
                return;
            }
            
            const reader = new FileReader();
            reader.onload = function(event) {
                previewImage.src = event.target.result;
                previewContainer.style.display = 'block';
            };
            reader.readAsDataURL(input.files[0]);
        } else {
            previewContainer.style.display = 'none';
            previewImage.src = '';
        }
    }
</script>
@endpush
@endsection