@extends('layouts.app')

@section('title', 'Edit Guru')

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
            content: '👨‍🏫';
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

        .back-link:hover {
            color: #1a56db;
        }

        /* ===== CARD ===== */
        .form-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            overflow: hidden;
            margin-bottom: 20px;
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

        .form-card-header i {
            color: #1a56db;
            font-size: 0.85rem;
        }

        .form-card-body {
            padding: 20px;
        }

        /* ===== FORM CONTROLS ===== */
        .form-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 5px;
        }

        .form-label.req::after {
            content: ' *';
            color: #ef4444;
        }

        .form-label.optional::after {
            content: ' (opsional)';
            color: #9ca3af;
            font-weight: normal;
        }

        .form-control,
        .form-select {
            border-radius: 8px;
            border: 1px solid #d1d5db;
            padding: 8px 12px;
            font-size: 0.85rem;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #1a56db;
            box-shadow: 0 0 0 2px rgba(26, 86, 219, 0.1);
            outline: none;
        }

        .form-control.is-invalid {
            border-color: #ef4444;
        }

        .invalid-feedback {
            font-size: 0.75rem;
        }

        .form-control[readonly] {
            background: #f3f4f6;
            color: #9ca3af;
            cursor: not-allowed;
        }

        .form-hint {
            font-size: 0.73rem;
            color: #9ca3af;
            margin-top: 3px;
        }

        /* ===== ALERT ===== */
        .alert-info-sm {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 8px;
            padding: 9px 14px;
            font-size: 0.8rem;
            color: #1e40af;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* ===== TOGGLE SWITCH ===== */
        .toggle-switch {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 15px;
            padding: 10px;
            background: #f9fafb;
            border-radius: 10px;
        }

        .toggle-switch label {
            margin: 0;
            font-size: 0.85rem;
            font-weight: 500;
            color: #374151;
            cursor: pointer;
        }

        .toggle-checkbox {
            position: relative;
            width: 44px;
            height: 24px;
            appearance: none;
            background: #cbd5e1;
            border-radius: 24px;
            cursor: pointer;
            transition: background 0.2s;
        }

        .toggle-checkbox:checked {
            background: #1a56db;
        }

        .toggle-checkbox::before {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            top: 2px;
            left: 2px;
            background: white;
            transition: transform 0.2s;
        }

        .toggle-checkbox:checked::before {
            transform: translateX(20px);
        }

        /* ===== PROFILE CARD ===== */
        .profile-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            overflow: hidden;
            position: sticky;
            top: 80px;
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

        .profile-card-body {
            padding: 24px 20px;
            text-align: center;
        }

        .photo-wrap {
            position: relative;
            display: inline-block;
            margin-bottom: 12px;
        }

        .photo-circle {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #1a56db;
            display: block;
        }

        .photo-ph {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: linear-gradient(135deg, #eff6ff, #dbeafe);
            display: flex;
            align-items: center;
            justify-content: center;
            border: 3px solid #1a56db;
            margin: 0 auto;
        }

        .photo-ph i {
            font-size: 2.5rem;
            color: #1a56db;
        }

        .photo-new {
            width: 100px;
            height: 100px;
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

        .guru-name-preview {
            font-size: 0.95rem;
            font-weight: 700;
            color: #111928;
            margin: 10px 0 2px;
        }

        .guru-mapel-preview {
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
            font-size: 0.78rem;
            color: #6b7280;
            padding: 4px 0;
            list-style: none;
            display: flex;
            align-items: flex-start;
            gap: 7px;
        }

        .info-list li i {
            color: #1a56db;
            margin-top: 1px;
            flex-shrink: 0;
        }

        /* ===== ACTION BUTTONS ===== */
        .form-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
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

        .btn-detail:hover {
            background: #dbeafe;
            color: #1e40af;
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

        .required-star {
            color: #ef4444;
        }

        .text-danger {
            color: #ef4444;
        }

        .text-success {
            color: #0e9f6e;
        }
    </style>

    <!-- Back Link -->
    <a href="{{ route('admin.guru.index') }}" class="back-link">
        <i class="fas fa-arrow-left"></i> Kembali ke Data Guru
    </a>

    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h1>
                <i class="fas fa-edit me-2"></i>Edit Data Guru
            </h1>
            <p>Perbarui informasi data guru dan akun loginnya</p>
        </div>
    </div>

    <div class="row g-3">
        <!-- ===== MAIN FORM ===== -->
        <div class="col-lg-8">
            <form action="{{ route('admin.guru.update', $guru->id) }}" method="POST" enctype="multipart/form-data" id="editForm">
                @csrf
                @method('PUT')

                <!-- Data Diri -->
                <div class="form-card">
                    <div class="form-card-header">
                        <i class="fas fa-user"></i>
                        <h6>Data Diri Guru</h6>
                    </div>
                    <div class="form-card-body">
                        <div class="sec-divider">Identitas</div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label req">Nama Lengkap <span class="required-star">*</span></label>
                                <input type="text" 
                                       name="nama" 
                                       id="namaInput"
                                       class="form-control @error('nama') is-invalid @enderror"
                                       value="{{ old('nama', $guru->nama) }}"
                                       placeholder="Nama lengkap guru" 
                                       required>
                                @error('nama')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label optional">NIP</label>
                                <input type="text" 
                                       name="nip"
                                       id="nipInput"
                                       class="form-control @error('nip') is-invalid @enderror"
                                       value="{{ old('nip', $guru->nip) }}"
                                       placeholder="Kosongkan jika tidak punya NIP">
                                <div class="form-hint">
                                    <i class="fas fa-info-circle me-1"></i>Opsional - untuk guru honorer boleh kosong
                                </div>
                                @error('nip')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label optional">No HP</label>
                                <input type="tel" 
                                       name="no_hp"
                                       class="form-control @error('no_hp') is-invalid @enderror"
                                       value="{{ old('no_hp', $guru->no_hp) }}"
                                       placeholder="08123456789">
                                <div class="form-hint">Opsional</div>
                                @error('no_hp')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label optional">Jabatan</label>
                                <select name="jabatan" id="jabatanSelect" class="form-select @error('jabatan') is-invalid @enderror">
                                    <option value="Guru" {{ old('jabatan', $guru->jabatan ?? 'Guru') == 'Guru' ? 'selected' : '' }}>Guru</option>
                                    <option value="Staff TU" {{ old('jabatan', $guru->jabatan ?? '') == 'Staff TU' ? 'selected' : '' }}>Staff TU</option>
                                    <option value="Operator" {{ old('jabatan', $guru->jabatan ?? '') == 'Operator' ? 'selected' : '' }}>Operator</option>
                                    <option value="Kepala Sekolah" {{ old('jabatan', $guru->jabatan ?? '') == 'Kepala Sekolah' ? 'selected' : '' }}>Kepala Sekolah</option>
                                    <option value="Wakil Kepala" {{ old('jabatan', $guru->jabatan ?? '') == 'Wakil Kepala' ? 'selected' : '' }}>Wakil Kepala</option>
                                    <option value="Lainnya" {{ old('jabatan', $guru->jabatan ?? '') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                </select>
                                <div class="form-hint">Opsional - menentukan peran dalam sekolah</div>
                                @error('jabatan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Mata Pelajaran dengan Toggle -->
                            <div class="col-12">
                                <div class="toggle-switch">
                                    <input type="checkbox" id="mapelToggle" class="toggle-checkbox"
                                           {{ old('has_mata_pelajaran', $guru->mata_pelajaran && $guru->mata_pelajaran != '' ? true : false) ? 'checked' : '' }}>
                                    <label for="mapelToggle">
                                        <i class="fas fa-graduation-cap"></i> Guru memiliki mata pelajaran
                                    </label>
                                </div>
                            </div>

                            <div class="col-12" id="mapelContainer" style="{{ old('has_mata_pelajaran', $guru->mata_pelajaran && $guru->mata_pelajaran != '' ? true : false) ? '' : 'display: none;' }}">
                                <label class="form-label optional">Mata Pelajaran</label>
                                <div class="row g-2">
                                    <div class="col-md-8">
                                        <input type="text" 
                                               name="mata_pelajaran" 
                                               id="mataPelajaranInput"
                                               class="form-control @error('mata_pelajaran') is-invalid @enderror"
                                               value="{{ old('mata_pelajaran', $guru->mata_pelajaran) }}"
                                               placeholder="Contoh: Matematika, Bahasa Inggris, atau isi sendiri">
                                        <div class="form-hint">
                                            <i class="fas fa-pencil-alt"></i> Bisa diisi sendiri - kosongkan jika tidak mengajar
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <select id="mapelSuggestion" class="form-select" onchange="setMataPelajaran(this.value)">
                                            <option value="">Atau pilih dari daftar</option>
                                            <option value="Matematika">Matematika</option>
                                            <option value="Bahasa Indonesia">Bahasa Indonesia</option>
                                            <option value="Bahasa Inggris">Bahasa Inggris</option>
                                            <option value="IPA">IPA</option>
                                            <option value="IPS">IPS</option>
                                            <option value="Agama">Agama</option>
                                            <option value="PKN">PKN</option>
                                            <option value="Olahraga">Olahraga</option>
                                            <option value="Seni Budaya">Seni Budaya</option>
                                            <option value="Prakarya">Prakarya</option>
                                            <option value="Informatika">Informatika</option>
                                            <option value="BK">BK (Bimbingan Konseling)</option>
                                        </select>
                                    </div>
                                </div>
                                @error('mata_pelajaran')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label">Foto Guru</label>
                                <input type="file" 
                                       name="foto" 
                                       id="fotoInput"
                                       class="form-control @error('foto') is-invalid @enderror"
                                       accept="image/jpeg,image/png,image/jpg,image/webp"
                                       onchange="previewImage(this)">
                                <div class="form-hint">
                                    Format: JPG, PNG, WEBP. Maks 10MB. Kosongkan jika tidak ingin mengubah foto.
                                </div>
                                @error('foto')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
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
                            Data ini digunakan guru untuk login ke sistem.
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label req">Email <span class="required-star">*</span></label>
                                <input type="email" 
                                       name="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email', $guru->user->email ?? '') }}"
                                       placeholder="email@sekolah.sch.id" 
                                       required>
                                <div class="form-hint">Digunakan sebagai username login</div>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Password Baru</label>
                                <input type="password" 
                                       name="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       id="passwordInput"
                                       placeholder="Minimal 6 karakter">
                                <div class="form-hint">Kosongkan jika tidak ingin mengganti password</div>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Konfirmasi Password</label>
                                <input type="password" 
                                       name="password_confirmation"
                                       class="form-control"
                                       id="confirmInput"
                                       placeholder="Ulangi password baru">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="form-actions">
                    <a href="{{ route('admin.guru.index') }}" class="btn-back">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                    <a href="{{ route('admin.guru.show', $guru->id) }}" class="btn-detail">
                        <i class="fas fa-eye"></i> Lihat Detail
                    </a>
                    <button type="submit" class="btn-save">
                        <i class="fas fa-save"></i> Update Guru
                    </button>
                </div>
            </form>
        </div>

        <!-- ===== SIDEBAR PROFILE ===== -->
        <div class="col-lg-4">
            <div class="profile-card">
                <div class="profile-card-header">
                    <h6>
                        <i class="fas fa-id-card me-2" style="color:#1a56db;"></i>Pratinjau Profil
                    </h6>
                </div>
                <div class="profile-card-body">
                    @php 
                        $hasFoto = $guru->foto && file_exists(public_path('uploads/guru/' . $guru->foto));
                    @endphp

                    <div class="photo-wrap">
                        @if($hasFoto)
                            <img src="{{ asset('uploads/guru/' . $guru->foto) }}"
                                 id="currentPhoto" 
                                 class="photo-circle" 
                                 alt="{{ $guru->nama }}">
                        @else
                            <div id="currentPhoto" class="photo-ph">
                                <i class="fas fa-chalkboard-user"></i>
                            </div>
                        @endif
                        <img id="previewPhoto" class="photo-new" alt="Preview">
                    </div>

                    <div class="photo-status" id="photoStatus">
                        @if($hasFoto)
                            <span class="text-success">✓ Foto saat ini</span>
                        @else
                            <span class="text-danger">⚠️ Belum ada foto</span>
                        @endif
                    </div>

                    <div class="guru-name-preview" id="previewName">{{ $guru->nama }}</div>
                    <div class="guru-mapel-preview" id="previewNip">NIP: {{ $guru->nip ?: '-' }}</div>
                    <div class="guru-mapel-preview" id="previewMapel">
                        {{ $guru->mata_pelajaran ?: 'Tidak memiliki mata pelajaran' }}
                    </div>
                    <div class="guru-mapel-preview" style="color: #1a56db; font-size: 0.7rem; margin-top: 2px;" id="previewJabatan">
                        {{ $guru->jabatan ?? 'Guru' }}
                    </div>

                    <ul class="info-list">
                        <li><i class="fas fa-user"></i> <strong>Nama</strong> wajib diisi</li>
                        <li><i class="fas fa-id-badge"></i> <strong>NIP</strong> opsional (kosongkan untuk guru honorer)</li>
                        <li><i class="fas fa-phone"></i> No HP bersifat opsional</li>
                        <li><i class="fas fa-briefcase"></i> Jabatan dapat dipilih (Guru/TU/Operator)</li>
                        <li><i class="fas fa-book"></i> Mata pelajaran bisa diisi sendiri atau dikosongkan</li>
                        <li><i class="fas fa-image"></i> Upload foto baru untuk mengganti foto lama</li>
                        <li><i class="fas fa-envelope"></i> Email dapat diubah kapan saja</li>
                        <li><i class="fas fa-key"></i> Kosongkan password jika tidak ingin mengganti</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Toggle mata pelajaran
        const toggle = document.getElementById('mapelToggle');
        const mapelContainer = document.getElementById('mapelContainer');
        const mapelInput = document.getElementById('mataPelajaranInput');
        const previewMapel = document.getElementById('previewMapel');

        function updateMapelVisibility() {
            if (toggle.checked) {
                mapelContainer.style.display = 'block';
            } else {
                mapelContainer.style.display = 'none';
                mapelInput.value = '';
                previewMapel.textContent = 'Tidak memiliki mata pelajaran';
            }
        }

        function updatePreviewMapel() {
            if (toggle.checked && mapelInput.value) {
                previewMapel.textContent = mapelInput.value;
            } else if (!toggle.checked) {
                previewMapel.textContent = 'Tidak memiliki mata pelajaran';
            } else {
                previewMapel.textContent = 'Belum diisi';
            }
        }

        if (toggle) {
            toggle.addEventListener('change', updateMapelVisibility);
            toggle.addEventListener('change', updatePreviewMapel);
        }
        
        if (mapelInput) {
            mapelInput.addEventListener('input', updatePreviewMapel);
        }

        function setMataPelajaran(value) {
            if (value) {
                mapelInput.value = value;
                updatePreviewMapel();
            }
        }

        // Preview nama
        const namaInput = document.getElementById('namaInput');
        const previewName = document.getElementById('previewName');
        if (namaInput) {
            namaInput.addEventListener('input', function() {
                previewName.textContent = this.value || 'Nama Guru';
            });
        }

        // Preview NIP
        const nipInput = document.getElementById('nipInput');
        const previewNip = document.getElementById('previewNip');
        if (nipInput) {
            nipInput.addEventListener('input', function() {
                previewNip.textContent = nipInput.value ? 'NIP: ' + nipInput.value : 'NIP: -';
            });
        }

        // Preview Jabatan
        const jabatanSelect = document.getElementById('jabatanSelect');
        const previewJabatan = document.getElementById('previewJabatan');
        if (jabatanSelect) {
            jabatanSelect.addEventListener('change', function() {
                previewJabatan.textContent = this.value || 'Guru';
            });
        }

        // Preview image
        let hasExistingPhoto = {{ $hasFoto ? 'true' : 'false' }};
        
        function previewImage(input) {
            const preview = document.getElementById('previewPhoto');
            const current = document.getElementById('currentPhoto');
            const statusEl = document.getElementById('photoStatus');

            if (input.files && input.files[0]) {
                if (input.files[0].size > 10 * 1024 * 1024) {
                    alert('Ukuran file terlalu besar! Maksimal 10MB.');
                    input.value = '';
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                    
                    if (current) {
                        current.style.display = 'none';
                    }
                    
                    statusEl.innerHTML = '<span class="text-success">✓ Foto baru siap diunggah</span>';
                    statusEl.style.color = '#0e9f6e';
                };
                
                reader.readAsDataURL(input.files[0]);
            } else {
                preview.style.display = 'none';
                
                if (current) {
                    current.style.display = 'flex';
                }
                
                if (hasExistingPhoto) {
                    statusEl.innerHTML = '<span class="text-success">✓ Foto saat ini</span>';
                    statusEl.style.color = '#6b7280';
                } else {
                    statusEl.innerHTML = '<span class="text-danger">⚠️ Belum ada foto</span>';
                    statusEl.style.color = '#ef4444';
                }
            }
        }

        // Validasi konfirmasi password
        const pwd = document.getElementById('passwordInput');
        const conf = document.getElementById('confirmInput');

        function checkMatch() {
            if (pwd.value === '') {
                conf.setCustomValidity('');
                conf.style.borderColor = '#d1d5db';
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

        // Validasi form sebelum submit
        const form = document.getElementById('editForm');
        if (form) {
            form.addEventListener('submit', function(e) {
                // Validasi nama wajib
                if (!namaInput.value.trim()) {
                    e.preventDefault();
                    alert('Nama wajib diisi!');
                    namaInput.focus();
                    return false;
                }
                
                // Validasi password jika diisi
                if (pwd.value && pwd.value.length < 6) {
                    e.preventDefault();
                    alert('Password minimal 6 karakter!');
                    pwd.focus();
                    return false;
                }
                
                if (pwd.value && pwd.value !== conf.value) {
                    e.preventDefault();
                    alert('Password dan konfirmasi password tidak cocok!');
                    pwd.focus();
                    return false;
                }
                
                return true;
            });
        }
    </script>
@endpush