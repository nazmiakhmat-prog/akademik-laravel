<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Siswa</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', 'Helvetica', sans-serif;
            margin: 20px;
            font-size: 11px;
            color: #333;
        }
        
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 15px;
        }
        
        .header h1 {
            color: #2563eb;
            font-size: 22px;
            margin-bottom: 5px;
        }
        
        .header h2 {
            color: #1e40af;
            font-size: 16px;
            margin-bottom: 5px;
        }
        
        .header p {
            color: #64748b;
            font-size: 10px;
        }
        
        .info-school {
            text-align: center;
            margin-bottom: 15px;
            padding: 8px;
            background: #f8fafc;
            border-radius: 5px;
        }
        
        .info-school p {
            margin: 3px 0;
            font-size: 10px;
        }
        
        .summary-table {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }
        
        .summary-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
            width: 25%;
            background: #f8fafc;
        }
        
        .summary-table .number {
            font-size: 18px;
            font-weight: bold;
            color: #2563eb;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        
        th {
            background: #2563eb;
            color: white;
            font-weight: bold;
            font-size: 10px;
            text-transform: uppercase;
        }
        
        tr:nth-child(even) {
            background: #f9fafb;
        }
        
        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 10px;
            font-size: 9px;
            font-weight: bold;
        }
        
        .badge-primary { background: #dbeafe; color: #1e40af; }
        .badge-success { background: #d1fae5; color: #065f46; }
        .badge-info { background: #cffafe; color: #155e75; }
        .badge-pink { background: #fce7f3; color: #9d174d; }
        
        .footer {
            text-align: center;
            margin-top: 25px;
            padding-top: 15px;
            border-top: 1px solid #ddd;
            font-size: 9px;
            color: #64748b;
        }
        
        .signature {
            margin-top: 30px;
            display: flex;
            justify-content: flex-end;
        }
        
        .signature-box {
            text-align: center;
            width: 200px;
        }
        
        .signature-line {
            border-top: 1px solid #000;
            margin-top: 40px;
            padding-top: 5px;
        }
        
        .text-center {
            text-align: center;
        }
        
        .text-right {
            text-align: right;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>LAPORAN DATA SISWA</h1>
    <h2>SMP NEGERI 66 MALUKU TENGAH</h2>
    <p>Alamat: Jl. Pendidikan No. 123, Maluku Tengah</p>
</div>

<div class="info-school">
    <p><strong>Tahun Ajaran:</strong> {{ date('Y') }}/{{ date('Y') + 1 }} | 
       <strong>Tanggal Cetak:</strong> {{ date('d F Y H:i:s') }} | 
       <strong>Dicetak Oleh:</strong> {{ auth()->user()->name }}</p>
</div>

<!-- Summary Statistics -->
<table class="summary-table">
    <tr>
        <td>
            <div>Total Siswa</div>
            <div class="number">{{ $totalSiswa ?? 0 }}</div>
        </td>
        <td>
            <div>Laki-laki</div>
            <div class="number">{{ $totalLaki ?? 0 }}</div>
        </td>
        <td>
            <div>Perempuan</div>
            <div class="number">{{ $totalPerempuan ?? 0 }}</div>
        </td>
        <td>
            <div>Total Kelas</div>
            <div class="number">{{ $totalKelas ?? 0 }}</div>
        </td>
    </tr>
</table>

<!-- Main Table -->
<table>
    <thead>
        <tr>
            <th>No</th>
            <th>NIS</th>
            <th>Nama Siswa</th>
            <th>JK</th>
            <th>Tanggal Lahir</th>
            <th>Alamat</th>
            <th>Kelas</th>
            <th>Email</th>
        </tr>
    </thead>
    <tbody>
        @forelse($siswa as $index => $s)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $s->nis }}</td>
            <td><strong>{{ $s->nama }}</strong></td>
            <td class="text-center">
                @if($s->jenis_kelamin == 'L')
                    <span class="badge badge-info">L</span>
                @else
                    <span class="badge badge-pink">P</span>
                @endif
            </td>
            <td class="text-center">{{ \Carbon\Carbon::parse($s->tanggal_lahir)->format('d/m/Y') }}</td>
            <td>{{ $s->alamat }}</td>
            <td class="text-center">
                @if($s->kelas)
                    <span class="badge badge-success">{{ $s->kelas->nama_kelas }}</span>
                @else
                    -
                @endif
            </td>
            <td>{{ $s->user->email ?? '-' }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="8" class="text-center">Tidak ada data siswa</td>
        </tr>
        @endforelse
    </tbody>
    <tfoot>
        <tr>
            <th colspan="7" class="text-right">Total Siswa:</th>
            <th class="text-center">{{ $totalSiswa ?? 0 }} Siswa</th>
        </tr>
    </tfoot>
</table>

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
    <div class="signature-box" style="margin-left: 50px;">
        <div class="signature-line"></div>
        <p>Wali Kelas</p>
        <p>................................</p>
        <p>NIP. ................................</p>
    </div>
</div>

</body>
</html>