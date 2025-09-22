<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class InfoTerkiniController extends Controller
{
    public function index($id)
    {
        $id = Crypt::decrypt($id);
        $berita = Berita::with('image')
            ->where("id", [$id])
            ->where('status', 'active')
            ->first();
            
        return view('dashboard.info_terkini.index', compact('berita'));
    }
}
