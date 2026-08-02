<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Kelas;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Constructor
     */
    public function __construct()
    {
        // Middleware jika diperlukan
        // $this->middleware('auth');
    }
    
    /**
     * Halaman utama / dashboard
     *
     * @return View
     */
    public function index(): View
    {
        // Data statistik untuk dashboard
        $statistics = [
            'total_siswa' => Siswa::count(),
            'total_guru' => Guru::count(),
            'total_kelas' => Kelas::count(),
            'siswa_aktif' => Siswa::where('status', 'aktif')->count(),
        ];
        
        // Data untuk chart atau grafik
        $recentStudents = Siswa::latest()->take(5)->get();
        
        return view('home', compact('statistics', 'recentStudents'));
    }
    
    /**
     * Halaman about / informasi
     *
     * @return View
     */
    public function about(): View
    {
        return view('about');
    }
    
    /**
     * Halaman contact
     *
     * @return View
     */
    public function contact(): View
    {
        return view('contact');
    }
}