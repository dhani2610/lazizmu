<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donasi;
use Illuminate\Http\Request;

class DashboardAdminController extends Controller
{
    public function index()
    {
        // Ambil data donasi beserta transaksi yang sudah sukses
        $donasi = Donasi::with(['transaksi' => function ($query) {
            $query->where('status', 'success');
        }])->get();

        $donasiData = $donasi->map(function ($donasi) {
            $totalTercapai = $donasi->transaksi->sum('jumlah');
            $target = $donasi->target ?? 1; // Hindari pembagian dengan nol
            $persentaseTercapai = floor(($totalTercapai / $target) * 100); // Pembulatan ke bawah
            $persentaseSisa = max(100 - $persentaseTercapai, 0); // Sisa dari target

            return [
                'nama' => $donasi->nama,
                'target' => $target,
                'tercapai' => $totalTercapai,
                'persentaseTercapai' => $persentaseTercapai,
                'persentaseSisa' => $persentaseSisa,
            ];
        });

        return view('admin.dashboard.index', compact('donasiData'));
    }
}
