<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Kelas</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', 'Helvetica', sans-serif;
            margin: 20px;
            font-size: 12px;
            color: #333;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 20px;
        }
        
        .header h1 {
            color: #2563eb;
            font-size: 24px;
            margin-bottom: 5px;
        }
        
        .header h2 {
            color: #1e40af;
            font-size: 18px;
            margin-bottom: 5px;
        }
        
        .header p {
            color: #64748b;
            font-size: 12px;
            margin-top: 5px;
        }
        
        .info-school {
            text-align: center;
            margin-bottom: 20px;
            padding: 10px;
            background: #f8fafc;
            border-radius: 8px;
        }
        
        .info-school p {
            margin: 3px 0;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        
        th {
            background: #2563eb;
            color: white;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 0.5px;
        }
        
        tr:nth-child(even) {
            background: #f9fafb;
        }
        
        tr:hover {
            background: #f1f5f9;
        }
        
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: bold;
        }
        
        .badge-vii {
            background: #dbeafe;
            color: #1e40af;
        }
        
        .badge-viii {
            background: #d1fae5;
            color: #065f46;
        }
        
        .badge-ix {
            background: #e9d5ff;
            color: #5b21b6;
        }
        
        .badge-success {
            background: #d1fae5;
            color: #065f46;
        }
        
        .badge-warning {
            background: #fed7aa;
            color: #92400e;
        }
        
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            font-size: 10px;
            color: #64748b;
        }
        
        .signature {
            margin-top: 30px;
            display: flex;
            justify-content: flex-end;
        }
        
        .signature-box {
            text-align: center;
            margin-top: 40px;
        }
        
        .signature-line {
            width: 200px;
            border-top: 1px solid #000;
            margin-top: 30px;
            padding-top: 5px;
        }
        
        .page-break {
            page-break-before: always;
        }
        
        .table-summary {
            width: 100%;
            margin-bottom: 20px;
            background: #f8fafc;
            border-radius: 8px;
        }
        
        .table-summary td {
            border: none;
            padding: 8px;
        }
        
        .text-center {
            text-align: center;
        }
        
        .text-right {
            text-align: right;
        }
        
        .font-bold {
            font-weight: bold;
        }
        
        .mb-10 {
            margin-bottom: 10px;
        }
        
        .mt-20 {
            margin-top: 20px;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>LAPORAN DATA KELAS</h1>
    <h2>SMP NEGERI 66 MALUKU TENGAH</h2>
    <p>Alamat: Jl. Pendidikan No. 123, Maluku Tengah</p>
    <p>Email: info@smpn66maluku.sch.id | Telp: (0911) 1234567</p>
</div>

<div class="info-school">
    <p><strong>Tahun Ajaran:</strong> {{ date('Y') }}/{{ date('Y') + 1 }}</p>
    <p><strong>Tanggal Cetak:</strong> {{ date('d F Y H:i:s') }}</p>
    <p><strong>Dicetak Oleh:</strong> {{ auth()->user()->name }}</p>
</div>

<!-- Summary Statistics -->
<table class="table-summary" style="width: 100%; margin-bottom: 20px;">
    <tr>
        <td style="width: 25%; background: #eff6ff; text-align: center; border-radius: 8px;">
            <strong>Total Kelas</strong><br>
            <span style="font-size: 24px; color: #2563eb;">{{ $kelas->count() }}</span>
        </td>
        <td style="width: 25%; background: #ecfdf5; text-align: center; border-radius: 8px;">
            <strong>Total Siswa</strong><br>
            <span style="font-size: 24px; color: #059669;">{{ $kelas->sum(function($k) { return $k->siswa->count(); }) }}</span>
        </td>
        <td style="width: 25%; background: #fffbeb; text-align: center; border-radius: 8px;">
            <strong>Rata-rata/Kelas</strong><br>
            <span style="font-size: 24px; color: #d97706;">{{ $kelas->count() > 0 ? round($kelas->sum(function($k) { return $k->siswa->count(); }) / $kelas->count(), 1) : 0 }}</span>
        </td>
        <td style="width: 25%; background: #f5f3ff; text-align: center; border-radius: 8px;">
            <strong>Total Kapasitas</strong><br>
            <span style="font-size: 24px; color: #7c3aed;">{{ $kelas->sum('kapasitas') }}</span>
        </td>
    </tr>
</table>

<!-- Main Table -->
<table>
    <thead>
        <tr>
            <th width="5%">No</th>
            <th width="20%">Nama Kelas</th>
            <th width="15%">Tingkat</th>
            <th width="25%">Wali Kelas</th>
            <th width="15%">Kapasitas</th>
            <th width="20%">Jumlah Siswa</th>
        </tr>
    </thead>
    <tbody>
        @forelse($kelas as $index => $k)
        @php
            $jumlahSiswa = $k->siswa->count();
            $persentase = $k->kapasitas > 0 ? ($jumlahSiswa / $k->kapasitas) * 100 : 0;
            
            if($k->tingkat == 'VII') {
                $badgeClass = 'badge-vii';
                $tingkatLabel = 'Kelas VII';
            } elseif($k->tingkat == 'VIII') {
                $badgeClass = 'badge-viii';
                $tingkatLabel = 'Kelas VIII';
            } elseif($k->tingkat == 'IX') {
                $badgeClass = 'badge-ix';
                $tingkatLabel = 'Kelas IX';
            } else {
                $badgeClass = 'badge-vii';
                $tingkatLabel = $k->tingkat;
            }
        @endphp
        <tr>
            <td>{{ $index + 1 }}</td>
            <td><strong>{{ $k->nama_kelas }}</strong></td>
            <td>
                <span class="badge {{ $badgeClass }}">{{ $tingkatLabel }}</span>
            </td>
            <td>
                @if($k->guru)
                    <span class="badge badge-success">{{ $k->guru->nama }}</span>
                @else
                    <span class="badge badge-warning">Belum diisi</span>
                @endif
            </td>
            <td class="text-center">{{ $k->kapasitas }} Kursi</td>
            <td class="text-center">
                {{ $jumlahSiswa }}/{{ $k->kapasitas }} 
                ({{ number_format($persentase, 1) }}%)
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="text-center">Tidak ada data kelas</td>
        </tr>
        @endforelse
    </tbody>
    <tfoot>
        <tr>
            <th colspan="4" class="text-right font-bold">Total Keseluruhan:</th>
            <th class="text-center">{{ $kelas->sum('kapasitas') }} Kursi</th>
            <th class="text-center">{{ $kelas->sum(function($k) { return $k->siswa->count(); }) }} Siswa</th>
        </tr>
    </tfoot>
</table>

<!-- Detail per Tingkat -->
<div class="mt-20">
    <h3 style="color: #2563eb; margin-bottom: 10px;">Detail per Tingkat</h3>
    <table>
        <thead>
            <tr>
                <th>Tingkat</th>
                <th>Jumlah Kelas</th>
                <th>Total Siswa</th>
                <th>Rata-rata/Kelas</th>
                <th>Total Kapasitas</th>
            </tr>
        </thead>
        <tbody>
            @php
                $levels = ['VII', 'VIII', 'IX'];
                $levelNames = ['VII' => 'Kelas VII', 'VIII' => 'Kelas VIII', 'IX' => 'Kelas IX'];
            @endphp
            @foreach($levels as $level)
            @php
                $kelasByLevel = $kelas->where('tingkat', $level);
                $jumlahKelas = $kelasByLevel->count();
                $totalSiswa = $kelasByLevel->sum(function($k) { return $k->siswa->count(); });
                $totalKapasitas = $kelasByLevel->sum('kapasitas');
                $rataRata = $jumlahKelas > 0 ? round($totalSiswa / $jumlahKelas, 1) : 0;
            @endphp
            <tr>
                <td><strong>{{ $levelNames[$level] }}</strong></td>
                <td class="text-center">{{ $jumlahKelas }}</td>
                <td class="text-center">{{ $totalSiswa }}</td>
                <td class="text-center">{{ $rataRata }}</td>
                <td class="text-center">{{ $totalKapasitas }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Daftar Siswa per Kelas (Optional - halaman baru jika banyak data) -->
@if($kelas->sum(function($k) { return $k->siswa->count(); }) > 0)
<div class="page-break"></div>

<div class="header">
    <h1>DAFTAR SISWA PER KELAS</h1>
    <h2>SMP NEGERI 66 MALUKU TENGAH</h2>
</div>

@foreach($kelas as $k)
@if($k->siswa->count() > 0)
<div style="margin-bottom: 30px;">
    <h3 style="background: #2563eb; color: white; padding: 8px; border-radius: 5px;">
        {{ $k->nama_kelas }} - {{ $k->tingkat == 'VII' ? 'Kelas VII' : ($k->tingkat == 'VIII' ? 'Kelas VIII' : 'Kelas IX') }}
        <span style="float: right; font-size: 12px;">Jumlah Siswa: {{ $k->siswa->count() }}</span>
    </h3>
    <table style="margin-top: 10px;">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="20%">NIS</th>
                <th width="35%">Nama Siswa</th>
                <th width="20%">Jenis Kelamin</th>
                <th width="20%">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($k->siswa as $index => $siswa)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $siswa->nis }}</td>
                <td><strong>{{ $siswa->nama }}</strong></td>
                <td>{{ $siswa->jenis_kelamin ?? '-' }}</td>
                <td>Aktif</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif
@endforeach
@endif

<!-- Footer -->
<div class="footer">
    <p>Laporan ini dibuat secara otomatis oleh sistem akademik.</p>
    <p>Dokumen resmi SMP Negeri 66 Maluku Tengah</p>
    <p>&copy; {{ date('Y') }} - All Rights Reserved</p>
</div>

<!-- Tanda Tangan -->
<div class="signature">
    <div class="signature-box">
        <div class="signature-line"></div>
        <p>Kepala Sekolah</p>
        <p><strong>{{ auth()->user()->name }}</strong></p>
        <p>NIP. ................................</p>
    </div>
</div>

</body>
</html>