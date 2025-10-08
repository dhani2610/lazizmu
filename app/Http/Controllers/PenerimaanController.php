<?php

namespace App\Http\Controllers;

use App\Models\Penerimaan;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\PenerimaanImport;

class PenerimaanController extends Controller
{
    public function index(Request $request)
    {
        $bulan_tahun = $request->bulan_tahun;

        $query = Penerimaan::query();
        if ($bulan_tahun) {
            $query->where('bulan_tahun', $bulan_tahun);
        }

        $penerimaans = $query->orderBy('tanggal', 'desc')->paginate(20);

        return view('admin.penerimaan.index', compact('penerimaans', 'bulan_tahun'));
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls',
            'bulan_tahun' => 'required|string',
        ]);

        Excel::import(new PenerimaanImport($request->bulan_tahun), $request->file('file'));

        return redirect()->route('admin.penerimaan.index', ['bulan_tahun' => $request->bulan_tahun])
                         ->with('success', 'Data penerimaan berhasil diimport!');
    }

    public function destroy($id)
    {
        $data = Penerimaan::findOrFail($id);
        $data->delete();

        return back()->with('success', 'Data berhasil dihapus!');
    }
}
