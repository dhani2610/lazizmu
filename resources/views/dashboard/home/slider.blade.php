<div class="container-fluid" id="margin-top2">
    <div class="container text-center">
        <div id="carouselExampleIndicators" class="carousel slide">
            <div class="carousel-indicators">
                @foreach ($beritas as $index => $berita_slider)
                    @if ($berita_slider->kategori_berita->nama == 'slider' || $berita_slider->kategori_berita->nama == 'Slider')
                        <button type="button" data-bs-target="#carouselExampleIndicators"
                            data-bs-slide-to="{{ $index }}" class="{{ $loop->first ? 'active' : '' }}"
                            aria-label="Slide {{ $index + 1 }}"></button>
                    @endif
                @endforeach
            </div>

            <div class="carousel-inner rounded-3">
                @foreach ($beritas as $index => $berita_slider)
                    @if ($berita_slider->kategori_berita->nama == 'slider' || $berita_slider->kategori_berita->nama == 'Slider')
                        <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                            <img src="{{ asset(Storage::url($berita_slider->image->file_path)) }}" class="carousel-img"
                                alt="...">
                        </div>
                    @endif
                @endforeach
            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators"
                data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators"
                data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>

        <style>
            .carousel-img {
                width: 100%;
                height: 500px;
                /* Sesuaikan tinggi sesuai kebutuhan */
                object-fit: cover;
                /* Pastikan gambar tidak terdistorsi */
            }

            @media (max-width: 768px) {
                .carousel-img {
                    height: 300px;
                    /* Ukuran lebih kecil untuk mobile */
                }
            }
        </style>

        {{-- <div class="mx-5 row">
            <div class="pt-3 pb-3 col-md-4 bg border-end" id="col-md-4bg">
                <span>Program Donasi</span><br>
                <span style="font-size: 30px;font-weight: bold;">{{ $donasi }}</span>
            </div>
            <div class="pt-3 pb-3 col-md-4 bg" id="col-md-4bg2">
                <span>Total Dana Terkumpul</span><br>
                <span style="font-size: 30px;font-weight: bold;">Rp. {{ number_format($transaksi['totalTransfer'], 0, ',', '.') }}</span>
            </div>
            <div class="pt-3 pb-3 col-md-4 bg border-start" id="col-md-4bg3">
                <span>Donatur Terdaftar</span><br>
                <span style="font-size: 30px;font-weight: bold;">{{ $transaksi['totalDonatur'] }}</span>
            </div>
        </div> --}}
        <div class="container my-4">
            <div class="row g-3 text-center text-md-start">
                <div class="col-12 col-md-4">
                    <div class="p-3 border rounded shadow-sm text-center" id="col-md-4bg">
                        <span class="text-light">Program Donasi</span><br>
                        <span class="fs-4 fw-bold">{{ $donasi }}</span>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="p-3 border rounded shadow-sm text-center" id="col-md-4bg">
                        <span class="text-light">Total Dana Terkumpul</span><br>
                        <span class="fs-4 fw-bold">Rp.
                            {{ number_format($transaksi['totalTransfer'], 0, ',', '.') }}</span>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="p-3 border rounded shadow-sm text-center" id="col-md-4bg">
                        <span class="text-light">Donatur Terdaftar</span><br>
                        <span class="fs-4 fw-bold">{{ $transaksi['totalDonatur'] }}</span>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
