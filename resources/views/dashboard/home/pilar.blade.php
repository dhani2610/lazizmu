<div class="pt-5 pb-5 container-fluid">
    <div class="container text-center">
        <h3 class="fw-bold">6 Pilar Program Lazismu</h3>
        <h6 class="text-muted">Mari kita dukung program-program yang dilaksanakan oleh Lazismu</h6>
    </div>

    <div class="container pt-5 pb-5">
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            @php
                $pilars = [
                    [
                        'icon' => 'icon-education.svg',
                        'title' => 'Pendidikan',
                        'desc' =>
                            'Program peningkatan mutu SDM dengan menjalankan berbagai program di bidang pendidikan berupa pemenuhan sarana dan biaya pendidikan.',
                    ],
                    [
                        'icon' => 'icon-health.svg',
                        'title' => 'Kesehatan',
                        'desc' =>
                            'Program Lazismu yang berfokus pada pemenuhan hak-hak mustahik untuk mendapatkan kehidupan yang berkualitas melalui layanan kesehatan atau prokes.',
                    ],
                    [
                        'icon' => 'icon-economy.svg',
                        'title' => 'Ekonomi',
                        'desc' =>
                            'Program peningkatan kesejahteraan penerima manfaat dana Zakat dan donasi lainnya dengan pola pemberdayaan maupun pelatihan-pelatihan wirausaha.',
                    ],
                    [
                        'icon' => 'icon-charity.svg',
                        'title' => 'Kemanusiaan',
                        'desc' =>
                            'Penanganan masalah sosial yang timbul akibat ekses eksternal terhadap kehidupan mustahik, seperti bantuan bencana, pendampingan manula, dan kegiatan karikatif.',
                    ],
                    [
                        'icon' => 'icon-dakwah.svg',
                        'title' => 'Sosial Dakwah',
                        'desc' =>
                            'Pilar yang berfungsi menguatkan sisi ruhani dan pemenuhan kebutuhan untuk kegiatan dakwah dengan tujuan kemandirian para da’i dan institusi dakwah.',
                    ],
                    [
                        'icon' => 'fg.svg',
                        'title' => 'Lingkungan',
                        'desc' =>
                            'Sumbangsih Lazismu untuk peningkatan kualitas lingkungan bagi kehidupan masyarakat dan ekosistem yang lebih baik sehingga bisa menjaga keseimbangan alam.',
                    ],
                ];
            @endphp

            @foreach ($pilars as $pilar)
                <div class="col d-flex">
                    <div
                        class="card shadow-lg border-0 rounded-4 w-100 position-relative overflow-visible text-center p-3 pilar-card">
                        <div class="icon-container position-absolute start-50 translate-middle pilar-icon">
                            <img src="{{ Vite::asset('resources/images/' . $pilar['icon']) }}" class="img-fluid"
                                width="60" alt="{{ $pilar['title'] }}">
                        </div>
                        <div class="card-body mt-3">
                            <h5 class="fw-bold mt-2">{{ $pilar['title'] }}</h5>
                            <p class="text-muted">{{ $pilar['desc'] }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
