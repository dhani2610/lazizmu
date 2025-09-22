<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Kategori_donasi;
use App\Models\Donasi;
use Illuminate\Http\Request;

class DonasiExplore extends Controller
{
    public function __construct()
    {
        $this->data = [];
    }
    public function index()
    {
        $this->data['donasi_data'] = Donasi::getDonasiAll();
        $this->data['kategori_donasis'] = Kategori_donasi::all();
        
        return view('dashboard.donasi_explore.index', $this->data);
    }
}
