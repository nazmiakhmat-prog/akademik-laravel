<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class NilaiRekapExport implements FromArray, WithHeadings, WithStyles, ShouldAutoSize
{
    /**
     * @var array $data Data untuk export
     */
    protected array $data;

    /**
     * Constructor
     * 
     * @param array $data Data yang akan diexport
     */
    public function __construct(array $data)
    {
        $this->data = $data;
    }

    /**
     * @return array
     */
    public function array(): array
    {
        $rows = [];
        $no = 1;
        
        // Baris kosong untuk spasi
        $rows[] = [];
        
        // Header Judul
        $rows[] = ['REKAP NILAI SISWA'];
        $rows[] = [];
        
        // Informasi Filter
        $rows[] = ['Mata Pelajaran:', $this->data['mapelTerpilih']->nama_mapel ?? '-'];
        $rows[] = ['Kelas:', $this->data['kelasTerpilih']->nama_kelas ?? '-'];
        $rows[] = ['Semester:', $this->data['semester'] ?? '-'];
        $rows[] = ['Tahun Ajaran:', $this->data['tahun_ajaran'] ?? '-'];
        $rows[] = [];
        
        // Header Tabel
        $rows[] = ['No', 'NIS', 'Nama Siswa', 'Kehadiran', 'Tugas', 'UTS', 'UAS', 'Nilai Akhir', 'Keterangan'];
        
        // Data Siswa
        foreach ($this->data['siswaList'] as $siswa) {
            $nilai = $this->data['nilaiMap'][$siswa->id] ?? null;
            
            if ($nilai) {
                $kehadiran = is_numeric($nilai->kehadiran) ? number_format($nilai->kehadiran, 2) : '-';
                $tugas = is_numeric($nilai->tugas) ? number_format($nilai->tugas, 2) : '-';
                $uts = is_numeric($nilai->nilai_uts) ? number_format($nilai->nilai_uts, 2) : '-';
                $uas = is_numeric($nilai->nilai_uas) ? number_format($nilai->nilai_uas, 2) : '-';
                $nilaiAkhir = is_numeric($nilai->nilai_akhir) ? number_format($nilai->nilai_akhir, 2) : '-';
                $keterangan = $nilai->keterangan ?? '-';
            } else {
                $kehadiran = '-';
                $tugas = '-';
                $uts = '-';
                $uas = '-';
                $nilaiAkhir = '-';
                $keterangan = '-';
            }
            
            $rows[] = [
                $no++,
                $siswa->nis ?? '-',
                $siswa->nama ?? '-',
                $kehadiran,
                $tugas,
                $uts,
                $uas,
                $nilaiAkhir,
                $keterangan
            ];
        }
        
        // Baris kosong sebelum statistik
        $rows[] = [];
        $rows[] = ['STATISTIK NILAI'];
        $rows[] = [];
        
        // Statistik
        $rows[] = ['Rata-rata Kehadiran:', $this->data['rata_kehadiran'] ?? 0 . ' / 100'];
        $rows[] = ['Rata-rata Tugas:', $this->data['rata_tugas'] ?? 0 . ' / 100'];
        $rows[] = ['Rata-rata UTS:', $this->data['rata_uts'] ?? 0 . ' / 100'];
        $rows[] = ['Rata-rata UAS:', $this->data['rata_uas'] ?? 0 . ' / 100'];
        $rows[] = ['Rata-rata Nilai Akhir:', $this->data['rata_akhir'] ?? 0 . ' / 100'];
        $rows[] = ['Total Siswa:', $this->data['total_siswa'] ?? 0 . ' Siswa'];
        $rows[] = [];
        $rows[] = ['Dicetak pada:', date('d/m/Y H:i:s')];
        
        return $rows;
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [];
    }

    /**
     * @param Worksheet $sheet
     * @return array
     */
    public function styles(Worksheet $sheet)
    {
        // Merge cells untuk judul
        $sheet->mergeCells('B2:H2');
        $sheet->setCellValue('B2', 'REKAP NILAI SISWA');
        
        // Style untuk judul
        $sheet->getStyle('B2')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 16,
                'color' => ['rgb' => '1E40AF'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);
        
        // Style untuk header tabel (baris ke-9 = index 9)
        $sheet->getStyle('A9:I9')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '1E40AF'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                ],
            ],
        ]);
        
        // Style untuk data (mulai baris 10)
        $lastRow = $sheet->getHighestRow();
        $sheet->getStyle('A10:I' . $lastRow)->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                ],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);
        
        // Style untuk statistik
        $statStartRow = $lastRow + 2;
        $sheet->getStyle('A' . $statStartRow . ':B' . ($statStartRow + 7))->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 11,
            ],
        ]);
        
        // Style khusus untuk "STATISTIK NILAI"
        $sheet->getStyle('A' . ($lastRow + 2))->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 14,
                'color' => ['rgb' => '1E40AF'],
            ],
        ]);
        
        // Warna bergantian untuk data (zebra)
        $row = 10;
        $isEven = false;
        while ($row <= $lastRow) {
            if ($isEven) {
                $sheet->getStyle('A' . $row . ':I' . $row)->applyFromArray([
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'F3F4F6'],
                    ],
                ]);
            }
            $isEven = !$isEven;
            $row++;
        }
        
        // Auto-size columns
        foreach (range('A', 'I') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        
        return [];
    }
}