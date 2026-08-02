<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Guru;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class KelasController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $tingkat = $request->input('tingkat');
        $status = $request->input('status');
        
        $kelas = Kelas::with(['guru', 'siswa'])
            ->when($search, function($query, $search) {
                return $query->where('nama_kelas', 'like', '%' . $search . '%');
            })
            ->when($tingkat, function($query, $tingkat) {
                return $query->where('tingkat', $tingkat);
            })
            ->latest()
            ->paginate(10);
        
        // Data untuk statistik cards
        $totalKelas = Kelas::count();
        $totalSiswa = \App\Models\Siswa::count();
        $rataRataSiswa = $totalKelas > 0 ? round($totalSiswa / $totalKelas, 1) : 0;
        $totalKapasitas = Kelas::sum('kapasitas');
        
        $tingkatOptions = [
            'VII' => 'Kelas VII',
            'VIII' => 'Kelas VIII',
            'IX' => 'Kelas IX',
        ];
        
        $guruList = Guru::all();
        
        return view('admin.kelas.index', compact(
            'kelas', 
            'search', 
            'tingkat', 
            'status', 
            'tingkatOptions', 
            'guruList',
            'totalKelas',
            'totalSiswa',
            'rataRataSiswa',
            'totalKapasitas'
        ));
    }
    
    public function create()
    {
        $guruList = Guru::all();
        return view('admin.kelas.create', compact('guruList'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'nama_kelas' => 'required|string|max:50|unique:kelas,nama_kelas',
            'tingkat' => 'required|in:VII,VIII,IX',
            'kapasitas' => 'nullable|integer|min:1|max:50',
            'guru_id' => 'nullable|exists:guru,id',
        ]);
        
        Kelas::create([
            'nama_kelas' => $request->nama_kelas,
            'tingkat' => $request->tingkat,
            'guru_id' => $request->guru_id,
            'kapasitas' => $request->kapasitas ?? 30,
        ]);
        
        return redirect()->route('admin.kelas.index')
            ->with('success', 'Data kelas berhasil ditambahkan!');
    }
    
    /**
     * ✅ Route Model Binding: parameter Kelas $kelas
     * Route: admin.kelas.show → GET /admin/kelas/{kelas}
     */
    public function show(Kelas $kelas)
    {
        $kelas->load(['guru', 'siswa', 'jadwal']);
        return view('admin.kelas.show', compact('kelas'));
    }
    
    /**
     * ✅ Route Model Binding: parameter Kelas $kelas
     * Route: admin.kelas.edit → GET /admin/kelas/{kelas}/edit
     */
    public function edit(Kelas $kelas)
    {
        $guruList = Guru::all();
        return view('admin.kelas.edit', compact('kelas', 'guruList'));
    }
    
    /**
     * ✅ Route Model Binding: parameter Kelas $kelas
     * Route: admin.kelas.update → PUT /admin/kelas/{kelas}
     */
    public function update(Request $request, Kelas $kelas)
    {
        $request->validate([
            'nama_kelas' => 'required|string|max:50|unique:kelas,nama_kelas,' . $kelas->id,
            'tingkat' => 'required|in:VII,VIII,IX',
            'kapasitas' => 'nullable|integer|min:1|max:50',
            'guru_id' => 'nullable|exists:guru,id',
        ]);
        
        $kelas->update([
            'nama_kelas' => $request->nama_kelas,
            'tingkat' => $request->tingkat,
            'guru_id' => $request->guru_id,
            'kapasitas' => $request->kapasitas ?? $kelas->kapasitas,
        ]);
        
        return redirect()->route('admin.kelas.index')
            ->with('success', 'Data kelas berhasil diupdate!');
    }
    
    /**
     * ✅ Route Model Binding: parameter Kelas $kelas
     * Route: admin.kelas.destroy → DELETE /admin/kelas/{kelas}
     */
    public function destroy(Kelas $kelas)
    {
        // Cek apakah kelas memiliki siswa
        if ($kelas->siswa()->count() > 0) {
            return redirect()->route('admin.kelas.index')
                ->with('error', 'Kelas tidak dapat dihapus karena masih memiliki ' . $kelas->siswa()->count() . ' siswa!');
        }
        
        $kelas->delete();
        
        return redirect()->route('admin.kelas.index')
            ->with('success', 'Data kelas berhasil dihapus!');
    }
    
    public function downloadPDF()
    {
        $kelas = Kelas::with(['guru', 'siswa'])->orderBy('tingkat')->orderBy('nama_kelas')->get();
        
        $pdf = Pdf::loadView('admin.kelas.pdf', compact('kelas'));
        $pdf->setPaper('A4', 'landscape');
        
        return $pdf->download('data_kelas_' . date('Y-m-d') . '.pdf');
    }
}