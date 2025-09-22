<div class="pt-5 pb-5 container-fluid">
    <div class="container">
        <div class="row">
            <!-- Bagian Video -->
            <div class="col-lg-8 col-md-7 col-sm-12 mb-4">
                <h6>Video</h6>
                <div class="ratio ratio-16x9">
                    <iframe src="https://www.youtube.com/embed/sEwK9SHdcyk?si=slEKmJ9dFaHrNmxb"
                        title="YouTube video player" frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        referrerpolicy="strict-origin-when-cross-origin" allowfullscreen>
                    </iframe>
                </div>
            </div>

            <!-- Bagian Artikel -->
            <div class="col-lg-4 col-md-5 col-sm-12">
                <h6>Artikel</h6>
                @foreach ($artikel as $artikel)
                    @php
                        $encryptedId = encrypt($artikel->id); // Mengenkripsi ID
                        $formattedDate = \Carbon\Carbon::parse($artikel->created_at)->format('d M Y'); // Format tanggal
                    @endphp
                    <div class="row mb-3 align-items-center">
                        <div class="col-3">
                            <a href="{{ url('/berita-detail/' . Str::slug($artikel->judul)) }}"
                                class="text-decoration-none">
                                <img src="{{ asset(Storage::url($artikel->file_path)) }}" class="img-artikel"
                                    alt="...">
                            </a>
                        </div>
                        <div class="col-9">
                            <a href="{{ url('/berita-detail/' . Str::slug($artikel->judul)) }}"
                                class="text-dark text-decoration-none fw-bold">
                                {{ $artikel->judul }}
                            </a>
                            <p class="text-muted">
                                {{ $formattedDate }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
