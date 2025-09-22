<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SosialAkunController extends Controller
{
    public function index()
    {
        return view('admin.sosial_akun.index');
    }
}
