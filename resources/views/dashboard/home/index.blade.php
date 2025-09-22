@extends('layout.dashboard.layout')
@section('title', 'lazismu donasikan hartamu')
@section('custom-css')

@endsection
@section('content')
    @include('dashboard.home.slider')
    @include('dashboard.home.program_donasi')
    @include('dashboard.home.info_terkini')

    <!-- Modal Pop Up -->
    <div class="modal fade" id="donasiModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content custom-modal">
                <!-- Tombol Close di Sudut Kanan Atas -->
                <button id="closeModal" class="btn-close">&times;</button>
                
                <!-- Konten Modal -->
                <div class="modal-body text-center">
                    <img src="{{ asset('storage/' . $donasi_data[0]->file_path) }}" class="img-fluid rounded"
                        alt="Donasi">
                    <h2 class="mt-3">Bantu Mereka yang Membutuhkan</h2>
                    <p class="text-muted">
                        Bergabunglah dalam gerakan donasi dan bantu mereka yang kurang beruntung.
                        Setiap kontribusi Anda sangat berarti!
                    </p>
                    <a href="{{url('/donasi-explore')}}" class="btn btn-lihat">Mulai Donasi  <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>



    @include('dashboard.home.artikel')
    @include('dashboard.home.pilar')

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
                        console.log(response);
                        
                        if (response.donasi_data.length > 0) {
                            $.each(response.donasi_data, function(index, items) {
                                let encryptedId = encodeURIComponent(items
                                    .encrypted_id
                                ); // Pastikan ID terenkripsi aman di URL
                                let filePath = items.file_path; 
                                // let filePath = encodeURIComponent(items
                                //     .file_path); 
                                // Pastikan path aman untuk digunakan
                                let persentase = (items.terkumpul / items.target) *
                                    100; // Pastikan perhitungan persen benar

                                content += `
                                <div class="col-md-4">
                                    <a href="/donasi/${items.id}" class="donasi-link">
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

            // Auto buka modal saat halaman pertama kali dimuat
            $('#donasiModal').modal('show');

            $('#closeModal').on('click', function() {
                $('#donasiModal').modal('hide');
            });

            // Optional: Modal akan tertutup saat user mengklik area luar modal
            $('#donasiModal').on('click', function(event) {
                if (!$(event.target).closest('.modal-content').length) {
                    $('#donasiModal').modal('hide');
                }
            });
        });
    </script>
@endsection
@section('custom-js')
    @vite('resources/js/dashboard/home.js')
@endsection
