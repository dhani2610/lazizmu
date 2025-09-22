<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;

class ArtikelViewController extends Controller
{
    public function index()
    {
        $beritas = Berita::getAllArtikel();
        return view('dashboard.artikel_view.index', compact('beritas'));
    }
}
