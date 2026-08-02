{{-- 
    FILE: views/guru/nilai/rekap-pdf.blade.php
    FUNGSI: Template PDF untuk Rekap Nilai Siswa (Guru)
    DIGUNAKAN OLEH: GuruNilaiController@downloadPDF
    ROUTE: guru.nilai.download-pdf (GET)
--}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Nilai Siswa</title>
    <style>
        /* ============================================
           GLOBAL STYLES - Times New Roman, Hitam Putih
           UKURAN F4 LANDSCAPE UNTUK TABEL LEBAR
        ============================================ */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 11px;
            color: #000000;
            background: #ffffff;
            padding: 10px 15px;
            line-height: 1.4;
        }

        /* ============================================
           PAGE SETUP - F4 LANDSCAPE
        ============================================ */
        @page {
            margin: 10mm 15mm 10mm 15mm;
            size: F4 landscape;
        }

        /* ============================================
           HEADER / KOP SURAT
        ============================================ */
        .header {
            text-align: center;
            border-bottom: 3px double #000000;
            padding-bottom: 8px;
            margin-bottom: 10px;
        }

        .header .logo-sekolah {
            font-size: 18px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #000000;
        }

        .header .sub-title {
            font-size: 12px;
            font-weight: 600;
            margin-top: 2px;
            color: #000000;
        }

        .header .alamat {
            font-size: 10px;
            color: #000000;
            margin-top: 2px;
        }

        /* ============================================
           JUDUL LAPORAN
        ============================================ */
        .title-section {
            text-align: center;
            margin-bottom: 8px;
        }

        .title-section h2 {
            font-size: 15px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #000000;
            margin-bottom: 2px;
        }

        .title-section .sub-info {
            font-size: 11px;
            color: #000000;
            font-style: italic;
        }

        /* ============================================
           INFO FILTER / KRITERIA
        ============================================ */
        .filter-info {
            margin-bottom: 8px;
            padding: 5px 10px;
            border: 1px solid #000000;
            background: #f9f9f9;
            font-size: 10px;
            color: #000000;
        }

        .filter-info table {
            width: 100%;
            border-collapse: collapse;
        }

        .filter-info td {
            padding: 1px 6px;
            color: #000000;
        }

        .filter-info .label {
            font-weight: 700;
            width: 100px;
            color: #000000;
        }

        .filter-info .value {
            font-weight: 400;
            color: #000000;
        }

        /* ============================================
           TABEL REKAP NILAI
        ============================================ */
        .table-wrapper {
            margin-top: 6px;
        }

        .table-nilai {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
            color: #000000;
        }

        .table-nilai thead th {
            background: #000000;
            color: #ffffff;
            font-weight: 700;
            padding: 4px 5px;
            text-align: center;
            border: 1px solid #000000;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        /* Header untuk bobot */
        .table-nilai thead th .bobot {
            display: block;
            font-weight: 400;
            font-size: 8px;
            color: #cccccc;
            margin-top: 1px;
        }

        .table-nilai tbody td {
            padding: 3px 5px;
            border: 1px solid #000000;
            text-align: center;
            vertical-align: middle;
            color: #000000;
            font-size: 10px;
        }

        .table-nilai tbody td:first-child {
            text-align: center;
            font-weight: 700;
        }

        .table-nilai tbody td.nama-siswa {
            text-align: left;
            font-weight: 600;
            color: #000000;
            padding-left: 6px;
        }

        .table-nilai tbody td.nis {
            text-align: center;
            font-size: 9px;
            color: #000000;
        }

        .table-nilai tbody td.nilai-angka {
            font-weight: 700;
            color: #000000;
        }

        .table-nilai tbody td.keterangan {
            font-weight: 700;
            text-transform: uppercase;
            font-size: 9px;
        }

        .table-nilai tbody td.keterangan.tuntas {
            color: #000000;
        }

        .table-nilai tbody td.keterangan.tidak-tuntas {
            color: #000000;
        }

        .table-nilai tbody td.keterangan.belum {
            color: #000000;
        }

        /* Baris genap untuk keterbacaan (hitam putih) */
        .table-nilai tbody tr:nth-child(even) td {
            background: #f5f5f5;
        }

        .table-nilai tbody tr:nth-child(odd) td {
            background: #ffffff;
        }

        /* Baris total / footer */
        .table-nilai tfoot td {
            padding: 4px 6px;
            border: 1px solid #000000;
            text-align: center;
            font-weight: 700;
            background: #e8e8e8;
            color: #000000;
            font-size: 10px;
        }

        .table-nilai tfoot td:first-child {
            text-align: right;
            padding-right: 10px;
        }

        /* ============================================
           STATISTIK / RINGKASAN
        ============================================ */
        .statistik {
            margin-top: 8px;
            padding: 6px 10px;
            border: 1px solid #000000;
            background: #f9f9f9;
            font-size: 10px;
            color: #000000;
        }

        .statistik table {
            width: 100%;
            border-collapse: collapse;
        }

        .statistik td {
            padding: 2px 8px;
            color: #000000;
        }

        .statistik .label-stat {
            font-weight: 700;
            width: 120px;
            color: #000000;
        }

        .statistik .value-stat {
            font-weight: 600;
            color: #000000;
        }

        .statistik .stat-divider {
            border-left: 1px solid #cccccc;
            padding-left: 16px;
        }

        /* ============================================
           FOOTER / TANDA TANGAN
           MENGGUNAKAN TABEL UNTUK SEJAJAR
           TANPA GARIS, NIP LANGSUNG DI BAWAH NAMA
        ============================================ */
        .footer-table {
            width: 100%;
            margin-top: 16px;
            padding-top: 8px;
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
            font-size: 10px;
            color: #000000;
            margin-bottom: 2px;
        }

        .footer-table .print-info {
            font-size: 9px;
            color: #000000;
        }

        .footer-table .ttd-city {
            font-size: 10px;
            color: #000000;
            margin-bottom: 4px;
        }

        .footer-table .ttd-label {
            font-size: 9px;
            color: #000000;
            margin-bottom: 2px;
        }

        .footer-table .ttd-jabatan {
            font-size: 11px;
            font-weight: 700;
            color: #000000;
            margin-top: 4px;
            margin-bottom: 2px;
        }

        /* RUANG KOSONG UNTUK TTD - 40px */
        .footer-table .ttd-space {
            height: 40px;
            width: 100%;
        }

        /* NAMA KEPALA SEKOLAH */
        .footer-table .ttd-name {
            font-size: 12px;
            font-weight: 700;
            color: #000000;
            margin-top: 2px;
            margin-bottom: 2px;
            text-decoration: none;
            letter-spacing: 0.5px;
        }

        /* NIP - LANGSUNG DI BAWAH NAMA, TANPA GARIS */
        .footer-table .ttd-nip {
            font-size: 10px;
            color: #000000;
            margin-top: 2px;
            text-align: center;
            letter-spacing: 0.3px;
            font-weight: 600;
        }

        /* ============================================
           PAGE NUMBER
        ============================================ */
        .page-number {
            text-align: center;
            font-size: 9px;
            color: #000000;
            margin-top: 10px;
            border-top: 1px solid #dddddd;
            padding-top: 6px;
        }

        /* ============================================
           PRINT OPTIMIZATION
        ============================================ */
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

            .table-nilai tfoot td {
                background: #e8e8e8 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .filter-info {
                background: #f9f9f9 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .statistik {
                background: #f9f9f9 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }

        /* ============================================
           UTILITY
        ============================================ */
        .text-left { text-align: left; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .fw-bold { font-weight: 700; }
        .mt-1 { margin-top: 3px; }
        .mb-1 { margin-bottom: 3px; }
        .mt-2 { margin-top: 6px; }
        .mb-2 { margin-bottom: 6px; }
    </style>
</head>
<body>

    <!-- ========================================== -->
    <!-- HEADER / KOP SURAT                       -->
    <!-- ========================================== -->
    <div class="header">
        <div class="logo-sekolah">
            {{ $sekolah->nama_sekolah ?? 'SMP NEGERI 66 MALUKU TENGAH' }}
        </div>
        <div class="sub-title">
            LAPORAN REKAP NILAI SISWA
        </div>
        <div class="alamat">
            {{ $sekolah->alamat ?? 'Jl. Wae Ira No. 123, Rohomoni, Kec. Pulau Haruku' }}
            @if(isset($sekolah->telepon) || isset($sekolah->email))
                | 
                @if(isset($sekolah->telepon)) Telp: {{ $sekolah->telepon }} @endif
                @if(isset($sekolah->email)) Email: {{ $sekolah->email }} @endif
            @endif
        </div>
    </div>

    <!-- ========================================== -->
    <!-- JUDUL LAPORAN                             -->
    <!-- ========================================== -->
    <div class="title-section">
        <h2>Rekap Nilai Siswa</h2>
        <div class="sub-info">
            Periode: {{ $semester ?? 'Ganjil' }} {{ $tahun_ajaran ?? date('Y') . '/' . (date('Y') + 1) }}
        </div>
    </div>

    <!-- ========================================== -->
    <!-- INFO FILTER                               -->
    <!-- ========================================== -->
    <div class="filter-info">
        <table>
            <tr>
                <td class="label">Kelas</td>
                <td class="value">: {{ $kelas->nama_kelas ?? 'Semua Kelas' }}</td>
                <td class="label" style="padding-left: 20px;">Mata Pelajaran</td>
                <td class="value">: {{ $mataPelajaran->nama_mapel ?? 'Semua Mapel' }}</td>
            </tr>
            <tr>
                <td class="label">Semester</td>
                <td class="value">: {{ $semester ?? 'Ganjil' }}</td>
                <td class="label" style="padding-left: 20px;">Tahun Ajaran</td>
                <td class="value">: {{ $tahun_ajaran ?? date('Y') . '/' . (date('Y') + 1) }}</td>
            </tr>
            <tr>
                <td class="label">Guru Pengajar</td>
                <td class="value">: {{ $guruNama ?? auth()->user()->guru->nama ?? '-' }}</td>
                <td class="label" style="padding-left: 20px;">Tanggal Cetak</td>
                <td class="value">: {{ date('d F Y H:i:s') }}</td>
            </tr>
        </table>
    </div>

    <!-- ========================================== -->
    <!-- TABEL REKAP NILAI                         -->
    <!-- ========================================== -->
    <div class="table-wrapper">
        <table class="table-nilai" id="tableRekap">
            <thead>
                <tr>
                    <th style="width: 20px;">No</th>
                    <th style="text-align: left; min-width: 120px;">Nama Siswa</th>
                    <th style="width: 60px;">NIS</th>
                    <th style="width: 55px;">
                        Kehadiran
                        <span class="bobot">(10%)</span>
                    </th>
                    <th style="width: 55px;">
                        Tugas
                        <span class="bobot">(20%)</span>
                    </th>
                    <th style="width: 55px;">
                        UTS
                        <span class="bobot">(30%)</span>
                    </th>
                    <th style="width: 55px;">
                        UAS
                        <span class="bobot">(40%)</span>
                    </th>
                    <th style="width: 60px;">Nilai Akhir</th>
                    <th style="width: 70px;">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rekapData as $index => $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="nama-siswa">{{ $item['siswa']->nama ?? '-' }}</td>
                        <td class="nis">{{ $item['siswa']->nis ?? '-' }}</td>
                        <td class="nilai-angka">{{ $item['kehadiran'] !== '-' ? $item['kehadiran'] : '-' }}</td>
                        <td class="nilai-angka">{{ $item['tugas'] !== '-' ? $item['tugas'] : '-' }}</td>
                        <td class="nilai-angka">{{ $item['uts'] !== '-' ? $item['uts'] : '-' }}</td>
                        <td class="nilai-angka">{{ $item['uas'] !== '-' ? $item['uas'] : '-' }}</td>
                        <td class="nilai-angka">
                            @php
                                $nilaiAkhir = is_numeric($item['nilai_akhir']) ? $item['nilai_akhir'] : null;
                            @endphp
                            {{ $nilaiAkhir !== null ? number_format($nilaiAkhir, 2) : '-' }}
                        </td>
                        <td class="keterangan 
                            {{ $item['keterangan'] == 'Tuntas' ? 'tuntas' : ($item['keterangan'] == 'Tidak Tuntas' ? 'tidak-tuntas' : 'belum') }}">
                            {{ $item['keterangan'] }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="text-align: center; padding: 15px; font-style: italic; color: #000000;">
                            Tidak ada data rekap nilai untuk kriteria yang dipilih
                        </td>
                    </tr>
                @endforelse
            </tbody>
            @if(isset($rekapData) && $rekapData->count() > 0)
                @php
                    $totalSiswa = $rekapData->count();
                    $totalTuntas = $rekapData->filter(function($item) {
                        return $item['keterangan'] == 'Tuntas';
                    })->count();
                    $totalTidakTuntas = $rekapData->filter(function($item) {
                        return $item['keterangan'] == 'Tidak Tuntas';
                    })->count();
                    $totalBelumDinilai = $rekapData->filter(function($item) {
                        return $item['keterangan'] == 'Belum Dinilai';
                    })->count();
                    $rataRata = $rekapData->filter(function($item) {
                        return is_numeric($item['nilai_akhir']);
                    })->avg('nilai_akhir') ?? 0;
                @endphp
                <tfoot>
                    <tr>
                        <td colspan="2" style="text-align: right;">Jumlah Siswa</td>
                        <td colspan="7" style="text-align: center; font-weight: 700;">{{ $totalSiswa }}</td>
                    </tr>
                    <tr>
                        <td colspan="2" style="text-align: right;">Tuntas</td>
                        <td colspan="7" style="text-align: center; font-weight: 700;">{{ $totalTuntas }}</td>
                    </tr>
                    <tr>
                        <td colspan="2" style="text-align: right;">Tidak Tuntas</td>
                        <td colspan="7" style="text-align: center; font-weight: 700;">{{ $totalTidakTuntas }}</td>
                    </tr>
                    <tr>
                        <td colspan="2" style="text-align: right;">Belum Dinilai</td>
                        <td colspan="7" style="text-align: center; font-weight: 700;">{{ $totalBelumDinilai }}</td>
                    </tr>
                    <tr>
                        <td colspan="2" style="text-align: right;">Rata-rata Nilai</td>
                        <td colspan="7" style="text-align: center; font-weight: 700;">{{ number_format($rataRata, 2) }}</td>
                    </tr>
                </tfoot>
            @endif
        </table>
    </div>

    <!-- ========================================== -->
    <!-- STATISTIK / RINGKASAN                    -->
    <!-- ========================================== -->
    @if(isset($rekapData) && $rekapData->count() > 0)
        @php
            $nilaiTertinggi = $rekapData->filter(function($item) {
                return is_numeric($item['nilai_akhir']);
            })->max('nilai_akhir') ?? 0;
            $nilaiTerendah = $rekapData->filter(function($item) {
                return is_numeric($item['nilai_akhir']);
            })->min('nilai_akhir') ?? 0;
            $nilaiRataRata = $rekapData->filter(function($item) {
                return is_numeric($item['nilai_akhir']);
            })->avg('nilai_akhir') ?? 0;
        @endphp
        <div class="statistik">
            <table>
                <tr>
                    <td class="label-stat">Total Siswa</td>
                    <td class="value-stat">: {{ $totalSiswa }}</td>
                    <td class="stat-divider"></td>
                    <td class="label-stat">Nilai Tertinggi</td>
                    <td class="value-stat">: {{ $nilaiTertinggi > 0 ? number_format($nilaiTertinggi, 2) : '-' }}</td>
                </tr>
                <tr>
                    <td class="label-stat">Tuntas</td>
                    <td class="value-stat">: {{ $totalTuntas }}</td>
                    <td class="stat-divider"></td>
                    <td class="label-stat">Nilai Terendah</td>
                    <td class="value-stat">: {{ $nilaiTerendah > 0 ? number_format($nilaiTerendah, 2) : '-' }}</td>
                </tr>
                <tr>
                    <td class="label-stat">Tidak Tuntas</td>
                    <td class="value-stat">: {{ $totalTidakTuntas }}</td>
                    <td class="stat-divider"></td>
                    <td class="label-stat">Rata-rata</td>
                    <td class="value-stat">: {{ number_format($nilaiRataRata, 2) }}</td>
                </tr>
                <tr>
                    <td class="label-stat">Belum Dinilai</td>
                    <td class="value-stat">: {{ $totalBelumDinilai }}</td>
                    <td class="stat-divider"></td>
                    <td class="label-stat">KKM</td>
                    <td class="value-stat">: {{ $kkm ?? 70 }}</td>
                </tr>
            </table>
        </div>
    @endif

    <!-- ========================================== -->
    <!-- FOOTER / TANDA TANGAN                    -->
    <!-- MENGGUNAKAN TABEL AGAR SEJAJAR           -->
    <!-- TANPA GARIS, NIP LANGSUNG DI BAWAH NAMA  -->
    <!-- ========================================== -->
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
                
                <!-- RUANG KOSONG UNTUK TTD (40px) -->
                <div class="ttd-space"></div>
                
                <!-- NAMA KEPALA SEKOLAH -->
                <div class="ttd-name">{{ $kepalaSekolah ?? 'Acum Sangadji, S.Pd' }}</div>
                
                <!-- NIP - LANGSUNG DI BAWAH NAMA, TANPA GARIS -->
                <div class="ttd-nip">NIP. {{ $kepalaSekolahNip ?? '197105091994122001' }}</div>
            </td>
        </tr>
    </table>

    <!-- ========================================== -->
    <!-- PAGE NUMBER                               -->
    <!-- ========================================== -->
    <div class="page-number">
        Halaman <span class="page-current">1</span> dari <span class="page-total">1</span>
    </div>

</body>
</html>