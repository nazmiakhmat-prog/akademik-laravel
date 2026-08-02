<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class JadwalController extends Controller
{
    /**
     * Display a listing of the schedule.
     */
    public function index()
    {
        // Ambil data guru yang login
        $user = Auth::user();
        
        // Cek relasi guru
        if (!$user || !$user->guru) {
            return redirect()->route('guru.dashboard')->with('error', 'Data guru tidak ditemukan.');
        }
        
        $guru = $user->guru;
        
        // Ambil jadwal berdasarkan guru_id
        $jadwal = \App\Models\Jadwal::with(['mapel', 'kelas', 'guru'])
                    ->where('guru_id', $guru->id)
                    ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu')")
                    ->orderBy('jam_mulai')
                    ->get();
        
        // Hitung total jam mengajar
        $totalJamMengajar = $jadwal->count();
        
        // Hitung total jam per minggu (asumsi 1 jadwal = 1 jam)
        $totalJamPerMinggu = $jadwal->count();
        
        return view('guru.jadwal', compact('guru', 'jadwal', 'totalJamMengajar', 'totalJamPerMinggu'));
    }
    
    /**
     * Display the specified schedule detail.
     * 
     * @param int $id
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function detail(int $id)
    {
        // Ambil data guru yang login
        $user = Auth::user();
        
        if (!$user || !$user->guru) {
            return redirect()->route('guru.dashboard')->with('error', 'Data guru tidak ditemukan.');
        }
        
        $guru = $user->guru;
        
        // Ambil detail jadwal berdasarkan id dan guru_id
        $jadwal = \App\Models\Jadwal::with(['mapel', 'kelas', 'guru'])
                    ->where('id', $id)
                    ->where('guru_id', $guru->id)
                    ->firstOrFail();
        
        return view('guru.jadwal-detail', compact('guru', 'jadwal'));
    }
    
    /**
     * Display schedule by day.
     * 
     * @param string $hari
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function byHari(string $hari)
    {
        // Ambil data guru yang login
        $user = Auth::user();
        
        if (!$user || !$user->guru) {
            return redirect()->route('guru.dashboard')->with('error', 'Data guru tidak ditemukan.');
        }
        
        $guru = $user->guru;
        
        // Validasi hari
        $validDays = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        if (!in_array($hari, $validDays)) {
            return redirect()->route('guru.jadwal')->with('error', 'Hari tidak valid.');
        }
        
        // Ambil jadwal berdasarkan hari dan guru_id
        $jadwal = \App\Models\Jadwal::with(['mapel', 'kelas', 'guru'])
                    ->where('guru_id', $guru->id)
                    ->where('hari', $hari)
                    ->orderBy('jam_mulai')
                    ->get();
        
        $totalJamMengajar = $jadwal->count();
        $totalJamPerMinggu = $jadwal->count();
        
        return view('guru.jadwal', compact('guru', 'jadwal', 'totalJamMengajar', 'totalJamPerMinggu'));
    }
    
    /**
     * Export jadwal to PDF
     * 
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function exportPdf()
    {
        // Ambil data guru yang login
        $user = Auth::user();
        
        if (!$user || !$user->guru) {
            return redirect()->route('guru.dashboard')->with('error', 'Data guru tidak ditemukan.');
        }
        
        $guru = $user->guru;
        
        // Ambil jadwal berdasarkan guru_id
        $jadwal = \App\Models\Jadwal::with(['mapel', 'kelas', 'guru'])
                    ->where('guru_id', $guru->id)
                    ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu')")
                    ->orderBy('jam_mulai')
                    ->get();
        
        // Jika tidak ada jadwal
        if ($jadwal->isEmpty()) {
            return redirect()->route('guru.jadwal')->with('error', 'Tidak ada data jadwal untuk diekspor.');
        }
        
        $totalJamMengajar = $jadwal->count();
        $tanggalCetak = now()->format('d F Y H:i:s');
        
        // Load view untuk PDF
        $pdf = Pdf::loadView('guru.jadwal-pdf', compact('jadwal', 'guru', 'totalJamMengajar', 'tanggalCetak'));
        $pdf->setPaper('A4', 'landscape');
        
        // Download file PDF
        $filename = 'jadwal_mengajar_' . str_replace(' ', '_', $guru->nama) . '_' . date('Ymd_His') . '.pdf';
        
        return $pdf->download($filename);
    }
}