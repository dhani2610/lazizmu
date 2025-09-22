<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class KategoriDonasiAdminController extends Controller
{
    public function index()
    {
        return view('admin.kategori_donasi.index');
    }
}
