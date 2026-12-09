<?php

namespace App\Http\Controllers;

class AdminPanelController extends Controller
{
    public function index()
    {
        return view('layout.admin_layout');
    }
}