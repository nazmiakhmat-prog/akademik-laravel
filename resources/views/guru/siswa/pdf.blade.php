<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Siswa - {{ $guru->nama }}</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            font-size: 12px;
            line-height: 1.4;
        }
        
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #1a5c38;
            padding-bottom: 10px;
        }
        
        .header h1 {
            font-size: 18px;
            margin: 0;
            color: #1a5c38;
        }
        
        .header h2 {
            font-size: 14px;
            margin: 5px 0;
            color: #22914f;
        }
        
        .header p {
            font-size: 10px;
            margin: 3px 0;
            color: #64748b;
        }
        
        .info-guru {
            margin-bottom: 15px;
            padding: 8px 12px;
            background: #f8fafc;
            border-radius: 5px;
            font-size: 10px;
            border: 1px solid #e2e8f0;
        }
        
        .info-guru table {
            width: 100%;
        }
        
        .info-guru td {
            padding: 3px 5px;
        }
        
        .info-guru .label {
            font-weight: bold;
            color: #475569;
        }
        
        .kelas-section {
            margin-bottom: 20px;
            page-break-inside: avoid;
        }
        
        .kelas-title {
            font-size: 14px;
            font-weight: bold;
            color: #1e293b;
            margin-bottom: 8px;
            padding-bottom: 5px;
            border-bottom: 2px solid #22914f;
        }
        
        .kelas-title span {
            font-size: 11px;
            font-weight: normal;
            color: #64748b;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        
        th, td {
            border: 1px solid #cbd5e1;
            padding: 6px 8px;
            text-align: left;
            vertical-align: middle;
        }
        
        th {
            background: #f1f5f9;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            color: #1e293b;
        }
        
        td {
            font-size: 10px;
            color: #334155;
        }
        
        .badge {
            display: inline-block;
            padding: 2px 10px;
            border-radius: 12px;
            font-size: 9px;
            font-weight: bold;
        }
        
        .badge-laki {
            background: #dbeafe;
            color: #1e40af;
        }
        
        .badge-perempuan {
            background: #fce7f3;
            color: #9d174d;
        }
        
        .footer {
            text-align: center;
            font-size: 9px;
            color: #94a3b8;
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid #e2e8f0;
        }
        
        .text-center {
            text-align: center;
        }
        
        .text-muted {
            color: #94a3b8;
        }
        
        .page-break {
            page-break-before: always;
        }
        
        .no-data {
            text-align: center;
            padding: 40px;
            color: #94a3b8;
        }
    </style>
</head>
<body>
    <!-- HEADER -->
    <div class="header">
        <h1>SMPN 66 Maluku Tengah</h1>
        <h2>LAPORAN DATA SISWA</h2>
        <p>Tanggal Cetak: {{ $tanggal_cetak }}</p>
    </div>
    
    <!-- INFO GURU -->
    <div class="info-guru">
        <table>
            <tr>
                <td width="15%" class="label">Nama Guru</td>
                <td width="35%">: {{ $guru->nama }}</td>
                <td width="15%" class="label">Total Siswa</td>
                <td width="35%">: {{ $totalSiswa }}</td>
            </tr>
            <tr>
                <td class="label">NIP</td>
                <td>: {{ $guru->nip ?? '-' }}</td>
                <td class="label">Total Kelas</td>
                <td>: {{ $totalKelas }}</td>
            </tr>
        </table>
    </div>
    
    <!-- DATA SISWA PER KELAS -->
    @foreach($siswaByKelas as $kelasNama => $siswaKelas)
        <div class="kelas-section">
            <div class="kelas-title">
                {{ $kelasNama }} <span>({{ $siswaKelas->count() }} Siswa)</span>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="10%">NIS</th>
                        <th width="25%">Nama Siswa</th>
                        <th width="12%">Jenis Kelamin</th>
                        <th width="25%">Mata Pelajaran</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($siswaKelas as $index => $s)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $s->nis ?? '-' }}</td>
                        <td>{{ $s->nama }}</td>
                        <td>
                            @if($s->jenis_kelamin == 'L')
                                <span class="badge badge-laki">Laki-laki</span>
                            @elseif($s->jenis_kelamin == 'P')
                                <span class="badge badge-perempuan">Perempuan</span>
                            @else
                                -
                            @endif
                        </td>
                        <td>{{ $s->mata_pelajaran_diajar ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endforeach
    
    @if(count($siswaByKelas) == 0)
        <div class="no-data">
            <p>Tidak ada data siswa yang ditemukan.</p>
        </div>
    @endif
    
    <!-- FOOTER -->
    <div class="footer">
        <p>Dicetak oleh: {{ $guru->nama }} | Sistem Informasi Akademik SMPN 66 Maluku Tengah</p>
    </div>
</body>
</html>