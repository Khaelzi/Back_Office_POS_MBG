<?php

namespace App\Http\Controllers;

class KategoriController extends Controller
{
    public function index()
    {
        return view('daftar.kategori_menu');
    }
}