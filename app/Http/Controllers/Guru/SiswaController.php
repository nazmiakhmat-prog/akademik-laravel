<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\SiswaExport;
use Maatwebsite\Excel\Facades\Excel;

class SiswaController extends Controller
{
    /**
     * Menampilkan daftar siswa yang diajar oleh guru
     */
    public function index(Request $request)
    {
        $guru = auth()->user()->guru;
        
        if (!$guru) {
            return redirect()->route('guru.dashboard')->with('error', 'Data guru tidak ditemukan');
        }
        
        // Ambil semua kelas yang diajar oleh guru (untuk filter)
        $kelasIds = Jadwal::where('guru_id', $guru->id)
                         ->with('kelas')
                         ->get()
                         ->pluck('kelas')
                         ->filter()
                         ->unique('id');
        
        // Daftar kelas untuk dropdown filter
        $daftarKelas = $kelasIds;
        
        // Ambil semua jadwal yang diajar guru
        $jadwal = Jadwal::with(['kelas.siswa', 'mapel'])
                        ->where('guru_id', $guru->id)
                        ->get();
        
        // Kumpulkan semua siswa dari kelas yang diajar
        $siswaList = collect();
        
        foreach ($jadwal as $j) {
            if ($j->kelas && $j->kelas->siswa) {
                foreach ($j->kelas->siswa as $siswa) {
                    // Tambahkan informasi mata pelajaran yang diajar
                    $siswa->mata_pelajaran_diajar = $j->mapel->nama_mapel ?? '-';
                    $siswaList->push($siswa);
                }
            }
        }
        
        // Hapus duplikat siswa (jika satu siswa mengikuti multiple mapel)
        $siswaList = $siswaList->unique('id');
        
        // Filter berdasarkan pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $siswaList = $siswaList->filter(function($siswa) use ($search) {
                return stripos($siswa->nama, $search) !== false || 
                       stripos($siswa->nis, $search) !== false;
            });
        }
        
        // Filter berdasarkan kelas yang dipilih
        if ($request->filled('kelas_id')) {
            $kelasFilter = $request->kelas_id;
            $siswaList = $siswaList->filter(function($siswa) use ($kelasFilter) {
                return $siswa->kelas_id == $kelasFilter;
            });
        }
        
        // Kelompokkan siswa berdasarkan kelas
        $siswaByKelas = $siswaList->groupBy(function($siswa) {
            return $siswa->kelas->nama_kelas ?? 'Kelas Tidak Diketahui';
        });
        
        // Hitung statistik
        $totalSiswa = $siswaList->count();
        $siswaLaki = $siswaList->where('jenis_kelamin', 'L')->count();
        $siswaPerempuan = $siswaList->where('jenis_kelamin', 'P')->count();
        $totalKelas = $siswaByKelas->count();
        
        return view('guru.siswa.index', compact(
            'guru', 
            'siswaList', 
            'jadwal', 
            'siswaByKelas',
            'daftarKelas',
            'totalSiswa',
            'siswaLaki',
            'siswaPerempuan',
            'totalKelas'
        ));
    }
    
    /**
     * Menampilkan form tambah siswa
     */
    public function create()
    {
        $guru = auth()->user()->guru;
        
        if (!$guru) {
            return redirect()->route('guru.dashboard')->with('error', 'Data guru tidak ditemukan');
        }
        
        // Ambil kelas yang diajar oleh guru
        $kelasIds = Jadwal::where('guru_id', $guru->id)->pluck('kelas_id')->unique();
        $kelasList = Kelas::whereIn('id', $kelasIds)->orderBy('nama_kelas')->get();
        
        return view('guru.siswa.create', compact('guru', 'kelasList'));
    }
    
    /**
     * Menyimpan data siswa baru
     */
    public function store(Request $request)
    {
        $guru = auth()->user()->guru;
        
        if (!$guru) {
            return redirect()->route('guru.dashboard')->with('error', 'Data guru tidak ditemukan');
        }
        
        $request->validate([
            'nis' => 'required|string|unique:siswa,nis',
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'nullable|date',
            'alamat' => 'nullable|string',
            'no_hp' => 'nullable|string|max:15',
            'kelas_id' => 'required|exists:kelas,id',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);
        
        // Validasi apakah kelas diajar oleh guru
        $isAuthorized = Jadwal::where('guru_id', $guru->id)
                              ->where('kelas_id', $request->kelas_id)
                              ->exists();
        
        if (!$isAuthorized) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses ke kelas ini');
        }
        
        DB::beginTransaction();
        
        try {
            // Buat user account
            $user = User::create([
                'name' => $request->nama,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'siswa'
            ]);
            
            // Upload foto
            $fotoName = null;
            if ($request->hasFile('foto')) {
                $file = $request->file('foto');
                $fotoName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
                $file->move(public_path('uploads/siswa'), $fotoName);
            }
            
            // Buat data siswa
            $siswa = Siswa::create([
                'user_id' => $user->id,
                'nis' => $request->nis,
                'nama' => $request->nama,
                'jenis_kelamin' => $request->jenis_kelamin,
                'tanggal_lahir' => $request->tanggal_lahir,
                'alamat' => $request->alamat,
                'no_hp' => $request->no_hp,
                'foto' => $fotoName,
                'kelas_id' => $request->kelas_id,
            ]);
            
            DB::commit();
            
            return redirect()->route('guru.siswa.index')
                ->with('success', 'Data siswa berhasil ditambahkan');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    
    /**
     * Menampilkan form edit siswa
     */
    public function edit(int $id)
    {
        $guru = auth()->user()->guru;
        
        if (!$guru) {
            return redirect()->route('guru.dashboard')->with('error', 'Data guru tidak ditemukan');
        }
        
        $siswa = Siswa::with('user')->findOrFail($id);
        
        // Verifikasi siswa berada di kelas yang diajar guru
        $isAuthorized = Jadwal::where('guru_id', $guru->id)
                              ->where('kelas_id', $siswa->kelas_id)
                              ->exists();
        
        if (!$isAuthorized) {
            return redirect()->route('guru.siswa.index')->with('error', 'Anda tidak memiliki akses ke data siswa ini');
        }
        
        // Ambil kelas yang diajar oleh guru
        $kelasIds = Jadwal::where('guru_id', $guru->id)->pluck('kelas_id')->unique();
        $kelasList = Kelas::whereIn('id', $kelasIds)->orderBy('nama_kelas')->get();
        
        return view('guru.siswa.edit', compact('guru', 'siswa', 'kelasList'));
    }
    
    /**
     * Update data siswa
     */
    public function update(Request $request, int $id)
    {
        $guru = auth()->user()->guru;
        
        if (!$guru) {
            return redirect()->route('guru.dashboard')->with('error', 'Data guru tidak ditemukan');
        }
        
        $siswa = Siswa::with('user')->findOrFail($id);
        
        // Verifikasi akses
        $isAuthorized = Jadwal::where('guru_id', $guru->id)
                              ->where('kelas_id', $siswa->kelas_id)
                              ->exists();
        
        if (!$isAuthorized) {
            return redirect()->route('guru.siswa.index')->with('error', 'Anda tidak memiliki akses ke data siswa ini');
        }
        
        $request->validate([
            'nis' => 'required|string|unique:siswa,nis,' . $id,
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'nullable|date',
            'alamat' => 'nullable|string',
            'no_hp' => 'nullable|string|max:15',
            'kelas_id' => 'required|exists:kelas,id',
            'email' => 'required|email|unique:users,email,' . $siswa->user_id,
            'password' => 'nullable|min:6|confirmed',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);
        
        // Validasi kelas
        $isKelasValid = Jadwal::where('guru_id', $guru->id)
                              ->where('kelas_id', $request->kelas_id)
                              ->exists();
        
        if (!$isKelasValid) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses ke kelas ini');
        }
        
        DB::beginTransaction();
        
        try {
            // Update user account
            $user = $siswa->user;
            $user->name = $request->nama;
            $user->email = $request->email;
            
            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }
            $user->save();
            
            // Upload foto baru jika ada
            $fotoName = $siswa->foto;
            if ($request->hasFile('foto')) {
                // Hapus foto lama
                if ($fotoName && file_exists(public_path('uploads/siswa/' . $fotoName))) {
                    unlink(public_path('uploads/siswa/' . $fotoName));
                }
                
                $file = $request->file('foto');
                $fotoName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
                $file->move(public_path('uploads/siswa'), $fotoName);
            }
            
            // Update data siswa
            $siswa->update([
                'nis' => $request->nis,
                'nama' => $request->nama,
                'jenis_kelamin' => $request->jenis_kelamin,
                'tanggal_lahir' => $request->tanggal_lahir,
                'alamat' => $request->alamat,
                'no_hp' => $request->no_hp,
                'foto' => $fotoName,
                'kelas_id' => $request->kelas_id,
            ]);
            
            DB::commit();
            
            return redirect()->route('guru.siswa.index')
                ->with('success', 'Data siswa berhasil diperbarui');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    
    /**
     * Hapus data siswa
     */
    public function destroy(int $id)
    {
        $guru = auth()->user()->guru;
        
        if (!$guru) {
            return redirect()->route('guru.dashboard')->with('error', 'Data guru tidak ditemukan');
        }
        
        $siswa = Siswa::with('user')->findOrFail($id);
        
        // Verifikasi akses
        $isAuthorized = Jadwal::where('guru_id', $guru->id)
                              ->where('kelas_id', $siswa->kelas_id)
                              ->exists();
        
        if (!$isAuthorized) {
            return redirect()->route('guru.siswa.index')->with('error', 'Anda tidak memiliki akses ke data siswa ini');
        }
        
        DB::beginTransaction();
        
        try {
            // Hapus foto jika ada
            if ($siswa->foto && file_exists(public_path('uploads/siswa/' . $siswa->foto))) {
                unlink(public_path('uploads/siswa/' . $siswa->foto));
            }
            
            // Hapus data siswa
            $siswa->delete();
            
            // Hapus user account
            if ($siswa->user) {
                $siswa->user->delete();
            }
            
            DB::commit();
            
            return redirect()->route('guru.siswa.index')
                ->with('success', 'Data siswa berhasil dihapus');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    
    /**
     * Menampilkan detail siswa
     */
    public function detail(int $id)
    {
        $guru = auth()->user()->guru;
        
        if (!$guru) {
            return redirect()->route('guru.dashboard')->with('error', 'Data guru tidak ditemukan');
        }
        
        $siswa = Siswa::with(['kelas', 'nilai.mapel', 'user'])
                      ->findOrFail($id);
        
        // Verifikasi siswa berada di kelas yang diajar guru
        $isAuthorized = Jadwal::where('guru_id', $guru->id)
                              ->where('kelas_id', $siswa->kelas_id)
                              ->exists();
        
        if (!$isAuthorized) {
            return redirect()->route('guru.siswa.index')->with('error', 'Anda tidak memiliki akses ke data siswa ini');
        }
        
        // Ambil nilai siswa untuk mata pelajaran yang diajar guru ini
        $mapelIds = Jadwal::where('guru_id', $guru->id)->pluck('mata_pelajaran_id');
        $nilaiSiswa = $siswa->nilai->whereIn('mata_pelajaran_id', $mapelIds);
        
        return view('guru.siswa.detail', compact('guru', 'siswa', 'nilaiSiswa'));
    }
    
    /**
     * Menampilkan detail siswa (alias untuk method detail) - untuk resource route
     */
    public function show(int $id)
    {
        return $this->detail($id);
    }
    
    /**
     * Export PDF data siswa
     */
    public function exportPdf(Request $request)
    {
        $guru = auth()->user()->guru;
        
        if (!$guru) {
            return redirect()->route('guru.dashboard')->with('error', 'Data guru tidak ditemukan');
        }
        
        // Ambil semua jadwal yang diajar guru
        $jadwal = Jadwal::with(['kelas.siswa', 'mapel'])
                        ->where('guru_id', $guru->id)
                        ->get();
        
        // Kumpulkan semua siswa dari kelas yang diajar
        $siswaList = collect();
        
        foreach ($jadwal as $j) {
            if ($j->kelas && $j->kelas->siswa) {
                foreach ($j->kelas->siswa as $siswa) {
                    $siswa->mata_pelajaran_diajar = $j->mapel->nama_mapel ?? '-';
                    $siswaList->push($siswa);
                }
            }
        }
        
        // Hapus duplikat siswa
        $siswaList = $siswaList->unique('id');
        
        // Filter berdasarkan pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $siswaList = $siswaList->filter(function($siswa) use ($search) {
                return stripos($siswa->nama, $search) !== false || 
                       stripos($siswa->nis, $search) !== false;
            });
        }
        
        // Filter berdasarkan kelas
        if ($request->filled('kelas_id')) {
            $kelasFilter = $request->kelas_id;
            $siswaList = $siswaList->filter(function($siswa) use ($kelasFilter) {
                return $siswa->kelas_id == $kelasFilter;
            });
        }
        
        // Kelompokkan berdasarkan kelas
        $siswaByKelas = $siswaList->groupBy(function($siswa) {
            return $siswa->kelas ? $siswa->kelas->nama_kelas : 'Tanpa Kelas';
        });
        
        $data = [
            'siswaByKelas' => $siswaByKelas,
            'totalSiswa' => $siswaList->count(),
            'totalKelas' => $siswaByKelas->count(),
            'guru' => $guru,
            'tanggal_cetak' => now()->format('d/m/Y H:i:s')
        ];
        
        $pdf = Pdf::loadView('guru.siswa.pdf', $data);
        $pdf->setPaper('A4', 'landscape');
        
        return $pdf->download('data_siswa_' . date('Ymd_His') . '.pdf');
    }
    
    /**
     * Export Excel data siswa menggunakan Laravel Excel
     */
    public function exportExcel(Request $request)
    {
        $guru = auth()->user()->guru;
        
        if (!$guru) {
            return redirect()->route('guru.dashboard')->with('error', 'Data guru tidak ditemukan');
        }
        
        // Ambil semua jadwal yang diajar guru
        $jadwal = Jadwal::with(['kelas.siswa', 'mapel'])
                        ->where('guru_id', $guru->id)
                        ->get();
        
        // Kumpulkan semua siswa dari kelas yang diajar
        $siswaList = collect();
        
        foreach ($jadwal as $j) {
            if ($j->kelas && $j->kelas->siswa) {
                foreach ($j->kelas->siswa as $siswa) {
                    $siswa->mata_pelajaran_diajar = $j->mapel->nama_mapel ?? '-';
                    $siswaList->push($siswa);
                }
            }
        }
        
        // Hapus duplikat siswa
        $siswaList = $siswaList->unique('id');
        
        // Filter berdasarkan pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $siswaList = $siswaList->filter(function($siswa) use ($search) {
                return stripos($siswa->nama, $search) !== false || 
                       stripos($siswa->nis, $search) !== false;
            });
        }
        
        // Filter berdasarkan kelas
        if ($request->filled('kelas_id')) {
            $kelasFilter = $request->kelas_id;
            $siswaList = $siswaList->filter(function($siswa) use ($kelasFilter) {
                return $siswa->kelas_id == $kelasFilter;
            });
        }
        
        // Jika tidak ada data, redirect dengan pesan warning
        if ($siswaList->isEmpty()) {
            return redirect()->back()->with('warning', 'Tidak ada data siswa yang dapat diexport.');
        }
        
        // Export menggunakan Laravel Excel
        return Excel::download(new SiswaExport($siswaList), 'data_siswa_' . date('Ymd_His') . '.xlsx');
    }
}