<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest');
    }

    public function showRegistrationForm()
    {
        return view('auth.login');
    }

    public function register(Request $request)
    {
        $this->validator($request->all())->validate();

        // Validasi khusus untuk Guru
        if ($request->role === 'guru') {
            $guru = Guru::where('nama', $request->name)->first();
            if (!$guru) {
                return back()->withErrors([
                    'name' => 'Nama Anda tidak terdaftar sebagai guru di sistem. Hubungi admin.'
                ])->withInput();
            }
        }

        $this->create($request->all());

        return redirect()->route('login')->with('status', 'Pendaftaran berhasil! Silakan login.');
    }

    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'in:admin,guru,siswa'],
        ]);
    }

    protected function create(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
        ]);
    }
}