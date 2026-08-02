<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
    /**
     * Display the profile page.
     */
    public function index()
    {
        $guru = auth()->user()->guru;
        
        if (!$guru) {
            return redirect()->route('guru.dashboard')->with('error', 'Data guru tidak ditemukan');
        }
        
        return view('guru.profile.index', compact('guru'));
    }
    
    /**
     * Show the form for editing profile.
     */
    public function edit()
    {
        $guru = auth()->user()->guru;
        $user = auth()->user();
        
        if (!$guru) {
            return redirect()->route('guru.dashboard')->with('error', 'Data guru tidak ditemukan');
        }
        
        return view('guru.profile.edit', compact('guru', 'user'));
    }
    
    /**
     * Update profile.
     */
    public function update(Request $request)
    {
        $guru = auth()->user()->guru;
        $user = auth()->user();
        
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'nama' => 'required|string|max:255',
            'no_hp' => 'nullable|string|max:15',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'current_password' => 'nullable|required_with:new_password|string',
            'new_password' => 'nullable|min:6|confirmed',
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        
        // Update user data
        $user->name = $request->name;
        $user->email = $request->email;
        
        // Update password if provided
        if ($request->filled('current_password') && $request->filled('new_password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return redirect()->back()->with('error', 'Password saat ini salah')->withInput();
            }
            $user->password = Hash::make($request->new_password);
        }
        
        $user->save();
        
        // Update guru data (only fields that exist in the table)
        $guru->nama = $request->nama;
        $guru->no_hp = $request->no_hp;
        
        // Handle foto upload
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($guru->foto && file_exists(public_path('uploads/guru/' . $guru->foto))) {
                unlink(public_path('uploads/guru/' . $guru->foto));
            }
            
            $file = $request->file('foto');
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            
            // Create directory if not exists
            if (!file_exists(public_path('uploads/guru'))) {
                mkdir(public_path('uploads/guru'), 0777, true);
            }
            
            $file->move(public_path('uploads/guru'), $filename);
            $guru->foto = $filename;
        }
        
        $guru->save();
        
        $message = 'Profil berhasil diperbarui';
        if ($request->filled('new_password')) {
            $message = 'Profil dan password berhasil diperbarui';
        }
        
        return redirect()->route('guru.profile.index')->with('success', $message);
    }
}