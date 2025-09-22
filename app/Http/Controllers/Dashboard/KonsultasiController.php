<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Sosial_akun;
use Illuminate\Http\Request;

class KonsultasiController extends Controller
{
    public function index()
    {
        $sosial = Sosial_akun::first();
        return view('dashboard.konsultasi.index', compact('sosial'));
    }
}
