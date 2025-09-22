<?php

namespace App\Http\Controllers\Donatur;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardDonaturController extends Controller
{
    public function index()
    {
        return view('donatur.dashboard.index');
    }
}
