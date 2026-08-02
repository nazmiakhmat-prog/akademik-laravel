<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\View\View;
use Barryvdh\DomPDF\Facade\Pdf;

class JadwalController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search');
        $hari = $request->input('hari');
        $kelasId = $request->input('kelas_id');
        
        $jadwal = Jadwal::with(['kelas', 'mapel', 'guru'])
            ->when($search, function($query, $search) {
                return $query->whereHas('kelas', function($q) use ($search) {
                    $q->where('nama_kelas', 'like', '%' . $search . '%');
                })->orWhereHas('mapel', function($q) use ($search) {
                    $q->where('nama_mapel', 'like', '%' . $search . '%');
                })->orWhereHas('guru', function($q) use ($search) {
                    $q->where('nama', 'like', '%' . $search . '%');
                });
            })
            ->when($hari, function($query, $hari) {
                return $query->where('hari', $hari);
            })
            ->when($kelasId, function($query, $kelasId) {
                return $query->where('kelas_id', $kelasId);
            })
            ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu')")
            ->orderBy('jam_mulai')
            ->paginate(15);
        
        // Data untuk statistik cards
        $totalJadwal = Jadwal::count();
        $totalKelas = Kelas::count();
        $totalMapel = Mapel::count();
        $totalGuru = Guru::count();
        
        $kelasList = Kelas::all();
        $mapelList = Mapel::all();
        $guruList = Guru::all();
        
        $hariOptions = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        
        return view('admin.jadwal.index', compact(
            'jadwal',
            'search',
            'hari',
            'kelasId',
            'kelasList',
            'mapelList',
            'guruList',
            'hariOptions',
            'totalJadwal',
            'totalKelas',
            'totalMapel',
            'totalGuru'
        ));
    }
    
    public function create(): View
    {
        $kelasList = Kelas::all();
        $mapelList = Mapel::all();
        $guruList = Guru::all();
        $hariOptions = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        
        return view('admin.jadwal.create', compact('kelasList', 'mapelList', 'guruList', 'hariOptions'));
    }
    
    public function store(Request $request): RedirectResponse
    {
        // Validasi input
        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'mata_pelajaran_id' => 'required|exists:mapel,id',
            'guru_id' => 'required|exists:guru,id',
            'hari' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
        ], [
            'kelas_id.required' => 'Kelas harus dipilih',
            'mata_pelajaran_id.required' => 'Mata pelajaran harus dipilih',
            'guru_id.required' => 'Guru harus dipilih',
            'hari.required' => 'Hari harus dipilih',
            'jam_mulai.required' => 'Jam mulai harus diisi',
            'jam_selesai.required' => 'Jam selesai harus diisi',
            'jam_selesai.after' => 'Jam selesai harus lebih besar dari jam mulai',
            'mata_pelajaran_id.exists' => 'Mata pelajaran yang dipilih tidak valid',
            'kelas_id.exists' => 'Kelas yang dipilih tidak valid',
            'guru_id.exists' => 'Guru yang dipilih tidak valid'
        ]);
        
        // Cek apakah ada jadwal yang bentrok di kelas yang sama
        $bentrok = Jadwal::where('kelas_id', $request->kelas_id)
            ->where('hari', $request->hari)
            ->where(function($query) use ($request) {
                $query->where('jam_mulai', '<', $request->jam_selesai)
                      ->where('jam_selesai', '>', $request->jam_mulai);
            })
            ->exists();
        
        if ($bentrok) {
            return redirect()->back()->with('error', 'Jadwal bentrok dengan jadwal yang sudah ada di kelas ini!')
                         ->withInput();
        }
        
        // Cek apakah guru mengajar di jam yang sama
        $guruBentrok = Jadwal::where('guru_id', $request->guru_id)
            ->where('hari', $request->hari)
            ->where(function($query) use ($request) {
                $query->where('jam_mulai', '<', $request->jam_selesai)
                      ->where('jam_selesai', '>', $request->jam_mulai);
            })
            ->exists();
        
        if ($guruBentrok) {
            return redirect()->back()->with('error', 'Guru sudah memiliki jadwal mengajar di jam yang sama!')
                         ->withInput();
        }
        
        // Simpan data
        try {
            Jadwal::create([
                'kelas_id' => $request->kelas_id,
                'mata_pelajaran_id' => $request->mata_pelajaran_id,
                'guru_id' => $request->guru_id,
                'hari' => $request->hari,
                'jam_mulai' => $request->jam_mulai,
                'jam_selesai' => $request->jam_selesai,
            ]);
            
            return redirect()->route('admin.jadwal.index')
                ->with('success', 'Jadwal pelajaran berhasil ditambahkan!');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menambahkan jadwal: ' . $e->getMessage())
                ->withInput();
        }
    }
    
    /**
     * ✅ Route Model Binding: parameter Jadwal $jadwal
     * Route: admin.jadwal.show → GET /admin/jadwal/{jadwal}
     */
    public function show(Jadwal $jadwal): View
    {
        $jadwal->load(['kelas', 'mapel', 'guru']);
        return view('admin.jadwal.show', compact('jadwal'));
    }
    
    /**
     * ✅ Route Model Binding: parameter Jadwal $jadwal
     * Route: admin.jadwal.edit → GET /admin/jadwal/{jadwal}/edit
     */
    public function edit(Jadwal $jadwal): View
    {
        $kelasList = Kelas::all();
        $mapelList = Mapel::all();
        $guruList = Guru::all();
        $hariOptions = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        
        return view('admin.jadwal.edit', compact('jadwal', 'kelasList', 'mapelList', 'guruList', 'hariOptions'));
    }
    
    /**
     * ✅ Route Model Binding: parameter Jadwal $jadwal
     * Route: admin.jadwal.update → PUT /admin/jadwal/{jadwal}
     */
    public function update(Request $request, Jadwal $jadwal): RedirectResponse
    {
        // Validasi input - Hanya validasi jika kedua jam diisi
        $rules = [
            'kelas_id' => 'required|exists:kelas,id',
            'mata_pelajaran_id' => 'required|exists:mapel,id',
            'guru_id' => 'required|exists:guru,id',
            'hari' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu',
        ];
        
        // Tambahkan validasi jam hanya jika kedua field diisi
        if ($request->filled('jam_mulai') && $request->filled('jam_selesai')) {
            $rules['jam_mulai'] = 'required';
            $rules['jam_selesai'] = 'required|after:jam_mulai';
        } else {
            // Jika salah satu atau kedua jam kosong, kita skip validasi jam
            $rules['jam_mulai'] = 'nullable';
            $rules['jam_selesai'] = 'nullable';
        }
        
        $messages = [
            'jam_selesai.after' => 'Jam selesai harus lebih besar dari jam mulai'
        ];
        
        $request->validate($rules, $messages);
        
        // Siapkan data untuk update
        $data = [
            'kelas_id' => $request->kelas_id,
            'mata_pelajaran_id' => $request->mata_pelajaran_id,
            'guru_id' => $request->guru_id,
            'hari' => $request->hari,
        ];
        
        // Hanya update jam jika diisi
        if ($request->filled('jam_mulai')) {
            $data['jam_mulai'] = $request->jam_mulai;
        }
        
        if ($request->filled('jam_selesai')) {
            $data['jam_selesai'] = $request->jam_selesai;
        }
        
        // Cek bentrok jika jam diubah
        if ($request->filled('jam_mulai') && $request->filled('jam_selesai')) {
            // Cek apakah ada jadwal yang bentrok (kecuali dirinya sendiri)
            $bentrok = Jadwal::where('kelas_id', $request->kelas_id)
                ->where('hari', $request->hari)
                ->where('id', '!=', $jadwal->id)
                ->where(function($query) use ($request) {
                    $query->where('jam_mulai', '<', $request->jam_selesai)
                          ->where('jam_selesai', '>', $request->jam_mulai);
                })
                ->exists();
            
            if ($bentrok) {
                return redirect()->back()->with('error', 'Jadwal bentrok dengan jadwal yang sudah ada!')
                             ->withInput();
            }
            
            // Cek bentrok untuk guru
            $guruBentrok = Jadwal::where('guru_id', $request->guru_id)
                ->where('hari', $request->hari)
                ->where('id', '!=', $jadwal->id)
                ->where(function($query) use ($request) {
                    $query->where('jam_mulai', '<', $request->jam_selesai)
                          ->where('jam_selesai', '>', $request->jam_mulai);
                })
                ->exists();
            
            if ($guruBentrok) {
                return redirect()->back()->with('error', 'Guru sudah memiliki jadwal mengajar di jam yang sama!')
                             ->withInput();
            }
        }
        
        // Update data
        try {
            $jadwal->update($data);
            
            return redirect()->route('admin.jadwal.index')
                ->with('success', 'Jadwal pelajaran berhasil diupdate!');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal mengupdate jadwal: ' . $e->getMessage())
                ->withInput();
        }
    }
    
    /**
     * ✅ Route Model Binding: parameter Jadwal $jadwal
     * Route: admin.jadwal.destroy → DELETE /admin/jadwal/{jadwal}
     */
    public function destroy(Jadwal $jadwal): RedirectResponse
    {
        try {
            $jadwal->delete();
            
            return redirect()->route('admin.jadwal.index')
                ->with('success', 'Jadwal pelajaran berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->route('admin.jadwal.index')
                ->with('error', 'Gagal menghapus jadwal: ' . $e->getMessage());
        }
    }
    
    /**
     * Download PDF for all jadwal.
     */
    public function downloadPDF()
    {
        $jadwal = Jadwal::with(['kelas', 'mapel', 'guru'])
            ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu')")
            ->orderBy('jam_mulai')
            ->get();
            
        $kelasList = Kelas::all();
        
        $pdf = Pdf::loadView('admin.jadwal.pdf', compact('jadwal', 'kelasList'));
        $pdf->setPaper('A4', 'landscape');
        
        return $pdf->download('data_jadwal_' . date('Y-m-d') . '.pdf');
    }
}