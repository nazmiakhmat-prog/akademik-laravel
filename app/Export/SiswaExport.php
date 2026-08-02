<?php

namespace App\Exports;

use App\Models\Siswa;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithTitle;

class SiswaExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize, WithTitle
{
    protected $siswaList;

    public function __construct($siswaList)
    {
        $this->siswaList = $siswaList;
    }

    /**
     * Mengambil data yang akan diexport
     */
    public function collection()
    {
        return $this->siswaList;
    }

    /**
     * Header untuk setiap kolom
     */
    public function headings(): array
    {
        return [
            'NO',
            'NIS',
            'NAMA SISWA',
            'JENIS KELAMIN',
            'KELAS',
            'MATA PELAJARAN'
        ];
    }

    /**
     * Mapping data untuk setiap baris
     */
    public function map($siswa): array
    {
        static $no = 0;
        $no++;
        
        return [
            $no,
            $siswa->nis ?? '-',
            $siswa->nama,
            $siswa->jenis_kelamin == 'L' ? 'Laki-laki' : ($siswa->jenis_kelamin == 'P' ? 'Perempuan' : '-'),
            $siswa->kelas->nama_kelas ?? '-',
            $siswa->mata_pelajaran_diajar ?? '-'
        ];
    }

    /**
     * Styling untuk sheet
     */
    public function styles(Worksheet $sheet)
    {
        // Style untuk header
        $sheet->getStyle('A1:F1')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 11,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => '22914F'],
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
            ],
        ]);

        // Style untuk data
        $sheet->getStyle('A2:F' . ($this->siswaList->count() + 1))->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
            ],
            'alignment' => [
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
        ]);

        // Set tinggi baris header
        $sheet->getRowDimension(1)->setRowHeight(25);
    }

    /**
     * Judul sheet
     */
    public function title(): string
    {
        return 'Data Siswa';
    }
}