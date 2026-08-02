<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\User;
use App\Models\Mapel;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Barryvdh\DomPDF\Facade\Pdf;

class GuruController extends Controller
{
    public function index()
    {
        $guru = Guru::with('user')->orderBy('nama')->paginate(10);
        $totalGuru = Guru::count();
        $totalMapel = Guru::whereNotNull('mata_pelajaran')
            ->where('mata_pelajaran', '!=', '')
            ->distinct('mata_pelajaran')
            ->count('mata_pelajaran');
        $totalUser = Guru::whereNotNull('user_id')->count();
        
        return view('admin.guru.index', compact('guru', 'totalGuru', 'totalMapel', 'totalUser'));
    }
    
    public function create()
    {
        return view('admin.guru.create');
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'nip' => 'nullable|unique:guru,nip',
            'nama' => 'required|string|max:255',
            'mata_pelajaran' => 'nullable|string',
            'no_hp' => 'nullable|string|max:15',
            'jabatan' => 'nullable|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240'
        ]);
        
        // Buat user account untuk guru
        $user = User::create([
            'name' => $request->nama,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'guru'
        ]);
        
        // Handle upload foto (opsional)
        $fotoName = null;
        if ($request->hasFile('foto') && $request->file('foto')->isValid()) {
            $file = $request->file('foto');
            $fotoName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            
            $destinationPath = public_path('uploads/guru');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            
            $file->move($destinationPath, $fotoName);
        }
        
        // Buat data guru
        Guru::create([
            'nip' => $request->nip ?: null,
            'nama' => $request->nama,
            'mata_pelajaran' => $request->mata_pelajaran ?: null,
            'no_hp' => $request->no_hp,
            'jabatan' => $request->jabatan ?: 'Guru',
            'foto' => $fotoName,
            'user_id' => $user->id
        ]);
        
        return redirect()->route('admin.guru.index')
            ->with('success', 'Data guru berhasil ditambahkan! Akun login sudah dibuat.');
    }
    
    public function show(Guru $guru)
    {
        $guru->load('user');
        return view('admin.guru.show', compact('guru'));
    }
    
    public function edit(Guru $guru)
    {
        return view('admin.guru.edit', compact('guru'));
    }
    
    public function update(Request $request, Guru $guru)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nip' => 'nullable|unique:guru,nip,' . $guru->id,
            'mata_pelajaran' => 'nullable|string',
            'no_hp' => 'nullable|string|max:15',
            'jabatan' => 'nullable|string|max:100',
            'email' => 'required|email|unique:users,email,' . $guru->user_id,
            'password' => 'nullable|min:6|confirmed',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240'
        ]);
        
        // Update user account
        $userData = [
            'name' => $request->nama,
            'email' => $request->email,
        ];
        
        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }
        
        $guru->user->update($userData);
        
        // Handle upload foto baru (opsional)
        if ($request->hasFile('foto') && $request->file('foto')->isValid()) {
            // Hapus foto lama jika ada
            if ($guru->foto && file_exists(public_path('uploads/guru/' . $guru->foto))) {
                unlink(public_path('uploads/guru/' . $guru->foto));
            }
            
            $file = $request->file('foto');
            $fotoName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $file->move(public_path('uploads/guru'), $fotoName);
            $guru->foto = $fotoName;
        }
        
        // Update data guru
        $guru->update([
            'nama' => $request->nama,
            'nip' => $request->nip ?: null,
            'mata_pelajaran' => $request->mata_pelajaran ?: null,
            'no_hp' => $request->no_hp,
            'jabatan' => $request->jabatan ?: 'Guru',
        ]);
        
        if ($request->hasFile('foto') && $request->file('foto')->isValid()) {
            $guru->save();
        }
        
        return redirect()->route('admin.guru.index')
            ->with('success', 'Data guru berhasil diupdate!');
    }
    
    public function destroy(Guru $guru)
    {
        try {
            // === 1. UPDATE RELASI SEBELUM MENGHAPUS ===
            
            // 1a. Update mapel: set guru_id menjadi NULL
            Mapel::where('guru_id', $guru->id)->update(['guru_id' => null]);
            
            // 1b. Update kelas: set guru_id menjadi NULL (Wali Kelas)
            Kelas::where('guru_id', $guru->id)->update(['guru_id' => null]);
            
            // 1c. Hapus foto jika ada
            if ($guru->foto && file_exists(public_path('uploads/guru/' . $guru->foto))) {
                unlink(public_path('uploads/guru/' . $guru->foto));
            }
            
            // === 2. HAPUS DATA GURU TERLEBIH DAHULU ===
            // Simpan user_id sebelum menghapus guru
            $userId = $guru->user_id;
            
            // Hapus data guru (ini akan otomatis menghapus relasi karena foreign key)
            $guru->delete();
            
            // === 3. HAPUS USER ACCOUNT ===
            // Hapus user setelah guru dihapus
            if ($userId) {
                $user = User::find($userId);
                if ($user) {
                    $user->delete();
                }
            }
            
            return redirect()->route('admin.guru.index')
                ->with('success', 'Data guru berhasil dihapus! Data mapel dan kelas tetap tersimpan (guru_id diubah menjadi NULL).');
                
        } catch (\Exception $e) {
            // Jika terjadi error, rollback atau tampilkan pesan error
            return redirect()->route('admin.guru.index')
                ->with('error', 'Gagal menghapus data guru: ' . $e->getMessage());
        }
    }
    
    /**
     * Download PDF data guru
     */
    public function downloadPDF()
    {
        $guru = Guru::with('user')->orderBy('nama')->get();
        
        $pdf = Pdf::loadView('admin.guru.pdf', compact('guru'));
        $pdf->setPaper('A4', 'landscape');
        
        return $pdf->download('data_guru_' . date('Y-m-d') . '.pdf');
    }
    
    /**
     * Download Excel data guru
     */
    public function downloadExcel()
    {
        $guru = Guru::with('user')->orderBy('nama')->get();
        
        // Buat file CSV
        $filename = 'data_guru_' . date('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        $callback = function() use ($guru) {
            $handle = fopen('php://output', 'w');
            
            // Tambahkan BOM untuk UTF-8
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Header kolom
            fputcsv($handle, [
                'No',
                'NIP',
                'Nama Guru',
                'Mata Pelajaran',
                'Jabatan',
                'No. HP',
                'Email'
            ]);
            
            $no = 1;
            foreach ($guru as $g) {
                fputcsv($handle, [
                    $no++,
                    $g->nip ?? '-',
                    $g->nama,
                    $g->mata_pelajaran ?? '-',
                    $g->jabatan ?? 'Guru',
                    $g->no_hp ?? '-',
                    $g->user->email ?? '-'
                ]);
            }
            
            fclose($handle);
        };
        
        return response()->stream($callback, 200, $headers);
    }
}