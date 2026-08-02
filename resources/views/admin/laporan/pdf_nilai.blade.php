{{-- 
    FILE: views/admin/laporan/pdf_nilai.blade.php
    FUNGSI: Template PDF untuk Laporan Nilai Siswa (Admin)
    DIGUNAKAN OLEH: LaporanController@nilaiPDF
    ROUTE: admin.laporan.nilai.pdf (GET)
--}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Nilai Siswa</title>
    <style>
        /* ============================================================
           GLOBAL STYLES - Times New Roman, Hitam Putih
           UKURAN F4 LANDSCAPE UNTUK TABEL LEBAR
        ============================================================ */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 10px;
            color: #000000;
            background: #ffffff;
            padding: 8px 12px;
            line-height: 1.3;
        }

        /* ============================================================
           PAGE SETUP - F4 LANDSCAPE
        ============================================================ */
        @page {
            margin: 8mm 12mm 8mm 12mm;
            size: F4 landscape;
        }

        /* ============================================================
           HEADER / KOP SURAT
        ============================================================ */
        .header {
            text-align: center;
            border-bottom: 3px double #000000;
            padding-bottom: 6px;
            margin-bottom: 8px;
        }

        .header .logo-sekolah {
            font-size: 16px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #000000;
        }

        .header .sub-title {
            font-size: 11px;
            font-weight: 600;
            margin-top: 1px;
            color: #000000;
        }

        .header .alamat {
            font-size: 9px;
            color: #000000;
            margin-top: 1px;
        }

        /* ============================================================
           JUDUL LAPORAN
        ============================================================ */
        .title-section {
            text-align: center;
            margin-bottom: 6px;
        }

        .title-section h2 {
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #000000;
            margin-bottom: 1px;
        }

        .title-section .sub-info {
            font-size: 10px;
            color: #000000;
            font-style: italic;
        }

        /* ============================================================
           INFO FILTER
        ============================================================ */
        .filter-info {
            margin-bottom: 6px;
            padding: 4px 8px;
            border: 1px solid #000000;
            background: #f9f9f9;
            font-size: 9px;
            color: #000000;
        }

        .filter-info table {
            width: 100%;
            border-collapse: collapse;
        }

        .filter-info td {
            padding: 1px 4px;
            color: #000000;
        }

        .filter-info .label {
            font-weight: 700;
            width: 90px;
            color: #000000;
        }

        .filter-info .value {
            font-weight: 400;
            color: #000000;
        }

        /* ============================================================
           SUMMARY / STATISTIK
        ============================================================ */
        .summary {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 6px;
            margin-bottom: 8px;
        }

        .summary-item {
            padding: 4px 8px;
            border: 1px solid #000000;
            background: #f9f9f9;
            text-align: center;
        }

        .summary-item .label {
            font-size: 7px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            color: #000000;
        }

        .summary-item .value {
            font-size: 16px;
            font-weight: 800;
            color: #000000;
        }

        .summary-item .sub {
            font-size: 7px;
            color: #000000;
        }

        /* ============================================================
           KELAS GROUP HEADER
        ============================================================ */
        .kelas-group {
            margin-top: 10px;
            page-break-inside: avoid;
        }

        .kelas-group .kelas-title {
            background: #000000;
            color: #ffffff !important;
            padding: 4px 12px;
            font-size: 11px;
            font-weight: 700;
            border: 1px solid #000000;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .kelas-group .kelas-title span {
            font-weight: 300;
            font-size: 9px;
            color: #cccccc;
        }

        /* ============================================================
           TABEL NILAI
        ============================================================ */
        .table-wrapper {
            margin-top: 4px;
        }

        .table-nilai {
            width: 100%;
            border-collapse: collapse;
            font-size: 8.5px;
            color: #000000;
        }

        .table-nilai thead th {
            background: #000000;
            color: #ffffff !important;
            font-weight: 700;
            padding: 3px 4px;
            text-align: center;
            border: 1px solid #000000;
            font-size: 7.5px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .table-nilai thead th .bobot {
            display: block;
            font-weight: 400;
            font-size: 6.5px;
            color: #aaaaaa;
            margin-top: 1px;
        }

        .table-nilai tbody td {
            padding: 2px 4px;
            border: 1px solid #000000;
            text-align: center;
            vertical-align: middle;
            color: #000000;
            font-size: 8px;
        }

        .table-nilai tbody td:first-child {
            text-align: center;
            font-weight: 700;
        }

        .table-nilai tbody td.nama-siswa {
            text-align: left;
            font-weight: 600;
            color: #000000;
            padding-left: 5px;
        }

        .table-nilai tbody td.nis {
            text-align: center;
            font-size: 7.5px;
            color: #000000;
        }

        .table-nilai tbody td.nilai-angka {
            font-weight: 700;
            color: #000000;
        }

        .table-nilai tbody td.keterangan {
            font-weight: 700;
            text-transform: uppercase;
            font-size: 7.5px;
            color: #000000;
        }

        /* Baris genap untuk keterbacaan (hitam putih) */
        .table-nilai tbody tr:nth-child(even) td {
            background: #f5f5f5;
        }

        .table-nilai tbody tr:nth-child(odd) td {
            background: #ffffff;
        }

        /* Baris rata-rata kelas */
        .table-nilai tbody tr.rata-rata td {
            background: #e8e8e8 !important;
            font-weight: 700;
            color: #000000;
            padding: 3px 4px;
            border-top: 2px solid #000000;
        }

        .table-nilai tbody tr.rata-rata td .label-rata {
            font-weight: 400;
            font-size: 7px;
            color: #000000;
        }

        /* ============================================================
           FOOTER / TANDA TANGAN
        ============================================================ */
        .footer-table {
            width: 100%;
            margin-top: 14px;
            padding-top: 6px;
            border-top: 1px solid #000000;
            border-collapse: collapse;
        }

        .footer-table td {
            vertical-align: top;
            padding: 0;
        }

        .footer-table .left-col {
            text-align: left;
            width: 50%;
            padding-top: 2px;
        }

        .footer-table .right-col {
            text-align: center;
            width: 50%;
        }

        .footer-table .print-date {
            font-size: 9px;
            color: #000000;
            margin-bottom: 2px;
        }

        .footer-table .print-info {
            font-size: 8px;
            color: #000000;
        }

        .footer-table .ttd-city {
            font-size: 9px;
            color: #000000;
            margin-bottom: 3px;
        }

        .footer-table .ttd-label {
            font-size: 8px;
            color: #000000;
            margin-bottom: 2px;
        }

        .footer-table .ttd-jabatan {
            font-size: 10px;
            font-weight: 700;
            color: #000000;
            margin-top: 3px;
            margin-bottom: 2px;
        }

        .footer-table .ttd-space {
            height: 35px;
            width: 100%;
        }

        .footer-table .ttd-name {
            font-size: 11px;
            font-weight: 700;
            color: #000000;
            margin-top: 2px;
            margin-bottom: 1px;
            text-decoration: none;
            letter-spacing: 0.5px;
        }

        .footer-table .ttd-nip {
            font-size: 9px;
            color: #000000;
            margin-top: 1px;
            text-align: center;
            letter-spacing: 0.3px;
            font-weight: 600;
        }

        /* ============================================================
           PAGE NUMBER
        ============================================================ */
        .page-number {
            text-align: center;
            font-size: 8px;
            color: #000000;
            margin-top: 8px;
            border-top: 1px solid #dddddd;
            padding-top: 4px;
        }

        /* ============================================================
           PAGE BREAK
        ============================================================ */
        .page-break {
            page-break-after: always;
            border-bottom: 2px dashed #cccccc;
            margin: 8px 0;
            padding-bottom: 6px;
        }

        .page-break:last-child {
            border-bottom: none;
            page-break-after: auto;
        }

        /* ============================================================
           PRINT OPTIMIZATION
        ============================================================ */
        @media print {
            body {
                padding: 0;
                background: #ffffff;
            }

            .no-print {
                display: none !important;
            }

            .table-nilai thead th {
                background: #000000 !important;
                color: #ffffff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .table-nilai tbody tr:nth-child(even) td {
                background: #f5f5f5 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .table-nilai tbody tr:nth-child(odd) td {
                background: #ffffff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .table-nilai tbody tr.rata-rata td {
                background: #e8e8e8 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .summary-item {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .filter-info {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .kelas-group .kelas-title {
                background: #000000 !important;
                color: #ffffff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .page-break {
                page-break-after: always;
                border-bottom: none;
                margin: 0;
                padding: 0;
            }

            .kelas-group {
                page-break-inside: avoid;
            }

            .table-nilai tbody tr {
                page-break-inside: avoid;
            }
        }

        /* ============================================================
           RESPONSIVE
        ============================================================ */
        @media (max-width: 768px) {
            body {
                padding: 5px;
            }
            .summary {
                grid-template-columns: repeat(2, 1fr);
            }
            .table-nilai {
                font-size: 7px;
            }
            .table-nilai th,
            .table-nilai td {
                padding: 2px 3px;
            }
        }

        @media (max-width: 480px) {
            .summary {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <!-- ============================================================
    HEADER / KOP SURAT
    ============================================================ -->
    <div class="header">
        <div class="logo-sekolah">
            {{ $namaSekolah ?? 'SMP NEGERI 66 MALUKU TENGAH' }}
        </div>
        <div class="sub-title">
            LAPORAN NILAI SISWA
        </div>
        <div class="alamat">
            {{ $alamatSekolah ?? 'Jl. Wae Ira No. 123, Rohomoni, Kec. Pulau Haruku, Kab. Maluku Tengah' }}
            @if(isset($telepon) || isset($email))
                | 
                @if(isset($telepon)) Telp: {{ $telepon }} @endif
                @if(isset($email)) Email: {{ $email }} @endif
            @endif
        </div>
    </div>

    <!-- ============================================================
    JUDUL LAPORAN
    ============================================================ -->
    <div class="title-section">
        <h2>Laporan Nilai Siswa</h2>
        <div class="sub-info">
            Periode: {{ $filterInfo['semester'] ?? 'Ganjil' }} {{ $filterInfo['tahun_ajaran'] ?? date('Y') . '/' . (date('Y') + 1) }}
        </div>
    </div>

    <!-- ============================================================
    INFO FILTER
    ============================================================ -->
    <div class="filter-info">
        <table>
            <tr>
                <td class="label">Kelas</td>
                <td class="value">: {{ $filterInfo['kelas_nama'] ?? 'Semua Kelas' }}</td>
                <td class="label" style="padding-left: 20px;">Mata Pelajaran</td>
                <td class="value">: {{ $filterInfo['mapel_nama'] ?? 'Semua Mapel' }}</td>
            </tr>
            <tr>
                <td class="label">Semester</td>
                <td class="value">: {{ $filterInfo['semester'] ?? 'Ganjil' }}</td>
                <td class="label" style="padding-left: 20px;">Tahun Ajaran</td>
                <td class="value">: {{ $filterInfo['tahun_ajaran'] ?? date('Y') . '/' . (date('Y') + 1) }}</td>
            </tr>
            <tr>
                <td class="label">Total Data</td>
                <td class="value">: {{ $totalData ?? $nilai->count() ?? 0 }} Nilai</td>
                <td class="label" style="padding-left: 20px;">Tanggal Cetak</td>
                <td class="value">: {{ date('d F Y H:i:s') }}</td>
            </tr>
        </table>
    </div>

    <!-- ============================================================
    SUMMARY / STATISTIK
    ============================================================ -->
    @php
        $totalNilai = 0;
        $countNilai = 0;
        $totalTuntas = 0;
        $totalTidakTuntas = 0;
        if(isset($nilai)) {
            foreach($nilai as $item) {
                $na = $item->nilai_akhir_recalculated ?? 0;
                $totalNilai += $na;
                $countNilai++;
                if($na >= 75) {
                    $totalTuntas++;
                } else {
                    $totalTidakTuntas++;
                }
            }
        }
        $rataRata = $countNilai > 0 ? $totalNilai / $countNilai : 0;
    @endphp

    <div class="summary">
        <div class="summary-item">
            <div class="label">Total Data Nilai</div>
            <div class="value">{{ $totalData ?? $nilai->count() ?? 0 }}</div>
            <div class="sub">Semua data nilai</div>
        </div>
        <div class="summary-item">
            <div class="label">Rata-rata Nilai</div>
            <div class="value">{{ number_format($rataRata, 2) }}</div>
            <div class="sub">Semua siswa</div>
        </div>
        <div class="summary-item">
            <div class="label">Siswa Tuntas</div>
            <div class="value">{{ $totalTuntas }}</div>
            <div class="sub">{{ $countNilai > 0 ? number_format($totalTuntas / $countNilai * 100, 1) : 0 }}% dari total</div>
        </div>
        <div class="summary-item">
            <div class="label">Siswa Tidak Tuntas</div>
            <div class="value">{{ $totalTidakTuntas }}</div>
            <div class="sub">{{ $countNilai > 0 ? number_format($totalTidakTuntas / $countNilai * 100, 1) : 0 }}% dari total</div>
        </div>
    </div>

    <!-- ============================================================
    TABEL - GROUPED BY CLASS (URUT: VIIA, VIIB, VIIIA, VIIIB, IXA, IXB)
    ============================================================ -->
    @if(isset($nilai) && $nilai->count() > 0)

        @php
            // Kelompokkan data berdasarkan kelas
            $kelompokKelas = [];
            foreach($nilai as $item) {
                $namaKelas = $item->siswa->kelas->nama_kelas ?? 'Tanpa Kelas';
                if(!isset($kelompokKelas[$namaKelas])) {
                    $kelompokKelas[$namaKelas] = [];
                }
                $kelompokKelas[$namaKelas][] = $item;
            }

            // Urutkan kelas: VIIA, VIIB, VIIIA, VIIIB, IXA, IXB
            $kelasKeys = array_keys($kelompokKelas);
            
            // Definisikan urutan yang benar
            $urutanKelas = ['VIIA', 'VIIB', 'VIIIA', 'VIIIB', 'IXA', 'IXB', 'XA', 'XB', 'XIA', 'XIB', 'XIIA', 'XIIB'];
            
            // Urutkan berdasarkan urutan yang sudah ditentukan
            usort($kelasKeys, function($a, $b) use ($urutanKelas) {
                $posA = array_search($a, $urutanKelas);
                $posB = array_search($b, $urutanKelas);
                
                // Jika tidak ditemukan di urutan, letakkan di akhir
                if($posA === false) $posA = 999;
                if($posB === false) $posB = 999;
                
                return $posA - $posB;
            });

            $totalIterasi = 0;
            $totalKelas = count($kelasKeys);
        @endphp

        @foreach($kelasKeys as $kelasKey)
            @php
                $items = $kelompokKelas[$kelasKey];
                $totalIterasi++;
                $isLast = $totalIterasi == $totalKelas;
                
                // Hitung statistik per kelas
                $totalNilaiKelas = 0;
                $countNilaiKelas = 0;
                $tuntasKelas = 0;
                $tidakTuntasKelas = 0;
                foreach($items as $item) {
                    $na = $item->nilai_akhir_recalculated ?? 0;
                    $totalNilaiKelas += $na;
                    $countNilaiKelas++;
                    if($na >= 75) {
                        $tuntasKelas++;
                    } else {
                        $tidakTuntasKelas++;
                    }
                }
                $rataKelas = $countNilaiKelas > 0 ? $totalNilaiKelas / $countNilaiKelas : 0;
            @endphp

            <div class="kelas-group">
                <div class="kelas-title">
                    KELAS {{ $kelasKey }} <span>({{ count($items) }} Data)</span>
                </div>

                <div class="table-wrapper">
                    <table class="table-nilai">
                        <thead>
                            <tr>
                                <th style="width:4%;">No</th>
                                <th style="width:10%;text-align:left;">NIS</th>
                                <th style="width:16%;text-align:left;">Nama Siswa</th>
                                <th style="width:12%;">Mata Pelajaran</th>
                                <th style="width:7%;">Semester</th>
                                <th style="width:8%;">
                                    Kehadiran
                                    <span class="bobot">(10%)</span>
                                </th>
                                <th style="width:8%;">
                                    Tugas
                                    <span class="bobot">(20%)</span>
                                </th>
                                <th style="width:8%;">
                                    UTS
                                    <span class="bobot">(30%)</span>
                                </th>
                                <th style="width:8%;">
                                    UAS
                                    <span class="bobot">(40%)</span>
                                </th>
                                <th style="width:9%;">Nilai Akhir</th>
                                <th style="width:10%;">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($items as $index => $item)
                                @php 
                                    $nilaiAkhir = $item->nilai_akhir_recalculated ?? 0;
                                    $kehadiran = $item->kehadiran_display ?? $item->kehadiran ?? 0;
                                    $tugas = $item->tugas_display ?? $item->tugas ?? 0;
                                    $uts = $item->uts_display ?? $item->nilai_uts ?? 0;
                                    $uas = $item->uas_display ?? $item->nilai_uas ?? 0;
                                    $tuntas = $nilaiAkhir >= 75;
                                    
                                    $namaSiswa = $item->siswa->nama ?? '-';
                                    $nis = $item->siswa->nis ?? '-';
                                    $namaMapel = $item->mapel->nama_mapel ?? '-';
                                    $semester = $item->semester ?? '-';
                                @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="nis">{{ $nis }}</td>
                                    <td class="nama-siswa">{{ $namaSiswa }}</td>
                                    <td>{{ $namaMapel }}</td>
                                    <td>{{ $semester }}</td>
                                    <td class="nilai-angka">{{ number_format($kehadiran, 0) }}</td>
                                    <td class="nilai-angka">{{ number_format($tugas, 0) }}</td>
                                    <td class="nilai-angka">{{ number_format($uts, 0) }}</td>
                                    <td class="nilai-angka">{{ number_format($uas, 0) }}</td>
                                    <td class="nilai-angka">{{ number_format($nilaiAkhir, 2) }}</td>
                                    <td class="keterangan">
                                        @if($tuntas)
                                            TUNTAS
                                        @else
                                            TIDAK TUNTAS
                                        @endif
                                    </td>
                                </tr>
                            @endforeach

                            {{-- Rata-rata kelas --}}
                            <tr class="rata-rata">
                                <td colspan="5" style="text-align: right; padding-right: 10px;">
                                    <span class="label-rata">RATA-RATA KELAS</span>
                                </td>
                                <td colspan="4" style="text-align: center; font-weight: 700;">
                                    {{ number_format($rataKelas, 2) }}
                                </td>
                                <td colspan="2" style="text-align: center; font-weight: 700;">
                                    Tuntas: {{ $tuntasKelas }} | Tidak: {{ $tidakTuntasKelas }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Page break setelah setiap kelas, kecuali kelas terakhir --}}
            @if(!$isLast)
                <div class="page-break"></div>
            @endif

        @endforeach

    @else
        <div style="text-align: center; padding: 30px; border: 1px solid #000000; background: #f9f9f9; border-radius: 4px;">
            <p style="font-size: 13px; color: #000000; font-weight: 700;">TIDAK ADA DATA NILAI</p>
            <p style="font-size: 10px; color: #000000; margin-top: 4px;">Silakan tambahkan data nilai terlebih dahulu</p>
        </div>
    @endif

    <!-- ============================================================
    FOOTER / TANDA TANGAN
    ============================================================ -->
    <table class="footer-table">
        <tr>
            <!-- SISI KIRI -->
            <td class="left-col">
                <div class="print-date">Dicetak pada: {{ date('d F Y H:i:s') }}</div>
                <div class="print-info">Dokumen ini dicetak dari sistem SIAKAD</div>
            </td>
            
            <!-- SISI KANAN (TANDA TANGAN) -->
            <td class="right-col">
                <div class="ttd-city">{{ $kota ?? 'Rohomoni' }}, {{ date('d F Y') }}</div>
                <div class="ttd-label">Mengetahui,</div>
                <div class="ttd-jabatan">Kepala Sekolah</div>
                
                <!-- RUANG KOSONG UNTUK TTD -->
                <div class="ttd-space"></div>
                
                <!-- NAMA KEPALA SEKOLAH -->
                <div class="ttd-name">{{ $kepalaSekolah ?? 'ACUM SANGADJI, S.Pd' }}</div>
                
                <!-- NIP -->
                <div class="ttd-nip">NIP. {{ $kepalaSekolahNip ?? '197105091994122001' }}</div>
            </td>
        </tr>
    </table>

    <!-- ============================================================
    PAGE NUMBER
    ============================================================ -->
    <div class="page-number">
        Halaman <span class="page-current">1</span> dari <span class="page-total">1</span>
    </div>

</body>
</html>