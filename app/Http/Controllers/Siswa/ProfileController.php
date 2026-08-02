<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $siswa = $user->siswa;
        
        // Load relasi kelas
        if ($siswa) {
            $siswa->load('kelas');
        }
        
        return view('siswa.profile.index', compact('user', 'siswa'));
    }
    
    public function edit()
    {
        $user = Auth::user();
        $siswa = $user->siswa;
        
        // Load relasi kelas
        if ($siswa) {
            $siswa->load('kelas');
        }
        
        return view('siswa.profile.edit', compact('user', 'siswa'));
    }
    
    public function update(Request $request)
    {
        $user = Auth::user();
        $siswa = $user->siswa;
        
        // Validasi dasar (HAPUS validasi no_hp karena kolom tidak ada)
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'nullable|date',
            'alamat' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ];
        
        // Validasi password jika diisi
        if ($request->filled('password')) {
            $rules['password'] = 'required|min:8|confirmed';
            $rules['password_confirmation'] = 'required';
        }
        
        $request->validate($rules);
        
        // Update user (tanpa password dulu)
        $user->name = $request->name;
        $user->email = $request->email;
        
        // Update password jika diisi
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        
        $user->save();
        
        // Update siswa (HANYA kolom yang ada di tabel siswa)
        if ($siswa) {
            $siswa->nama = $request->nama;
            $siswa->jenis_kelamin = $request->jenis_kelamin;
            $siswa->tanggal_lahir = $request->filled('tanggal_lahir') ? $request->tanggal_lahir : null;
            $siswa->alamat = $request->alamat;
            
            // Handle foto upload
            if ($request->hasFile('foto')) {
                $file = $request->file('foto');
                
                // Delete old photo
                if ($siswa->foto) {
                    if (Storage::disk('public')->exists($siswa->foto)) {
                        Storage::disk('public')->delete($siswa->foto);
                    }
                    if (file_exists(public_path('uploads/siswa/' . $siswa->foto))) {
                        @unlink(public_path('uploads/siswa/' . $siswa->foto));
                    }
                }
                
                // Get original filename
                $originalName = $file->getClientOriginalName();
                $extension = $file->getClientOriginalExtension();
                $cleanName = preg_replace('/[^a-zA-Z0-9_.-]/', '_', pathinfo($originalName, PATHINFO_FILENAME));
                $filename = time() . '_' . $cleanName . '.' . $extension;
                
                // Simpan foto
                $path = $file->storeAs('siswa/foto', $filename, 'public');
                $siswa->foto = $path;
            }
            
            $siswa->save();
        }
        
        // Jika password diubah, beri pesan khusus
        if ($request->filled('password')) {
            return redirect()->route('siswa.profile.index')
                ->with('success', 'Profil dan password berhasil diperbarui! Silakan login kembali dengan password baru.');
        }
        
        return redirect()->route('siswa.profile.index')
            ->with('success', 'Profil berhasil diperbarui!');
    }
}