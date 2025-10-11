<?php

namespace App\Http\Controllers;

use App\Models\Sosial_akun;
use App\Models\Ambulance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class LayananAmbulanceController extends Controller
{
    public function index()
    {
        $sosial = Sosial_akun::first();
        return view('ambulance.form', compact('sosial'));
    }

    public function store(Request $request)
    {
        // Cek login
        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu sebelum memesan layanan ambulance.');
        }

        // Validasi data
        $validated = $request->validate([
            'nik' => 'required|string|max:20',
            'nama' => 'required|string|max:100',
            'tempat_lahir' => 'required|string|max:100',
            'tgl_lahir' => 'required|date',
            'no_tlp' => 'required|string|max:15',
            'deskripsi_sakit' => 'required|string',
            'alamat_penjemputan' => 'required|string',
            'alamat_rujukan' => 'required|string',
            'type' => 'required|in:pasien,jenazah',
            'alamat_rumah' => 'required|string',
            'tanggal_layanan' => 'required|date|after_or_equal:today',
            'catatan' => 'nullable|string',
            'emergency' => 'nullable|boolean',
        ]);

        // Batasi order (2x24 jam kecuali emergency)
        if (empty($request->emergency)) {
            $layanan = strtotime($request->tanggal_layanan);
            $now = time();
            if (($layanan - $now) < (48 * 60 * 60)) {
                return back()->with('error', 'Pemesanan minimal 2x24 jam sebelum tanggal layanan, kecuali keadaan darurat.');
            }
        }

        // Simpan ke DB
        $data = Ambulance::create([
            'id_user' => Auth::id(),
            'nik' => $validated['nik'],
            'tanggal_waktu_pemesanan' => now(),
            'nama' => $validated['nama'],
            'tempat_lahir' => $validated['tempat_lahir'],
            'tgl_lahir' => $validated['tgl_lahir'],
            'no_tlp' => $validated['no_tlp'],
            'deskripsi_sakit' => $validated['deskripsi_sakit'],
            'alamat_penjemputan' => $validated['alamat_penjemputan'],
            'alamat_rujukan' => $validated['alamat_rujukan'],
            'type' => $validated['type'],
            'alamat_rumah' => $validated['alamat_rumah'],
            'tanggal_waktu_perjalanan' => $validated['tanggal_layanan'],
            'status' => 0,
        ]);

        // Kirim notifikasi WhatsApp ke kantor
        $sosial = Sosial_akun::first();
        if ($sosial && $sosial->whatsapp) {
            // $waNumber = preg_replace('/[^0-9]/', '', $sosial->whatsapp);
            $waNumber = '81249141970';
            $message = "*[PEMESANAN LAYANAN AMBULANCE]*\n\n"
                ."Nama: {$data->nama}\n"
                ."NIK: {$data->nik}\n"
                ."No. Telp: {$data->no_tlp}\n"
                ."Jenis: {$data->type}\n"
                ."Tanggal Layanan: {$request->tanggal_layanan}\n"
                ."Alamat Penjemputan: {$data->alamat_penjemputan}\n"
                ."Alamat Rujukan: {$data->alamat_rujukan}\n"
                ."Catatan: {$request->catatan}\n\n"
                ."Mohon segera dikonfirmasi di sistem Lazismu.";

            // redirect langsung ke WA kantor
            $waLink = "https://wa.me/62".substr($waNumber, 1)."?text=".urlencode($message);
            return redirect($waLink);
        }

        return redirect()->route('ambulance.form')->with('success', 'Data berhasil disimpan dan notifikasi telah dikirim!');
    }
}
