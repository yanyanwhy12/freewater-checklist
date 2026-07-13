<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PemeriksaanController extends Controller
{
   public function create()
{
    return view('pemeriksaan.create');
}

public function history()
{
    return view('pemeriksaan.history');
}
}
