<?php

namespace App\Exports;

use App\Models\Nilai;
use App\Models\Siswa;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Validators\Failure;

class NilaiImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure
{
    protected $mataPelajaranId;
    protected $kelasId;
    protected $semester;
    protected $tahunAjaran;
    protected $errors = [];

    public function __construct($mataPelajaranId, $kelasId, $semester, $tahunAjaran)
    {
        $this->mataPelajaranId = $mataPelajaranId;
        $this->kelasId = $kelasId;
        $this->semester = $semester;
        $this->tahunAjaran = $tahunAjaran;
    }

    public function model(array $row)
    {
        // Cari siswa berdasarkan NIS
        $siswa = Siswa::where('nis', $row['nis'])
                      ->where('kelas_id', $this->kelasId)
                      ->first();

        if (!$siswa) {
            $this->errors[] = "Siswa dengan NIS {$row['nis']} tidak ditemukan di kelas ini.";
            return null;
        }

        // Hitung nilai akhir
        $kehadiran = $row['kehadiran'] ?? 0;
        $tugas = $row['tugas'] ?? 0;
        $uts = $row['uts'] ?? 0;
        $uas = $row['uas'] ?? 0;

        $nilaiAkhir = ($kehadiran * 0.10) + ($tugas * 0.20) + ($uts * 0.30) + ($uas * 0.40);
        $nilaiAkhir = round($nilaiAkhir, 2);

        // Tentukan grade
        $grade = $this->getGrade($nilaiAkhir);
        $keterangan = $nilaiAkhir >= 70 ? 'Tuntas' : 'Tidak Tuntas';

        // Cek apakah nilai sudah ada
        $existing = Nilai::where('siswa_id', $siswa->id)
                         ->where('mata_pelajaran_id', $this->mataPelajaranId)
                         ->where('semester', $this->semester)
                         ->where('tahun_ajaran', $this->tahunAjaran)
                         ->first();

        if ($existing) {
            // Update nilai yang sudah ada
            $existing->update([
                'kehadiran' => $kehadiran,
                'tugas' => $tugas,
                'nilai_uts' => $uts,
                'nilai_uas' => $uas,
                'nilai_akhir' => $nilaiAkhir,
                'grade' => $grade,
                'keterangan' => $keterangan,
            ]);
            return null;
        }

        // Buat nilai baru
        return new Nilai([
            'siswa_id' => $siswa->id,
            'mata_pelajaran_id' => $this->mataPelajaranId,
            'semester' => $this->semester,
            'tahun_ajaran' => $this->tahunAjaran,
            'kehadiran' => $kehadiran,
            'tugas' => $tugas,
            'nilai_uts' => $uts,
            'nilai_uas' => $uas,
            'nilai_akhir' => $nilaiAkhir,
            'grade' => $grade,
            'keterangan' => $keterangan,
        ]);
    }

    private function getGrade($nilaiAkhir)
    {
        if ($nilaiAkhir >= 90) return 'A';
        if ($nilaiAkhir >= 80) return 'B';
        if ($nilaiAkhir >= 70) return 'C';
        if ($nilaiAkhir >= 60) return 'D';
        return 'E';
    }

    public function rules(): array
    {
        return [
            'nis' => 'required|string',
            'tugas' => 'nullable|numeric|min:0|max:100',
            'uts' => 'nullable|numeric|min:0|max:100',
            'uas' => 'nullable|numeric|min:0|max:100',
            'kehadiran' => 'nullable|numeric|min:0|max:100',
        ];
    }

    public function onFailure(Failure ...$failures)
    {
        foreach ($failures as $failure) {
            $this->errors[] = "Baris {$failure->row()}: " . implode(', ', $failure->errors());
        }
    }

    public function getErrors()
    {
        return $this->errors;
    }
}