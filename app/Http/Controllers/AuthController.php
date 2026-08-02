<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }
    
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);
        
        // PERBAIKAN: Cek apakah user ada
        $user = User::where('email', $request->email)->first();
        
        if (!$user) {
            return back()->withErrors([
                'email' => 'Email tidak terdaftar dalam sistem.',
            ])->onlyInput('email');
        }
        
        // PERBAIKAN: Cek password dengan Hash::check
        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'email' => 'Email atau password salah.',
            ])->onlyInput('email');
        }
        
        // Login manual
        Auth::login($user, $request->has('remember'));
        $request->session()->regenerate();
        
        // Redirect berdasarkan role
        if ($user->role == 'admin') {
            return redirect()->intended('/admin/dashboard');
        } elseif ($user->role == 'guru') {
            return redirect()->intended('/guru/dashboard');
        } elseif ($user->role == 'siswa') {
            return redirect()->intended('/siswa/dashboard');
        }
        
        return redirect()->intended('/dashboard');
    }
    
    public function showRegister()
    {
        return view('auth.register');
    }
    
    public function checkEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);
        
        $user = User::where('email', $request->email)->first();
        
        if ($user && !$user->password) {
            return response()->json([
                'exists' => true,
                'name' => $user->name,
                'message' => 'Silakan buat password untuk aktivasi akun'
            ]);
        } elseif ($user && $user->password) {
            return response()->json([
                'exists' => false,
                'message' => 'Email sudah aktif. Silakan login.'
            ]);
        } else {
            return response()->json([
                'exists' => false,
                'message' => 'Email tidak terdaftar. Hubungi admin.'
            ]);
        }
    }
    
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
            'password' => 'required|min:6|confirmed'
        ]);
        
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }
        
        $user = User::where('email', $request->email)->first();
        
        if ($user->password) {
            return back()->withErrors([
                'email' => 'Akun sudah aktif. Silakan login.'
            ])->withInput();
        }
        
        $user->update([
            'password' => Hash::make($request->password)
        ]);
        
        Auth::login($user);
        
        return redirect()->route('dashboard')
            ->with('success', 'Selamat datang ' . $user->name . '! Akun Anda berhasil diaktivasi.');
    }
    
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/login');
    }
    
    public function dashboard()
    {
        $user = Auth::user();
        
        if ($user->role == 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($user->role == 'guru') {
            return redirect()->route('guru.dashboard');
        } elseif ($user->role == 'siswa') {
            return redirect()->route('siswa.dashboard');
        }
        
        return redirect('/');
    }
}