@extends('layout.dashboard.layout')
@section('title', $donasi->nama)
@section('custom-css')

@endsection
@section('content')
    <br><br><br>
    <div class="container py-5">
        <div class="shadow-lg card">
            <div class="row g-0">
                <!-- Gambar Donasi -->
                <div class="col-md-6">
                    <img src="{{ asset('storage/' . $donasi->file_path) }}"class="img-fluid rounded-start"
                        alt="{{ $donasi->nama }}" style="height: 100%; object-fit: cover;">
                </div>
                <!-- Detail Donasi -->
                <div class="col-md-6">
                    <div class="card-body">
                        <h4 class="fw-bold">{{ $donasi->nama }}</h4>
                        <p class="text-muted">
                            {{ $donasi->deskripsi }}
                        </p>
                        <hr>
                        <!-- Target dan Terkumpul -->
                        <div class="mb-3">
                            <h5 class="fw-bold">Target Donasi:</h5>
                            <p class="mb-1 text-success">Rp {{ number_format($donasi->target, 0, ',', '.') }}</p>
                            <h5 class="fw-bold">Dana Terkumpul:</h5>
                            <p class="mb-1 text-primary">Rp {{ number_format($donasi->terkumpul, 0, ',', '.') }}</p>
                            <div class="progress" style="height: 20px;">
                                <div class="progress-bar bg-progress-custom" role="progressbar"
                                    style="width: {{ min(100, ($donasi->terkumpul / $donasi->target) * 100) }}%"
                                    aria-valuenow="{{ $donasi->terkumpul }}" aria-valuemin="0"
                                    aria-valuemax="{{ $donasi->target }}">
                                    {{ min(100, round(($donasi->terkumpul / $donasi->target) * 100)) }}%
                                </div>
                            </div>
                        </div>
                        <hr>
                        <h5 class="fw-bold">Status Donasi:</h5>
                        <p class="{{ $donasi->status === 'active' ? 'text-success' : 'text-danger' }}">
                            {{ ucfirst($donasi->status) }}
                        </p>
                        <a href="{{ url('./donate/' . $donasi->id) }}"
                            class="mt-3 btn tombol btn-lg w-100">
                            Donasi Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>


@endsection
@section('custom-js')

@endsection
