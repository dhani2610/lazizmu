@extends('layout.dashboard.layout')
@section('title', 'lazismu donasikan hartamu')
@section('custom-css')


@endsection
<br><br><br>
@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-lg overflow-hidden">
                    <div class="card-header bg-warning text-white text-center py-4">
                        <h2 class="fw-bold mb-0">{{ $berita->judul }}</h2>
                    </div>
                    <div class="card-body p-4">
                        <!-- Gambar Berita -->
                        <div class="text-center mb-4">
                            <img src="{{ asset(Storage::url($berita->image->file_path)) }}" alt="{{ $berita->judul }}"
                                class="rounded img-fluid w-100" style="max-height: 400px; object-fit: cover;">
                        </div>
                        <!-- Informasi Berita -->
                        <div class="d-flex justify-content-between text-muted small mb-3">
                            <span><i class="fas fa-folder-open me-1"></i>
                                {{ $berita->kategori_berita->nama ?? 'Tanpa Kategori' }}</span>
                            <span><i class="fas fa-calendar-alt me-1"></i> {{ $berita->created_at->format('d M Y') }}</span>
                        </div>
                        <hr>
                        <!-- Konten Berita -->
                        <p class="text-dark text-justify" style="line-height: 1.8;">
                            {!! nl2br(e($berita->isi)) !!}
                        </p>
                    </div>
                    <div class="card-footer bg-light text-end py-3">
                        <a href="{{ url('/content/news') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar Berita
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if ($berita->donasi_id)
        @php
            $donasi = \App\Models\Donasi::getDetailDOnasi($berita->donasi_id);
            // dd($donasi);
        @endphp
        
        <br>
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
                            <a href="{{ url('./donate/' . $donasi->id) }}?reff={{ $berita->created_by }}&konten_id={{ $berita->id }}" class="mt-3 btn tombol btn-lg w-100">
                                Donasi Sekarang
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

@endsection
@section('custom-js')
@endsection
