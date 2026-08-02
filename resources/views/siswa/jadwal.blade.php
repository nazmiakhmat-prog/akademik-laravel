{{-- resources/views/siswa/jadwal.blade.php --}}
@extends('layouts.siswa')

@section('title', 'Jadwal Pelajaran')

@section('content')
<style>
    /* ========== FONT ========== */
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

    * { font-family: 'Poppins', sans-serif; }

    /* ========== PAGE WRAPPER ========== */
    .jadwal-wrap {
        animation: fadeUp 0.4s ease;
    }

    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(16px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* ========== PAGE HEADER — GRADIENT HIJAU ========== */
    .page-header {
        background: linear-gradient(135deg, #1a5c2a 0%, #2e8b4a 55%, #4caf70 100%);
        border-radius: 18px;
        padding: 32px 36px;
        margin-bottom: 26px;
        color: white;
        position: relative;
        overflow: hidden;
        box-shadow: 0 8px 28px rgba(26,92,42,0.28);
    }

    /* Lingkaran dekoratif */
    .page-header::before {
        content: '';
        position: absolute;
        width: 240px; height: 240px;
        border-radius: 50%;
        background: rgba(255,255,255,0.07);
        top: -70px; right: -50px;
    }

    .page-header::after {
        content: '';
        position: absolute;
        width: 140px; height: 140px;
        border-radius: 50%;
        background: rgba(255,255,255,0.06);
        bottom: -45px; right: 110px;
    }

    .page-header-inner {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
    }

    .page-header .eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(255,255,255,0.18);
        color: rgba(255,255,255,0.92);
        font-size: 0.68rem;
        font-weight: 600;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        padding: 4px 12px;
        border-radius: 50px;
        margin-bottom: 8px;
    }

    .page-header h2 {
        font-size: 1.8rem;
        font-weight: 700;
        color: white;
        margin: 0 0 6px;
        line-height: 1.2;
        text-shadow: 0 2px 6px rgba(0,0,0,0.12);
    }

    .page-header p {
        color: rgba(255,255,255,0.8);
        margin: 0;
        font-size: 0.85rem;
    }

    .btn-back {
        background: rgba(255,255,255,0.18);
        border: 1px solid rgba(255,255,255,0.3);
        color: white;
        border-radius: 12px;
        padding: 9px 20px;
        font-size: 0.82rem;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: background 0.2s;
        white-space: nowrap;
    }

    .btn-back:hover {
        background: rgba(255,255,255,0.28);
        color: white;
        text-decoration: none;
    }

    /* ========== FILTER SECTION ========== */
    .filter-section {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 18px 24px;
        margin-bottom: 24px;
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        align-items: flex-end;
    }

    .filter-group {
        flex: 1;
        min-width: 180px;
    }

    .filter-group label {
        display: block;
        font-size: 0.72rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 6px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .filter-group select {
        width: 100%;
        padding: 9px 14px;
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        font-size: 0.83rem;
        color: #1e293b;
        background: white;
        cursor: pointer;
        transition: border-color 0.2s;
        font-family: 'Poppins', sans-serif;
    }

    .filter-group select:hover  { border-color: #2e8b4a; }
    .filter-group select:focus  { outline: none; border-color: #2e8b4a; box-shadow: 0 0 0 3px rgba(46,139,74,0.10); }

    .btn-filter {
        background: linear-gradient(135deg, #1a5c2a 0%, #2e8b4a 100%);
        color: white;
        border: none;
        padding: 9px 24px;
        border-radius: 10px;
        font-size: 0.83rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        font-family: 'Poppins', sans-serif;
        box-shadow: 0 4px 12px rgba(26,92,42,0.25);
    }

    .btn-filter:hover { transform: translateY(-2px); box-shadow: 0 6px 16px rgba(26,92,42,0.30); }

    .btn-reset {
        background: #f1f5f9;
        color: #64748b;
        border: 1.5px solid #e2e8f0;
        padding: 9px 20px;
        border-radius: 10px;
        font-size: 0.83rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        text-decoration: none;
        font-family: 'Poppins', sans-serif;
    }

    .btn-reset:hover { background: #e2e8f0; color: #1e293b; transform: translateY(-2px); text-decoration: none; }

    /* ========== JADWAL CARD — PERSIS GAMBAR ========== */
    .jadwal-card {
        background: white;
        border-radius: 18px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        margin-bottom: 24px;
        box-shadow: 0 4px 16px rgba(0,0,0,0.06);
        transition: transform 0.25s, box-shadow 0.25s;
    }

    .jadwal-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 28px rgba(26,92,42,0.10);
    }

    /* Header card — tulisan "Jadwal Pelajaran Saya" pakai gradient hijau */
    .jadwal-card-header {
        background: linear-gradient(135deg, #1a5c2a 0%, #2e8b4a 55%, #4caf70 100%);
        padding: 18px 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .jadwal-card-header h5 {
        margin: 0;
        font-weight: 700;
        font-size: 1rem;
        color: white;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .jadwal-card-header h5 i { color: rgba(255,255,255,0.85); }

    .jadwal-badge {
        background: rgba(255,255,255,0.20);
        border: 1px solid rgba(255,255,255,0.30);
        color: white;
        padding: 5px 14px;
        border-radius: 30px;
        font-size: 0.7rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    /* ========== TABLE — PERSIS GAMBAR ========== */
    .jadwal-table {
        width: 100%;
        border-collapse: collapse;
    }

    .jadwal-table thead tr {
        background: #f8fafc;
        border-bottom: 2px solid #e2e8f0;
    }

    .jadwal-table thead th {
        padding: 13px 18px;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #475569;
        border: none;
    }

    .jadwal-table thead th:first-child { text-align: center; width: 55px; }

    .jadwal-table tbody td {
        padding: 13px 18px;
        font-size: 0.85rem;
        color: #1e293b;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .jadwal-table tbody tr:last-child td { border-bottom: none; }

    .jadwal-table tbody tr:hover td { background: #f0fdf4; }

    .jadwal-table tbody td:first-child {
        text-align: center;
        font-weight: 700;
        color: #2e8b4a;
    }

    /* ── Hari Badge ── */
    .badge-hari {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, #1a5c2a 0%, #2e8b4a 100%);
        color: white;
        padding: 5px 14px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    /* ── Jam Badge ── */
    .badge-time {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #e0f2fe;
        color: #0369a1;
        padding: 5px 13px;
        border-radius: 20px;
        font-size: 0.73rem;
        font-weight: 600;
    }

    /* ── Mapel & Guru ── */
    .mapel-name {
        font-weight: 600;
        color: #1e293b;
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .mapel-name i { color: #2e8b4a; }

    .teacher-name {
        font-weight: 500;
        color: #1e293b;
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .teacher-name i { color: #2e8b4a; }
    .teacher-nip { font-size: 0.7rem; color: #94a3b8; }

    /* ── Empty state ── */
    .empty-state {
        text-align: center;
        padding: 56px 20px;
        color: #94a3b8;
    }

    .empty-state i {
        font-size: 2.8rem;
        margin-bottom: 12px;
        opacity: 0.35;
        display: block;
    }

    .empty-state p    { font-size: 0.85rem; margin: 0; }
    .empty-state small { font-size: 0.75rem; }

    /* ========== RESPONSIVE ========== */
    @media (max-width: 768px) {
        .page-header { padding: 20px; }
        .page-header h2 { font-size: 1.3rem; }
        .filter-section { flex-direction: column; }
        .jadwal-table thead th,
        .jadwal-table tbody td { padding: 10px 12px; font-size: 0.76rem; }
        .badge-time, .badge-hari { padding: 4px 10px; font-size: 0.65rem; }
    }

    /* ========== PRINT ========== */
    @media print {
        .filter-section, .btn-back { display: none !important; }
        .page-header, .jadwal-card-header {
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
    }
</style>

<div class="jadwal-wrap">

    {{-- ══ PAGE HEADER ══ --}}
    <div class="page-header">
        <div class="page-header-inner">
            <div>
                <div class="eyebrow">
                    <i class="fas fa-calendar-alt"></i> Jadwal Aktif
                </div>
                <h2><i class="fas fa-calendar-alt me-2"></i>Jadwal Pelajaran</h2>
                <p>
                    {{ $siswa->nama ?? Auth::user()->name ?? 'Siswa' }}
                    &nbsp;·&nbsp;
                    Kelas {{ is_object($siswa->kelas) ? $siswa->kelas->nama_kelas : ($siswa->kelas ?? '-') }}
                    &nbsp;·&nbsp;
                    {{ $semester ?? 'Semester Ganjil' }} {{ $tahunAjaran ?? '2025/2026' }}
                </p>
            </div>
            <a href="{{ route('siswa.dashboard') }}" class="btn-back">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    {{-- ══ FILTER SECTION ══ --}}
    <form method="GET" action="{{ route('siswa.jadwal.index') }}" id="filterForm">
        <div class="filter-section">
            <div class="filter-group">
                <label><i class="fas fa-calendar-week me-1"></i> Filter Hari</label>
                <select name="hari" id="filterHari">
                    <option value="">Semua Hari</option>
                    @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'] as $h)
                        <option value="{{ $h }}" {{ request('hari') == $h ? 'selected' : '' }}>
                            {{ $h }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="filter-group" style="flex: 0; min-width: auto;">
                <label>&nbsp;</label>
                <div style="display: flex; gap: 10px;">
                    <button type="submit" class="btn-filter">
                        <i class="fas fa-search"></i> Tampilkan
                    </button>
                    <a href="{{ route('siswa.jadwal.index') }}" class="btn-reset">
                        <i class="fas fa-undo-alt"></i> Reset
                    </a>
                </div>
            </div>
        </div>
    </form>

    {{-- ══ TABEL JADWAL — PERSIS GAMBAR ══ --}}
    <div class="jadwal-card">
        {{-- Header card gradient hijau --}}
        <div class="jadwal-card-header">
            <h5>
                <i class="fas fa-list-alt"></i>
                Jadwal Pelajaran Saya
            </h5>
            <span class="jadwal-badge">
                <i class="fas fa-clock"></i>
                @php
                    $filterHari = request('hari');
                    $totalTampil = 0;
                    $urutanHari  = ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
                    foreach($urutanHari as $h) {
                        if($filterHari && $h != $filterHari) continue;
                        $totalTampil += count($jadwalByHari[$h] ?? []);
                    }
                @endphp
                {{ $totalTampil }} Jadwal
            </span>
        </div>

        <div class="table-responsive">
            <table class="jadwal-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Hari</th>
                        <th>Jam Pelajaran</th>
                        <th>Mata Pelajaran</th>
                        <th>Guru Pengajar</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $counter = 0;
                        $totalGlobal = 0;
                        foreach($urutanHari as $h) {
                            $totalGlobal += count($jadwalByHari[$h] ?? []);
                        }
                    @endphp

                    @if($totalGlobal > 0)
                        @foreach($urutanHari as $hari)
                            @php
                                $jadwalHari = $jadwalByHari[$hari] ?? [];
                                if($filterHari && $hari != $filterHari) continue;
                            @endphp

                            @foreach($jadwalHari as $j)
                                @php
                                    $counter++;
                                    $jamMulai  = \Carbon\Carbon::parse($j->jam_mulai)->format('H:i');
                                    $jamSelesai= \Carbon\Carbon::parse($j->jam_selesai)->format('H:i');
                                    $namaGuru  = $j->guru->nama ?? $j->guru->name ?? '-';
                                    $nipGuru   = $j->guru->nip ?? '';
                                    $namaMapel = $j->mapel->nama_mapel ?? $j->mataPelajaran->nama_mapel ?? '-';
                                    $kodeMapel = $j->mapel->kode_mapel ?? $j->mataPelajaran->kode_mapel ?? '';
                                @endphp
                                <tr>
                                    <td>{{ $counter }}</td>
                                    <td>
                                        <span class="badge-hari">
                                            <i class="fas fa-calendar-day"></i>
                                            {{ $hari }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge-time">
                                            <i class="fas fa-clock"></i>
                                            {{ $jamMulai }} - {{ $jamSelesai }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="mapel-name">
                                            <i class="fas fa-book"></i>
                                            {{ $namaMapel }}
                                            @if($kodeMapel)
                                                <small class="text-muted" style="font-size:0.68rem;">({{ $kodeMapel }})</small>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        @if($namaGuru != '-')
                                            <div class="teacher-name">
                                                <i class="fas fa-chalkboard-user"></i>
                                                {{ $namaGuru }}
                                                @if($nipGuru)
                                                    <span class="teacher-nip">({{ $nipGuru }})</span>
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-muted" style="font-size:0.82rem;">
                                                <i class="fas fa-user-slash me-1"></i>Belum ditentukan
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        @endforeach

                        {{-- Jika filter aktif tapi tidak ada hasil --}}
                        @if($counter == 0 && $filterHari)
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state">
                                        <i class="fas fa-calendar-times"></i>
                                        <p>Tidak ada jadwal untuk hari <strong>{{ $filterHari }}</strong></p>
                                        <small>Coba pilih hari lain atau klik Reset</small>
                                    </div>
                                </td>
                            </tr>
                        @endif

                    @else
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <i class="fas fa-calendar-times"></i>
                                    <p>Belum ada jadwal pelajaran</p>
                                    <small>Jadwal akan muncul setelah diinput oleh admin</small>
                                </div>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>{{-- /jadwal-card --}}

</div>{{-- /jadwal-wrap --}}
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    // Auto submit saat pilih hari berubah
    const filterHari = document.getElementById('filterHari');
    if (filterHari) {
        filterHari.addEventListener('change', function () {
            document.getElementById('filterForm').submit();
        });
    }

    // Animasi staggered pada baris tabel
    const rows = document.querySelectorAll('.jadwal-table tbody tr');
    rows.forEach(function (row, i) {
        row.style.opacity = '0';
        row.style.transform = 'translateY(10px)';
        setTimeout(function () {
            row.style.transition = 'opacity 0.35s ease, transform 0.35s ease';
            row.style.opacity = '1';
            row.style.transform = 'translateY(0)';
        }, 60 + i * 60);
    });

});
</script>
@endpush