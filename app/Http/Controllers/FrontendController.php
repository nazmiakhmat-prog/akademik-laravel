<?php

namespace App\Http\Controllers;

class FrontendController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function profilSekolah()
    {
        return view('profil-sekolah');
    }

    public function galeri()
    {
        return view('galeri');
    }

    public function informasiKontak()
    {
        return view('informasi-kontak');
    }
}