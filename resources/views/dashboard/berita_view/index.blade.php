@extends('layout.dashboard.layout')
@section('title', 'Berita | lazismu donasikan hartamu')
@section('custom-css')

@endsection
@section('content')
    <br><br><br>
    <div class="pt-5 pb-5 container-fluid bg-light">
        <div class="container text-center mb-4">
            <img src="{{ Vite::asset('resources/images/favicon.png') }}" alt="Logo Lazismu" class="mb-3"
                style="max-width: 100px;">
            <h4 class="fw-bold text-warning">Berita</h4>
            <p class="text-muted">Berita-berita Lazismu</p>
        </div>
        <div class="container">
            <div class="row g-4">
                @foreach ($beritas as $berita_terkini)
                    <div class="col-lg-4 col-md-6">
                        <div class="card border-0 shadow-lg h-100 overflow-hidden">
                            <a href="{{ url('/berita-detail/' . $berita_terkini->id) }}" class="d-block">
                                <img src="{{ asset(Storage::url($berita_terkini->file_path)) }}"
                                    class="card-img-top img-fluid" style="height: 250px; object-fit: cover;"
                                    alt="Berita Gambar">
                            </a>
                            <div class="card-body">
                                <a href="{{ url('/berita-detail/' . $berita_terkini->id) }}"
                                    class="text-decoration-none">
                                    <h5 class="card-title fw-bold text-dark">{{ $berita_terkini->judul }}</h5>
                                </a>
                                <p class="card-text text-muted" style="line-height: 1.6;">
                                    {{ Str::limit($berita_terkini->isi, 150, '...') }}
                                </p>
                            </div>
                            <div class="card-footer bg-white border-0 text-end py-3">
                                <a href="{{ url('/berita-detail/' . $berita_terkini->id) }}"
                                    class="btn btn-selengkapnya btn-sm fw-bold">
                                    Baca Selengkapnya <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

@endsection
@section('custom-js')
@endsection
