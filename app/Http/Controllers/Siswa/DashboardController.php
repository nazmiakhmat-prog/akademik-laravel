<?php
namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil data siswa dari user yang login
        $siswa = Auth::user()->siswa;
        
        // Cek apakah siswa ditemukan
        if (!$siswa) {
            return redirect()->route('login')->with('error', 'Data siswa tidak ditemukan.');
        }
        
        // Ambil nilai siswa beserta mata pelajarannya
        $nilais = $siswa->nilai()->with('mataPelajaran')->get();
        
        // Ambil jadwal berdasarkan kelas siswa
        $jadwals = Jadwal::with(['mataPelajaran', 'guru'])
                         ->where('kelas_id', $siswa->kelas_id)
                         ->orderBy('hari')
                         ->orderBy('jam_mulai')
                         ->get();
        
        // Hitung data tambahan untuk cards
        $rataRataNilai = $nilais->avg('nilai_akhir') ?? 0;
        $totalMapel = $nilais->count();
        $jadwalHariIni = $jadwals->where('hari', date('l'))->count();
        
        // Kirim semua data ke view
        return view('siswa.dashboard', compact(
            'siswa', 
            'nilais', 
            'jadwals',
            'rataRataNilai',
            'totalMapel',
            'jadwalHariIni'
        ));
    }
}