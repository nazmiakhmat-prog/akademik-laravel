@extends('layouts.app')
@section('title', 'Tambah Siswa')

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
        content: '👨‍🎓';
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

    textarea.form-control {
        resize: vertical;
        min-height: 80px;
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

    /* ===== PROFILE CARD (SIDEBAR) ===== */
    .profile-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        overflow: hidden;
        position: sticky;
        top: 80px;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
    }
    .profile-card-header {
        padding: 14px 20px;
        background: #f9fafb;
        border-bottom: 1px solid #e5e7eb;
    }
    .profile-card-header h6 {
        font-size: 0.88rem;
        font-weight: 700;
        color: #111928;
        margin: 0;
    }
    .profile-card-body { padding: 24px 20px; text-align: center; }

    .photo-wrap { position: relative; display: inline-block; margin-bottom: 12px; }

    .photo-circle {
        width: 100px; height: 100px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #1a56db;
        display: block;
        margin: 0 auto;
    }
    .photo-ph {
        width: 100px; height: 100px;
        border-radius: 50%;
        background: linear-gradient(135deg, #eff6ff, #dbeafe);
        display: flex;
        align-items: center;
        justify-content: center;
        border: 3px solid #1a56db;
        margin: 0 auto;
    }
    .photo-ph i { font-size: 2.5rem; color: #1a56db; }

    .photo-new {
        width: 100px; height: 100px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #0e9f6e;
        display: none;
        margin: 0 auto;
    }

    .photo-status {
        font-size: 0.75rem;
        color: #6b7280;
        margin-top: 4px;
    }

    .siswa-name-preview {
        font-size: 0.95rem;
        font-weight: 700;
        color: #111928;
        margin: 10px 0 2px;
    }
    .siswa-kelas-preview {
        font-size: 0.78rem;
        color: #6b7280;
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
    .btn-reset:hover { background: #fde68a; color: #78350f; }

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

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
        .form-actions {
            justify-content: center;
        }
        .photo-circle, .photo-ph, .photo-new {
            width: 80px;
            height: 80px;
        }
        .photo-ph i {
            font-size: 2rem;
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
<a href="{{ route('admin.siswa.index') }}" class="back-link">
    <i class="fas fa-arrow-left"></i> Kembali ke Data Siswa
</a>

<!-- Page Header - Gradient Blue -->
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1><i class="fas fa-plus-circle me-2"></i>Tambah Data Siswa</h1>
            <p>Isi formulir berikut untuk menambahkan data siswa baru beserta akun loginnya</p>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- ===== MAIN FORM ===== -->
    <div class="col-lg-8">
        <form action="{{ route('admin.siswa.store') }}" method="POST" enctype="multipart/form-data" id="siswaForm">
            @csrf

            <!-- Data Diri Siswa -->
            <div class="form-card">
                <div class="form-card-header">
                    <i class="fas fa-user-graduate"></i>
                    <h6>Data Diri Siswa</h6>
                </div>
                <div class="form-card-body">
                    <div class="sec-divider">Identitas</div>
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label req">NIS</label>
                            <input type="text" name="nis" id="nisInput"
                                   class="form-control @error('nis') is-invalid @enderror"
                                   value="{{ old('nis') }}"
                                   placeholder="Nomor Induk Siswa" required>
                            <div class="form-hint"><i class="fas fa-info-circle me-1"></i>NIS harus unik dan tidak dapat diubah nantinya</div>
                            @error('nis')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label req">Nama Lengkap</label>
                            <input type="text" name="nama" id="namaInput"
                                   class="form-control @error('nama') is-invalid @enderror"
                                   value="{{ old('nama') }}"
                                   placeholder="Nama lengkap siswa" required>
                            @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label req">Jenis Kelamin</label>
                            <select name="jenis_kelamin" id="genderSelect"
                                    class="form-select @error('jenis_kelamin') is-invalid @enderror" required>
                                <option value="">Pilih Jenis Kelamin</option>
                                <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                            @error('jenis_kelamin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label req">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir"
                                   class="form-control @error('tanggal_lahir') is-invalid @enderror"
                                   value="{{ old('tanggal_lahir') }}" required>
                            @error('tanggal_lahir')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label req">Alamat</label>
                            <textarea name="alamat"
                                      class="form-control @error('alamat') is-invalid @enderror"
                                      rows="2" required>{{ old('alamat') }}</textarea>
                            @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label req">Kelas</label>
                            <select name="kelas_id" id="kelasSelect"
                                    class="form-select @error('kelas_id') is-invalid @enderror" required>
                                <option value="">Pilih Kelas</option>
                                @if(isset($kelasList) && $kelasList->count() > 0)
                                    @foreach($kelasList as $kelas)
                                        <option value="{{ $kelas->id }}" {{ old('kelas_id') == $kelas->id ? 'selected' : '' }}>
                                            {{ $kelas->nama_kelas }} ({{ $kelas->tingkat ?? '' }})
                                        </option>
                                    @endforeach
                                @else
                                    <option disabled>Belum ada data kelas, silakan tambah kelas terlebih dahulu</option>
                                @endif
                            </select>
                            <div class="form-hint">
                                <i class="fas fa-info-circle me-1"></i>
                                Pastikan kelas sudah dibuat di menu Kelas terlebih dahulu
                            </div>
                            @error('kelas_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">No. HP/Telepon</label>
                            <input type="text" name="no_hp"
                                   class="form-control @error('no_hp') is-invalid @enderror"
                                   value="{{ old('no_hp') }}"
                                   placeholder="Nomor telepon siswa">
                            @error('no_hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Foto Siswa</label>
                            <input type="file" name="foto" id="fotoInput"
                                   class="form-control @error('foto') is-invalid @enderror"
                                   accept="image/jpeg,image/png,image/jpg,image/webp,image/gif"
                                   onchange="previewImage(this)">
                            <div class="form-hint">Format: JPG, PNG, WEBP, GIF. Maks 10MB. Kosongkan jika tidak ingin upload foto.</div>
                            @error('foto')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                    </div>
                </div>
            </div>

            <!-- Akun Login -->
            <div class="form-card">
                <div class="form-card-header">
                    <i class="fas fa-user-lock"></i>
                    <h6>Akun Login Sistem</h6>
                </div>
                <div class="form-card-body">
                    <div class="alert-info-sm">
                        <i class="fas fa-info-circle"></i>
                        Data ini digunakan siswa untuk login ke sistem.
                    </div>
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label req">Email</label>
                            <input type="email" name="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email') }}"
                                   placeholder="siswa@sekolah.sch.id" required>
                            <div class="form-hint">Digunakan sebagai username login</div>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label req">Password</label>
                            <input type="password" name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   id="passwordInput"
                                   placeholder="Minimal 6 karakter" required>
                            <div class="form-hint">Password minimal 6 karakter</div>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label req">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation"
                                   class="form-control"
                                   id="confirmInput"
                                   placeholder="Ulangi password baru" required>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="form-actions">
                <a href="{{ route('admin.siswa.index') }}" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <button type="reset" class="btn-reset" onclick="resetForm()">
                    <i class="fas fa-undo"></i> Reset
                </button>
                <button type="submit" class="btn-save">
                    <i class="fas fa-save"></i> Simpan Siswa & Akun
                </button>
            </div>

        </form>
    </div>

    <!-- ===== SIDEBAR PROFILE ===== -->
    <div class="col-lg-4">
        <div class="profile-card">
            <div class="profile-card-header">
                <h6><i class="fas fa-id-card me-2" style="color:#1a56db;"></i>Pratinjau Profil</h6>
            </div>
            <div class="profile-card-body">
                <div class="photo-wrap">
                    <div id="currentPhoto" class="photo-ph">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <img id="previewPhoto" class="photo-new" alt="Preview">
                </div>

                <div class="photo-status" id="photoStatus">
                    Belum ada foto
                </div>

                <div class="siswa-name-preview" id="previewName">Nama Siswa</div>
                <div class="siswa-kelas-preview" id="previewKelas">-</div>

                <ul class="info-list">
                    <li><i class="fas fa-id-badge"></i> NIS bersifat unik dan tidak dapat diubah</li>
                    <li><i class="fas fa-calendar"></i> Tanggal lahir diperlukan untuk data akademik</li>
                    <li><i class="fas fa-envelope"></i> Email akan menjadi username login</li>
                    <li><i class="fas fa-key"></i> Password akan dienkripsi</li>
                    <li><i class="fas fa-image"></i> Upload foto untuk menampilkan foto siswa</li>
                    <li><i class="fas fa-graduation-cap"></i> Siswa akan memiliki akses sebagai role SISWA</li>
                    <li><i class="fas fa-school"></i> Siswa dapat melihat jadwal dan nilai</li>
                </ul>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function previewImage(input) {
        const preview     = document.getElementById('previewPhoto');
        const current     = document.getElementById('currentPhoto');
        const statusEl    = document.getElementById('photoStatus');

        if (input.files && input.files[0]) {
            // Validasi ukuran file (max 10MB)
            const maxSize = 10 * 1024 * 1024;
            if (input.files[0].size > maxSize) {
                alert('Ukuran file terlalu besar! Maksimal 10MB.');
                input.value = '';
                return;
            }
            
            // Validasi tipe file
            const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp', 'image/gif'];
            if (!allowedTypes.includes(input.files[0].type)) {
                alert('Format file tidak didukung! Silakan pilih file gambar (JPG, PNG, GIF, WEBP)');
                input.value = '';
                return;
            }
            
            const reader = new FileReader();
            reader.onload = e => {
                preview.src = e.target.result;
                preview.style.display = 'block';
                if (current) current.style.display = 'none';
                statusEl.textContent  = '✓ Foto baru siap diunggah';
                statusEl.style.color  = '#0e9f6e';
            };
            reader.readAsDataURL(input.files[0]);
        } else {
            preview.style.display = 'none';
            if (current) current.style.display = 'flex';
            statusEl.textContent = 'Belum ada foto';
            statusEl.style.color = '#6b7280';
        }
    }

    // Live preview nama siswa
    const namaInput = document.getElementById('namaInput');
    if (namaInput) {
        namaInput.addEventListener('input', function() {
            const previewName = document.getElementById('previewName');
            previewName.innerText = this.value || 'Nama Siswa';
        });
    }
    
    // Live preview kelas
    const kelasSelect = document.getElementById('kelasSelect');
    if (kelasSelect) {
        kelasSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const previewKelas = document.getElementById('previewKelas');
            previewKelas.innerText = selectedOption?.text || '-';
        });
    }

    // Validasi konfirmasi password
    const pwd  = document.getElementById('passwordInput');
    const conf = document.getElementById('confirmInput');

    function checkMatch() {
        if (pwd.value === '') {
            conf.setCustomValidity('Password harus diisi');
            conf.style.borderColor = '#ef4444';
            return;
        }
        if (pwd.value !== conf.value) {
            conf.setCustomValidity('Password tidak cocok');
            conf.style.borderColor = '#ef4444';
        } else {
            conf.setCustomValidity('');
            conf.style.borderColor = '#0e9f6e';
        }
    }
    
    if (pwd && conf) {
        pwd.addEventListener('input', checkMatch);
        conf.addEventListener('input', checkMatch);
    }

    // Reset form function
    function resetForm() {
        document.getElementById('siswaForm').reset();
        
        // Reset preview
        const preview = document.getElementById('previewPhoto');
        const current = document.getElementById('currentPhoto');
        const statusEl = document.getElementById('photoStatus');
        
        preview.style.display = 'none';
        if (current) {
            current.style.display = 'flex';
            current.innerHTML = '<i class="fas fa-user-graduate"></i>';
        }
        statusEl.textContent = 'Belum ada foto';
        statusEl.style.color = '#6b7280';
        
        // Reset text preview
        document.getElementById('previewName').innerText = 'Nama Siswa';
        document.getElementById('previewKelas').innerText = '-';
        
        // Reset password validation
        if (conf) {
            conf.setCustomValidity('');
            conf.style.borderColor = '#d1d5db';
        }
    }
</script>
@endpush
@endsection