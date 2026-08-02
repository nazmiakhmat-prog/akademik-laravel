<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mapel;
use App\Models\Guru;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class MapelController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        
        $mapel = Mapel::with('guru')
            ->when($search, function($query, $search) {
                return $query->where('nama_mapel', 'like', '%' . $search . '%');
            })
            ->latest()
            ->paginate(10);
        
        // Data untuk statistik cards
        $totalMapel = Mapel::count();
        $totalJam = Mapel::sum('jam_per_minggu');
        $totalGuru = Guru::count();
        $guruList = Guru::all();
        
        return view('admin.mapel.index', compact(
            'mapel', 
            'search', 
            'totalMapel',
            'totalJam',
            'totalGuru',
            'guruList'
        ));
    }
    
    public function create()
    {
        $guruList = Guru::all();
        return view('admin.mapel.create', compact('guruList'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'nama_mapel' => 'required|string|max:255|unique:mapel,nama_mapel',
            'jam_per_minggu' => 'required|integer|min:1|max:40',
            'guru_id' => 'nullable|exists:guru,id',
        ]);
        
        Mapel::create([
            'nama_mapel' => $request->nama_mapel,
            'jam_per_minggu' => $request->jam_per_minggu,
            'guru_id' => $request->guru_id
        ]);
        
        return redirect()->route('admin.mapel.index')
            ->with('success', 'Data mata pelajaran berhasil ditambahkan!');
    }
    
    // ✅ PERBAIKAN: Menggunakan Route Model Binding (Mapel $mapel)
    public function show(Mapel $mapel)
    {
        $mapel->load('guru');
        return view('admin.mapel.show', compact('mapel'));
    }
    
    // ✅ PERBAIKAN: Menggunakan Route Model Binding (Mapel $mapel)
    public function edit(Mapel $mapel)
    {
        $mapel->load('guru');
        $guruList = Guru::all();
        return view('admin.mapel.edit', compact('mapel', 'guruList'));
    }
    
    // ✅ PERBAIKAN: Menggunakan Route Model Binding (Mapel $mapel)
    public function update(Request $request, Mapel $mapel)
    {
        $request->validate([
            'nama_mapel' => 'required|string|max:255|unique:mapel,nama_mapel,' . $mapel->id,
            'jam_per_minggu' => 'required|integer|min:1|max:40',
            'guru_id' => 'nullable|exists:guru,id',
        ]);
        
        $mapel->update([
            'nama_mapel' => $request->nama_mapel,
            'jam_per_minggu' => $request->jam_per_minggu,
            'guru_id' => $request->guru_id
        ]);
        
        return redirect()->route('admin.mapel.index')
            ->with('success', 'Data mata pelajaran berhasil diupdate!');
    }
    
    // ✅ PERBAIKAN: Menggunakan Route Model Binding (Mapel $mapel)
    public function destroy(Mapel $mapel)
    {
        $mapel->delete();
        
        return redirect()->route('admin.mapel.index')
            ->with('success', 'Data mata pelajaran berhasil dihapus!');
    }
    
    public function downloadPDF()
    {
        $mapel = Mapel::with('guru')->orderBy('nama_mapel')->get();
        $totalMapel = $mapel->count();
        $totalJam = $mapel->sum('jam_per_minggu');
        
        $pdf = Pdf::loadView('admin.mapel.pdf', compact('mapel', 'totalMapel', 'totalJam'));
        $pdf->setPaper('A4', 'landscape');
        
        return $pdf->download('data_mapel_' . date('Y-m-d') . '.pdf');
    }
}