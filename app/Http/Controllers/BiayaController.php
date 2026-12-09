<?php

namespace App\Http\Controllers;

class BiayaController extends Controller
{
    public function index()
    {
        return view('daftar.biaya_operasional');
    }
}