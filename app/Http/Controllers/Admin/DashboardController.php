<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Jadwal;
use App\Models\Nilai;

class DashboardController extends Controller
{
    public function index()
    {
        // Data statistik utama
        $totalSiswa = Siswa::count();
        $totalGuru  = Guru::count();
        $totalKelas = Kelas::count();
        $totalMapel = Mapel::count();
        
        // Data untuk grafik siswa berdasarkan jenis kelamin
        $siswaLaki = Siswa::where('jenis_kelamin', 'L')->count();
        $siswaPerempuan = Siswa::where('jenis_kelamin', 'P')->count();
        
        // Data untuk grafik siswa per kelas (opsional - tambahan)
        $siswaPerKelas = Kelas::withCount('siswa')->get();

        // Data terbaru
        $recentSiswa = Siswa::with('kelas')->latest()->take(5)->get();
        $recentGuru  = Guru::latest()->take(5)->get();
        $recentNilai = Nilai::with(['siswa', 'mapel'])->latest()->take(5)->get();
        
        // Data jadwal
        $jadwalHari  = Jadwal::with(['kelas', 'mapel', 'guru'])
                             ->whereIn('hari', ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'])
                             ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat')")
                             ->orderBy('jam_mulai')
                             ->get();

        return view('admin.dashboard', compact(
            'totalSiswa',
            'totalGuru',
            'totalKelas',
            'totalMapel',
            'siswaLaki',
            'siswaPerempuan',
            'siswaPerKelas',
            'recentSiswa',
            'recentGuru',
            'recentNilai',
            'jadwalHari'
        ));
    }
}