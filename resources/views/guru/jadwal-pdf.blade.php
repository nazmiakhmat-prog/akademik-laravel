<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Jadwal Mengajar - {{ $guru->nama }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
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
        }
        .header p {
            margin: 5px 0;
            font-size: 14px;
            color: #666;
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
            background-color: #2563eb;
            color: white;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f9fafb;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 12px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>JADWAL MENGAJAR GURU</h1>
        <p>SMP Negeri 66 Maluku Tengah</p>
        <p><strong>Nama Guru:</strong> {{ $guru->nama }} | <strong>Mata Pelajaran:</strong> {{ $guru->mata_pelajaran }}</p>
        <p><strong>Total Jam Mengajar:</strong> {{ $totalJamMengajar }} Jam Pelajaran</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Hari</th>
                <th width="20%">Jam</th>
                <th width="35%">Mata Pelajaran</th>
                <th width="25%">Kelas</th>
            </tr>
        </thead>
        <tbody>
            @forelse($jadwal as $index => $j)
            <tr>
                <td style="text-align: center;">{{ $index + 1 }}</td>
                <td>{{ $j->hari }}</td>
                <td>
                    {{ $j->jam_mulai_formatted ?? ($j->jam_mulai ? date('H:i', strtotime($j->jam_mulai)) : '-') }} - 
                    {{ $j->jam_selesai_formatted ?? ($j->jam_selesai ? date('H:i', strtotime($j->jam_selesai)) : '-') }}
                </td>
                <td>
                    <strong>{{ $j->mapel->nama_mapel ?? $j->mataPelajaran->nama_mapel ?? '-' }}</strong>
                    <br>
                    <small>Guru: {{ $j->guru->nama ?? $guru->nama }}</small>
                </td>
                <td>{{ $j->kelas->nama_kelas ?? '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center;">Tidak ada jadwal mengajar</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak pada: {{ $tanggalCetak ?? now()->format('d F Y H:i:s') }}</p>
        <p>Dicetak oleh: {{ $guru->nama }}</p>
    </div>
</body>
</html>