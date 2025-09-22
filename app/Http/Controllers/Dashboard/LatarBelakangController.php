<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Latar_belakang;
use Illuminate\Http\Request;

class LatarBelakangController extends Controller
{
    public function index()
    {
        $latar = Latar_belakang::first();
        return view('dashboard.latar_belakang.index', compact('latar'));
    }
}
