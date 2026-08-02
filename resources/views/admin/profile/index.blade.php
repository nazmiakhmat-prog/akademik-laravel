@extends('layouts.app')

@section('title', 'Profil Saya')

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
    .profile-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        overflow: hidden;
        margin-bottom: 20px;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
    }
    .profile-card-header {
        padding: 14px 20px;
        background: #f9fafb;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .profile-card-header h6 {
        font-size: 0.88rem;
        font-weight: 700;
        color: #111928;
        margin: 0;
    }
    .profile-card-header i { color: #1a56db; font-size: 0.85rem; }
    .profile-card-body { padding: 20px; }

    /* ===== AVATAR ===== */
    .avatar-wrapper {
        text-align: center;
        padding: 12px 0;
    }
    .avatar-large {
        width: 130px;
        height: 130px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #1a56db;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .avatar-placeholder {
        width: 130px;
        height: 130px;
        border-radius: 50%;
        background: linear-gradient(135deg, #eff6ff, #dbeafe);
        display: flex;
        align-items: center;
        justify-content: center;
        border: 3px solid #1a56db;
        margin: 0 auto;
    }
    .avatar-placeholder i {
        font-size: 3rem;
        color: #1a56db;
    }
    .avatar-name {
        font-size: 1.1rem;
        font-weight: 700;
        color: #111928;
        margin: 12px 0 4px;
    }
    .avatar-role {
        font-size: 0.78rem;
        color: #6b7280;
        margin-bottom: 8px;
    }
    .avatar-joined {
        font-size: 0.73rem;
        color: #9ca3af;
    }

    /* ===== INFO ROW ===== */
    .info-row {
        display: flex;
        padding: 10px 0;
        border-bottom: 1px solid #f3f4f6;
    }
    .info-row:last-child {
        border-bottom: none;
    }
    .info-label {
        width: 130px;
        font-size: 0.78rem;
        font-weight: 600;
        color: #6b7280;
    }
    .info-value {
        flex: 1;
        font-size: 0.85rem;
        color: #374151;
    }

    /* ===== BADGES ===== */
    .badge-status {
        display: inline-flex;
        align-items: center;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
    }
    .badge-active {
        background: #d1fae5;
        color: #065f46;
    }
    .badge-inactive {
        background: #fee2e2;
        color: #991b1b;
    }
    .badge-admin {
        background: #dbeafe;
        color: #1e40af;
    }

    /* ===== ACTION BUTTONS ===== */
    .action-buttons {
        display: flex;
        gap: 10px;
        justify-content: flex-end;
        margin-top: 20px;
        padding-top: 16px;
        border-top: 1px solid #e5e7eb;
    }
    .btn-edit {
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
        text-decoration: none;
        transition: opacity 0.2s, transform 0.2s;
    }
    .btn-edit:hover {
        opacity: 0.9;
        transform: translateY(-1px);
        color: white;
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

    /* ===== SEC DIVIDER ===== */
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
        .info-row {
            flex-direction: column;
            padding: 8px 0;
        }
        .info-label {
            width: 100%;
            margin-bottom: 4px;
        }
        .info-value {
            width: 100%;
        }
        .avatar-large, .avatar-placeholder {
            width: 100px;
            height: 100px;
        }
        .avatar-placeholder i {
            font-size: 2.2rem;
        }
    }
</style>

<!-- Back Link -->
<a href="{{ route('admin.dashboard') }}" class="back-link">
    <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
</a>

<!-- Page Header -->
<div class="page-header">
    <h4><i class="fas fa-user-circle me-2" style="color:#1a56db;"></i>Profil Saya</h4>
    <p>Informasi lengkap akun administrator Anda</p>
</div>

<div class="row g-3">
    <!-- Kolom Foto Profil (Sidebar) -->
    <div class="col-lg-4">
        <div class="profile-card">
            <div class="profile-card-header">
                <i class="fas fa-camera"></i>
                <h6>Foto Profil</h6>
            </div>
            <div class="profile-card-body">
                @php
                    $user = auth()->user();
                    $fotoPath = null;
                    
                    if ($user && $user->foto) {
                        if (Storage::disk('public')->exists($user->foto)) {
                            $fotoPath = asset('storage/' . $user->foto);
                        } elseif (file_exists(public_path('uploads/admin/' . $user->foto))) {
                            $fotoPath = asset('uploads/admin/' . $user->foto);
                        } elseif (file_exists(public_path('uploads/' . $user->foto))) {
                            $fotoPath = asset('uploads/' . $user->foto);
                        } elseif (filter_var($user->foto, FILTER_VALIDATE_URL)) {
                            $fotoPath = $user->foto;
                        }
                    }
                @endphp

                <div class="avatar-wrapper">
                    @if($fotoPath)
                        <img src="{{ $fotoPath }}" class="avatar-large" alt="Foto {{ $user->name }}">
                    @else
                        <div class="avatar-placeholder">
                            <i class="fas fa-user-shield"></i>
                        </div>
                    @endif
                    <div class="avatar-name">{{ $user->name ?? 'Administrator' }}</div>
                    <div class="avatar-role">
                        <span class="badge-status badge-admin">Administrator</span>
                    </div>
                    <div class="avatar-joined">
                        <i class="fas fa-calendar-alt me-1"></i>
                        Bergabung: {{ $user->created_at ? $user->created_at->format('d F Y') : '-' }}
                    </div>
                </div>

                <div class="info-list">
                    <li><i class="fas fa-shield-alt"></i> Anda memiliki akses penuh sebagai administrator</li>
                    <li><i class="fas fa-edit"></i> Klik tombol Edit Profil untuk mengubah data</li>
                    <li><i class="fas fa-image"></i> Upload foto baru untuk memperbarui tampilan</li>
                    <li><i class="fas fa-lock"></i> Data password dapat diubah di halaman Edit Profil</li>
                </div>
            </div>
        </div>
    </div>

    <!-- Kolom Informasi Detail -->
    <div class="col-lg-8">
        <!-- Informasi Akun -->
        <div class="profile-card">
            <div class="profile-card-header">
                <i class="fas fa-laptop"></i>
                <h6>Informasi Akun</h6>
            </div>
            <div class="profile-card-body">
                <div class="info-row">
                    <div class="info-label">Username</div>
                    <div class="info-value">{{ $user->name ?? '-' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Email</div>
                    <div class="info-value">
                        {{ $user->email ?? '-' }}
                        @if($user->email_verified_at)
                            <span class="badge-status badge-active ms-2">
                                <i class="fas fa-check-circle me-1"></i> Terverifikasi
                            </span>
                        @else
                            <span class="badge-status badge-inactive ms-2">
                                <i class="fas fa-clock me-1"></i> Belum Terverifikasi
                            </span>
                        @endif
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label">Role</div>
                    <div class="info-value">
                        <span class="badge-status badge-admin">
                            <i class="fas fa-user-shield me-1"></i> Administrator
                        </span>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label">Status Akun</div>
                    <div class="info-value">
                        <span class="badge-status badge-active">
                            <i class="fas fa-circle me-1" style="font-size: 8px;"></i> Aktif
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Informasi Pribadi (jika ada relasi admin) -->
        @if(isset($admin) && $admin)
        <div class="profile-card">
            <div class="profile-card-header">
                <i class="fas fa-address-card"></i>
                <h6>Informasi Pribadi</h6>
            </div>
            <div class="profile-card-body">
                <div class="info-row">
                    <div class="info-label">Nama Lengkap</div>
                    <div class="info-value">{{ $admin->nama ?? '-' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Jenis Kelamin</div>
                    <div class="info-value">
                        @if(($admin->jenis_kelamin ?? '') == 'L')
                            <i class="fas fa-mars text-primary me-1"></i> Laki-laki
                        @elseif(($admin->jenis_kelamin ?? '') == 'P')
                            <i class="fas fa-venus text-danger me-1"></i> Perempuan
                        @else
                            -
                        @endif
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label">Tanggal Lahir</div>
                    <div class="info-value">
                        {{ isset($admin->tanggal_lahir) && $admin->tanggal_lahir ? \Carbon\Carbon::parse($admin->tanggal_lahir)->translatedFormat('d F Y') : '-' }}
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label">No. Telepon</div>
                    <div class="info-value">
                        @if($admin->no_hp ?? '')
                            <i class="fas fa-phone me-1 text-success"></i> {{ $admin->no_hp }}
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label">Alamat</div>
                    <div class="info-value">
                        @if($admin->alamat ?? '')
                            <i class="fas fa-map-marker-alt me-1 text-danger"></i> {{ $admin->alamat }}
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Tombol Aksi -->
        <div class="action-buttons">
            <a href="{{ route('admin.dashboard') }}" class="btn-back">
                <i class="fas fa-arrow-left"></i> Dashboard
            </a>
            <a href="{{ route('admin.profile.edit') }}" class="btn-edit">
                <i class="fas fa-edit"></i> Edit Profil
            </a>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Additional styles untuk konsistensi */
    .text-primary { color: #1a56db !important; }
    .text-success { color: #0e9f6e !important; }
    .text-danger { color: #ef4444 !important; }
</style>
@endpush