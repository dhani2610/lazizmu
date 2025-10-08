<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Pengeluaran;
use App\Models\Sosial_akun;
use Illuminate\Http\Request;

class PenyaluranDanaController extends Controller
{
    public function index(Request $request)
    {
        $sosial = Sosial_akun::first();

        $query = Pengeluaran::query();

        if ($request->bulan) {
            $query->whereMonth('tanggal', date('m', strtotime($request->bulan)));
        }

        $pengeluarans = $query->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('dashboard.penyaluran-dana.index', compact('sosial', 'pengeluarans', 'request'));
    }
}
