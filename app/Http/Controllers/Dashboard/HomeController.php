<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Donasi;
use App\Models\Donatur;
use App\Models\Kategori_donasi;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->data = [];
    }
    public function index()
    {
        $totalTransfer = Transaksi::sum('jumlah_transfer');

        $totalDonatur = Donatur::select('email', 'name', 'phone', DB::raw('COUNT(*) as total_donatur'))
            ->groupBy('email', 'name', 'phone')
            ->get()
            ->count();

        $this->data['transaksi'] = [
            'totalTransfer' => $totalTransfer,
            'totalDonatur' => $totalDonatur,
        ];

        $this->data['beritas'] = Berita::with('kategori_berita', 'image')
            ->where('status', 'active')
            ->limit(15)
            ->get();
        $this->data['kategori_donasis'] = Kategori_donasi::all();
        $this->data['donasi'] = Donasi::count();
        $this->data['donasi_data'] = Donasi::getDonasi();
        $this->data['title'] = 'Dashboard';
        $this->data['info_terkini'] = Berita::getInfoTerkini();
        $this->data['artikel'] = Berita::getArtikel();
        // dd($this->data);
        return view('dashboard.home.index', $this->data);
    }

    public function show(Request $request)
    {
        $action_task = $request->input('action_task'); 
        switch ($action_task) {
            case 'donasi-value-tab':
                $id_kategori = Crypt::decrypt($request->id_kategori);

                $this->data['donasi_data'] = Donasi::getDonasi($id_kategori);
                return $this->data;
        }
        // dd($request->all());
    }

    public function donasi($kategoriId = null)
    {
        if (empty($kategoriId)) {
            $kategoriIdEnc = Kategori_donasi::min('id');
        } else {
            $kategoriIdEnc = Crypt::decrypt($kategoriId);
        }
        $donasis = Donasi::with('image')
            ->where('kategori_donasi_id', $kategoriIdEnc)
            ->where('status', 'active')
            ->get();
        return view('dashboard.home.program_donasi_value', compact('donasis'));
    }

    public function kalkulatorZakat()
    {
        return view('dashboard.kalkulator.index');
    }
}
