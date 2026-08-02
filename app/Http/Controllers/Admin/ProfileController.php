<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    /**
     * Display admin profile
     */
    public function index()
    {
        $user = Auth::user();
        $admin = $user->admin; // Relasi ke tabel admin (jika ada)
        
        return view('admin.profile.index', compact('user', 'admin'));
    }
    
    /**
     * Show edit profile form
     */
    public function edit()
    {
        $user = Auth::user();
        $admin = $user->admin;
        
        return view('admin.profile.edit', compact('user', 'admin'));
    }
    
    /**
     * Update admin profile
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        $admin = $user->admin;
        
        // Validate request
        $request->validate([
            'name' => 'required|string|max:255|unique:users,name,' . $user->id,
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'nama' => 'nullable|string|max:255',
            'jenis_kelamin' => 'nullable|in:L,P',
            'tanggal_lahir' => 'nullable|date',
            'no_hp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,jpg,png,gif,bmp,webp,svg|max:10240',
        ]);
        
        // Update user account
        $user->name = $request->name;
        $user->email = $request->email;
        
        // Handle photo upload (disimpan di tabel USERS)
        if ($request->hasFile('foto')) {
            // Delete old photo if exists
            if ($user->foto && Storage::disk('public')->exists($user->foto)) {
                Storage::disk('public')->delete($user->foto);
            }
            
            // Get file extension
            $file = $request->file('foto');
            $extension = $file->getClientOriginalExtension();
            
            // Generate unique filename
            $filename = 'admin_' . $user->id . '_' . time() . '_' . Str::random(10) . '.' . $extension;
            
            // Store new photo in storage/app/public/uploads/admin
            $path = $file->storeAs('uploads/admin', $filename, 'public');
            $user->foto = $path;
        }
        
        $user->save();
        
        // Update admin profile (jika ada relasi)
        if ($admin) {
            $admin->nama = $request->nama;
            $admin->jenis_kelamin = $request->jenis_kelamin;
            $admin->tanggal_lahir = $request->tanggal_lahir;
            $admin->no_hp = $request->no_hp;
            $admin->alamat = $request->alamat;
            $admin->save();
        }
        
        return redirect()->route('admin.profile.index')
            ->with('success', 'Profil berhasil diperbarui!');
    }
}