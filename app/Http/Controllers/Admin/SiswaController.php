<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Barryvdh\DomPDF\Facade\Pdf;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $kelasId = $request->input('kelas_id');
        $gender = $request->input('gender');
        
        $siswa = Siswa::with(['kelas', 'user'])
            ->when($search, function($query, $search) {
                return $query->where(function($q) use ($search) {
                    $q->where('nama', 'like', '%' . $search . '%')
                      ->orWhere('nis', 'like', '%' . $search . '%');
                });
            })
            ->when($kelasId, function($query, $kelasId) {
                return $query->where('kelas_id', $kelasId);
            })
            ->when($gender, function($query, $gender) {
                return $query->where('jenis_kelamin', $gender);
            })
            ->latest()
            ->paginate(10);
        
        // Data untuk statistik cards
        $totalSiswa = Siswa::count();
        $totalLaki = Siswa::where('jenis_kelamin', 'L')->count();
        $totalPerempuan = Siswa::where('jenis_kelamin', 'P')->count();
        $totalKelas = Kelas::count();
        
        $kelasList = Kelas::all();
        
        return view('admin.siswa.index', compact(
            'siswa', 
            'search', 
            'kelasId',
            'gender',
            'kelasList',
            'totalSiswa',
            'totalLaki',
            'totalPerempuan',
            'totalKelas'
        ));
    }
    
    public function create()
    {
        $kelasList = Kelas::all();
        return view('admin.siswa.create', compact('kelasList'));
    }
    
    public function store(Request $request)
    {
        // Validasi - hanya field yang benar-benar wajib
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'nis' => 'nullable|string|max:20|unique:siswa,nis',
            'jenis_kelamin' => 'nullable|in:L,P',
            'tanggal_lahir' => 'nullable|date',
            'alamat' => 'nullable|string',
            'kelas_id' => 'nullable|exists:kelas,id',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:10240'
        ]);
        
        // Buat user account untuk siswa
        $user = User::create([
            'name' => $request->nama,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'siswa'
        ]);
        
        // Handle upload foto
        $fotoName = null;
        if ($request->hasFile('foto') && $request->file('foto')->isValid()) {
            $file = $request->file('foto');
            $fotoName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            
            // Buat folder jika belum ada
            $destinationPath = public_path('uploads/siswa');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            
            // Pindahkan file
            $file->move($destinationPath, $fotoName);
        }
        
        // Buat data siswa - HANYA field yang diisi (tidak null)
        $siswaData = [
            'nama' => $request->nama,
            'user_id' => $user->id,
        ];
        
        // Tambahkan field hanya jika ada nilai (tidak null dan tidak empty)
        if ($request->filled('nis')) {
            $siswaData['nis'] = $request->nis;
        }
        
        if ($request->filled('jenis_kelamin')) {
            $siswaData['jenis_kelamin'] = $request->jenis_kelamin;
        }
        
        if ($request->filled('tanggal_lahir')) {
            $siswaData['tanggal_lahir'] = $request->tanggal_lahir;
        }
        
        if ($request->filled('alamat')) {
            $siswaData['alamat'] = $request->alamat;
        }
        
        if ($request->filled('kelas_id')) {
            $siswaData['kelas_id'] = $request->kelas_id;
        }
        
        if ($fotoName) {
            $siswaData['foto'] = $fotoName;
        }
        
        Siswa::create($siswaData);
        
        return redirect()->route('admin.siswa.index')
            ->with('success', 'Data siswa berhasil ditambahkan! Akun login sudah dibuat.');
    }
    
    /**
     * ✅ Route Model Binding: parameter Siswa $siswa
     * Route: admin.siswa.show → GET /admin/siswa/{siswa}
     */
    public function show(Siswa $siswa)
    {
        $siswa->load(['kelas', 'user']);
        return view('admin.siswa.show', compact('siswa'));
    }
    
    /**
     * ✅ Route Model Binding: parameter Siswa $siswa
     * Route: admin.siswa.edit → GET /admin/siswa/{siswa}/edit
     */
    public function edit(Siswa $siswa)
    {
        $kelasList = Kelas::all();
        return view('admin.siswa.edit', compact('siswa', 'kelasList'));
    }
    
    /**
     * ✅ Route Model Binding: parameter Siswa $siswa
     * Route: admin.siswa.update → PUT /admin/siswa/{siswa}
     */
    public function update(Request $request, Siswa $siswa)
    {
        // Validasi - hanya field yang benar-benar wajib
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $siswa->user_id,
            'password' => 'nullable|min:6|confirmed',
            'nis' => 'nullable|string|max:20|unique:siswa,nis,' . $siswa->id,
            'jenis_kelamin' => 'nullable|in:L,P',
            'tanggal_lahir' => 'nullable|date',
            'alamat' => 'nullable|string',
            'kelas_id' => 'nullable|exists:kelas,id',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:10240'
        ]);
        
        // Update user account
        $userData = [
            'name' => $request->nama,
            'email' => $request->email,
        ];
        
        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }
        
        $siswa->user->update($userData);
        
        // Handle upload foto baru
        $fotoName = null;
        if ($request->hasFile('foto') && $request->file('foto')->isValid()) {
            // Hapus foto lama jika ada
            if ($siswa->foto && file_exists(public_path('uploads/siswa/' . $siswa->foto))) {
                unlink(public_path('uploads/siswa/' . $siswa->foto));
            }
            
            $file = $request->file('foto');
            $fotoName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $file->move(public_path('uploads/siswa'), $fotoName);
        }
        
        // Update data siswa - HANYA field yang diisi
        $siswaData = [
            'nama' => $request->nama,
        ];
        
        // Update field hanya jika ada nilai
        if ($request->filled('nis')) {
            $siswaData['nis'] = $request->nis;
        } else {
            $siswaData['nis'] = null;
        }
        
        if ($request->filled('jenis_kelamin')) {
            $siswaData['jenis_kelamin'] = $request->jenis_kelamin;
        } else {
            $siswaData['jenis_kelamin'] = null;
        }
        
        if ($request->filled('tanggal_lahir')) {
            $siswaData['tanggal_lahir'] = $request->tanggal_lahir;
        } else {
            $siswaData['tanggal_lahir'] = null;
        }
        
        if ($request->filled('alamat')) {
            $siswaData['alamat'] = $request->alamat;
        } else {
            $siswaData['alamat'] = null;
        }
        
        if ($request->filled('kelas_id')) {
            $siswaData['kelas_id'] = $request->kelas_id;
        } else {
            $siswaData['kelas_id'] = null;
        }
        
        // ✅ PERBAIKAN: hanya set foto jika ada file baru
        if ($fotoName) {
            $siswaData['foto'] = $fotoName;
        }
        
        $siswa->update($siswaData);
        
        return redirect()->route('admin.siswa.index')
            ->with('success', 'Data siswa berhasil diupdate!');
    }
    
    /**
     * ✅ Route Model Binding: parameter Siswa $siswa
     * Route: admin.siswa.destroy → DELETE /admin/siswa/{siswa}
     */
    public function destroy(Siswa $siswa)
    {
        // Hapus foto jika ada
        if ($siswa->foto && file_exists(public_path('uploads/siswa/' . $siswa->foto))) {
            unlink(public_path('uploads/siswa/' . $siswa->foto));
        }
        
        // Hapus user account juga
        if ($siswa->user) {
            $siswa->user->delete();
        }
        $siswa->delete();
        
        return redirect()->route('admin.siswa.index')
            ->with('success', 'Data siswa berhasil dihapus!');
    }
    
    /**
     * Download PDF data siswa
     */
    public function downloadPDF()
    {
        $siswa = Siswa::with(['kelas', 'user'])->orderBy('nama')->get();
        $totalSiswa = $siswa->count();
        $totalLaki = $siswa->where('jenis_kelamin', 'L')->count();
        $totalPerempuan = $siswa->where('jenis_kelamin', 'P')->count();
        $totalKelas = Kelas::count();
        
        $pdf = Pdf::loadView('admin.siswa.pdf', compact('siswa', 'totalSiswa', 'totalLaki', 'totalPerempuan', 'totalKelas'));
        $pdf->setPaper('A4', 'landscape');
        
        return $pdf->download('data_siswa_' . date('Y-m-d') . '.pdf');
    }
    
    /**
     * Download Excel data siswa
     */
    public function downloadExcel()
    {
        $siswa = Siswa::with(['kelas', 'user'])->orderBy('nama')->get();
        
        // Buat file CSV
        $filename = 'data_siswa_' . date('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        $callback = function() use ($siswa) {
            $handle = fopen('php://output', 'w');
            
            // Tambahkan BOM untuk UTF-8
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Header kolom
            fputcsv($handle, [
                'No',
                'NIS',
                'Nama Siswa',
                'Jenis Kelamin',
                'Tanggal Lahir',
                'Alamat',
                'Kelas',
                'Email'
            ]);
            
            $no = 1;
            foreach ($siswa as $s) {
                fputcsv($handle, [
                    $no++,
                    $s->nis ?? '-',
                    $s->nama,
                    $s->jenis_kelamin == 'L' ? 'Laki-laki' : ($s->jenis_kelamin == 'P' ? 'Perempuan' : '-'),
                    $s->tanggal_lahir ? \Carbon\Carbon::parse($s->tanggal_lahir)->format('d/m/Y') : '-',
                    $s->alamat ?? '-',
                    $s->kelas->nama_kelas ?? '-',
                    $s->user->email ?? '-'
                ]);
            }
            
            fclose($handle);
        };
        
        return response()->stream($callback, 200, $headers);
    }
}