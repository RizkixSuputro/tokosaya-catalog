<?php

namespace App\Http\Controllers;

use App\Models\PengaturanToko;

class KontakController extends Controller
{
    public function index()
    {
        return view('user-front.kontak', ['toko' => PengaturanToko::utama()]);
    }
}
