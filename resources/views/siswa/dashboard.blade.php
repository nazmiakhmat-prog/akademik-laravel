@extends('layouts.siswa')
@section('title', 'Dashboard Siswa')

@section('content')
<style>
    /* ===== FONT ===== */
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');
    * { font-family: 'Poppins', sans-serif; }

    /* ===== PAGE HEADER GRADIENT HIJAU ===== */
    .page-header {
        background: linear-gradient(135deg, #1a5c2a 0%, #2e8b4a 55%, #4caf70 100%);
        border-radius: 18px;
        padding: 28px 32px;
        margin-bottom: 28px;
        color: white;
        position: relative;
        overflow: hidden;
        box-shadow: 0 8px 28px rgba(26,92,42,0.28);
    }

    .page-header::before {
        content: '';
        position: absolute;
        width: 200px; height: 200px;
        border-radius: 50%;
        background: rgba(255,255,255,0.08);
        top: -60px; right: -40px;
    }

    .page-header::after {
        content: '';
        position: absolute;
        width: 120px; height: 120px;
        border-radius: 50%;
        background: rgba(255,255,255,0.05);
        bottom: -35px; right: 80px;
    }

    .page-header h4 {
        font-size: 1.6rem;
        font-weight: 700;
        margin: 0 0 6px;
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .page-header p {
        margin: 0;
        opacity: 0.9;
        font-size: 0.85rem;
        position: relative;
        z-index: 1;
    }

    .page-header .welcome-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(255,255,255,0.2);
        padding: 5px 15px;
        border-radius: 30px;
        font-size: 0.75rem;
        margin-top: 12px;
        position: relative;
        z-index: 1;
    }

    /* ===== STAT CARDS ===== */
    .stats-row {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 28px;
    }
    @media (max-width: 768px) { .stats-row { grid-template-columns: 1fr 1fr; } }
    @media (max-width: 480px) { .stats-row { grid-template-columns: 1fr; } }

    .stat-box {
        border-radius: 16px;
        padding: 22px 20px;
        color: white;
        position: relative;
        overflow: hidden;
        transition: transform 0.25s, box-shadow 0.25s;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .stat-box:hover {
        transform: translateY(-5px);
        box-shadow: 0 16px 32px rgba(0,0,0,0.15);
    }
    .stat-box::after {
        content: '';
        position: absolute; right: -20px; bottom: -20px;
        width: 80px; height: 80px;
        border-radius: 50%;
        background: rgba(255,255,255,0.1);
    }
    .stat-box::before {
        content: '';
        position: absolute; right: 20px; top: -15px;
        width: 50px; height: 50px;
        border-radius: 50%;
        background: rgba(255,255,255,0.08);
    }

    .stat-box.green  { background: linear-gradient(135deg, #1a5c2a 0%, #2e8b4a 100%); }
    .stat-box.blue   { background: linear-gradient(135deg, #0d9488 0%, #0f766e 100%); }
    .stat-box.orange { background: linear-gradient(135deg, #eab308 0%, #ca8a04 100%); }

    .stat-num {
        font-size: 2.4rem;
        font-weight: 800;
        line-height: 1;
        margin-bottom: 6px;
        position: relative;
        z-index: 1;
    }
    .stat-lbl {
        font-size: 0.75rem;
        font-weight: 600;
        opacity: 0.9;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        position: relative;
        z-index: 1;
    }

    /* ===== PROGRESS BAR ===== */
    .prog-wrap {
        margin-top: 12px;
        background: rgba(255,255,255,0.25);
        border-radius: 10px;
        height: 6px;
        overflow: hidden;
        position: relative;
        z-index: 1;
    }
    .prog-fill {
        height: 100%;
        border-radius: 10px;
        background: rgba(255,255,255,0.9);
        transition: width 1s ease;
    }

    /* ===== INFO CARD ===== */
    .info-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        overflow: hidden;
        margin-bottom: 24px;
        transition: box-shadow 0.2s;
    }
    .info-card:hover {
        box-shadow: 0 6px 20px rgba(0,0,0,0.08);
    }
    .info-card-header {
        padding: 15px 22px;
        background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
        border-bottom: 2px solid #2e8b4a;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .info-card-header h6 {
        font-size: 0.9rem;
        font-weight: 700;
        color: #1a5c2a;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .info-card-header h6 i { color: #2e8b4a; font-size: 0.9rem; }

    /* ===== WELCOME INFO BOX ===== */
    .welcome-box {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        padding: 24px 28px;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        gap: 24px;
        transition: box-shadow 0.2s;
    }
    .welcome-box:hover {
        box-shadow: 0 6px 20px rgba(0,0,0,0.08);
    }
    .avatar-big {
        width: 85px;
        height: 85px;
        border-radius: 50%;
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        border: 3px solid #2e8b4a;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        overflow: hidden;
    }
    .avatar-big img { width: 100%; height: 100%; object-fit: cover; }
    .avatar-big i { font-size: 2.3rem; color: #2e8b4a; }

    .welcome-text h5 {
        font-size: 1.1rem;
        font-weight: 700;
        color: #111928;
        margin-bottom: 6px;
    }
    .welcome-text p {
        font-size: 0.85rem;
        color: #6b7280;
        margin: 0;
    }
    .welcome-badge-school {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #f0fdf4;
        color: #2e8b4a;
        border: 1px solid #86efac;
        border-radius: 20px;
        padding: 4px 14px;
        font-size: 0.73rem;
        font-weight: 600;
        margin-top: 10px;
    }

    @media (max-width: 576px) {
        .welcome-box { flex-direction: column; text-align: center; }
    }

    /* ===== INFO ROWS ===== */
    .i-row {
        display: flex;
        align-items: center;
        padding: 12px 22px;
        border-bottom: 1px solid #f3f4f6;
        font-size: 0.85rem;
        transition: background 0.15s;
    }
    .i-row:last-child { border-bottom: none; }
    .i-row:hover { background: #f0fdf4; }
    .i-label {
        width: 120px;
        flex-shrink: 0;
        font-weight: 600;
        color: #6b7280;
        font-size: 0.8rem;
    }
    .i-value {
        flex: 1;
        color: #111928;
        font-weight: 500;
    }

    /* ===== BADGES ===== */
    .bx {
        display: inline-flex;
        align-items: center;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
        gap: 5px;
    }
    .bx-green  { background: #d1fae5; color: #065f46; }
    .bx-blue   { background: #dbeafe; color: #1e40af; }
    .bx-a { background: linear-gradient(135deg, #d1fae5, #a7f3d0); color: #065f46; }
    .bx-b { background: linear-gradient(135deg, #dbeafe, #bfdbfe); color: #1e40af; }
    .bx-c { background: linear-gradient(135deg, #fed7aa, #fde68a); color: #92400e; }
    .bx-d { background: linear-gradient(135deg, #fee2e2, #fecaca); color: #991b1b; }

    /* ===== TWO COL ===== */
    .two-col {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
        margin-bottom: 24px;
    }
    @media (max-width: 768px) { .two-col { grid-template-columns: 1fr; } }

    /* ===== TABLE ===== */
    .ntable {
        width: 100%;
        border-collapse: collapse;
    }
    .ntable thead tr {
        background: linear-gradient(135deg, #1a5c2a 0%, #2e8b4a 100%);
    }
    .ntable thead th {
        padding: 12px 18px;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: white;
        border: none;
        white-space: nowrap;
    }
    .ntable tbody td {
        padding: 12px 18px;
        font-size: 0.83rem;
        color: #374151;
        border-bottom: 1px solid #f3f4f6;
        vertical-align: middle;
    }
    .ntable tbody tr:last-child td { border-bottom: none; }
    .ntable tbody tr:hover td { background: #f0fdf4; }

    /* ===== EMPTY STATE ===== */
    .empty-st {
        text-align: center;
        padding: 50px 20px;
        color: #9ca3af;
    }
    .empty-st i {
        font-size: 2.5rem;
        margin-bottom: 10px;
        opacity: 0.4;
        display: block;
    }
    .empty-st p {
        font-size: 0.85rem;
        margin: 0;
    }
    .empty-st small {
        font-size: 0.75rem;
    }

    /* ===== ANIMATION ===== */
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(18px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .dash-wrap {
        animation: fadeUp 0.5s ease;
    }
</style>

<div class="dash-wrap">

    <!-- ===== PAGE HEADER GRADIENT HIJAU ===== -->
    <div class="page-header">
        <h4>
            <i class="fas fa-chalkboard-user"></i>
            Dashboard Siswa
        </h4>
        <p>Pantau perkembangan akademik Anda di sini</p>
        <div class="welcome-badge">
            <i class="fas fa-school"></i>
            <span>SMPN 66 Maluku Tengah</span>
        </div>
    </div>

    <!-- ===== STAT CARDS ===== -->
    @php
        // Hitung statistik dari data nilai
        $totalMapel = isset($nilais) ? $nilais->count() : 0;
        $nilaiValid = isset($nilais) ? $nilais->filter(function($item) {
            return $item->nilai_akhir !== null && $item->nilai_akhir > 0;
        }) : collect();
        $rataRataNilai = $nilaiValid->avg('nilai_akhir') ?? 0;
        
        // Hitung persentase kehadiran (asumsi dari data nilai)
        $totalKehadiran = isset($nilais) ? $nilais->filter(function($item) {
            return $item->kehadiran !== null && $item->kehadiran > 0;
        })->count() : 0;
        $persentaseKehadiran = $totalMapel > 0 ? round(($totalKehadiran / $totalMapel) * 100) : 0;
    @endphp

    <div class="stats-row">
        <div class="stat-box green">
            <div class="stat-num">{{ $totalMapel }}</div>
            <div class="stat-lbl">Mata Pelajaran</div>
        </div>
        <div class="stat-box blue">
            <div class="stat-num">{{ number_format($rataRataNilai, 2) }}</div>
            <div class="stat-lbl">Rata-rata Nilai</div>
        </div>
        <div class="stat-box orange">
            <div class="stat-num">{{ $persentaseKehadiran }}%</div>
            <div class="stat-lbl">Kehadiran</div>
            <div class="prog-wrap">
                <div class="prog-fill" style="width: {{ min($persentaseKehadiran, 100) }}%"></div>
            </div>
        </div>
    </div>

    <!-- ===== WELCOME / INFO BOX ===== -->
    <div class="welcome-box">
        @php
            $siswaData = $siswa ?? null;
            $userNow   = Auth::user();
            $fotoSiswa = null;
            if ($siswaData && $siswaData->foto) {
                if (file_exists(public_path('uploads/siswa/' . $siswaData->foto)))
                    $fotoSiswa = asset('uploads/siswa/' . $siswaData->foto);
                elseif (file_exists(storage_path('app/public/' . $siswaData->foto)))
                    $fotoSiswa = asset('storage/' . $siswaData->foto);
            }
            $namaKelas = is_object($siswa->kelas ?? null) ? $siswa->kelas->nama_kelas : ($siswa->kelas ?? '-');
        @endphp
        <div class="avatar-big">
            @if($fotoSiswa)
                <img src="{{ $fotoSiswa }}" alt="Foto">
            @else
                <i class="fas fa-user-graduate"></i>
            @endif
        </div>
        <div class="welcome-text">
            <h5>
                <i class="fas fa-hand-wave me-1" style="color:#2e8b4a;"></i>
                Halo, {{ $siswa->nama ?? $userNow->name ?? 'Siswa' }}!
            </h5>
            <p>Selamat datang di dashboard siswa. Berikut ringkasan akademik Anda.</p>
            <span class="welcome-badge-school">
                <i class="fas fa-graduation-cap"></i>
                Kelas {{ $namaKelas }}
            </span>
        </div>
    </div>

    <!-- ===== DUA KOLOM INFO ===== -->
    <div class="two-col">
        <!-- Informasi Siswa -->
        <div class="info-card">
            <div class="info-card-header">
                <h6><i class="fas fa-user-graduate"></i> Informasi Siswa</h6>
                <i class="fas fa-id-card" style="color:#2e8b4a; opacity:0.6;"></i>
            </div>
            <div class="i-row">
                <div class="i-label">NIS</div>
                <div class="i-value">{{ $siswa->nis ?? '-' }}</div>
            </div>
            <div class="i-row">
                <div class="i-label">Nama Lengkap</div>
                <div class="i-value"><strong>{{ $siswa->nama ?? $userNow->name ?? '-' }}</strong></div>
            </div>
            <div class="i-row">
                <div class="i-label">Kelas</div>
                <div class="i-value">
                    <span class="bx bx-green">
                        <i class="fas fa-building me-1"></i>
                        {{ $namaKelas }}
                    </span>
                </div>
            </div>
            <div class="i-row">
                <div class="i-label">Jenis Kelamin</div>
                <div class="i-value">
                    @if(($siswa->jenis_kelamin ?? '') == 'L')
                        <i class="fas fa-mars text-primary me-1"></i> Laki-laki
                    @elseif(($siswa->jenis_kelamin ?? '') == 'P')
                        <i class="fas fa-venus text-danger me-1"></i> Perempuan
                    @else
                        -
                    @endif
                </div>
            </div>
            <div class="i-row">
                <div class="i-label">No. Telepon</div>
                <div class="i-value">{{ $siswa->no_hp ?? '-' }}</div>
            </div>
        </div>

        <!-- Ringkasan Akademik -->
        <div class="info-card">
            <div class="info-card-header">
                <h6><i class="fas fa-chart-line"></i> Ringkasan Akademik</h6>
                <i class="fas fa-chart-simple" style="color:#2e8b4a; opacity:0.6;"></i>
            </div>
            <div class="i-row">
                <div class="i-label">Semester Aktif</div>
                <div class="i-value">
                    <span class="bx bx-green">Semester {{ now()->month <= 6 ? '2' : '1' }} / {{ now()->year }}</span>
                </div>
            </div>
            <div class="i-row">
                <div class="i-label">Total Mapel</div>
                <div class="i-value">{{ $totalMapel }} Mata Pelajaran</div>
            </div>
            <div class="i-row">
                <div class="i-label">Nilai Tertinggi</div>
                <div class="i-value">
                    @php
                        $nTinggi = isset($nilais) ? $nilais->max('nilai_akhir') ?? 0 : 0;
                        $mTinggi = isset($nilais) ? $nilais->where('nilai_akhir', $nTinggi)->first() : null;
                    @endphp
                    @if($nTinggi > 0)
                        <span style="color:#2e8b4a; font-weight:700;">{{ $nTinggi }}</span>
                        <small class="text-muted">({{ $mTinggi->mataPelajaran->nama_mapel ?? '-' }})</small>
                    @else - @endif
                </div>
            </div>
            <div class="i-row">
                <div class="i-label">Nilai Terendah</div>
                <div class="i-value">
                    @php
                        $nRendah = isset($nilais) ? $nilais->min('nilai_akhir') ?? 0 : 0;
                        $mRendah = isset($nilais) ? $nilais->where('nilai_akhir', $nRendah)->first() : null;
                    @endphp
                    @if($nRendah > 0)
                        <span style="color:#eab308; font-weight:700;">{{ $nRendah }}</span>
                        <small class="text-muted">({{ $mRendah->mataPelajaran->nama_mapel ?? '-' }})</small>
                    @else - @endif
                </div>
            </div>
            <div class="i-row">
                <div class="i-label">Status Akademik</div>
                <div class="i-value">
                    @php $rata = $rataRataNilai; @endphp
                    @if($rata >= 85)
                        <span class="bx bx-a"><i class="fas fa-trophy me-1"></i>Sangat Baik</span>
                    @elseif($rata >= 75)
                        <span class="bx bx-b"><i class="fas fa-smile me-1"></i>Baik</span>
                    @elseif($rata >= 60)
                        <span class="bx bx-c"><i class="fas fa-meh me-1"></i>Cukup</span>
                    @else
                        <span class="bx bx-d"><i class="fas fa-frown me-1"></i>Perlu Belajar</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- ===== TABEL NILAI ===== -->
    <div class="info-card">
        <div class="info-card-header">
            <h6><i class="fas fa-list-alt"></i> Daftar Nilai Akademik</h6>
            <small style="font-size:0.7rem; color:#2e8b4a; background:#dcfce7; padding:3px 10px; border-radius:20px;">
                <i class="fas fa-info-circle me-1"></i>Semester Aktif
            </small>
        </div>
        <div class="table-responsive">
            <table class="ntable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Mata Pelajaran</th>
                        <th>Kehadiran</th>
                        <th>Tugas</th>
                        <th>Nilai UTS</th>
                        <th>Nilai UAS</th>
                        <th>Nilai Akhir</th>
                        <th>Grade</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($nilais ?? [] as $idx => $nilai)
                    @php
                        $na = $nilai->nilai_akhir ?? 0;
                        $gr = $na >= 85 ? 'A' : ($na >= 75 ? 'B' : ($na >= 60 ? 'C' : 'D'));
                        $gc = $gr == 'A' ? 'bx-a' : ($gr == 'B' ? 'bx-b' : ($gr == 'C' ? 'bx-c' : 'bx-d'));
                        $nc = $na >= 75 ? '#2e8b4a' : ($na >= 60 ? '#eab308' : '#ef4444');
                    @endphp
                    <tr>
                        <td style="color:#9ca3af; font-size:0.78rem;">{{ $idx + 1 }}</td>
                        <td style="font-weight:600; color:#111928;">
                            <i class="fas fa-book me-2" style="color:#2e8b4a;"></i>
                            {{ $nilai->mataPelajaran->nama_mapel ?? '-' }}
                        </td>
                        <td>{{ $nilai->kehadiran ?? '-' }}</td>
                        <td>{{ $nilai->tugas ?? '-' }}</td>
                        <td>{{ $nilai->nilai_uts ?? '-' }}</td>
                        <td>{{ $nilai->nilai_uas ?? '-' }}</td>
                        <td>
                            @if($na > 0)
                                <strong style="color:{{ $nc }}">{{ $na }}</strong>
                            @else - @endif
                        </td>
                        <td>
                            @if($na > 0)
                                <span class="bx {{ $gc }}">{{ $gr }}</span>
                            @else - @endif
                        </td>
                    </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="empty-st">
                                    <i class="fas fa-folder-open"></i>
                                    <p>Belum ada data nilai</p>
                                    <small>Nilai akan muncul setelah guru menginputkan nilai</small>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Animasi masuk kartu bertahap
        const elements = document.querySelectorAll('.stat-box, .info-card, .welcome-box');
        elements.forEach((el, i) => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            setTimeout(() => {
                el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                el.style.opacity = '1';
                el.style.transform = 'translateY(0)';
            }, i * 100);
        });

        // Progress bar animation
        const progFill = document.querySelector('.prog-fill');
        if (progFill) {
            const width = progFill.style.width;
            progFill.style.width = '0%';
            setTimeout(() => {
                progFill.style.width = width;
            }, 300);
        }
    });
</script>
@endpush
@endsection