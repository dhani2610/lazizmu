<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Latar_belakang;
use Illuminate\Http\Request;

class LatarBelakangAdminController extends Controller
{
    public function index()
    {
        return view('admin.latar_belakang.index');
    }
}
