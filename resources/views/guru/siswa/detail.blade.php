{{-- resources/views/guru/siswa/detail.blade.php --}}
@extends('layouts.guru')

@section('title', 'Detail Data Siswa')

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
        content: '👨‍🎓';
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
    
    /* ========== PROFILE CARD STYLES - GREEN THEME ========== */
    .profile-card {
        background: white;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        margin-bottom: 24px;
        transition: all 0.3s;
    }
    
    .profile-card:hover {
        box-shadow: 0 8px 20px rgba(26, 92, 56, 0.08);
    }
    
    .profile-header {
        background: linear-gradient(135deg, #1a5c38 0%, #22914f 100%);
        padding: 30px;
        text-align: center;
        color: white;
        position: relative;
    }
    
    .profile-avatar {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        border: 4px solid white;
        object-fit: cover;
        margin-bottom: 16px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }
    
    .profile-avatar-placeholder {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        border: 4px solid white;
        background: rgba(255,255,255,0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 16px;
    }
    
    .profile-avatar-placeholder i {
        font-size: 4rem;
        color: white;
    }
    
    .profile-name {
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 8px;
    }
    
    .profile-badge {
        display: inline-block;
        padding: 6px 16px;
        background: rgba(255,255,255,0.2);
        border-radius: 30px;
        font-size: 0.85rem;
    }
    
    /* ========== INFO SECTION STYLES ========== */
    .info-section {
        padding: 30px;
    }
    
    .info-title {
        font-size: 1.2rem;
        font-weight: 700;
        color: #1a5c38;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #d1fae5;
    }
    
    .info-title i {
        color: #22914f;
        margin-right: 10px;
    }
    
    .info-row {
        display: flex;
        padding: 12px 0;
        border-bottom: 1px solid #f1f5f9;
    }
    
    .info-label {
        width: 180px;
        font-weight: 600;
        color: #64748b;
    }
    
    .info-value {
        flex: 1;
        color: #1e293b;
        font-weight: 500;
    }
    
    /* ========== BADGE STYLES ========== */
    .badge-custom {
        display: inline-flex;
        align-items: center;
        padding: 5px 12px;
        border-radius: 30px;
        font-size: 0.7rem;
        font-weight: 600;
    }
    
    .badge-primary { background: #d1fae5; color: #065f46; }
    .badge-pink { background: #fce7f3; color: #9d174d; }
    .badge-warning { background: #fed7aa; color: #9a3412; }
    .badge-info { background: #d1fae5; color: #065f46; }
    
    /* ========== ACTION BUTTONS ========== */
    .action-buttons {
        display: flex;
        gap: 12px;
        justify-content: flex-end;
        margin-top: 24px;
        padding-top: 24px;
        border-top: 1px solid #e2e8f0;
    }
    
    .btn-action {
        padding: 10px 24px;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s;
    }
    
    .btn-action:hover {
        transform: translateY(-2px);
    }
    
    .btn-primary-action {
        background: linear-gradient(135deg, #1a5c38 0%, #22914f 100%);
        border: none;
        color: white;
    }
    
    .btn-primary-action:hover {
        background: linear-gradient(135deg, #0e3d24 0%, #1a6e3f 100%);
        color: white;
    }
    
    .btn-warning-action {
        background: #fed7aa;
        border: none;
        color: #9a3412;
    }
    
    .btn-warning-action:hover {
        background: #fdba74;
        color: #9a3412;
    }
    
    .btn-danger-action {
        background: #fee2e2;
        border: none;
        color: #991b1b;
    }
    
    .btn-danger-action:hover {
        background: #fecaca;
        color: #991b1b;
    }
    
    /* ========== INFO NOTE ========== */
    .info-note {
        background: #f0fdf4;
        border-left: 4px solid #22914f;
        padding: 12px 16px;
        border-radius: 8px;
        margin-bottom: 20px;
        color: #065f46;
    }
    
    .info-note i {
        color: #22914f;
    }
    
    /* ========== RESPONSIVE ========== */
    @media (max-width: 768px) {
        .page-header {
            padding: 20px;
        }
        
        .page-header h1 {
            font-size: 1.3rem;
        }
        
        .info-row {
            flex-direction: column;
        }
        
        .info-label {
            width: 100%;
            margin-bottom: 8px;
        }
        
        .profile-avatar,
        .profile-avatar-placeholder {
            width: 100px;
            height: 100px;
        }
        
        .profile-name {
            font-size: 1.3rem;
        }
        
        .action-buttons {
            flex-direction: column;
        }
        
        .btn-action {
            width: 100%;
            text-align: center;
        }
        
        .info-section {
            padding: 20px;
        }
    }
    
    /* ========== PRINT STYLES ========== */
    @media print {
        .page-header,
        .action-buttons,
        .btn,
        .modal,
        .info-note,
        .profile-header::before,
        .btn-action {
            display: none !important;
        }
        
        .profile-card {
            border: none;
        }
        
        .profile-header {
            background: #1a5c38 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        
        .info-title {
            color: #1a5c38 !important;
        }
        
        .main-wrapper {
            margin-left: 0 !important;
            padding: 0 !important;
        }
    }
</style>

<div>
    <!-- Header -->
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h1><i class="fas fa-id-card me-2"></i>Detail Data Siswa</h1>
                <p>Informasi lengkap data siswa</p>
            </div>
            <div>
                <a href="{{ route('guru.siswa.index') }}" class="btn btn-light">
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                </a>
            </div>
        </div>
    </div>
    
    <!-- Profile Card -->
    <div class="profile-card">
        <div class="profile-header">
            @if($siswa->foto && file_exists(public_path('uploads/siswa/' . $siswa->foto)))
                <img src="{{ asset('uploads/siswa/' . $siswa->foto) }}" 
                     class="profile-avatar" alt="Foto {{ $siswa->nama }}">
            @else
                <div class="profile-avatar-placeholder">
                    <i class="fas fa-user-graduate"></i>
                </div>
            @endif
            <h2 class="profile-name">{{ $siswa->nama }}</h2>
            <div class="profile-badge">
                <i class="fas fa-graduation-cap me-2"></i>{{ $siswa->kelas->nama_kelas ?? 'Kelas tidak tersedia' }}
            </div>
        </div>
        
        <div class="info-section">
            <!-- Info Note -->
            <div class="info-note">
                <i class="fas fa-info-circle me-2"></i>
                <small>Data lain seperti alamat, nomor telepon, dan data orang tua dikelola oleh Administrator.</small>
            </div>
            
            <!-- Informasi Siswa -->
            <div class="info-title">
                <i class="fas fa-user-circle"></i> Informasi Siswa
            </div>
            
            <div class="info-row">
                <div class="info-label">NIS</div>
                <div class="info-value">{{ $siswa->nis ?? '-' }}</div>
            </div>
            
            <div class="info-row">
                <div class="info-label">Jenis Kelamin</div>
                <div class="info-value">
                    @if($siswa->jenis_kelamin == 'L')
                        <span class="badge-custom badge-primary">
                            <i class="fas fa-mars me-1"></i> Laki-laki
                        </span>
                    @elseif($siswa->jenis_kelamin == 'P')
                        <span class="badge-custom badge-pink">
                            <i class="fas fa-venus me-1"></i> Perempuan
                        </span>
                    @else
                        -
                    @endif
                </div>
            </div>
            
            <div class="info-row">
                <div class="info-label">Kelas</div>
                <div class="info-value">
                    <span class="badge-custom badge-info">
                        <i class="fas fa-building me-1"></i> {{ $siswa->kelas->nama_kelas ?? '-' }}
                    </span>
                </div>
            </div>
            
            <!-- Informasi Akun -->
            <div class="info-title mt-4">
                <i class="fas fa-envelope"></i> Informasi Akun
            </div>
            
            <div class="info-row">
                <div class="info-label">Email</div>
                <div class="info-value">{{ $siswa->user->email ?? '-' }}</div>
            </div>
            
            <div class="info-row">
                <div class="info-label">Username</div>
                <div class="info-value">{{ $siswa->user->name ?? '-' }}</div>
            </div>
            
            <!-- Additional Info from Admin (Readonly) -->
            <div class="info-title mt-4">
                <i class="fas fa-address-card"></i> Informasi Tambahan 
                <small class="text-muted">(Dikelola Admin)</small>
            </div>
            
            <div class="info-row">
                <div class="info-label">Tempat, Tanggal Lahir</div>
                <div class="info-value">
                    @php
                        $tempatLahir = $siswa->tempat_lahir ?? '-';
                        $tanggalLahir = $siswa->tanggal_lahir ? \Carbon\Carbon::parse($siswa->tanggal_lahir)->translatedFormat('d F Y') : '-';
                    @endphp
                    {{ $tempatLahir }}, {{ $tanggalLahir }}
                </div>
            </div>
            
            <div class="info-row">
                <div class="info-label">Alamat</div>
                <div class="info-value">{{ $siswa->alamat ?: '-' }}</div>
            </div>
            
            <div class="info-row">
                <div class="info-label">Nomor Telepon</div>
                <div class="info-value">{{ $siswa->no_telp ?: '-' }}</div>
            </div>
            
            <div class="info-row">
                <div class="info-label">Nama Orang Tua/Wali</div>
                <div class="info-value">{{ $siswa->nama_orang_tua ?: '-' }}</div>
            </div>
            
            <div class="info-row">
                <div class="info-label">No. Telepon Orang Tua</div>
                <div class="info-value">{{ $siswa->no_telp_orang_tua ?: '-' }}</div>
            </div>
            
            <div class="info-row">
                <div class="info-label">Status</div>
                <div class="info-value">
                    <span class="badge-custom badge-primary">
                        <i class="fas fa-check-circle me-1"></i> Aktif
                    </span>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="action-buttons">
                <a href="{{ route('guru.siswa.index') }}" class="btn btn-secondary btn-action">
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                </a>
                <a href="{{ route('guru.siswa.edit', $siswa->id) }}" class="btn btn-warning-action btn-action">
                    <i class="fas fa-edit me-2"></i>Edit Data
                </a>
                <button onclick="confirmDelete({{ $siswa->id }}, '{{ $siswa->nama }}')" class="btn btn-danger-action btn-action">
                    <i class="fas fa-trash me-2"></i>Hapus Data
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 14px;">
            <div class="modal-header" style="border-bottom: 1px solid #e2e8f0;">
                <h5 class="modal-title" style="color: #1a5c38;">
                    <i class="fas fa-trash-alt text-danger me-2"></i>Konfirmasi Hapus
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus data siswa <strong id="deleteSiswaName" style="color: #1a5c38;"></strong>?</p>
                <div class="alert" style="background: #fee2e2; border: none; border-radius: 10px; color: #991b1b;">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <small>Tindakan ini tidak dapat dibatalkan dan akan menghapus semua data terkait siswa ini!</small>
                </div>
            </div>
            <div class="modal-footer" style="border-top: 1px solid #e2e8f0;">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius: 10px;">Batal</button>
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" style="border-radius: 10px;">
                        <i class="fas fa-trash me-1"></i> Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function confirmDelete(id, name) {
        document.getElementById('deleteSiswaName').innerText = name;
        document.getElementById('deleteForm').action = '/guru/siswa/' + id;
        
        if (typeof bootstrap !== 'undefined') {
            const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
            modal.show();
        } else {
            $('#deleteModal').modal('show');
        }
    }
    
    // SweetAlert notifications
    @if(session('success'))
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                timer: 3000,
                showConfirmButton: false,
                confirmButtonColor: '#22914f'
            });
        } else {
            alert('{{ session('success') }}');
        }
    @endif
    
    @if(session('error'))
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: '{{ session('error') }}',
                confirmButtonColor: '#22914f'
            });
        } else {
            alert('Error: {{ session('error') }}');
        }
    @endif
</script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection