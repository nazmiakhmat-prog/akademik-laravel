@extends('layouts.siswa')

@section('title', 'Detail Nilai - Sistem Informasi Akademik')

@section('content')
<div class="container-fluid px-0">
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-header">
                <div class="d-flex align-items-center gap-3">
                    <a href="{{ route('siswa.nilai') }}" class="btn btn-outline-secondary rounded-3">
                        <i class="fas fa-arrow-left me-2"></i> Kembali
                    </a>
                    <div>
                        <h4 class="mb-1 fw-bold text-dark">
                            <i class="fas fa-chart-line text-primary me-2"></i>Detail Nilai
                        </h4>
                        <p class="text-muted mb-0">Informasi lengkap nilai mata pelajaran</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card border-0 shadow-lg rounded-4">
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <div class="avatar-circle mx-auto mb-3">
                            <i class="fas fa-graduation-cap fa-3x text-white"></i>
                        </div>
                        <h3 class="fw-bold">{{ $nilai->mapel->nama_mapel ?? '-' }}</h3>
                        <p class="text-muted">{{ $nilai->kelas->nama_kelas ?? '-' }}</p>
                    </div>

                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="info-card p-3 rounded-3">
                                <small class="text-muted d-block">Nilai Tugas</small>
                                <h3 class="fw-bold text-primary mb-0">{{ $nilai->tugas ?? $nilai->nilai_tugas ?? '-' }}</h3>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-card p-3 rounded-3">
                                <small class="text-muted d-block">Nilai UTS</small>
                                <h3 class="fw-bold text-info mb-0">{{ $nilai->uts ?? $nilai->nilai_uts ?? '-' }}</h3>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-card p-3 rounded-3">
                                <small class="text-muted d-block">Nilai UAS</small>
                                <h3 class="fw-bold text-warning mb-0">{{ $nilai->uas ?? $nilai->nilai_uas ?? '-' }}</h3>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-card p-3 rounded-3 bg-primary bg-opacity-10">
                                <small class="text-muted d-block">Nilai Akhir</small>
                                <h3 class="fw-bold text-primary mb-0">{{ $nilai->nilai ?? '-' }}</h3>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 text-center">
                        <button onclick="window.print()" class="btn btn-primary px-4">
                            <i class="fas fa-print me-2"></i> Cetak Detail
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.avatar-circle {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
}

.info-card {
    background: #f8f9fa;
    transition: all 0.3s ease;
}

.info-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

@media print {
    .btn, .btn-outline-secondary, .page-header {
        display: none !important;
    }
    
    .card {
        box-shadow: none !important;
        border: 1px solid #ddd !important;
    }
}
</style>
@endsection