<div class="pt-5 pb-5 container-fluid" style="background-color: #fef1e4;">
    <div class="container text-center">
        <h3>Masih Bingung Untuk Berzakat?</h3>
        <h6>Untuk membantu Anda, maka terlebih dahulu klik button dibawah ini</h6>
        <a href="#" class="btn tombol" role="button">Konsultasi</a>
        {{-- <a href="#" class="btn tombol" role="button">Kalkulator Zakat</a> --}}
        <a href="#" class="btn tombol" role="button">Konfirmasi Zakat</a>
    </div>
</div>
<div class="pt-5 pb-5 container-fluid">
    <div class="container text-center">
        <img src="{{ Vite::asset('resources/images/favicon.png') }}" alt="">
        <h4>Info Terkini LazisMu</h4>
        <p>Berita terbaru dari Lazismu</p>
    </div>
    <div class="container">
        <div class="row d-flex justify-content-center">
            @foreach ($info_terkini as $items)
                @php
                    $formattedDate = \Carbon\Carbon::parse($items->created_at)->format('d M Y'); // Format tanggal
                @endphp

                <div class="col-md-4 mb-4">
                    <a href="{{ url('/berita-detail/' . $items->id) }}" class="donasi-link text-decoration-none">
                        <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
                            <img src="{{ asset('storage/' . $items->file_path) }}" class="gambar-donasi card-img-top"
                                alt="{{ $items->judul }}" style="height: 200px; object-fit: cover;">
                            <div class="card-body">
                                <h5 class="fw-bold text-dark">{{ $items->judul }}</h5>
                                <p class="card-text">{{ $items->isi }}</p>
                                <div class="mt-3 d-flex justify-content-between align-items-center">
                                    <p class="text-muted mb-0" style="font-size: 14px;">
                                        <i class="bi bi-calendar"></i> {{ $formattedDate }}
                                    </p>
                                    <a href="{{ url('/berita-detail/' . $items->id) }}" class="btn-lihat">
                                        Lihat Selengkapnya <i class="bi bi-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
        <div class="d-flex justify-content-center mt-4">
            <a href="{{ url('/berita') }}" class="btn btn-lainnya px-4 py-2">Lihat Berita Lainnya</a>
        </div>
    </div>
</div>
