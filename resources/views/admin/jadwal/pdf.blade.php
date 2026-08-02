<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Data Jadwal Pelajaran</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            font-size: 12px;
            line-height: 1.4;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        
        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #2563eb;
        }
        
        .header p {
            margin: 5px 0;
            color: #666;
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        .table th {
            background-color: #f8fafc;
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
            font-weight: bold;
            font-size: 11px;
        }
        
        .table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }
        
        .badge-hari {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: bold;
        }
        
        .badge-senin { background: #eff6ff; color: #2563eb; }
        .badge-selasa { background: #f0fdf4; color: #16a34a; }
        .badge-rabu { background: #fef3c7; color: #d97706; }
        .badge-kamis { background: #fce7f3; color: #db2777; }
        .badge-jumat { background: #e0e7ff; color: #4f46e5; }
        .badge-sabtu { background: #fed7aa; color: #ea580c; }
        
        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 5px;
        }
        
        .page-break {
            page-break-before: always;
        }
        
        .text-left {
            text-align: left;
        }
        
        .text-right {
            text-align: right;
        }
        
        .mb-2 {
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN DATA JADWAL PELAJARAN</h1>
        <p>Sistem Informasi Akademik</p>
        <p>Tanggal Cetak: {{ date('d/m/Y H:i:s') }}</p>
    </div>
    
    @if(isset($kelasList) && count($kelasList) > 0)
        @foreach($kelasList as $kelas)
            <div class="page-break">
                <h3 style="color: #2563eb; margin-bottom: 10px;">
                    Kelas: {{ $kelas->nama_kelas }}
                </h3>
                
                @php
                    $jadwalKelas = isset($jadwal) ? $jadwal->where('kelas_id', $kelas->id) : collect();
                @endphp
                
                @if(count($jadwalKelas) > 0)
                    <table class="table">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th width="15%">Hari</th>
                                <th width="20%">Mata Pelajaran</th>
                                <th width="25%">Guru</th>
                                <th width="20%">Jam Pelajaran</th>
                                <th width="15%">Ruangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($jadwalKelas as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    @php
                                        $badgeClass = '';
                                        switch($item->hari) {
                                            case 'Senin': $badgeClass = 'badge-senin'; break;
                                            case 'Selasa': $badgeClass = 'badge-selasa'; break;
                                            case 'Rabu': $badgeClass = 'badge-rabu'; break;
                                            case 'Kamis': $badgeClass = 'badge-kamis'; break;
                                            case 'Jumat': $badgeClass = 'badge-jumat'; break;
                                            case 'Sabtu': $badgeClass = 'badge-sabtu'; break;
                                            default: $badgeClass = 'badge-senin';
                                        }
                                    @endphp
                                    <span class="badge-hari {{ $badgeClass }}">
                                        {{ $item->hari }}
                                    </span>
                                </td>
                                <td class="text-left">{{ $item->mapel->nama_mapel ?? '-' }}</td>
                                <td class="text-left">{{ $item->guru->nama ?? '-' }}</td>
                                <td>
                                    {{ \Carbon\Carbon::parse($item->jam_mulai)->format('H:i') }} - 
                                    {{ \Carbon\Carbon::parse($item->jam_selesai)->format('H:i') }}
                                </td>
                                <td>{{ $item->ruangan ?? '-' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p style="color: #999; text-align: center;">Tidak ada jadwal untuk kelas ini</p>
                @endif
            </div>
        @endforeach
    @else
        <table class="table">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="15%">Kelas</th>
                    <th width="15%">Hari</th>
                    <th width="20%">Mata Pelajaran</th>
                    <th width="25%">Guru</th>
                    <th width="20%">Jam Pelajaran</th>
                </tr>
            </thead>
            <tbody>
                @if(isset($jadwal) && count($jadwal) > 0)
                    @foreach($jadwal as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="text-left">{{ $item->kelas->nama_kelas ?? '-' }}</td>
                        <td>
                            @php
                                $badgeClass = '';
                                switch($item->hari) {
                                    case 'Senin': $badgeClass = 'badge-senin'; break;
                                    case 'Selasa': $badgeClass = 'badge-selasa'; break;
                                    case 'Rabu': $badgeClass = 'badge-rabu'; break;
                                    case 'Kamis': $badgeClass = 'badge-kamis'; break;
                                    case 'Jumat': $badgeClass = 'badge-jumat'; break;
                                    case 'Sabtu': $badgeClass = 'badge-sabtu'; break;
                                    default: $badgeClass = 'badge-senin';
                                }
                            @endphp
                            <span class="badge-hari {{ $badgeClass }}">
                                {{ $item->hari }}
                            </span>
                        </td>
                        <td class="text-left">{{ $item->mapel->nama_mapel ?? '-' }}</td>
                        <td class="text-left">{{ $item->guru->nama ?? '-' }}</td>
                        <td>
                            {{ \Carbon\Carbon::parse($item->jam_mulai)->format('H:i') }} - 
                            {{ \Carbon\Carbon::parse($item->jam_selesai)->format('H:i') }}
                        </td>
                    </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="6" style="text-align: center;">Tidak ada data jadwal</td>
                    </tr>
                @endif
            </tbody>
        </table>
    @endif
    
    <div class="footer">
        <p>Dicetak oleh: Sistem Informasi Akademik | {{ date('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html>