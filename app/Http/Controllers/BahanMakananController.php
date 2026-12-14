<?php

namespace App\Http\Controllers;

class BahanMakananController extends Controller
{
    public function index()
    {
        return view('daftar.bahan_makanan');
    }
}