@extends('layout.dashboard.layout')
@section('title', 'lazismu donasikan hartamu')
@section('custom-css')

@endsection
@section('content')
    <br><br><br>
    <div class="container py-5">
        <div class="page-header ">
            <div class="container text-center">
                <div class="section-title">
                    <h2 class="font-xl font-semibold">Kalkulator Zakat</h2>
                    <p>Yuk hitung berapa zakat yang harus kamu keluarkan tahun ini</p>
                </div>
            </div>
        </div>
        <div class="container lg:max-w-5xl py-8">
            <div class="pb-8">
                <div class="btn-group d-flex justify-content-center" role="group">
                    <button type="button" class="btn btn-warning px-4 py-2 active" id="btn-profesi">Profesi</button>
                    <button type="button" class="btn btn-warning px-4 py-2" id="btn-harta">Harta</button>
                </div>

                <div class="row mt-4 container" id="profesi">
                    <div class="col">
                        <p class=""><span class="fw-bold">Komponen Zakat</span>
                            <br />Silahkan diisi dengan pendapatan bulanan Anda. Perhitungan Nishob tetap didasarkan pada
                            nishob
                            emas 85 gr yang dihitung bulanan
                        </p>
                        <div class="mb-3">
                            <label class="form-label text-muted">Pendapatan (Gaji bulanan)</label>
                            <div class="input-group mb-3">
                                <span class="input-group-text" id="basic-addon1">Rp.</span>
                                <input id="pendapatan" type="text" class="form-control text-end input-profesi"
                                    placeholder="0">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted">Pendapatan lain (opsional)</label>
                            <div class="input-group mb-3">
                                <span class="input-group-text" id="basic-addon1">Rp.</span>
                                <input id="lainnya" type="text" class="form-control text-end input-profesi"
                                    placeholder="0">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted">Hutang/Cicilan bulanan (opsional)</label>
                            <div class="input-group mb-3">
                                <span class="input-group-text" id="basic-addon1">Rp.</span>
                                <input id="hutang" type="text" class="form-control text-end input-profesi"
                                    placeholder="0">
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card p-4">
                            <p class=""><span class="fw-bold">Nilai Zakat</span>
                                <br />
                                Berikut hasil perhitungan dan nilai zakat yang harus anda keluarkan
                            </p>
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label text-muted">Total Harta</label>
                                <div class="input-group mb-3">
                                    <span class="input-group-text" id="basic-addon1">Rp.</span>
                                    <input id="total_harta" type="text" class="form-control text-end" readonly
                                        placeholder="0">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputPassword1" class="form-label text-muted">Nisab</label>
                                <div class="input-group mb-3">
                                    <span class="input-group-text" id="basic-addon1">Rp.</span>
                                    <input id="nisab" type="text" class="form-control text-end" readonly
                                        placeholder="0">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputPassword1" class="form-label text-muted">Nilai Zakat</label>
                                <div class="input-group mb-3">
                                    <span class="input-group-text" id="basic-addon1">Rp.</span>
                                    <input id="nilai_zakat" type="text" class="form-control text-end" readonly
                                        placeholder="0">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-4 container" id="harta">
                    <div class="col">
                        <p class="text-muted"><span class="text-dark">Komponen Zakat</span>
                            <br />Khusus untuk harta yang telah tersimpan selama lebih dari 1 tahun (haul) dan mencapai
                            batas tertentu (nisab)
                        </p>
                        <div class="mb-3">
                            <label class="form-label text-muted">Deposito / Tabungan / Giro</label>
                            <div class="input-group mb-3">
                                <span class="input-group-text" id="basic-addon1">Rp.</span>
                                <input id="tabungan" type="text" class="form-control text-end input-harta"
                                    placeholder="0">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted">Emas, perak, permata, atau sejenisnya</label>
                            <div class="input-group mb-3">
                                <span class="input-group-text" id="basic-addon1">Rp.</span>
                                <input id="logammulia" type="text" class="form-control text-end input-harta"
                                    placeholder="0">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted">Nilai properti & kendaraan (bukan yang digunakan sehari -
                                hari)</label>
                            <div class="input-group mb-3">
                                <span class="input-group-text" id="basic-addon1">Rp.</span>
                                <input id="properti" type="text" class="form-control text-end input-harta"
                                    placeholder="0">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted">Lainnya (saham, piutang, dan surat - surat berharga
                                lainnya)</label>
                            <div class="input-group mb-3">
                                <span class="input-group-text" id="basic-addon1">Rp.</span>
                                <input id="lainnya2" type="text" class="form-control text-end input-harta"
                                    placeholder="0">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted">Hutang pribadi yang jatuh tempo tahun ini</label>
                            <div class="input-group mb-3">
                                <span class="input-group-text" id="basic-addon1">Rp.</span>
                                <input id="hutang_harta" type="text" class="form-control text-end input-harta"
                                    placeholder="0">
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card p-4">
                            <p class="text-muted"><span class="text-dark">Nilai Zakat</span>
                                <br />
                                Berikut hasil perhitungan dan nilai zakat yang harus anda keluarkan
                            </p>
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label text-muted">Total Harta</label>
                                <div class="input-group mb-3">
                                    <span class="input-group-text" id="basic-addon1">Rp.</span>
                                    <input id="total_harta_harta" type="text" class="form-control text-end" readonly
                                        placeholder="0">
                                </div>
                            </div>
                            {{-- <div class="mb-3">
                                <label for="exampleInputPassword1" class="form-label text-muted">Nisab</label>
                                <div class="input-group mb-3">
                                    <span class="input-group-text" id="basic-addon1">Rp.</span>
                                    <input id="nisab_harta" type="text" class="form-control text-end" readonly placeholder="0">
                                </div>
                            </div> --}}
                            <div class="mb-3">
                                <label for="exampleInputPassword1" class="form-label text-muted">Nilai Zakat</label>
                                <div class="input-group mb-3">
                                    <span class="input-group-text" id="basic-addon1">Rp.</span>
                                    <input id="nilai_zakat_harta" type="text" class="form-control text-end" readonly
                                        placeholder="0">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $("#harta").hide(); // Sembunyikan harta saat pertama kali

            $(".btn-group button").click(function() {
                let targetId = $(this).text().toLowerCase(); // Ambil teks tombol (profesi/harta)

                // Menghilangkan kelas aktif dari semua tombol, lalu menambahkannya ke tombol yang diklik
                $(".btn-group button").removeClass("active btn-primary text-white").addClass(
                    "btn-outline-primary");
                $(this).removeClass("btn-outline-primary").addClass("active btn-primary text-white");

                // Sembunyikan semua div dan tampilkan yang sesuai
                $(".row.container").hide();
                $("#" + targetId).fadeIn();
            });

            function formatRupiah(angka) {
                return angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
            }

            function hitungZakatProfesi() {
                let pendapatan = parseFloat($('#pendapatan').val().replace(/\./g, '')) || 0;
                let lainnya = parseFloat($('#lainnya').val().replace(/\./g, '')) || 0;
                let hutang = parseFloat($('#hutang').val().replace(/\./g, '')) || 0;

                let totalHarta = pendapatan + lainnya - hutang;
                let nisab = 85 * 1709000;
                let zakat = totalHarta >= nisab ? totalHarta * 2.5 / 100 : 0;

                $('#total_harta').val(formatRupiah(totalHarta));
                $('#nisab').val(formatRupiah(nisab));
                $('#nilai_zakat').val(formatRupiah(zakat));
            }

            function hitungZakatHarta() {
                let tabungan = parseFloat($('#tabungan').val().replace(/\./g, '')) || 0;
                let logammulia = parseFloat($('#logammulia').val().replace(/\./g, '')) || 0;
                let properti = parseFloat($('#properti').val().replace(/\./g, '')) || 0;
                let lainnya = parseFloat($('#lainnya2').val().replace(/\./g, '')) || 0;
                let hutang_harta = parseFloat($('#hutang_harta').val().replace(/\./g, '')) || 0;

                let totalHarta = tabungan + logammulia + properti + lainnya - hutang_harta;
                let nisab = 0;
                let zakat = totalHarta * 2.5 / 100;

                $('#total_harta_harta').val(formatRupiah(totalHarta));
                $('#nisab_harta').val(formatRupiah(nisab));
                $('#nilai_zakat_harta').val(formatRupiah(zakat));
            }

            $('.input-profesi').on('input', function() {
                let value = $(this).val().replace(/\D/g, '');
                $(this).val(formatRupiah(value));
                hitungZakatProfesi();
            });

            $('.input-harta').on('input', function() {
                console.log('input')
                let value = $(this).val().replace(/\D/g, '');
                $(this).val(formatRupiah(value));
                hitungZakatHarta();
            });
        });
    </script>


@endsection
@section('custom-js')

@endsection
