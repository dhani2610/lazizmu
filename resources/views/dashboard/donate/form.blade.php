@extends('layout.dashboard.layout')
{{-- @section('title', 'asi') --}}
@section('title', $donasi->nama)
@section('custom-css')

@endsection
@section('content')
    <br><br><br>
    <div class="pt-5 pb-5 bg-light">
        <!-- Bagian Gambar dan Judul Donasi -->
        <div class="container-fluid py-4 d-flex align-items-center justify-content-center">
            <div class=" align-items-center justify-content-center">
                <!-- Gambar di Sebelah Kiri -->
                <div class="text-center">
                    <div class="position-relative mx-auto" style="max-width: 100%; max-height: 700px;">
                        <img src="{{ $donasi->images_id ? asset(Storage::url($donasi->image->file_path)) : Vite::asset('resources/images/placeholder.png') }}"
                            class="rounded-3 shadow-lg img-fluid" alt="{{ $donasi->nama }}"
                            style="object-fit: cover; width: 100%; height: auto; max-height: 700px;">
                    </div>
                </div>

                <!-- Bacaan di Sebelah Kanan -->
                <div class="text-center text-md-start mt-5 ">
                    <h6 class="text-muted mt-0">Anda akan berdonasi untuk program:</h6>
                    <h4 class="fw-bold text-primary">{{ $donasi->nama }}</h4>
                </div>
            </div>
        </div>




        <!-- Bagian Form Donasi -->
        <div class="container d-flex justify-content-center">
            <div class="shadow-sm card">
                <div class="p-4 card-body">
                    <h5 class="mb-4 text-center card-title text-primary fw-bold">Donasi</h5>
                    <p>
                        @if (session('user_role') == 'donatur')
                            Form Akan di isi menggunakan data anda
                        @else
                            Silahkan login terlebih dahulu jika ingin tersimpan di history
                            <a href="{{ url('./login') }}">klik di sini</a>
                        @endif
                    </p>
                    <div class="alert alert-danger alert-message"></div>
                    <form action="#" method="POST" name="form_donate">
                        @csrf
                        <input type="hidden" value="{{ Crypt::encrypt($donasi->id) }}" name="id">
                        <input type="hidden" value="{{ Str::slug($donasi->nama) }}" name="slug">
                        <!-- Input Nominal Donasi -->
                        <div class="mb-3">
                            <label for="jumlah" class="form-label">Nominal Donasi</label>
                            <input type="number" class="form-control" id="jumlah" name="jumlah"
                                placeholder="Masukkan nominal donasi">
                        </div>

                        <!-- Input Nama Donatur -->
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="name" name="name"
                                placeholder="Masukkan nama lengkap Anda"
                                @if (session('user_role') == 'donatur') readonly 
                                    value="{{ session('user_name') }}" @endif>
                        </div>

                        <!-- Input Email Donatur -->
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email"
                                placeholder="Masukkan email Anda"
                                @if (session('user_role') == 'donatur') readonly 
                                value="{{ session('user_email') }}" @endif>
                        </div>

                        <!-- Input Nomor Telepon -->
                        <div class="mb-3">
                            <label for="phone" class="form-label">Nomor Telepon</label>
                            <input type="text" class="form-control" id="phone" name="phone"
                                placeholder="Masukkan nomor telepon Anda"
                                @if (session('user_role') == 'donatur') readonly 
                                value="{{ session('user_phone') }}" @endif>
                        </div>

                        <input type="hidden" name="id_reff" value="{{ Request::get('reff') }}">
                        <input type="hidden" name="konten_id" value="{{ Request::get('konten_id') }}">

                        <!-- Pilihan Bank -->
                        <div class="mb-3">
                            <label for="bank" class="form-label">Pilih Bank</label>
                            <select class="form-select" id="bank" name="bank">
                                <option value="" disabled selected>Pilih Bank</option>
                                @foreach ($banks as $bank)
                                    <option value="{{ $bank->id }}">{{ $bank->nama_bank }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Pesan atau Catatan -->
                        <div class="mb-3">
                            <label for="pesan" class="form-label">Pesan atau Catatan (Opsional)</label>
                            <textarea class="form-control" id="pesan" name="pesan" rows="3" placeholder="Tulis pesan atau catatan"></textarea>
                        </div>

                        <!-- Tombol Submit -->
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-block">Donasi Sekarang</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>


@endsection
@section('custom-js')
    @vite('resources/js/dashboard/donate.js')
@endsection
