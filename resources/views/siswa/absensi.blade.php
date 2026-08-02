@extends('layouts.siswa')

@section('title', 'Riwayat Absensi - Sistem Informasi Akademik')

@section('content')
<div class="container-fluid px-0">
    <!-- Header Section -->
    <div class="row mb-4" data-aos="fade-up">
        <div class="col-12">
            <div class="page-header">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                    <div>
                        <h4 class="mb-1 fw-bold text-dark">
                            <i class="fas fa-calendar-check text-primary me-2"></i>Riwayat Absensi
                        </h4>
                        <p class="text-muted mb-0">Lihat riwayat kehadiran Anda</p>
                    </div>
                    <div class="breadcrumb-custom">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('siswa.dashboard') }}" class="text-decoration-none">
                                        <i class="fas fa-home"></i> Dashboard
                                    </a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    <i class="fas fa-calendar-check"></i> Absensi
                                </li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Informasi Siswa -->
    <div class="row mb-4" data-aos="fade-up" data-aos-delay="50">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 bg-primary bg-opacity-10">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                        <div>
                            <small class="text-muted">Nama Siswa</small>
                            <h5 class="mb-0 fw-bold">{{ $siswa->nama }}</h5>
                        </div>
                        <div>
                            <small class="text-muted">NIS</small>
                            <h5 class="mb-0 fw-bold">{{ $siswa->nis }}</h5>
                        </div>
                        <div>
                            <small class="text-muted">Kelas</small>
                            <h5 class="mb-0 fw-bold">{{ $siswa->kelas->nama_kelas ?? '-' }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4" data-aos="fade-up" data-aos-delay="100">
        <div class="col-md-2 col-6 mb-3 mb-md-0">
            <div class="card stat-card border-0 shadow-lg rounded-4">
                <div class="card-body p-3 text-center">
                    <div class="stat-icon bg-primary bg-opacity-10 rounded-circle p-2 d-inline-block mb-2">
                        <i class="fas fa-calendar-alt fa-2x text-primary"></i>
                    </div>
                    <h3 class="mb-0 fw-bold">{{ $absensi->total() }}</h3>
                    <small class="text-muted">Total Hari</small>
                </div>
            </div>
        </div>
        
        <div class="col-md-2 col-6 mb-3 mb-md-0">
            <div class="card stat-card border-0 shadow-lg rounded-4">
                <div class="card-body p-3 text-center">
                    <div class="stat-icon bg-success bg-opacity-10 rounded-circle p-2 d-inline-block mb-2">
                        <i class="fas fa-check-circle fa-2x text-success"></i>
                    </div>
                    <h3 class="mb-0 fw-bold text-success">{{ $statistik['hadir'] }}</h3>
                    <small class="text-muted">Hadir</small>
                </div>
            </div>
        </div>
        
        <div class="col-md-2 col-6 mb-3 mb-md-0">
            <div class="card stat-card border-0 shadow-lg rounded-4">
                <div class="card-body p-3 text-center">
                    <div class="stat-icon bg-warning bg-opacity-10 rounded-circle p-2 d-inline-block mb-2">
                        <i class="fas fa-notes-medical fa-2x text-warning"></i>
                    </div>
                    <h3 class="mb-0 fw-bold text-warning">{{ $statistik['sakit'] }}</h3>
                    <small class="text-muted">Sakit</small>
                </div>
            </div>
        </div>
        
        <div class="col-md-2 col-6 mb-3 mb-md-0">
            <div class="card stat-card border-0 shadow-lg rounded-4">
                <div class="card-body p-3 text-center">
                    <div class="stat-icon bg-info bg-opacity-10 rounded-circle p-2 d-inline-block mb-2">
                        <i class="fas fa-user-check fa-2x text-info"></i>
                    </div>
                    <h3 class="mb-0 fw-bold text-info">{{ $statistik['izin'] }}</h3>
                    <small class="text-muted">Izin</small>
                </div>
            </div>
        </div>
        
        <div class="col-md-2 col-6 mb-3 mb-md-0">
            <div class="card stat-card border-0 shadow-lg rounded-4">
                <div class="card-body p-3 text-center">
                    <div class="stat-icon bg-danger bg-opacity-10 rounded-circle p-2 d-inline-block mb-2">
                        <i class="fas fa-times-circle fa-2x text-danger"></i>
                    </div>
                    <h3 class="mb-0 fw-bold text-danger">{{ $statistik['alpha'] }}</h3>
                    <small class="text-muted">Alpha</small>
                </div>
            </div>
        </div>
        
        <div class="col-md-2 col-6">
            <div class="card stat-card border-0 shadow-lg rounded-4">
                <div class="card-body p-3 text-center">
                    <div class="stat-icon bg-danger bg-opacity-10 rounded-circle p-2 d-inline-block mb-2">
                        <i class="fas fa-clock fa-2x text-danger"></i>
                    </div>
                    <h3 class="mb-0 fw-bold text-danger">{{ $statistik['terlambat'] ?? 0 }}</h3>
                    <small class="text-muted">Terlambat</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Persentase Kehadiran -->
    <div class="row mb-4" data-aos="fade-up" data-aos-delay="200">
        <div class="col-12">
            <div class="card border-0 shadow-lg rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h6 class="fw-bold mb-0">
                            <i class="fas fa-chart-pie text-primary me-2"></i>Persentase Kehadiran
                        </h6>
                        <span class="badge bg-primary bg-gradient px-3 py-2 rounded-pill">
                            {{ $persentase ?? 0 }}%
                        </span>
                    </div>
                    <div class="progress" style="height: 12px; border-radius: 10px;">
                        <div class="progress-bar bg-success" role="progressbar" 
                             style="width: {{ $persentase ?? 0 }}%; border-radius: 10px;" 
                             aria-valuenow="{{ $persentase ?? 0 }}" 
                             aria-valuemin="0" 
                             aria-valuemax="100">
                        </div>
                    </div>
                    <div class="row mt-3 text-center">
                        <div class="col-6">
                            <small class="text-muted">Total Kehadiran</small>
                            <h6 class="mb-0 text-success">{{ ($statistik['hadir'] + $statistik['sakit'] + $statistik['izin']) }} / {{ $absensi->total() }}</h6>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Target Minimal</small>
                            <h6 class="mb-0 text-warning">85%</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Absensi -->
    <div class="row" data-aos="fade-up" data-aos-delay="300">
        <div class="col-12">
            <div class="card border-0 shadow-lg rounded-4">
                <div class="card-header bg-transparent border-0 pt-4 px-4">
                    <div class="d-flex align-items-center gap-3">
                        <div class="icon-box bg-primary bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-table-list text-primary fs-4"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 fw-bold">Detail Riwayat Absensi</h5>
                            <p class="text-muted small mb-0">Data kehadiran selama periode pembelajaran</p>
                        </div>
                    </div>
                </div>
                <div class="card-body p-4">
                    @if($absensi->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle" id="absensiTable">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="border-0 rounded-start">No</th>
                                        <th class="border-0">Tanggal</th>
                                        <th class="border-0">Hari</th>
                                        <th class="border-0">Status</th>
                                        <th class="border-0 rounded-end">Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($absensi as $index => $item)
                                        @php
                                            $statusClass = [
                                                'hadir' => 'success',
                                                'sakit' => 'warning',
                                                'izin' => 'info',
                                                'alpha' => 'danger',
                                                'terlambat' => 'danger'
                                            ][$item->status] ?? 'secondary';
                                            
                                            $statusIcon = [
                                                'hadir' => 'check-circle',
                                                'sakit' => 'notes-medical',
                                                'izin' => 'user-check',
                                                'alpha' => 'times-circle',
                                                'terlambat' => 'clock'
                                            ][$item->status] ?? 'question-circle';
                                            
                                            $hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'][date('w', strtotime($item->tanggal))];
                                        @endphp
                                        <tr>
                                            <td>{{ $absensi->firstItem() + $index }}</td>
                                            <td>
                                                <strong>{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</strong>
                                                <br>
                                                <small class="text-muted">{{ $hari }}</small>
                                            </td>
                                            <td>{{ $item->jam_ke ?? '-' }}</td>
                                            <td>
                                                <span class="badge bg-{{ $statusClass }} bg-gradient px-3 py-2 rounded-pill">
                                                    <i class="fas fa-{{ $statusIcon }} me-1"></i>
                                                    {{ ucfirst($item->status) }}
                                                </span>
                                            </td>
                                            <td>{{ $item->keterangan ?? '-' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Pagination -->
                        <div class="d-flex justify-content-center mt-4">
                            {{ $absensi->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <div class="empty-state">
                                <i class="fas fa-calendar-times fa-4x text-muted mb-3"></i>
                                <h5 class="text-muted">Belum Ada Data Absensi</h5>
                                <p class="text-muted small">Data absensi akan muncul setelah guru menginputkan kehadiran.</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.stat-card {
    transition: all 0.3s ease;
    overflow: hidden;
}

.stat-card:hover {
    transform: translateY(-5px);
}

.stat-icon {
    transition: all 0.3s ease;
}

.stat-card:hover .stat-icon {
    transform: scale(1.1);
}

.icon-box {
    width: 60px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.breadcrumb-custom .breadcrumb {
    background: rgba(0,0,0,0.03);
    padding: 8px 15px;
    border-radius: 50px;
}

.progress {
    border-radius: 10px;
    overflow: hidden;
}

.progress-bar {
    transition: width 1s ease;
}

.empty-state {
    padding: 40px 20px;
}

.table tbody tr {
    transition: all 0.3s ease;
}

.table tbody tr:hover {
    background-color: rgba(102, 126, 234, 0.05);
}

@media (max-width: 768px) {
    .stat-card .card-body {
        padding: 10px !important;
    }
    
    .stat-icon i {
        font-size: 1.5rem !important;
    }
    
    .stat-card h3 {
        font-size: 1.3rem !important;
    }
    
    .stat-card small {
        font-size: 0.7rem !important;
    }
    
    .table-responsive {
        font-size: 0.8rem;
    }
}
</style>

@push('scripts')
<script>
    $(document).ready(function() {
        // Initialize DataTable if needed
        if ($('#absensiTable').length && {{ $absensi->count() }} > 0) {
            $('#absensiTable').DataTable({
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/id.json'
                },
                pageLength: 10,
                responsive: true,
                ordering: true,
                order: [[1, 'desc']]
            });
        }
    });
</script>
@endpush
@endsection