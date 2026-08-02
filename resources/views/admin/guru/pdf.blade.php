<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Data Guru</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #2563eb;
            margin-bottom: 5px;
        }
        .header p {
            color: #64748b;
            margin-top: 0;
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
            background: #f8fafc;
            font-weight: bold;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 12px;
            color: #64748b;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN DATA GURU</h1>
        <p>SMPN 66 Maluku Tengah</p>
        <p>Tanggal: {{ date('d F Y') }}</p>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NIP</th>
                <th>Nama Guru</th>
                <th>Mata Pelajaran</th>
                <th>No HP</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
            @foreach($guru as $index => $g)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $g->nip }}</td>
                <td>{{ $g->nama }}</td>
                <td>{{ $g->mata_pelajaran }}</td>
                <td>{{ $g->no_hp ?? '-' }}</td>
                <td>{{ $g->user->email ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="footer">
        <p>Dicetak pada: {{ date('d F Y H:i:s') }}</p>
        <p>&copy; {{ date('Y') }} SMPN 66 Maluku Tengah</p>
    </div>
</body>
</html>