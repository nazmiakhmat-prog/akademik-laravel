<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\Nilai;
use App\Models\Mapel;

class DashboardController extends Controller
{
    public function index()
    {
        $guru = auth()->user()->guru;

        // Ambil jadwal mengajar guru
        $jadwal = Jadwal::with(['kelas', 'mapel'])
                        ->where('guru_id', $guru->id)
                        ->get();
        
        // PERBAIKAN: Ambil nilai berdasarkan mata pelajaran yang diajar guru
        // Ambil semua mata pelajaran id yang diajar oleh guru ini
        $mapelIds = Mapel::where('guru_id', $guru->id)->pluck('id');
        
        // Ambil nilai berdasarkan mata pelajaran tersebut
        $nilai = Nilai::with(['siswa', 'mapel'])
                      ->whereIn('mata_pelajaran_id', $mapelIds)
                      ->orderBy('created_at', 'desc')
                      ->get();

        // Hitung total siswa dari jadwal yang diajar
        $totalSiswa = $jadwal->flatMap(fn($j) => $j->kelas->siswa ?? collect())
                             ->unique('id')
                             ->count();
        
        $totalMapel = $jadwal->pluck('mapel')->unique('id')->count();
        $totalJadwal = $jadwal->count();
        
        // Hitung statistik tambahan untuk dashboard
        $totalNilai = $nilai->count();
        
        // Rata-rata nilai per mapel
        $rataNilaiPerMapel = Nilai::whereIn('mata_pelajaran_id', $mapelIds)
                                  ->select('mata_pelajaran_id', \DB::raw('AVG(nilai_akhir) as rata_rata'))
                                  ->groupBy('mata_pelajaran_id')
                                  ->with('mapel')
                                  ->get();
        
        // Statistik kelulusan
        $statistikKelulusan = [
            'lulus' => $nilai->where('nilai_akhir', '>=', 70)->count(),
            'tidak_lulus' => $nilai->where('nilai_akhir', '<', 70)->where('nilai_akhir', '>', 0)->count(),
        ];

        return view('guru.dashboard', compact(
            'guru',
            'jadwal',
            'nilai',
            'totalSiswa',
            'totalMapel',
            'totalJadwal',
            'totalNilai',
            'rataNilaiPerMapel',
            'statistikKelulusan'
        ));
    }
}