@extends('layout.dashboard.layout')
@section('title', 'Lazismu | Penyaluran Dana')
@section('custom-css')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    #map {
        height: 500px;
        border-radius: 10px;
        margin-bottom: 30px;
    }
</style>
@endsection

@section('content')
<div class="container py-5" style="margin-top: 8%">
    <h2 class="text-center fw-bold text-warning mb-4">📍 Peta Penyaluran Dana</h2>

    {{-- Filter Form --}}
    <form method="GET" class="row g-3 mb-4 bg-white p-3 rounded shadow-sm">
        <div class="col-md-4">
            <label class="form-label fw-semibold">Bulan Tahun</label>
            <input type="month" name="bulan" value="{{ $request->bulan }}" class="form-control">
        </div>
        <div class="col-md-1 d-flex align-items-end">
            <button class="btn btn-warning w-100 fw-bold">Filter</button>
        </div>
    </form>

    {{-- MAP --}}
    <div id="map"></div>

    {{-- TABLE --}}
    <div class="card shadow-sm border-0">
        <div class="card-header bg-warning text-white fw-bold">📋 Daftar Penyaluran Dana</div>
        <div class="card-body table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Tanggal</th>
                        <th>Keterangan</th>
                        <th>Program</th>
                        <th>Kredit</th>
                        <th>Saldo</th>
                        <th>Koordinat</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengeluarans as $p)
                        <tr>
                            <td>{{ $p->tanggal }}</td>
                            <td>{{ $p->keterangan }}</td>
                            <td>{{ $p->program }}</td>
                            <td>Rp {{ number_format($p->kredit, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($p->saldo, 0, ',', '.') }}</td>
                            <td>Lat: {{ $p->latitude }}, Lng: {{ $p->longitude }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-3">Tidak ada data ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('custom-js')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    const map = L.map('map').setView([-2.5, 118], 5); // Fokus ke Indonesia

    // Tile layer (peta dasar)
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 18,
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    const data = @json($pengeluarans);

    data.forEach(item => {
        if (item.latitude && item.longitude) {
            const popupContent = `
                <b>${item.program ?? 'Tidak ada program'}</b><br>
                ${item.keterangan ?? '-'}<br>
                <b>Tanggal:</b> ${item.tanggal}<br>
                <b>Kredit:</b> Rp ${parseInt(item.kredit || 0).toLocaleString()}
            `;
            L.marker([item.latitude, item.longitude])
                .addTo(map)
                .bindPopup(popupContent);
        }
    });

    if (data.length > 0) {
        const bounds = L.latLngBounds(data.map(i => [i.latitude, i.longitude]));
        map.fitBounds(bounds);
    }
</script>
@endsection
