<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Struktur_organisasi;
use Illuminate\Http\Request;

class StrukturManajemenController extends Controller
{
    public function index()
    {
        $struktur = Struktur_organisasi::with('image')->first();
        return view('dashboard.struktur_manajemen.index', compact('struktur'));
    }
}
