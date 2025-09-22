<?php

namespace App\Http\Controllers;

use App\Models\Profil_lembaga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class LayoutDashboardController extends Controller
{
    public function __construct()
    {
        // Share data ke semua view yang menggunakan layout
        $profil = Profil_lembaga::with('image')->first(); // Ambil data profil
        View::share('profil', $profil);
    }
}
