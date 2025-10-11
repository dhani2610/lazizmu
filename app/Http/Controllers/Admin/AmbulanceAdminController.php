<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ambulance;
use App\Models\User;
use Illuminate\Http\Request;

class AmbulanceAdminController extends Controller
{
    public function index()
    {
        if (auth()->user()->role == 'masyarakat') {
            $data = Ambulance::where('id_user', auth()->user()->id)->latest()->paginate(10); // ✅ paginate 10 per halaman
        } else {
            $data = Ambulance::latest()->paginate(10); // ✅ paginate 10 per halaman
        }
        $drivers = User::get();

        return view('admin.ambulance.index', compact('data', 'drivers'));
    }

    public function assignDriver(Request $request, $id)
    {
        $request->validate([
            'drivers' => 'required|array|min:1',
            'drivers.*.posisi' => 'required|string',
            'drivers.*.id_user' => 'required|exists:users,id',
            'tanggal_waktu_perjalanan' => 'nullable|date',
            'status' => 'required|in:0,1,2,3'
        ]);

        $amb = Ambulance::findOrFail($id);
        $amb->id_driver = json_encode($request->drivers);
        $amb->tanggal_waktu_perjalanan = $request->tanggal_waktu_perjalanan;
        $amb->status = $request->status;
        $amb->save();

        return back()->with('success', 'Data perjalanan & operator berhasil diperbarui!');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:0,1,2,3'
        ]);

        $amb = Ambulance::findOrFail($id);
        $amb->status = $request->status;
        $amb->save();

        return back()->with('success', 'Status berhasil diperbarui!');
    }
    public function destroy($id)
    {
        $amb = Ambulance::findOrFail($id);
        $amb->delete();

        return back()->with('success', 'Data layanan ambulance berhasil dihapus!');
    }
}
