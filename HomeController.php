<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Kirim data ke view
        $title = "Selamat Datang di Home";
        return view('home.index', compact('title'));
    }
}
