<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Data Nilai Siswa</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            margin: 20px;
            font-size: 11px;
            color: #333;
            background: #fff;
        }

        /* ===== HEADER ===== */
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 3px solid #2563eb;
            padding-bottom: 15px;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
            text-transform: uppercase;
            color: #1e40af;
            letter-spacing: 1px;
        }

        .header .sub-title {
            font-size: 13px;
            color: #555;
            margin-top: 4px;
        }

        .header .school-name {
            font-size: 12px;
            color: #666;
            margin-top: 2px;
        }

        /* ===== FILTER INFO ===== */
        .filter-info {
            margin-bottom: 15px;
            padding: 10px 14px;
            background-color: #f0f7ff;
            border: 1px solid #bfdbfe;
            border-radius: 6px;
        }

        .filter-info table {
            width: 100%;
            border-collapse: collapse;
        }

        .filter-info td {
            padding: 3px 6px;
            border: none;
            font-size: 10px;
            color: #1e40af;
        }

        .filter-info .label {
            font-weight: 600;
            width: 120px;
        }

        .filter-info .value {
            font-weight: 500;
        }

        /* ===== STATISTIK ===== */
        .stats-box {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
            padding: 10px 14px;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            flex-wrap: wrap;
        }

        .stats-box .stat-item {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 10px;
        }

        .stats-box .stat-item .stat-label {
            color: #6b7280;
        }

        .stats-box .stat-item .stat-value {
            font-weight: 700;
            color: #111928;
        }

        .stats-box .stat-item .stat-tuntas {
            color: #065f46;
        }

        .stats-box .stat-item .stat-tidak-tuntas {
            color: #991b1b;
        }

        .stat-divider {
            width: 1px;
            background: #e5e7eb;
        }

        /* ===== TABLE ===== */
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 10px;
        }

        table.data-table th,
        table.data-table td {
            border: 1px solid #000;
            padding: 5px 4px;
            vertical-align: middle;
        }

        table.data-table th {
            background-color: #1e40af;
            color: white;
            text-align: center;
            font-weight: 700;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        table.data-table td {
            font-size: 9.5px;
        }

        table.data-table tr:nth-child(even) {
            background-color: #f9fafb;
        }

        table.data-table tr:hover {
            background-color: #eff6ff;
        }

        .text-center {
            text-align: center;
        }

        .text-left {
            text-align: left;
        }

        /* ===== BADGE KETERANGAN ===== */
        .tuntas {
            color: #065f46;
            font-weight: 700;
            background: #d1fae5;
            padding: 2px 10px;
            border-radius: 12px;
            display: inline-block;
            font-size: 9px;
        }

        .tidak-tuntas {
            color: #991b1b;
            font-weight: 700;
            background: #fee2e2;
            padding: 2px 10px;
            border-radius: 12px;
            display: inline-block;
            font-size: 9px;
        }

        /* ===== NILAI AKHIR ===== */
        .nilai-akhir {
            font-weight: 700;
            font-size: 10px;
        }

        .nilai-tinggi {
            color: #065f46;
        }

        .nilai-rendah {
            color: #991b1b;
        }

        /* ===== FOOTER ===== */
        .footer {
            margin-top: 25px;
            border-top: 2px solid #e5e7eb;
            padding-top: 12px;
            text-align: center;
            font-size: 9px;
            color: #6b7280;
        }

        .footer .footer-info {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 5px;
        }

        /* ===== NO DATA ===== */
        .no-data {
            text-align: center;
            padding: 30px 15px;
            color: #9ca3af;
            font-style: italic;
            font-size: 11px;
        }

        /* ===== BOBOT INFO ===== */
        .bobot-info {
            margin-bottom: 12px;
            padding: 8px 14px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 6px;
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            font-size: 9px;
            color: #1e40af;
        }

        .bobot-info .bobot-item {
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .bobot-info .bobot-item .bx {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 8px;
        }

        .bobot-info .bobot-item .bx-primary {
            background: #dbeafe;
            color: #1e40af;
        }

        .bobot-info .bobot-item .bx-info {
            background: #cffafe;
            color: #155e75;
        }

        .bobot-info .bobot-item .bx-warning {
            background: #fef3c7;
            color: #92400e;
        }

        .bobot-info .bobot-item .bx-success {
            background: #d1fae5;
            color: #065f46;
        }

        @media print {
            body {
                margin: 10px;
            }
            .stats-box {
                background: #f9fafb !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            table.data-table th {
                background-color: #1e40af !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .tuntas {
                background: #d1fae5 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .tidak-tuntas {
                background: #fee2e2 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .filter-info {
                background-color: #f0f7ff !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .bobot-info {
                background: #eff6ff !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .bobot-info .bobot-item .bx-primary {
                background: #dbeafe !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .bobot-info .bobot-item .bx-info {
                background: #cffafe !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .bobot-info .bobot-item .bx-warning {
                background: #fef3c7 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .bobot-info .bobot-item .bx-success {
                background: #d1fae5 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>
</head>

<body>

    <!-- ===== HEADER ===== -->
    <div class="header">
        <h1>Laporan Data Nilai Siswa</h1>
        <div class="sub-title">Sistem Informasi Akademik</div>
        <div class="school-name">SMP Negeri 66 Maluku Tengah</div>
    </div>

    <!-- ===== BOBOT INFO ===== -->
    <div class="bobot-info">
        <span><strong>Bobot Penilaian:</strong></span>
        <span class="bobot-item"><span class="bx bx-primary">Kehadiran 10%</span></span>
        <span class="bobot-item"><span class="bx bx-info">Tugas 20%</span></span>
        <span class="bobot-item"><span class="bx bx-warning">UTS 30%</span></span>
        <span class="bobot-item"><span class="bx bx-success">UAS 40%</span></span>
        <span class="bobot-item" style="color: #6b7280;">
            Minimal Tuntas: 75
        </span>
    </div>

    <!-- ===== FILTER INFO ===== -->
    @if(isset($filterInfo) && !empty(array_filter($filterInfo)))
    <div class="filter-info">
        <table>
            <tr>
                <td class="label">Nama Siswa</td>
                <td class="value">: {{ $filterInfo['nama_siswa'] ?? '-' }}</td>
            </tr>
            @if(isset($filterInfo['nis']) && $filterInfo['nis'])
            <tr>
                <td class="label">NIS</td>
                <td class="value">: {{ $filterInfo['nis'] ?? '-' }}</td>
            </tr>
            @endif
            <tr>
                <td class="label">Kelas</td>
                <td class="value">: {{ $filterInfo['kelas_nama'] ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Semester</td>
                <td class="value">: {{ $filterInfo['semester'] ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Tahun Ajaran</td>
                <td class="value">: {{ $filterInfo['tahun_ajaran'] ?? '-' }}</td>
            </tr>
        </table>
    </div>
    @endif

    <!-- ===== STATISTIK ===== -->
    @if(isset($totalData) && $totalData > 0)
    <div class="stats-box">
        <div class="stat-item">
            <span class="stat-label">Total Data:</span>
            <span class="stat-value">{{ $totalData }}</span>
        </div>
        <div class="stat-divider"></div>
        <div class="stat-item">
            <span class="stat-label">Tuntas:</span>
            <span class="stat-value stat-tuntas">{{ $totalTuntas ?? 0 }}</span>
        </div>
        <div class="stat-divider"></div>
        <div class="stat-item">
            <span class="stat-label">Tidak Tuntas:</span>
            <span class="stat-value stat-tidak-tuntas">{{ $totalTidakTuntas ?? 0 }}</span>
        </div>
        <div class="stat-divider"></div>
        <div class="stat-item">
            <span class="stat-label">Rata-rata Nilai:</span>
            <span class="stat-value">
                @php
                    $avg = 0;
                    if (isset($nilai) && $nilai->count() > 0) {
                        $avg = $nilai->avg(function($item) {
                            $kehadiran = $item->kehadiran ?? 0;
                            $tugas = $item->tugas ?? 0;
                            $uts = $item->nilai_uts ?? 0;
                            $uas = $item->nilai_uas ?? 0;
                            return ($kehadiran * 0.1) + ($tugas * 0.2) + ($uts * 0.3) + ($uas * 0.4);
                        });
                    }
                    echo number_format($avg, 2);
                @endphp
            </span>
        </div>
    </div>
    @endif

    <!-- ===== TABEL DATA ===== -->
    <table class="data-table">
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="7%">NIS</th>
                <th width="14%">Nama Siswa</th>
                <th width="8%">Kelas</th>
                <th width="12%">Mata Pelajaran</th>
                <th width="6%">Semester</th>
                <th width="9%">Tahun Ajaran</th>
                <th width="7%">Kehadiran</th>
                <th width="7%">Tugas</th>
                <th width="7%">UTS</th>
                <th width="7%">UAS</th>
                <th width="8%">Nilai Akhir</th>
                <th width="9%">Keterangan</th>
            </tr>
        </thead>

        <tbody>
            @forelse($nilai as $index => $item)

            @php
                // Ambil komponen nilai
                $kehadiran = $item->kehadiran ?? 0;
                $tugas = $item->tugas ?? 0;
                $uts = $item->nilai_uts ?? 0;
                $uas = $item->nilai_uas ?? 0;

                // Hitung nilai akhir dengan bobot: Kehadiran 10%, Tugas 20%, UTS 30%, UAS 40%
                $nilaiAkhir = ($kehadiran * 0.1) + ($tugas * 0.2) + ($uts * 0.3) + ($uas * 0.4);

                // Gunakan keterangan dari database atau hitung ulang
                $keterangan = $item->keterangan ?? '';
                if (empty($keterangan)) {
                    $keterangan = $nilaiAkhir >= 75 ? 'Tuntas' : 'Tidak Tuntas';
                }

                $isTuntas = $keterangan == 'Tuntas';
            @endphp

            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-center">{{ $item->siswa->nis ?? '-' }}</td>
                <td>{{ $item->siswa->nama ?? '-' }}</td>
                <td class="text-center">{{ $item->siswa->kelas->nama_kelas ?? '-' }}</td>
                <td>{{ $item->mapel->nama_mapel ?? '-' }}</td>
                <td class="text-center">{{ $item->semester ?? '-' }}</td>
                <td class="text-center">{{ $item->tahun_ajaran ?? '-' }}</td>
                <td class="text-center">{{ number_format($kehadiran, 2) }}</td>
                <td class="text-center">{{ number_format($tugas, 2) }}</td>
                <td class="text-center">{{ number_format($uts, 2) }}</td>
                <td class="text-center">{{ number_format($uas, 2) }}</td>
                <td class="text-center">
                    <span class="nilai-akhir {{ $nilaiAkhir >= 75 ? 'nilai-tinggi' : 'nilai-rendah' }}">
                        {{ number_format($nilaiAkhir, 2) }}
                    </span>
                </td>
                <td class="text-center">
                    @if($isTuntas)
                        <span class="tuntas">Tuntas</span>
                    @else
                        <span class="tidak-tuntas">Tidak Tuntas</span>
                    @endif
                </td>
            </tr>

            @empty

            <tr>
                <td colspan="13" class="no-data">
                    <i>Tidak ada data nilai siswa yang ditemukan</i>
                </td>
            </tr>

            @endforelse
        </tbody>
    </table>

    <!-- ===== FOOTER ===== -->
    <div class="footer">
        <div class="footer-info">
            <span>Dicetak pada: {{ date('d-m-Y H:i:s') }}</span>
            <span>Halaman 1 dari 1</span>
            <span>© {{ date('Y') }} Sistem Informasi Akademik</span>
        </div>
    </div>

</body>
</html>