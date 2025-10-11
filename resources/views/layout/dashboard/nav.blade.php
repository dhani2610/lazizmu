<nav class="shadow navbar navbar-expand-lg bg-body-tertiary fixed-top">
    <div class="container">
        <a class="navbar-brand" href="{{ url('./home') }}">
            @if (isset($profil) && $profil->image)
                <img src="{{ asset(Storage::url($profil->image->file_path)) }}" alt="Logo">
            @else
                Deskripsi tidak tersedia
            @endif
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse " id="navbarSupportedContent">
            <ul class="mx-5 mb-2 navbar-nav me-auto mb-lg-0">

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle dropd-split" href="#" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        Tentang Kami
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ url('./latar-belakang') }}">Latar Belakang</a></li>
                        <li><a class="dropdown-item" href="{{ url('./visi-misi') }}">Visi, Misi, Prinsip dan Tujuan</a>
                        </li>
                        <li><a class="dropdown-item" href="{{ url('./struktur-manajemen') }}">Struktur Manajemen</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle dropd-split" href="#" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        Info
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ url('./content/news') }}">Berita</a></li>
                        <li><a class="dropdown-item" href="{{ url('./content/artikel') }}">Artikel</a></li>
                        <li><a class="dropdown-item" href="{{ url('./konsultasi') }}">Konsultasi</a></li>
                        <li><a class="dropdown-item" href="{{ url('./penyaluran-dana') }}">Penyaluran Dana</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link" aria-current="page" href="{{ url('./donasi-explore') }}">Program</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" aria-current="page" href="{{ url('./layanan-ambulance') }}">Layanan Ambulance</a>
                </li>
            </ul>
            <div class="ms-auto">
                <a href="{{ url('./kalkulator-zakat') }}" class="btn btn-warning me-5 rounded-3" type="button"
                    style="color: #fff;">Kalkulator Zakat</a>
                <a href="" class="btn btn-warning me-2 rounded-3" type="button" style="color: #fff;">Zakat
                    Sekarang</a>
                <a href="{{ url('./login') }}"
                    class="justify-center link-dark link-offset-2 link-underline link-underline-opacity-0 border-end me-2"
                    style='border-radius: 9999px;background-color: #edda07;padding: 5px;'><i class='fas fa-search'
                        style='color:rgb(255, 157, 0)'></i></a>
                <a href="{{ url('./login') }}"
                    class="link-dark link-offset-2 link-underline link-underline-opacity-0 border-end pe-3">Masuk</a>
                <a href="{{ url('./daftar') }}"
                    class="mx-3 link-dark link-offset-2 link-underline link-underline-opacity-0">Daftar</a>
            </div>
        </div>
</nav>
