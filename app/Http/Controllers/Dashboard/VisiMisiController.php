<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Visi_misi;
use Illuminate\Http\Request;

class VisiMisiController extends Controller
{
    public function index()
    {
        $visi = Visi_misi::first();
        return view('dashboard.visi_misi.index', compact('visi'));
    }
}
