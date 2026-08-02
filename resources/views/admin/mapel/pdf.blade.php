<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Mata Pelajaran</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            font-size: 12px;
            color: #000000;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000000;
            padding-bottom: 15px;
        }
        .header h1 {
            color: #000000;
            font-size: 22px;
            font-weight: bold;
        }
        .header h2 {
            color: #000000;
            font-size: 16px;
            font-weight: bold;
        }
        .header p {
            color: #000000;
        }
        .summary-table {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }
        .summary-table td {
            border: 1px solid #000000;
            padding: 10px;
            text-align: center;
            width: 33%;
            background: #ffffff;
            color: #000000;
        }
        .summary-table .number {
            font-size: 20px;
            font-weight: bold;
            color: #000000;
        }
        .summary-table .label {
            color: #000000;
            font-weight: bold;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #000000;
            padding: 8px;
            text-align: left;
            color: #000000;
        }
        th {
            background: #000000;
            color: #ffffff;
            font-weight: bold;
        }
        th * {
            color: #ffffff !important;
        }
        tr:nth-child(even) {
            background: #f2f2f2;
        }
        tr:nth-child(odd) {
            background: #ffffff;
        }
        td {
            color: #000000;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #000000;
            font-size: 9px;
            color: #000000;
        }
        .signature {
            margin-top: 40px;
            display: flex;
            justify-content: flex-end;
        }
        .signature-box {
            text-align: center;
            width: 200px;
        }
        .signature-line {
            border-top: 1px solid #000000;
            margin-top: 40px;
            padding-top: 5px;
            color: #000000;
        }
        .signature-box p {
            color: #000000;
        }
        .signature-box strong {
            color: #000000;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        tfoot th {
            background: #000000;
            color: #ffffff;
        }
        tfoot th * {
            color: #ffffff !important;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>LAPORAN DATA MATA PELAJARAN</h1>
    <h2>SMP NEGERI 66 MALUKU TENGAH</h2>
    <p>Tanggal: {{ date('d F Y') }}</p>
</div>

<table class="summary-table">
    <tr>
        <td>
            <div class="label">Total Mapel</div>
            <div class="number">{{ $totalMapel ?? 0 }}</div>
        </td>
        <td>
            <div class="label">Total Jam/Minggu</div>
            <div class="number">{{ $totalJam ?? 0 }}</div>
        </td>
        <td>
            <div class="label">Dicetak Oleh</div>
            <div class="number">{{ auth()->user()->name }}</div>
        </td>
    </tr>
</table>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Mata Pelajaran</th>
            <th>Jam/Minggu</th>
            <th>Guru Pengajar</th>
        </tr>
    </thead>
    <tbody>
        @foreach($mapel as $index => $m)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td><strong>{{ $m->nama_mapel }}</strong></td>
            <td class="text-center">{{ $m->jam_per_minggu }} Jam</td>
            <td>{{ $m->guru->nama ?? '-' }}</td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <th colspan="3" class="text-right">Total:</th>
            <th>{{ $totalMapel ?? 0 }} Mapel</th>
        </tr>
    </tfoot>
</table>

<div class="footer">
    <p>Laporan ini dibuat secara otomatis oleh sistem akademik.</p>
    <p>&copy; {{ date('Y') }} SMPN 66 Maluku Tengah</p>
</div>

<div class="signature">
    <div class="signature-box">
        <div class="signature-line"></div>
        <p>Kepala Sekolah</p>
        <p><strong>{{ auth()->user()->name }}</strong></p>
    </div>
</div>

</body>
</html>