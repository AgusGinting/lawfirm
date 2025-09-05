<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Artikel;

class ArtikelController extends Controller
{
    public function index()
    {
        // Ambil 3 artikel terbaru
        $artikels = Artikel::latest()->get(); // ambil semua artikel, urut terbaru

        // lempar ke view landing.blade.php
        return view('landing', compact('artikels'));
    }
}
