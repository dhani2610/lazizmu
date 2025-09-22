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

@endsection
@section('custom-js')
@endsection
