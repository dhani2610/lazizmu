@extends('layout.dashboard.layout')
@section('title', $transaksi->donasi->nama)
@section('custom-css')

@endsection
@section('content')
    <br><br><br>
    <div class="container my-5">
        <!-- Header -->
        {{-- <div class="mb-4 text-center">
            <h4 class="fw-bold">No Pembayaran</h4>
            <h5 class="text-primary">INV-241221149259</h5>
        </div> --}}

        <!-- Card Wrapper -->
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8 col-sm-10">

                <!-- Total Pembayaran -->
                <div class="mb-4 border-0 shadow-sm card">
                    <div class="text-center card-body">
                        <h5 class="mb-4 fw-bold text-primary">Total Pembayaran Donasi</h5>
                        <h2 class="fw-bold text-success">{{ 'Rp ' . number_format($transaksi->total, 0, ',', '.') }}</h2>
                        <h2 id="nominal-text" style="display: none">{{ $transaksi->total }}</h2>
                        <button id="copy-button-nomial" class="mt-3 btn btn-outline-primary">Salin Nominal</button>
                    </div>
                </div>

                <!-- Informasi Penting -->
                <div class="mb-4 alert alert-warning">
                    <p class="mb-2 fw-bold">PENTING</p>
                    <p class="mb-1">Mohon transfer tepat sampai 3 angka terakhir agar donasi Anda dapat diproses secara
                        otomatis.</p>
                    <ul class="mb-0 list-unstyled">
                        <li>Jumlah donasi: <span
                                class="fw-bold">{{ 'Rp ' . number_format($transaksi->jumlah, 0, ',', '.') }}</span></li>
                        <li>Kode unik: <span class="fw-bold">{{ $transaksi->kode_unik }}</span></li>
                    </ul>
                    <small class="mt-2 d-block">*Kode unik akan didonasikan. Untuk nominal donasi yang tidak sesuai dengan
                        kode unik yang tertera, akan kami catat di kategori akad infak.</small>
                </div>

                <!-- Batas Pembayaran -->
                <div class="mb-4 text-center">
                    <p class="fw-bold">Selesaikan pembayaran donasi sebelum:</p>
                    <p class="fw-bold text-danger">Besok, {{ $transaksi->created_at->addDay()->translatedFormat('d F Y') }}
                        jam {{ $transaksi->created_at->addDay()->format('H:i') }}</p>

                </div>

                <!-- Detail Transfer -->
                <div class="mb-4 border-0 shadow-sm card">
                    <div class="card-body">
                        <h5 class="mb-4 text-center fw-bold text-primary">Silahkan Transfer ke</h5>
                        <div class="mb-3 d-flex align-items-center">
                            {{-- @dd() --}}
                            <img style="max-width: 100px" src="{{ asset(Storage::url($transaksi->bank->image->file_path)) }}" alt="Bank Logo" class="me-3">
                            <div>
                                <p class="mb-0 fw-bold">Transfer Manual - {{ $transaksi->bank->nama_bank }}</p>
                                <p id="norek-text" class="mb-0">{{ $transaksi->bank->nomor_rekening }}</p>
                                <p class="mb-0">a.n. {{ $transaksi->bank->nama_pemilik_rekening }}</p>
                                <p class="mb-0">Cabang {{ $transaksi->bank->cabang }}</p>
                            </div>
                        </div>
                        <button id="copy-button-norek" class="btn btn-outline-primary w-100">Salin Nomor Rekening</button>
                    </div>
                </div>

                <!-- Ajakan dan Share -->
                <div class="mb-4 text-center">
                    <p>Bantu program <span class="fw-bold">Ribuan Korban Banjir Sukabumi Membutuhkan Bantuanmu</span>
                        mencapai target</p>
                    <div class="gap-2 d-flex justify-content-center">
                        <!-- Tombol Share ke Facebook -->
                        <button class="btn btn-outline-primary" onclick="shareToFacebook()">
                            <i class="bi bi-facebook"></i> Share ke Facebook
                        </button>

                        <!-- Tombol Share ke WhatsApp -->
                        <button class="btn btn-outline-success" onclick="shareToWhatsApp()">
                            <i class="bi bi-whatsapp"></i> Share ke WhatsApp
                        </button>
                    </div>
                </div>

                <!-- Konfirmasi dan Lihat Program Lain -->
                <div class="d-flex justify-content-between">
                    <a href="#" class="btn btn-secondary">Lihat Program Lainnya</a>
                    <a href="https://wa.me/+62{{ substr($sosial->whatsapp, 1) }}?text={{ urlencode('السلام عليكم، saya ingin konfirmasi pembayaran donasi. Berikut adalah detail saya: Rp ' . number_format($transaksi->total, 0, ',', '.')) .' - nama : '. $transaksi->donatur->name}}" 
                        class="btn btn-primary" target="_blank">
                         Konfirmasi Pembayaran (Manual)
                     </a>
                    </a>
                </div>
            </div>
        </div>
    </div>




@endsection
@section('custom-js')
    <script>
        document.getElementById('copy-button-nomial').addEventListener('click', function() {
            const nominalText = document.getElementById('nominal-text').innerText;
            navigator.clipboard.writeText(nominalText)
                .then(() => {
                    alert('Nominal berhasil disalin!');
                })
                .catch(err => {
                    alert('Gagal menyalin teks: ' + err);
                });
        });
        document.getElementById('copy-button-norek').addEventListener('click', function() {
            const norekText = document.getElementById('norek-text').innerText;
            navigator.clipboard.writeText(norekText)
                .then(() => {
                    alert('Nomer Rekening berhasil disalin!');
                })
                .catch(err => {
                    alert('Gagal menyalin teks: ' + err);
                });
        });

        function shareToFacebook() {
            const currentUrl = encodeURIComponent(window.location.href);
            const fbShareUrl = `https://www.facebook.com/sharer/sharer.php?u=${currentUrl}`;
            window.open(fbShareUrl, '_blank');
        }

        function shareToWhatsApp() {
            const currentUrl = encodeURIComponent(window.location.href);
            const waShareUrl = `https://api.whatsapp.com/send?text=${currentUrl}`;
            window.open(waShareUrl, '_blank');
        }
    </script>
@endsection
