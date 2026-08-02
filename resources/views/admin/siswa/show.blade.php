@extends('layouts.app')
@section('title', 'Detail Siswa')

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

    /* ===== DETAIL CARD ===== */
    .detail-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        overflow: hidden;
        margin-bottom: 20px;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
    }
    .detail-card-header {
        padding: 14px 20px;
        background: #f9fafb;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .detail-card-header h6 {
        font-size: 0.88rem;
        font-weight: 700;
        color: #111928;
        margin: 0;
    }
    .detail-card-header i { color: #1a56db; font-size: 0.85rem; }
    .detail-card-body { padding: 20px; }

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

    .photo-circle {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #1a56db;
        display: block;
        margin: 0 auto;
    }
    .photo-ph {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: linear-gradient(135deg, #eff6ff, #dbeafe);
        display: flex;
        align-items: center;
        justify-content: center;
        border: 3px solid #1a56db;
        margin: 0 auto;
    }
    .photo-ph i { font-size: 2.5rem; color: #1a56db; }

    .siswa-name {
        font-size: 1.1rem;
        font-weight: 700;
        color: #111928;
        margin: 12px 0 4px;
    }
    .siswa-kelas {
        font-size: 0.8rem;
        color: #6b7280;
        margin-bottom: 8px;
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

    /* ===== BADGES ===== */
    .bx {
        display: inline-flex;
        align-items: center;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
        white-space: nowrap;
    }
    .bx-primary { background: #dbeafe; color: #1e40af; }
    .bx-success { background: #d1fae5; color: #065f46; }
    .bx-info    { background: #cffafe; color: #155e75; }
    .bx-pink    { background: #fce7f3; color: #9d174d; }
    .bx-danger  { background: #fee2e2; color: #991b1b; }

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

    .btn-edit {
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fde68a;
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
    .btn-edit:hover { background: #fde68a; color: #78350f; }

    .btn-pdf {
        background: white;
        color: #ef4444;
        border: 1px solid #fca5a5;
        border-radius: 8px;
        padding: 8px 16px;
        font-size: 0.83rem;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        transition: background 0.2s;
    }
    .btn-pdf:hover { background: #fee2e2; }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
        .form-actions {
            justify-content: center;
        }
        .photo-circle, .photo-ph {
            width: 100px;
            height: 100px;
        }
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
            <h1><i class="fas fa-user-graduate me-2"></i>Detail Data Siswa</h1>
            <p>Informasi lengkap data siswa dan akun loginnya</p>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- ===== MAIN DETAIL ===== -->
    <div class="col-lg-8">
        <!-- Data Diri Siswa -->
        <div class="detail-card">
            <div class="detail-card-header">
                <i class="fas fa-user-graduate"></i>
                <h6>Data Diri Siswa</h6>
            </div>
            <div class="detail-card-body">
                <div class="sec-divider">Identitas</div>
                
                <div class="info-row">
                    <div class="info-label">NIS</div>
                    <div class="info-value">
                        <span class="bx bx-primary">
                            <i class="fas fa-id-card me-1"></i>{{ $siswa->nis }}
                        </span>
                    </div>
                </div>
                
                <div class="info-row">
                    <div class="info-label">Nama Lengkap</div>
                    <div class="info-value">
                        <strong>{{ $siswa->nama }}</strong>
                    </div>
                </div>
                
                <div class="info-row">
                    <div class="info-label">Jenis Kelamin</div>
                    <div class="info-value">
                        @if($siswa->jenis_kelamin == 'L')
                            <span class="bx bx-info">
                                <i class="fas fa-mars me-1"></i>Laki-laki
                            </span>
                        @else
                            <span class="bx bx-pink">
                                <i class="fas fa-venus me-1"></i>Perempuan
                            </span>
                        @endif
                    </div>
                </div>
                
                <div class="info-row">
                    <div class="info-label">Tanggal Lahir</div>
                    <div class="info-value">
                        {{ \Carbon\Carbon::parse($siswa->tanggal_lahir)->translatedFormat('d F Y') }}
                        <small class="text-muted ms-2">({{ \Carbon\Carbon::parse($siswa->tanggal_lahir)->age }} tahun)</small>
                    </div>
                </div>
                
                <div class="info-row">
                    <div class="info-label">Alamat</div>
                    <div class="info-value">
                        <i class="fas fa-map-marker-alt me-1 text-danger"></i>
                        {{ $siswa->alamat }}
                    </div>
                </div>
                
                <div class="info-row">
                    <div class="info-label">Kelas</div>
                    <div class="info-value">
                        @if($siswa->kelas)
                            <span class="bx bx-success">
                                <i class="fas fa-building me-1"></i>{{ $siswa->kelas->nama_kelas }}
                            </span>
                        @else
                            <span class="bx bx-danger">
                                <i class="fas fa-question me-1"></i>Belum ada kelas
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Akun Login -->
        <div class="detail-card">
            <div class="detail-card-header">
                <i class="fas fa-user-lock"></i>
                <h6>Akun Login Sistem</h6>
            </div>
            <div class="detail-card-body">
                <div class="info-row">
                    <div class="info-label">Email</div>
                    <div class="info-value">
                        <i class="fas fa-envelope me-1 text-primary"></i>
                        {{ $siswa->user->email ?? '-' }}
                    </div>
                </div>
                
                <div class="info-row">
                    <div class="info-label">Username</div>
                    <div class="info-value">
                        <i class="fas fa-user me-1 text-primary"></i>
                        {{ $siswa->user->name ?? '-' }}
                    </div>
                </div>
                
                <div class="info-row">
                    <div class="info-label">Role</div>
                    <div class="info-value">
                        <span class="bx bx-primary">
                            <i class="fas fa-user-shield me-1"></i>{{ ucfirst($siswa->user->role ?? 'siswa') }}
                        </span>
                    </div>
                </div>
                
                <div class="info-row">
                    <div class="info-label">Status Akun</div>
                    <div class="info-value">
                        @if($siswa->user && $siswa->user->email_verified_at)
                            <span class="bx bx-success">
                                <i class="fas fa-check-circle me-1"></i>Terverifikasi
                            </span>
                        @else
                            <span class="bx bx-danger">
                                <i class="fas fa-clock me-1"></i>Belum Terverifikasi
                            </span>
                        @endif
                    </div>
                </div>
                
                <div class="info-row">
                    <div class="info-label">Tanggal Bergabung</div>
                    <div class="info-value">
                        <i class="fas fa-calendar-alt me-1 text-primary"></i>
                        {{ $siswa->created_at ? \Carbon\Carbon::parse($siswa->created_at)->translatedFormat('d F Y H:i') : '-' }}
                    </div>
                </div>
                
                <div class="info-row">
                    <div class="info-label">Terakhir Update</div>
                    <div class="info-value">
                        <i class="fas fa-edit me-1 text-warning"></i>
                        {{ $siswa->updated_at ? \Carbon\Carbon::parse($siswa->updated_at)->translatedFormat('d F Y H:i') : '-' }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="form-actions">
            <a href="{{ route('admin.siswa.index') }}" class="btn-back">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <button onclick="downloadPDF()" class="btn-pdf">
                <i class="fas fa-file-pdf"></i> Download PDF
            </button>
            <a href="{{ route('admin.siswa.edit', $siswa->id) }}" class="btn-edit">
                <i class="fas fa-edit"></i> Edit Data
            </a>
        </div>
    </div>

    <!-- ===== SIDEBAR PROFILE ===== -->
    <div class="col-lg-4">
        <div class="profile-card">
            <div class="profile-card-header">
                <h6><i class="fas fa-id-card me-2" style="color:#1a56db;"></i>Foto Profil</h6>
            </div>
            <div class="profile-card-body">
                @php
                    $fotoPath = null;
                    if ($siswa->foto && file_exists(public_path('uploads/siswa/' . $siswa->foto))) {
                        $fotoPath = asset('uploads/siswa/' . $siswa->foto);
                    }
                @endphp

                @if($fotoPath)
                    <img src="{{ $fotoPath }}" class="photo-circle" alt="Foto {{ $siswa->nama }}">
                @else
                    <div class="photo-ph">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                @endif

                <div class="siswa-name">{{ $siswa->nama }}</div>
                <div class="siswa-kelas">
                    @if($siswa->kelas)
                        <i class="fas fa-building me-1"></i> {{ $siswa->kelas->nama_kelas }}
                    @else
                        <i class="fas fa-question me-1"></i> Belum ada kelas
                    @endif
                </div>

                <ul class="info-list">
                    <li><i class="fas fa-id-badge"></i> NIS: {{ $siswa->nis }}</li>
                    <li><i class="fas fa-calendar"></i> Lahir: {{ \Carbon\Carbon::parse($siswa->tanggal_lahir)->translatedFormat('d F Y') }}</li>
                    <li><i class="fas fa-map-marker-alt"></i> Alamat: {{ Str::limit($siswa->alamat, 50) }}</li>
                    <li><i class="fas fa-envelope"></i> Email: {{ $siswa->user->email ?? '-' }}</li>
                    <li><i class="fas fa-clock"></i> Bergabung: {{ $siswa->created_at ? $siswa->created_at->format('d/m/Y') : '-' }}</li>
                </ul>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function downloadPDF() {
        window.location.href = "{{ route('admin.siswa.pdf') }}";
    }
</script>
@endpush
@endsection