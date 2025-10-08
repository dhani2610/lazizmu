<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donasi;
use App\Models\PencairanKomisi;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardAdminController extends Controller
{
    public function index(Request $request)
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

        $user = Auth::user();

        // Ambil semua affiliator untuk dropdown (hanya admin yang bisa pilih)
        $affiliators = User::where('role', 'affiliator')->get();

        // Jika user affiliator, otomatis pilih dia sendiri
        $selectedAffiliator = $user->role === 'affiliator'
            ? $user->id
            : ($request->input('affiliator_id') ?? $affiliators->first()->id ?? null);

        // Tahun untuk filter (default: tahun sekarang)
        $selectedYear = $request->input('year', now()->year);

        // Ambil transaksi affiliator per tahun
        $query = Transaksi::whereYear('created_at', $selectedYear)
            ->where('status', 'success')
            ->where('id_reff', $selectedAffiliator);

        $transaksis = $query->orderBy('created_at', 'DESC')->paginate(10);

        // Hitung saldo
        $total_saldo_transaksis = $query->sum('komisi');
        $total_saldo_ditarik = PencairanKomisi::where('affiliator_user_id', $selectedAffiliator)
            ->where('status', 'approve')
            ->sum('nominal');
        $saldoTersedia = $total_saldo_transaksis - $total_saldo_ditarik;

        // Ambil data per bulan untuk grafik
        $komisiPerBulan = Transaksi::selectRaw('MONTH(created_at) as bulan, SUM(komisi) as total')
            ->whereYear('created_at', $selectedYear)
            ->where('status', 'success')
            ->where('id_reff', $selectedAffiliator)
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->pluck('total', 'bulan')
            ->toArray();

        // Buat array 12 bulan agar selalu lengkap
        $dataGrafik = [];
        for ($i = 1; $i <= 12; $i++) {
            $dataGrafik[] = $komisiPerBulan[$i] ?? 0;
        }

        return view('admin.dashboard.index', compact(
            'donasiData',
            'transaksis',
            'total_saldo_transaksis',
            'total_saldo_ditarik',
            'saldoTersedia',
            'affiliators',
            'selectedAffiliator',
            'selectedYear',
            'dataGrafik',
        ));
    }
}
