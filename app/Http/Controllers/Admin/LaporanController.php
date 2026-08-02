<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Nilai;
use App\Models\Jadwal;
use App\Models\Guru;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\Mapel;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    /**
     * Halaman utama laporan
     */
    public function index()
    {
        return view('admin.laporan.index');
    }

    /**
     * Laporan Nilai
     */
    public function nilai(Request $request)
    {
        $kelasList = Kelas::all();
        $mapelList = Mapel::all();
        
        $query = Nilai::with(['siswa', 'siswa.kelas', 'mapel']);
        
        // Filter berdasarkan kelas
        if ($request->filled('kelas_id')) {
            $query->whereHas('siswa', function($q) use ($request) {
                $q->where('kelas_id', $request->kelas_id);
            });
        }
        
        // Filter berdasarkan mata pelajaran
        if ($request->filled('mapel_id')) {
            $query->where('mata_pelajaran_id', $request->mapel_id);
        }
        
        // Filter berdasarkan semester (Ganjil/Genap)
        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }
        
        // Filter berdasarkan tahun ajaran
        if ($request->filled('tahun_ajaran')) {
            $query->where('tahun_ajaran', $request->tahun_ajaran);
        }
        
        $nilai = $query->orderBy('created_at', 'desc')->get();
        
        // Hitung ulang nilai akhir dengan bobot yang benar untuk setiap data
        $totalNilai = 0;
        $totalTuntas = 0;
        $totalTidakTuntas = 0;
        $siswaIds = [];
        
        foreach ($nilai as $item) {
            // Ambil komponen nilai
            $kehadiran = $item->kehadiran ?? 0;
            $tugas = $item->tugas ?? 0;
            $uts = $item->nilai_uts ?? 0;
            $uas = $item->nilai_uas ?? 0;
            
            // Hitung nilai akhir dengan bobot: Kehadiran 10%, Tugas 20%, UTS 30%, UAS 40%
            $nilaiAkhir = ($kehadiran * 0.1) + ($tugas * 0.2) + ($uts * 0.3) + ($uas * 0.4);
            
            // Simpan nilai yang sudah dihitung ulang ke item untuk digunakan di view
            $item->nilai_akhir_recalculated = $nilaiAkhir;
            $item->kehadiran_display = $kehadiran;
            $item->tugas_display = $tugas;
            $item->uts_display = $uts;
            $item->uas_display = $uas;
            
            // Koleksi ID siswa untuk menghitung total siswa unik
            if ($item->siswa_id) {
                $siswaIds[] = $item->siswa_id;
            }
            
            // Hitung statistik
            $totalNilai += $nilaiAkhir;
            if ($nilaiAkhir >= 75) {
                $totalTuntas++;
            } else {
                $totalTidakTuntas++;
            }
        }
        
        // Total siswa unik
        $totalSiswa = count(array_unique($siswaIds));
        
        // Rata-rata nilai
        $rataRata = $nilai->count() > 0 ? $totalNilai / $nilai->count() : 0;
        
        // Data per kelas untuk grafik
        $dataPerKelas = [];
        foreach ($kelasList as $kelas) {
            $nilaiKelas = $nilai->filter(function($item) use ($kelas) {
                return isset($item->siswa->kelas_id) && $item->siswa->kelas_id == $kelas->id;
            });
            
            // Hitung rata-rata dengan bobot yang benar
            $totalNilaiKelas = 0;
            $tuntasKelas = 0;
            foreach ($nilaiKelas as $item) {
                $kehadiran = $item->kehadiran ?? 0;
                $tugas = $item->tugas ?? 0;
                $uts = $item->nilai_uts ?? 0;
                $uas = $item->nilai_uas ?? 0;
                $nilaiAkhir = ($kehadiran * 0.1) + ($tugas * 0.2) + ($uts * 0.3) + ($uas * 0.4);
                $totalNilaiKelas += $nilaiAkhir;
                if ($nilaiAkhir >= 75) {
                    $tuntasKelas++;
                }
            }
            
            $dataPerKelas[] = [
                'nama' => $kelas->nama_kelas,
                'rata' => $nilaiKelas->count() > 0 ? $totalNilaiKelas / $nilaiKelas->count() : 0,
                'tuntas' => $tuntasKelas,
                'total' => $nilaiKelas->count(),
            ];
        }
        
        $tahunAjaranOptions = ['2023/2024', '2024/2025', '2025/2026'];
        $semesterOptions = ['Ganjil', 'Genap'];
        
        return view('admin.laporan.nilai', compact(
            'nilai', 
            'kelasList', 
            'mapelList', 
            'dataPerKelas',
            'totalSiswa', 
            'rataRata', 
            'totalTuntas', 
            'totalTidakTuntas',
            'tahunAjaranOptions', 
            'semesterOptions'
        ));
    }

    /**
     * Export PDF Laporan Nilai
     */
    public function nilaiPDF(Request $request)
    {
        $query = Nilai::with(['siswa', 'siswa.kelas', 'mapel']);
        
        if ($request->filled('kelas_id')) {
            $query->whereHas('siswa', fn($q) => $q->where('kelas_id', $request->kelas_id));
        }
        if ($request->filled('mapel_id')) {
            $query->where('mata_pelajaran_id', $request->mapel_id);
        }
        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }
        if ($request->filled('tahun_ajaran')) {
            $query->where('tahun_ajaran', $request->tahun_ajaran);
        }
        
        $nilai = $query->orderBy('created_at', 'desc')->get();
        
        // Hitung ulang nilai akhir dengan bobot yang benar untuk setiap data
        foreach ($nilai as $item) {
            $kehadiran = $item->kehadiran ?? 0;
            $tugas = $item->tugas ?? 0;
            $uts = $item->nilai_uts ?? 0;
            $uas = $item->nilai_uas ?? 0;
            
            $nilaiAkhir = ($kehadiran * 0.1) + ($tugas * 0.2) + ($uts * 0.3) + ($uas * 0.4);
            
            $item->nilai_akhir_recalculated = $nilaiAkhir;
            $item->kehadiran_display = $kehadiran;
            $item->tugas_display = $tugas;
            $item->uts_display = $uts;
            $item->uas_display = $uas;
            $item->keterangan_display = $nilaiAkhir >= 75 ? 'Tuntas' : 'Tidak Tuntas';
        }
        
        // Hitung statistik
        $totalData = $nilai->count();
        $totalTuntas = $nilai->filter(function($item) {
            return $item->nilai_akhir_recalculated >= 75;
        })->count();
        $totalTidakTuntas = $totalData - $totalTuntas;
        
        // Filter info untuk ditampilkan di PDF
        $filterInfo = [
            'kelas_nama' => $request->filled('kelas_id') ? Kelas::find($request->kelas_id)?->nama_kelas : null,
            'mapel_nama' => $request->filled('mapel_id') ? Mapel::find($request->mapel_id)?->nama_mapel : null,
            'semester' => $request->semester,
            'tahun_ajaran' => $request->tahun_ajaran
        ];
        
        $pdf = Pdf::loadView('admin.laporan.pdf_nilai', compact('nilai', 'filterInfo', 'totalData', 'totalTuntas', 'totalTidakTuntas'));
        $pdf->setPaper('A4', 'landscape');
        
        $filename = 'laporan_nilai';
        if ($request->filled('kelas_id')) {
            $kelas = Kelas::find($request->kelas_id);
            if ($kelas) {
                $filename .= '_kelas_' . $kelas->nama_kelas;
            }
        }
        if ($request->filled('mapel_id')) {
            $mapel = Mapel::find($request->mapel_id);
            if ($mapel) {
                $filename .= '_' . $mapel->nama_mapel;
            }
        }
        if ($request->filled('semester')) {
            $filename .= '_semester_' . $request->semester;
        }
        if ($request->filled('tahun_ajaran')) {
            $filename .= '_' . str_replace('/', '-', $request->tahun_ajaran);
        }
        $filename .= '_' . date('Y-m-d') . '.pdf';
        
        return $pdf->download($filename);
    }

    /**
     * Laporan Jadwal
     */
    public function jadwal(Request $request)
    {
        $kelasList = Kelas::all();
        $guruList = Guru::all();
        
        $query = Jadwal::with(['kelas', 'mapel', 'guru']);
        
        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }
        if ($request->filled('guru_id')) {
            $query->where('guru_id', $request->guru_id);
        }
        if ($request->filled('hari')) {
            $query->where('hari', $request->hari);
        }
        
        $jadwal = $query->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu')")
                       ->orderBy('jam_mulai')
                       ->get();
        
        // Buat matriks jadwal per kelas
        $matrixJadwal = [];
        $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
        
        if ($request->filled('kelas_id') && $kelas = Kelas::find($request->kelas_id)) {
            foreach ($hariList as $hari) {
                $matrixJadwal[$hari] = $jadwal->filter(function($j) use ($hari) {
                    return $j->hari == $hari;
                })->values();
            }
        }
        
        $hariOptions = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
        
        return view('admin.laporan.jadwal', compact('jadwal', 'kelasList', 'guruList', 'matrixJadwal', 'hariOptions'));
    }

    /**
     * Export PDF Laporan Jadwal
     */
    public function jadwalPDF(Request $request)
    {
        $query = Jadwal::with(['kelas', 'mapel', 'guru']);
        
        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }
        if ($request->filled('guru_id')) {
            $query->where('guru_id', $request->guru_id);
        }
        
        $jadwal = $query->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu')")
                       ->orderBy('jam_mulai')
                       ->get();
        
        $kelasNama = $request->filled('kelas_id') ? Kelas::find($request->kelas_id)?->nama_kelas : 'Semua Kelas';
        
        $pdf = Pdf::loadView('admin.laporan.pdf_jadwal', compact('jadwal', 'kelasNama'));
        $pdf->setPaper('A4', 'landscape');
        
        return $pdf->download('laporan_jadwal_' . date('Y-m-d') . '.pdf');
    }

    /**
     * Laporan Guru
     */
    public function guru(Request $request)
    {
        $query = Guru::with('user');
        
        if ($request->filled('search')) {
            $query->where('nama', 'like', '%' . $request->search . '%')
                  ->orWhere('nip', 'like', '%' . $request->search . '%');
        }
        
        if ($request->filled('mata_pelajaran')) {
            $query->where('mata_pelajaran', $request->mata_pelajaran);
        }
        
        $guru = $query->orderBy('nama')->get();
        
        $totalGuru = $guru->count();
        $totalDenganAkun = $guru->where('user_id', '!=', null)->count();
        $totalMapel = $guru->pluck('mata_pelajaran')->unique()->count();
        
        $mapelList = Guru::select('mata_pelajaran')->distinct()->pluck('mata_pelajaran');
        
        return view('admin.laporan.guru', compact('guru', 'totalGuru', 'totalDenganAkun', 'totalMapel', 'mapelList'));
    }

    /**
     * Export PDF Laporan Guru
     */
    public function guruPDF(Request $request)
    {
        $query = Guru::with('user');
        
        if ($request->filled('search')) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('mata_pelajaran')) {
            $query->where('mata_pelajaran', $request->mata_pelajaran);
        }
        
        $guru = $query->orderBy('nama')->get();
        
        $pdf = Pdf::loadView('admin.laporan.pdf_guru', compact('guru'));
        $pdf->setPaper('A4', 'landscape');
        
        return $pdf->download('laporan_guru_' . date('Y-m-d') . '.pdf');
    }

    /**
     * Laporan Siswa
     */
    public function siswa(Request $request)
    {
        $kelasList = Kelas::all();
        
        $query = Siswa::with('kelas');
        
        if ($request->filled('search')) {
            $query->where('nama', 'like', '%' . $request->search . '%')
                  ->orWhere('nis', 'like', '%' . $request->search . '%');
        }
        
        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }
        
        if ($request->filled('jenis_kelamin')) {
            $query->where('jenis_kelamin', $request->jenis_kelamin);
        }
        
        $siswa = $query->orderBy('nama')->get();
        
        $totalSiswa = $siswa->count();
        $totalLaki = $siswa->where('jenis_kelamin', 'L')->count();
        $totalPerempuan = $siswa->where('jenis_kelamin', 'P')->count();
        $totalKelasTerisi = $siswa->pluck('kelas_id')->unique()->count();
        
        // Data per kelas
        $dataPerKelas = [];
        foreach ($kelasList as $kelas) {
            $siswaKelas = $siswa->filter(fn($s) => $s->kelas_id == $kelas->id);
            if ($siswaKelas->count() > 0) {
                $dataPerKelas[] = [
                    'kelas' => $kelas->nama_kelas,
                    'jumlah' => $siswaKelas->count(),
                    'laki' => $siswaKelas->where('jenis_kelamin', 'L')->count(),
                    'perempuan' => $siswaKelas->where('jenis_kelamin', 'P')->count(),
                ];
            }
        }
        
        return view('admin.laporan.siswa', compact('siswa', 'kelasList', 'totalSiswa', 'totalLaki', 'totalPerempuan', 'totalKelasTerisi', 'dataPerKelas'));
    }

    /**
     * Export PDF Laporan Siswa
     */
    public function siswaPDF(Request $request)
    {
        $query = Siswa::with('kelas');
        
        if ($request->filled('search')) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }
        
        $siswa = $query->orderBy('nama')->get();
        
        $kelasNama = $request->filled('kelas_id') ? Kelas::find($request->kelas_id)?->nama_kelas : 'Semua Kelas';
        
        $pdf = Pdf::loadView('admin.laporan.pdf_siswa', compact('siswa', 'kelasNama'));
        $pdf->setPaper('A4', 'landscape');
        
        return $pdf->download('laporan_siswa_' . date('Y-m-d') . '.pdf');
    }
}