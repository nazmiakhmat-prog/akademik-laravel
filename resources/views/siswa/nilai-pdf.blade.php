{{-- 
    FILE: views/siswa/nilai-pdf.blade.php
    FUNGSI: Template PDF untuk Nilai Siswa (Siswa)
    DIGUNAKAN OLEH: SiswaNilaiController@downloadPDF
    ROUTE: siswa.nilai.download-pdf (GET)
--}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Nilai Siswa</title>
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
           PAGE SETUP - F4 LANDSCAPE (LEBIH PANJANG)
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
           INFO FILTER / DATA SISWA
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
           TABEL NILAI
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

        .table-nilai tbody td.nama-mapel {
            text-align: left;
            font-weight: 600;
            color: #000000;
            padding-left: 6px;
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

        .table-nilai tbody td .badge-grade {
            font-weight: 700;
            font-size: 10px;
            color: #000000;
        }

        .table-nilai tbody tr:nth-child(even) td {
            background: #f5f5f5;
        }

        .table-nilai tbody tr:nth-child(odd) td {
            background: #ffffff;
        }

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
            LAPORAN NILAI SISWA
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
        <h2>Laporan Nilai Siswa</h2>
        <div class="sub-info">
            Periode: {{ $semester ?? 'Semua Semester' }} {{ $tahun_ajaran ?? 'Semua Tahun' }}
        </div>
    </div>

    <!-- ========================================== -->
    <!-- INFO FILTER / DATA SISWA                 -->
    <!-- ========================================== -->
    <div class="filter-info">
        <table>
            <tr>
                <td class="label">Nama Siswa</td>
                <td class="value">: {{ $siswa->nama ?? '-' }}</td>
                <td class="label" style="padding-left: 20px;">NIS</td>
                <td class="value">: {{ $siswa->nis ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Kelas</td>
                <td class="value">: {{ $siswa->kelas->nama_kelas ?? '-' }}</td>
                <td class="label" style="padding-left: 20px;">Semester</td>
                <td class="value">: {{ $semester ?? 'Semua Semester' }}</td>
            </tr>
            <tr>
                <td class="label">Tahun Ajaran</td>
                <td class="value">: {{ $tahun_ajaran ?? 'Semua Tahun' }}</td>
                <td class="label" style="padding-left: 20px;">Tanggal Cetak</td>
                <td class="value">: {{ date('d F Y H:i:s') }}</td>
            </tr>
        </table>
    </div>

    <!-- ========================================== -->
    <!-- TABEL NILAI                               -->
    <!-- ========================================== -->
    <div class="table-wrapper">
        <table class="table-nilai" id="tableNilai">
            <thead>
                <tr>
                    <th style="width: 25px;">No</th>
                    <th style="text-align: left; min-width: 130px;">Mata Pelajaran</th>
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
                    <th style="width: 65px;">Nilai Akhir</th>
                    <th style="width: 50px;">Grade</th>
                    <th style="width: 75px;">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($nilaiList as $index => $nilai)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="nama-mapel">{{ $nilai->mataPelajaran->nama_mapel ?? 'Tidak Diketahui' }}</td>
                        <td class="nilai-angka">{{ $nilai->kehadiran ?? 0 }}</td>
                        <td class="nilai-angka">{{ $nilai->tugas ?? 0 }}</td>
                        <td class="nilai-angka">{{ $nilai->nilai_uts ?? 0 }}</td>
                        <td class="nilai-angka">{{ $nilai->nilai_uas ?? 0 }}</td>
                        <td class="nilai-angka">
                            @if($nilai->nilai_akhir !== null)
                                {{ number_format($nilai->nilai_akhir, 2) }}
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            @if($nilai->grade && $nilai->grade != '-')
                                <span class="badge-grade">{{ $nilai->grade }}</span>
                            @else
                                -
                            @endif
                        </td>
                        <td class="keterangan 
                            {{ $nilai->keterangan == 'Tuntas' ? 'tuntas' : ($nilai->keterangan == 'Tidak Tuntas' ? 'tidak-tuntas' : 'belum') }}">
                            {{ $nilai->keterangan ?? 'Belum Dinilai' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="text-align: center; padding: 15px; font-style: italic; color: #000000;">
                            Tidak ada data nilai untuk periode yang dipilih
                        </td>
                    </tr>
                @endforelse
            </tbody>
            @if(isset($nilaiList) && $nilaiList->count() > 0)
                @php
                    $totalMapel = $nilaiList->count();
                    $totalTuntas = $nilaiList->filter(function($item) {
                        return $item->keterangan == 'Tuntas';
                    })->count();
                    $totalTidakTuntas = $nilaiList->filter(function($item) {
                        return $item->keterangan == 'Tidak Tuntas';
                    })->count();
                    $totalBelumDinilai = $nilaiList->filter(function($item) {
                        return $item->keterangan == 'Belum Dinilai' || $item->keterangan === null;
                    })->count();
                    $rataRata = $nilaiList->filter(function($item) {
                        return $item->nilai_akhir !== null;
                    })->avg('nilai_akhir') ?? 0;
                @endphp
                <tfoot>
                    <tr>
                        <td colspan="2" style="text-align: right;">Total Mata Pelajaran</td>
                        <td colspan="7" style="text-align: center; font-weight: 700;">{{ $totalMapel }}</td>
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
    @if(isset($nilaiList) && $nilaiList->count() > 0)
        @php
            $nilaiTertinggi = $nilaiList->filter(function($item) {
                return $item->nilai_akhir !== null;
            })->max('nilai_akhir') ?? 0;
            $nilaiTerendah = $nilaiList->filter(function($item) {
                return $item->nilai_akhir !== null;
            })->min('nilai_akhir') ?? 0;
            $nilaiRataRata = $nilaiList->filter(function($item) {
                return $item->nilai_akhir !== null;
            })->avg('nilai_akhir') ?? 0;
        @endphp
        <div class="statistik">
            <table>
                <tr>
                    <td class="label-stat">Total Mata Pelajaran</td>
                    <td class="value-stat">: {{ $totalMapel }}</td>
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