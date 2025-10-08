<?php

namespace App\Http\Controllers;

use App\Models\Pengeluaran;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\PengeluaranImport;

class PengeluaranController extends Controller
{
    public function index(Request $request)
    {
        $bulan_tahun = $request->bulan_tahun;

        $query = Pengeluaran::query();
        if ($bulan_tahun) {
            $query->where('bulan_tahun', $bulan_tahun);
        }

        $pengeluarans = $query->orderBy('tanggal', 'desc')->paginate(20);

        return view('admin.pengeluaran.index', compact('pengeluarans', 'bulan_tahun'));
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls',
            'bulan_tahun' => 'required|string',
        ]);

        Excel::import(new PengeluaranImport($request->bulan_tahun), $request->file('file'));

        return redirect()->route('admin.pengeluaran.index', ['bulan_tahun' => $request->bulan_tahun])
                         ->with('success', 'Data pengeluaran berhasil diimport!');
    }

    public function destroy($id)
    {
        $data = Pengeluaran::findOrFail($id);
        $data->delete();

        return back()->with('success', 'Data berhasil dihapus!');
    }
}
