<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StrukturOrganisasiAdminController extends Controller
{
    public function index()
    {
        return view('admin.struktur_organisasi.index');
    }
}
