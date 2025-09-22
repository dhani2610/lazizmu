@extends('layout.dashboard.layout')
@section('title', 'lazismu | donasi explore')
@section('custom-css')

@endsection
@section('content')
    <br><br><br>
    <div class="pt-5 pb-5 container-fluid">
        <div class="container text-center">
            <img src="{{ Vite::asset('resources/images/favicon.png') }}" alt="">
            <h4>Salurkan Donasimu Disini!</h4>
            <p>SIlahkan pilih program donasi yang Anda inginkan</p>
        </div>
        <div class="container">
            <ul class="nav nav-pills nav-fill grid gap-3">
                @foreach ($kategori_donasis as $kategori_donasi)
                    <li class="nav-item" id="kotaktab">
                        <a class="nav-link tab-data-donasi btn-warning rounded-5" data-bs-toggle="pill"
                            href="javascript:void(0)" role="tab"
                            data-kategori="{{ Crypt::encrypt($kategori_donasi->id) }}">
                            {{ $kategori_donasi->nama }}
                        </a>
                    </li>
                @endforeach
            </ul>
            <div id="donasi-data" class="row mt-4">
                @foreach ($donasi_data as $items)
                    @php
                        // Hitung persentase donasi
                        $persentase = ($items->terkumpul / $items->target) * 100;
                    @endphp
                    <div class="col-md-4">
                        <a href="{{ url('/donasi/'.$items->id) }}" class="donasi-link">
                        <div class="card">
                            <img src="{{ asset('storage/' . $items->file_path) }}" class="gambar-donasi"
                                alt="{{ $items->nama }}">
                            <div class="card-body">
                                <p class="bg-kategori">{{ $items->kategori_donasi }}</p>
                                <p class="fw-bold card-title">{{ $items->nama }}</p>

                                <!-- Progress Bar -->
                                <div class="progress">
                                    <div class="progress-bar tombol" role="progressbar" style="width: {{ $persentase }}%;"
                                        aria-valuenow="{{ $persentase }}" aria-valuemin="0" aria-valuemax="100">
                                        {{ number_format($persentase, 2) }}%
                                    </div>
                                </div>

                                <!-- Info Donasi -->
                                <p class="mt-2 text-muted text-progres">
                                    Terkumpul: <b>Rp {{ number_format($items->terkumpul, 0, ',', '.') }}</b>
                                    {{-- /
                                    Target: <b>Rp {{ number_format($items->target, 0, ',', '.') }}</b> --}}
                                </p>
                            </div>
                        </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.tab-data-donasi').on('click', function() {
                var action_task = 'donasi-value-tab';
                var id_kategori = $(this).data('kategori');
                console.log(id_kategori)

                $.ajax({
                    url: "{{ route('home.show', ':id') }}".replace(':id', action_task),
                    method: "GET",
                    data: {
                        action_task: 'donasi-value-tab',
                        id_kategori: id_kategori
                    },
                    success: function(response) {
                        var content = '';

                        if (response.donasi_data.length > 0) {
                            $.each(response.donasi_data, function(index, items) {
                                let encryptedId = encodeURIComponent(items
                                    .encrypted_id
                                    ); // Pastikan ID terenkripsi aman di URL
                                let filePath = encodeURIComponent(items
                                    .file_path); // Pastikan path aman untuk digunakan
                                let persentase = (items.terkumpul / items.target) *
                                    100; // Pastikan perhitungan persen benar

                                var url = '{{ url('/donasi/') }}';
                                content += `
                                <div class="col-md-4">
                                    <a href="${url+items.id}" class="donasi-link">
                                        <div class="card donasi-card">
                                            <img src="/storage/${filePath}" class="gambar-donasi" alt="${items.nama}">
                                            <div class="card-body">
                                                <p class="bg-kategori">${items.kategori_donasi}</p>
                                                <p class="fw-bold card-title">${items.nama}</p>

                                                <!-- Progress Bar -->
                                                <div class="progress">
                                                    <div class="progress-bar tombol" role="progressbar"
                                                        style="width: ${persentase.toFixed(2)}%;" 
                                                        aria-valuenow="${persentase.toFixed(2)}"
                                                        aria-valuemin="0" aria-valuemax="100">
                                                        ${persentase.toFixed(2)}%
                                                    </div>
                                                </div>

                                                <!-- Info Donasi -->
                                                <p class="mt-2 text-muted text-progres">
                                                    Terkumpul: <b>Rp ${new Intl.NumberFormat('id-ID').format(items.terkumpul)}</b>
                                                </p>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                `;
                            });
                        } else {
                            content =
                                '<p class="text-center">Belum ada donasi untuk kategori ini</p>';
                        }

                        $('#donasi-data').html(content);
                    },
                    error: function() {
                        alert('Gagal mengambil data!');
                    }
                })

            });
        });
    </script>
@endsection
@section('custom-js')
    @vite('resources/js/dashboard/donasi.explore.js')
@endsection
