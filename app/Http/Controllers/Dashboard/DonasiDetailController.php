<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Donasi;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Crypt;

class DonasiDetailController extends Controller
{
    public function __construct()
    {
        $this->data = [];
    }
    public function index($id)
    {
        $id = Crypt::decrypt($id);
        $this->data['donasi'] = Donasi::getDetailDOnasi($id);
        
        return view('dashboard.donasi_detail.index', $this->data);
    }
}
