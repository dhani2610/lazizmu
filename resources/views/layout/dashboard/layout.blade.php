<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'lazizmu donasi')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" />
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <style type="text/css">
        .carousel-control-prev,
        .carousel-control-next {
            width: 60px;
            height: 60px;
            background-color: #ed7a07;
            border-radius: 50%;
            top: calc(50% - 25px);
        }

        .carousel-control-prev {
            left: -2%;
        }

        .carousel-control-next {
            right: -2%;
        }

        #col-md-4bg {
            background-color: #9d836a;
            border-radius: 5px 0px 0px 5px;
            color: #fff;
        }

        #col-md-4bg2 {
            background-color: #9d836a;
            color: #fff;
        }

        #col-md-4bg3 {
            background-color: #9d836a;
            border-radius: 0px 5px 5px 0px;
            color: #fff;
        }

        #margin-top2 {
            margin-top: 100px;
            border-radius: 30px 10px 10px 10px;
        }

        .nav-pills .nav-link.active {
            background-color: #ed7a07;
        }

        #kotaktab {
            border: 1px solid #ebe1d7;
            color: #ffffff !important;
            border-radius: 8px;
        }

        #borderberita {
            border: 1px solid #c5c4c3;
            height: 300px;
        }

        #borderpilar {
            height: 250px;
            border-radius: 8px;
            background-color: #f5f2ef;
        }

        .tombol {
            background-color: #ed7a07;
            color: #fff;
        }
    </style>

    {{-- @vite('resources/css/app.css') --}}
    @yield('custom-css')
</head>

<body>
    @include('layout.dashboard.nav')
    @yield('content')
    <footer class="bg-footer text-white bg-white">
        <div class="container-fluid border-top pt-5 pb-4">
            <div class="container">
                <div class="row">
                    <!-- Logo dan Deskripsi -->
                    <div class="col-md-4">
                        <img src="{{ url('images/logo-pasuruan.png') }}" width="50%" alt="Logo Lazismu Pasuruan">
                        <p class="mt-3 text-muted">
                            LAZISMU adalah lembaga zakat nasional dengan SK Menag No. 90 Tahun 2022, yang berkhidmat dalam pemberdayaan masyarakat melalui dana zakat, infaq, wakaf, dan kedermawanan lainnya. Lazismu tidak menerima dana dari sumber ilegal sesuai UU RI No. 8 Tahun 2010 tentang Pencegahan dan Pemberantasan TPPU.
                        </p>
                    </div>
    
                    <!-- Alamat -->
                    <div class="col-md-3">
                        <h6 class="text-dark fw-bold">Alamat</h6>
                        <p class="text-muted">
                            <i class="fas fa-map-marker-alt text-warning"></i>
                            @if (isset($profil) && $profil->alamat)
                                {{ $profil->alamat }}
                            @else
                                Alamat tidak tersedia
                            @endif
                        </p>
                    </div>
    
                    <!-- Link Selengkapnya -->
                    <div class="col-md-3">
                        <h6 class="fw-bold">Selengkapnya</h6>
                        <ul class="list-unstyled">
                            <li><a href="#" class="text-muted">Kebijakan Privasi</a></li>
                            <li><a href="#" class="text-muted">Syarat dan Ketentuan</a></li>
                            <li><a href="#" class="text-muted">Kontak Kami</a></li>
                        </ul>
                    </div>
    
                    <!-- Media Sosial -->
                    <div class="col-md-2">
                        <h6 class="fw-bold">Media Sosial</h6>
                        <div class="d-flex gap-3">
                            <a href="#" class="text-muted"><i class="fab fa-facebook fa-lg"></i></a>
                            <a href="#" class="text-muted"><i class="fab fa-instagram fa-lg"></i></a>
                            <a href="#" class="text-muted"><i class="fab fa-twitter fa-lg"></i></a>
                            <a href="#" class="text-muted"><i class="fab fa-youtube fa-lg"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="{{ asset('js/index.js') }}"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    @vite('resources/js/app.js')
    @yield('custom-js')
</body>

</html>
