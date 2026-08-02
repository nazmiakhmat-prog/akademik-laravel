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

    /* ===== DROPDOWN COMBOBOX ===== */
    .combobox-wrapper {
        position: relative;
    }
    
    .combobox-wrapper .form-control {
        padding-right: 35px;
        width: 100%;
    }
    
    .combobox-wrapper .combobox-toggle {
        position: absolute;
        right: 8px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #6b7280;
        cursor: pointer;
        padding: 0 4px;
        font-size: 0.7rem;
    }
    
    .combobox-wrapper .combobox-toggle:hover {
        color: #2563eb;
    }
    
    .combobox-dropdown {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: white;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        max-height: 200px;
        overflow-y: auto;
        z-index: 1000;
        display: none;
        margin-top: 2px;
    }
    
    .combobox-dropdown.show {
        display: block;
    }
    
    .combobox-dropdown .combobox-item {
        padding: 8px 12px;
        cursor: pointer;
        font-size: 0.82rem;
        color: #374151;
        transition: background 0.2s;
        border-bottom: 1px solid #f3f4f6;
    }
    
    .combobox-dropdown .combobox-item:last-child {
        border-bottom: none;
    }
    
    .combobox-dropdown .combobox-item:hover {
        background: #f3f4f6;
        color: #2563eb;
    }
    
    .combobox-dropdown .combobox-item.active {
        background: #dbeafe;
        color: #2563eb;
    }
    
    .combobox-dropdown .combobox-item .sub-text {
        font-size: 0.7rem;
        color: #6b7280;
        display: block;
        margin-top: 2px;
    }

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

    /* Hidden select untuk form submission */
    .hidden-select {
        display: none;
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

    /* ===== FORMULA CARD ===== */
    .formula-card {
        background: #eff6ff;
        border-radius: 12px;
        padding: 16px;
        margin-top: 20px;
        text-align: left;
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
    .bx-info { background: #cffafe; color: #155e75; }

    @media (max-width: 768px) {
        .form-actions { justify-content: center; }
        .page-header { padding: 20px; }
        .page-header h1 { font-size: 1.3rem; }
        .combobox-dropdown { max-height: 150px; }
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
            <h1><i class="fas fa-plus-circle me-2"></i>Tambah Nilai Siswa</h1>
            <p>Isi form berikut untuk menambahkan data nilai siswa</p>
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

                        <!-- SISWA - Combobox dengan input manual -->
                        <div class="col-md-6">
                            <label class="form-label req">Siswa</label>
                            <div class="combobox-wrapper">
                                <input type="text" 
                                       id="siswaInput" 
                                       class="form-control @error('siswa_id') is-invalid @enderror"
                                       placeholder="Ketik nama atau NIS siswa..."
                                       autocomplete="off"
                                       value="{{ old('siswa_nama', '') }}">
                                <button type="button" class="combobox-toggle" onclick="toggleCombobox('siswaDropdown')">
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                                <div class="combobox-dropdown" id="siswaDropdown"></div>
                            </div>
                            <input type="hidden" name="siswa_id" id="siswaId" value="{{ old('siswa_id') }}">
                            <input type="hidden" name="siswa_nama" id="siswaNama" value="{{ old('siswa_nama', '') }}">
                            <div class="form-hint">Ketik nama atau pilih dari dropdown</div>
                            @error('siswa_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <!-- MATA PELAJARAN - Combobox dengan input manual -->
                        <div class="col-md-6">
                            <label class="form-label req">Mata Pelajaran</label>
                            <div class="combobox-wrapper">
                                <input type="text" 
                                       id="mapelInput" 
                                       class="form-control @error('mata_pelajaran_id') is-invalid @enderror"
                                       placeholder="Ketik nama mata pelajaran..."
                                       autocomplete="off"
                                       value="{{ old('mapel_nama', '') }}">
                                <button type="button" class="combobox-toggle" onclick="toggleCombobox('mapelDropdown')">
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                                <div class="combobox-dropdown" id="mapelDropdown"></div>
                            </div>
                            <input type="hidden" name="mata_pelajaran_id" id="mapelId" value="{{ old('mata_pelajaran_id') }}">
                            <input type="hidden" name="mapel_nama" id="mapelNama" value="{{ old('mapel_nama', '') }}">
                            <div class="form-hint">Ketik nama atau pilih dari dropdown</div>
                            @error('mata_pelajaran_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <!-- SEMESTER -->
                        <div class="col-md-6">
                            <label class="form-label req">Semester</label>
                            <select name="semester" class="form-select @error('semester') is-invalid @enderror" required>
                                <option value="">Pilih Semester</option>
                                <option value="Ganjil" {{ old('semester') == 'Ganjil' ? 'selected' : '' }}>Semester Ganjil</option>
                                <option value="Genap" {{ old('semester') == 'Genap' ? 'selected' : '' }}>Semester Genap</option>
                            </select>
                            @error('semester')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <!-- TAHUN AJARAN - Combobox dengan input manual -->
                        <div class="col-md-6">
                            <label class="form-label req">Tahun Ajaran</label>
                            <div class="combobox-wrapper">
                                <input type="text" 
                                       id="tahunInput" 
                                       class="form-control @error('tahun_ajaran') is-invalid @enderror"
                                       placeholder="Contoh: 2024/2025"
                                       autocomplete="off"
                                       value="{{ old('tahun_ajaran', date('Y') . '/' . (date('Y') + 1)) }}">
                                <button type="button" class="combobox-toggle" onclick="toggleCombobox('tahunDropdown')">
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                                <div class="combobox-dropdown" id="tahunDropdown"></div>
                            </div>
                            <input type="hidden" name="tahun_ajaran" id="tahunAjaran" value="{{ old('tahun_ajaran', date('Y') . '/' . (date('Y') + 1)) }}">
                            <div class="form-hint">Ketik atau pilih dari dropdown</div>
                            @error('tahun_ajaran')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <!-- KOMPONEN NILAI SESUAI INDEX -->
                        <div class="col-md-3">
                            <label class="form-label req">Kehadiran</label>
                            <input type="number" name="kehadiran" id="kehadiran"
                                   class="form-control @error('kehadiran') is-invalid @enderror"
                                   value="{{ old('kehadiran') }}" step="0.01" min="0" max="100" required>
                            <div class="form-hint">Bobot 10%</div>
                            @error('kehadiran')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-3">
                            <label class="form-label req">Tugas</label>
                            <input type="number" name="tugas" id="tugas"
                                   class="form-control @error('tugas') is-invalid @enderror"
                                   value="{{ old('tugas') }}" step="0.01" min="0" max="100" required>
                            <div class="form-hint">Bobot 20%</div>
                            @error('tugas')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-3">
                            <label class="form-label req">Nilai UTS</label>
                            <input type="number" name="nilai_uts" id="nilaiUts"
                                   class="form-control @error('nilai_uts') is-invalid @enderror"
                                   value="{{ old('nilai_uts') }}" step="0.01" min="0" max="100" required>
                            <div class="form-hint">Bobot 30%</div>
                            @error('nilai_uts')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-3">
                            <label class="form-label req">Nilai UAS</label>
                            <input type="number" name="nilai_uas" id="nilaiUas"
                                   class="form-control @error('nilai_uas') is-invalid @enderror"
                                   value="{{ old('nilai_uas') }}" step="0.01" min="0" max="100" required>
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
                <button type="reset" class="btn-reset" onclick="resetForm()">
                    <i class="fas fa-undo"></i> Reset
                </button>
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
                <h6><i class="fas fa-info-circle me-2" style="color:#1a56db;"></i>Informasi Perhitungan</h6>
            </div>
            <div class="info-sidebar-body">
                <div class="info-icon">
                    <i class="fas fa-calculator"></i>
                </div>

                <div class="formula-card">
                    <small class="text-muted fw-bold">Rumus Nilai Akhir:</small>
                    <p class="mb-1 mt-2">
                        <span class="bx bx-primary">10% Kehadiran</span><br>
                        <span class="bx bx-info">20% Tugas</span><br>
                        <span class="bx bx-warning">30% UTS</span><br>
                        <span class="bx bx-success">40% UAS</span>
                    </p>
                    <hr>
                    <small class="text-muted fw-bold">Keterangan Kelulusan:</small>
                    <p class="mb-0 mt-2">
                        ✅ Nilai ≥ 75 = <strong class="text-success">Tuntas</strong><br>
                        ❌ Nilai < 75 = <strong class="text-danger">Tidak Tuntas</strong>
                    </p>
                </div>

                <ul class="info-list">
                    <li><i class="fas fa-chart-line"></i> Nilai akhir dihitung otomatis</li>
                    <li><i class="fas fa-percent"></i> Bobot: Kehadiran 10%, Tugas 20%, UTS 30%, UAS 40%</li>
                    <li><i class="fas fa-flag-checkered"></i> Minimal tuntas: 75</li>
                    <li><i class="fas fa-ban"></i> Nilai maksimal 100, minimal 0</li>
                </ul>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // ===== DATA DARI SERVER (DIPROSES DI PHP) =====
    var siswaData = {!! json_encode(
        isset($siswa) && $siswa->count() > 0 
        ? $siswa->map(function($s) {
            return [
                'id' => $s->id,
                'label' => $s->nama . ' (' . $s->nis . ')',
                'nis' => $s->nis,
                'nama' => $s->nama,
                'kelas' => isset($s->kelas) ? $s->kelas->nama_kelas : '-'
            ];
        })->values()->toArray()
        : []
    ) !!};
    
    var mapelData = {!! json_encode(
        isset($mapel) && $mapel->count() > 0 
        ? $mapel->map(function($m) {
            return [
                'id' => $m->id,
                'label' => $m->nama_mapel,
                'nama' => $m->nama_mapel
            ];
        })->values()->toArray()
        : []
    ) !!};
    
    // Generate tahun data
    var tahunData = [];
    var currentYear = new Date().getFullYear();
    for (var year = currentYear - 10; year <= currentYear + 5; year++) {
        tahunData.push(year + '/' + (year + 1));
    }

    // ===== COMBOBOX FUNCTIONS =====
    function toggleCombobox(dropdownId) {
        var dropdown = document.getElementById(dropdownId);
        var isOpen = dropdown.classList.contains('show');
        
        // Close all dropdowns
        document.querySelectorAll('.combobox-dropdown').forEach(function(el) {
            el.classList.remove('show');
        });
        
        if (!isOpen) {
            dropdown.classList.add('show');
            populateDropdown(dropdownId);
        }
    }
    
    function populateDropdown(dropdownId) {
        var dropdown = document.getElementById(dropdownId);
        var items = [];
        var currentValue = '';
        var isSiswa = false;
        var isMapel = false;
        var isTahun = false;
        
        if (dropdownId === 'siswaDropdown') {
            items = siswaData;
            currentValue = document.getElementById('siswaInput').value.toLowerCase();
            isSiswa = true;
        } else if (dropdownId === 'mapelDropdown') {
            items = mapelData;
            currentValue = document.getElementById('mapelInput').value.toLowerCase();
            isMapel = true;
        } else if (dropdownId === 'tahunDropdown') {
            items = tahunData.map(function(t) { return { id: t, label: t, nama: t }; });
            currentValue = document.getElementById('tahunInput').value;
            isTahun = true;
        }
        
        // Filter items based on input
        var filteredItems = items;
        if (currentValue && currentValue.length > 0) {
            filteredItems = items.filter(function(item) {
                return item.label.toLowerCase().includes(currentValue);
            });
        }
        
        dropdown.innerHTML = '';
        
        if (filteredItems.length === 0) {
            var div = document.createElement('div');
            div.className = 'combobox-item';
            div.textContent = 'Tidak ada data ditemukan';
            div.style.color = '#9ca3af';
            div.style.cursor = 'default';
            dropdown.appendChild(div);
        } else {
            filteredItems.forEach(function(item) {
                var div = document.createElement('div');
                div.className = 'combobox-item';
                
                if (isSiswa) {
                    div.innerHTML = item.nama + ' <span style="font-size:0.7rem;color:#6b7280;">(' + item.nis + ')</span>';
                    if (item.kelas && item.kelas !== '-') {
                        div.innerHTML += ' <span style="font-size:0.65rem;color:#9ca3af;">- ' + item.kelas + '</span>';
                    }
                    div.onclick = function() {
                        selectSiswa(item.id, item.nama);
                    };
                } else if (isMapel) {
                    div.textContent = item.nama;
                    div.onclick = function() {
                        selectMapel(item.id, item.nama);
                    };
                } else if (isTahun) {
                    div.textContent = item.nama;
                    div.onclick = function() {
                        selectTahun(item.nama);
                    };
                }
                
                dropdown.appendChild(div);
            });
        }
    }
    
    // ===== SELECT FUNCTIONS =====
    function selectSiswa(id, nama) {
        document.getElementById('siswaId').value = id;
        document.getElementById('siswaNama').value = nama;
        document.getElementById('siswaInput').value = nama;
        document.getElementById('siswaDropdown').classList.remove('show');
    }
    
    function selectMapel(id, nama) {
        document.getElementById('mapelId').value = id;
        document.getElementById('mapelNama').value = nama;
        document.getElementById('mapelInput').value = nama;
        document.getElementById('mapelDropdown').classList.remove('show');
    }
    
    function selectTahun(tahun) {
        document.getElementById('tahunAjaran').value = tahun;
        document.getElementById('tahunInput').value = tahun;
        document.getElementById('tahunDropdown').classList.remove('show');
    }
    
    // ===== INPUT EVENT LISTENERS =====
    // Siswa input
    document.getElementById('siswaInput').addEventListener('input', function() {
        var val = this.value.trim();
        if (val === '') {
            document.getElementById('siswaId').value = '';
            document.getElementById('siswaNama').value = '';
        } else {
            // Check if exact match exists
            var match = null;
            for (var i = 0; i < siswaData.length; i++) {
                if (siswaData[i].nama.toLowerCase() === val.toLowerCase() || siswaData[i].nis === val) {
                    match = siswaData[i];
                    break;
                }
            }
            if (match) {
                document.getElementById('siswaId').value = match.id;
                document.getElementById('siswaNama').value = match.nama;
            } else {
                // Allow custom input
                document.getElementById('siswaId').value = '';
                document.getElementById('siswaNama').value = val;
            }
        }
        // Show dropdown with filtered items
        var dropdown = document.getElementById('siswaDropdown');
        if (val.length > 0) {
            dropdown.classList.add('show');
            populateDropdown('siswaDropdown');
        } else {
            dropdown.classList.remove('show');
        }
    });
    
    // Mapel input
    document.getElementById('mapelInput').addEventListener('input', function() {
        var val = this.value.trim();
        if (val === '') {
            document.getElementById('mapelId').value = '';
            document.getElementById('mapelNama').value = '';
        } else {
            var match = null;
            for (var i = 0; i < mapelData.length; i++) {
                if (mapelData[i].nama.toLowerCase() === val.toLowerCase()) {
                    match = mapelData[i];
                    break;
                }
            }
            if (match) {
                document.getElementById('mapelId').value = match.id;
                document.getElementById('mapelNama').value = match.nama;
            } else {
                document.getElementById('mapelId').value = '';
                document.getElementById('mapelNama').value = val;
            }
        }
        var dropdown = document.getElementById('mapelDropdown');
        if (val.length > 0) {
            dropdown.classList.add('show');
            populateDropdown('mapelDropdown');
        } else {
            dropdown.classList.remove('show');
        }
    });
    
    // Tahun input
    document.getElementById('tahunInput').addEventListener('input', function() {
        var val = this.value.trim();
        document.getElementById('tahunAjaran').value = val;
        var dropdown = document.getElementById('tahunDropdown');
        if (val.length > 0) {
            dropdown.classList.add('show');
            populateDropdown('tahunDropdown');
        } else {
            dropdown.classList.remove('show');
        }
    });
    
    // ===== CLOSE DROPDOWNS ON CLICK OUTSIDE =====
    document.addEventListener('click', function(event) {
        document.querySelectorAll('.combobox-wrapper').forEach(function(wrapper) {
            if (!wrapper.contains(event.target)) {
                var dropdown = wrapper.querySelector('.combobox-dropdown');
                if (dropdown) {
                    dropdown.classList.remove('show');
                }
            }
        });
    });
    
    // ===== ENTER KEY TO SUBMIT =====
    document.querySelectorAll('.combobox-wrapper input').forEach(function(input) {
        input.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                var dropdown = this.parentElement.querySelector('.combobox-dropdown');
                var firstItem = dropdown.querySelector('.combobox-item');
                if (firstItem && !firstItem.textContent.includes('Tidak ada data')) {
                    firstItem.click();
                }
                e.preventDefault();
            }
        });
    });
    
    // ===== RESET FORM =====
    function resetForm() {
        document.getElementById('nilaiForm').reset();
        document.getElementById('siswaId').value = '';
        document.getElementById('siswaNama').value = '';
        document.getElementById('mapelId').value = '';
        document.getElementById('mapelNama').value = '';
        document.getElementById('siswaInput').value = '';
        document.getElementById('mapelInput').value = '';
        // Reset tahun ke default
        var defaultTahun = new Date().getFullYear() + '/' + (new Date().getFullYear() + 1);
        document.getElementById('tahunAjaran').value = defaultTahun;
        document.getElementById('tahunInput').value = defaultTahun;
        
        // Close all dropdowns
        document.querySelectorAll('.combobox-dropdown').forEach(function(el) {
            el.classList.remove('show');
        });
        
        // Reset nilai inputs
        document.querySelectorAll('input[type="number"]').forEach(function(input) {
            input.value = '';
        });
    }
    
    // ===== VALIDASI NILAI =====
    var nilaiInputs = document.querySelectorAll('input[type="number"][name^="nilai_"], input[type="number"][name="kehadiran"], input[type="number"][name="tugas"]');
    nilaiInputs.forEach(function(input) {
        input.addEventListener('change', function() {
            var value = parseFloat(this.value);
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
    
    // ===== INITIALIZE DROPDOWNS =====
    // Populate tahun dropdown on focus
    document.getElementById('tahunInput').addEventListener('focus', function() {
        var dropdown = document.getElementById('tahunDropdown');
        dropdown.classList.add('show');
        populateDropdown('tahunDropdown');
    });
    
    // Initialize with default tahun
    var defaultTahun = new Date().getFullYear() + '/' + (new Date().getFullYear() + 1);
    if (!document.getElementById('tahunAjaran').value) {
        document.getElementById('tahunAjaran').value = defaultTahun;
        document.getElementById('tahunInput').value = defaultTahun;
    }
</script>
@endpush
@endsection