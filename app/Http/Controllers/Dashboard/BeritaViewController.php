<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class BeritaViewController extends Controller
{
    public function index()
    {
        $beritas = Berita::getAllInfoTerkini();
        
        return view('dashboard.berita_view.index', compact('beritas'));
    }
}
