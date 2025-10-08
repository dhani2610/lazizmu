<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Livewire\SosialAkun;
use App\Models\Bank;
use App\Models\Berita;
use App\Models\Donasi;
use App\Models\Donatur;
use App\Models\History;
use App\Models\Sosial_akun;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Validation\ValidationException;

class DonateConntroller extends Controller
{
    public function __construct()
    {   
        $this->data = [];
        // $this->data[]
    }
    public function donateForm($id)
    {   
        $id = Crypt::decrypt($id);
        $donasi = Donasi::with('image')
            ->where("id", [$id])
            ->where('status', 'active')
            ->first();
        $banks = Bank::all();
        
        return view('dashboard.donate.form', compact('donasi', 'banks'));
    }
    public function donateProses(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'id'  => 'required',
                'slug'  => 'required',
                'jumlah' => 'required|numeric',
                'name' => 'required|string|max:255',
                'email' => 'required|email',
                'phone' => 'required',
                'bank' => 'required|exists:bank,id',
                'pesan' => 'nullable|string|max:500',
                'id_reff' => 'nullable',
                'konten_id' => 'nullable',
            ], [
                'slug.required' => 'slug harus ada',
                'jumlah.required' => 'Kolom jumlah wajib diisi.',
                'jumlah.numeric' => 'Kolom jumlah harus berupa angka.',
                'jumlah.min' => 'Kolom jumlah minimal Rp10.000.',
                'name.required' => 'Kolom nama wajib diisi.',
                'name.string' => 'Kolom nama harus berupa teks.',
                'name.max' => 'Kolom nama maksimal 255 karakter.',
                'email.required' => 'Kolom email wajib diisi.',
                'email.email' => 'Kolom email harus berupa email yang valid.',
                'phone.required' => 'Kolom nomor telepon wajib diisi.',
                'bank.required' => 'Kolom bank wajib dipilih.',
                'bank.exists' => 'Pilihan bank tidak valid.',
                'pesan.string' => 'Kolom pesan harus berupa teks.',
                'pesan.max' => 'Kolom pesan maksimal 500 karakter.',
            ]);

            $donatur = Donatur::create([
                'name' => $validatedData['name'],
                'email' => $validatedData['email'],
                'phone' => $validatedData['phone'],
                'status' => 'pending',
            ]);
            $kodeUnik = rand(0, 999);

            $persentase = 0;
            $komisi = 0;

             if (empty($request->id_reff)) {
                $validatedData['id_reff'] = null;
            }
            if (empty($request->konten_id)) {
                $validatedData['konten_id'] = null;
            }

            $kontenCheckKomisi = Berita::where('id', $validatedData['konten_id'])->first();
            if (!empty($kontenCheckKomisi)) {
                $persentase = $kontenCheckKomisi->persentase;
            }else{
                $persentase = 0;
            }
            if (!empty($validatedData['id_reff'])) {
                $donaturReff = User::where('id', $validatedData['id_reff'])->first();
                if (!empty($donaturReff)) {
                    $komisi = ($persentase / 100) * $validatedData['jumlah'];
                    // dd($donaturReff,$komisi);
                }else{
                    $komisi = 0;
                }
            }
           
            $transaksi = Transaksi::create([
                'donatur_id' => $donatur->id,
                'donasi_id' => Crypt::decrypt($validatedData['id']),
                'bank_id' => $validatedData['bank'],
                'jumlah' => $validatedData['jumlah'],
                'kode_unik' => $kodeUnik,
                'total' => $validatedData['jumlah'] + $kodeUnik,
                'jumlah' => $validatedData['jumlah'],
                'id_reff' => $validatedData['id_reff'],
                'konten_id' => $validatedData['konten_id'],
                'komisi' => $komisi,
                'status' => 'pending',
            ]);
            if(session('user_role') == 'donatur'){
                History::create([
                    'transaksi_id' => $transaksi->id,
                    'user_id' => session('user_id')
                ]);
            }
            return response()->json([
                'status' => true,
                'transaksi_id' => $transaksi->id,
                'slug' => $validatedData['slug'],
                'message' => 'Donasi berhasil disimpan',
                'data' => $validatedData
            ], 200);
        } catch (ValidationException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors(),
                'missing_fields' => array_keys($e->errors()),
            ], 200);
        }
    }
    public function donateConfirm($url, $transaksiId)
    {
        $sosial = Sosial_akun::first();
        $transaksi = Transaksi::with('bank', 'donatur', 'donasi')
        ->where('id', $transaksiId)
        ->first();
        return view('dashboard.donate.summary', compact('transaksi', 'sosial'));
    }
}
