@extends('layout.dashboard.layout')
@section('title', 'Layanan Ambulance')
@section('content')
<br><br><br>
<br><br><br>
<div class="container py-5">
    <h2 class="text-center fw-bold text-warning mb-4">Form Layanan Ambulance</h2>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('ambulance.store') }}" method="POST" class="card p-4 shadow rounded-4">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">NIK</label>
                <input type="number" name="nik" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Nama</label>
                <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Tempat Lahir</label>
                <input type="text" name="tempat_lahir" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Tanggal Lahir</label>
                <input type="date" name="tgl_lahir" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">No. Telepon</label>
                <input type="number" name="no_tlp" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Jenis</label>
                <select name="type" class="form-select" required>
                    <option value="pasien">Pasien</option>
                    <option value="jenazah">Jenazah</option>
                </select>
            </div>
            <div class="col-md-12">
                <label class="form-label">Sakit yang Diderita</label>
                <textarea name="deskripsi_sakit" class="form-control" rows="2" required></textarea>
            </div>
            <div class="col-md-12">
                <label class="form-label">Alamat Penjemputan</label>
                <textarea name="alamat_penjemputan" class="form-control" rows="2" required></textarea>
            </div>
            <div class="col-md-12">
                <label class="form-label">Alamat Rujukan</label>
                <textarea name="alamat_rujukan" class="form-control" rows="2" required></textarea>
            </div>
            <div class="col-md-12">
                <label class="form-label">Alamat Rumah</label>
                <textarea name="alamat_rumah" class="form-control" rows="2" required></textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label">Tanggal Layanan</label>
                <input type="datetime-local" name="tanggal_layanan" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Catatan</label>
                <input type="text" name="catatan" class="form-control">
            </div>
            <div class="col-md-6 form-check mt-3">
                <input type="checkbox" class="form-check-input" name="emergency" value="1" id="emergency">
                <label class="form-check-label" for="emergency">Emergency (dapat dilayani kapan saja jika ambulance ready)</label>
            </div>
        </div>

        <div class="text-center mt-4">
            <button type="submit" class="btn btn-warning px-5 py-2 fw-bold text-white">Kirim Pesanan</button>
        </div>
    </form>
</div>
@endsection
