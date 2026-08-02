<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class JadwalController extends Controller
{
    public function index(Request $request)
    {
        // Ambil data siswa dari user yang login
        $user = Auth::user();
        $siswa = $user->siswa;
        
        // Cek apakah siswa ditemukan
        if (!$siswa) {
            return redirect()->route('siswa.dashboard')->with('error', 'Data siswa tidak ditemukan.');
        }
        
        // Ambil jadwal berdasarkan kelas siswa
        $jadwal = Jadwal::with(['mapel', 'guru'])
            ->where('kelas_id', $siswa->kelas_id)
            ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu')")
            ->orderBy('jam_mulai')
            ->get();
        
        // Kelompokkan berdasarkan hari
        $jadwalByHari = [];
        $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        
        // Inisialisasi array untuk setiap hari
        foreach ($hariList as $hari) {
            $jadwalByHari[$hari] = [];
        }
        
        // Kelompokkan jadwal berdasarkan hari
        $guruIds = [];
        $mapelIds = [];
        
        foreach ($jadwal as $j) {
            if (isset($jadwalByHari[$j->hari])) {
                $jadwalByHari[$j->hari][] = $j;
                if ($j->guru_id) $guruIds[] = $j->guru_id;
                if ($j->mapel_id) $mapelIds[] = $j->mapel_id;
            }
        }
        
        // Hitung total jadwal global
        $totalJadwalGlobal = $jadwal->count();
        
        // Hitung jumlah hari yang terisi
        $totalHariTerisi = 0;
        foreach ($jadwalByHari as $hari => $jadwals) {
            if (count($jadwals) > 0) {
                $totalHariTerisi++;
            }
        }
        
        // Hitung jumlah mapel unik
        $totalMapelUnik = count(array_unique($mapelIds));
        
        // Hitung jumlah guru unik
        $totalGuru = count(array_unique($guruIds));
        
        // Hitung jadwal hari ini
        $namaHariInggris = Carbon::now()->locale('id')->dayName;
        $mapHari = [
            'Sunday' => 'Minggu',
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu'
        ];
        $hariIni = $mapHari[$namaHariInggris] ?? 'Senin';
        $jadwalHariIni = isset($jadwalByHari[$hariIni]) ? count($jadwalByHari[$hariIni]) : 0;
        
        // Cari hari tersibuk
        $hariTersibuk = '';
        $maxJadwal = 0;
        foreach ($hariList as $h) {
            $jml = isset($jadwalByHari[$h]) ? count($jadwalByHari[$h]) : 0;
            if ($jml > $maxJadwal) {
                $maxJadwal = $jml;
                $hariTersibuk = $h;
            }
        }
        
        // Filter berdasarkan request hari (gunakan input() bukan get())
        $filterHari = $request->input('hari');
        
        // Hitung total jadwal yang tampil (setelah filter)
        $totalJadwalTampil = $jadwal->count();
        if ($filterHari) {
            $totalJadwalTampil = isset($jadwalByHari[$filterHari]) ? count($jadwalByHari[$filterHari]) : 0;
        }
        
        // Data tambahan untuk informasi jadwal
        // Ambil jam pertama dan jam terakhir dari jadwal (jika ada)
        $jamMasuk = '07:00';
        $jamPulang = '14:00';
        $jamIstirahat = '10:00 - 10:15';
        
        if ($jadwal->isNotEmpty()) {
            $firstJadwal = $jadwal->first();
            $lastJadwal = $jadwal->last();
            if ($firstJadwal && $firstJadwal->jam_mulai) {
                $jamMasuk = Carbon::parse($firstJadwal->jam_mulai)->format('H:i');
            }
            if ($lastJadwal && $lastJadwal->jam_selesai) {
                $jamPulang = Carbon::parse($lastJadwal->jam_selesai)->format('H:i');
            }
        }
        
        // Data untuk ditampilkan di view (jangan assignment ke variable yang sama)
        $hariEfektif = 'Senin - Sabtu';
        
        return view('siswa.jadwal', compact(
            'jadwalByHari',
            'siswa',
            'totalJadwalGlobal',
            'totalHariTerisi',
            'totalMapelUnik',
            'totalGuru',
            'jadwalHariIni',
            'hariTersibuk',
            'maxJadwal',
            'totalJadwalTampil',
            'jamMasuk',
            'jamPulang',
            'jamIstirahat',
            'hariEfektif'
        ));
    }
}