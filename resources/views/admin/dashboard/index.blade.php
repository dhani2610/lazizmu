@extends('layout.admin.index')
@section('title', 'lazismu | Dashboard Donasi')
@section('custom-css')
@endsection
@section('content-name')

@endsection

@section('content')

    @if (auth()->user()->role != 'affiliator')


        <h2 class="mb-4 text-xl font-bold">Donasi</h2>
        <div class="grid w-full gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($donasiData as $data)
                <div class="flex flex-col items-center p-4 bg-white rounded-lg shadow-lg">
                    <!-- Card Header -->
                    <h3 class="text-xl font-semibold text-center text-gray-700">{{ $data['nama'] }}</h3>

                    <!-- Info -->
                    <div class="mt-4 space-y-2 text-center">
                        <p class="text-sm text-gray-600">Target: <span class="font-bold text-gray-700">Rp.
                                {{ number_format($data['target'], 0, ',', '.') }}</span></p>
                        <p class="text-sm text-gray-600">Tercapai: <span class="font-bold text-green-600">Rp.
                                {{ number_format($data['tercapai'], 0, ',', '.') }}</span></p>
                    </div>

                    <!-- Progress Bar -->
                    <div class="w-full h-2 mt-4 bg-gray-200 rounded-full">
                        <div class="h-2 bg-green-500 rounded-full" style="width: {{ $data['persentaseTercapai'] }}%"></div>
                    </div>

                    <!-- Percentage -->
                    <p class="mt-2 text-xs text-gray-500">Progress: {{ $data['persentaseTercapai'] }}%</p>
                </div>
            @endforeach
        </div>


    @endif

    @if (auth()->user()->role == 'affiliator' || auth()->user()->role == 'admin')
        {{-- Filter --}}
                <br>

        <div class="card">
            <div class="card-body">
                <div class="flex flex-wrap items-center justify-between mb-6">
                    <form method="GET" class="flex flex-wrap gap-3 items-center w-full lg:w-auto">
                        @if (auth()->user()->role !== 'affiliator')
                            <div>
                                <label for="affiliator_id" class="block text-sm font-semibold mb-1">Pilih Affiliator</label>
                                <select name="affiliator_id" id="affiliator_id"
                                    class="w-full p-2 border rounded">
                                    @foreach ($affiliators as $aff)
                                        <option value="{{ $aff->id }}" {{ $selectedAffiliator == $aff->id ? 'selected' : '' }}>
                                            {{ $aff->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div>
                            <label for="year" class="block text-sm font-semibold mb-1">Pilih Tahun</label>
                            <select name="year" id="year" class="w-full p-2 border rounded">
                                @for ($y = now()->year; $y >= 2020; $y--)
                                    <option value="{{ $y }}" {{ $selectedYear == $y ? 'selected' : '' }}>
                                        {{ $y }}
                                    </option>
                                @endfor
                            </select>
                        </div>

                        <div class="self-end">
                            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                                Tampilkan
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Grafik Komisi per Bulan --}}
                <div id="grafik-komisi" class="bg-white rounded-lg shadow p-4 mb-6"></div>

                {{-- Card Total Komisi --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
                    <div class="bg-green-500 text-white rounded-xl shadow p-4 text-center">
                        <h3 class="text-lg font-semibold">Total Komisi</h3>
                        <p class="text-2xl font-bold mt-2">Rp. {{ number_format($total_saldo_transaksis, 0, ',', '.') }}</p>
                    </div>

                    <div class="bg-green-500 text-white rounded-xl shadow p-4 text-center">
                        <h3 class="text-lg font-semibold">Total Komisi Ditarik</h3>
                        <p class="text-2xl font-bold mt-2">Rp. {{ number_format($total_saldo_ditarik, 0, ',', '.') }}</p>
                    </div>

                    <div class="bg-green-500 text-white rounded-xl shadow p-4 text-center">
                        <h3 class="text-lg font-semibold">Total Komisi Tersedia</h3>
                        <p class="text-2xl font-bold mt-2">Rp. {{ number_format($saldoTersedia, 0, ',', '.') }}</p>
                    </div>
                </div>


                {{-- Tabel Transaksi --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white border">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-2 border">Nama Donatur</th>
                                <th class="px-4 py-2 border">Donasi</th>
                                <th class="px-4 py-2 border">Bank</th>
                                <th class="px-4 py-2 border">Jumlah Donasi</th>
                                <th class="px-4 py-2 border">Kode Unik</th>
                                <th class="px-4 py-2 border">Total Donasi</th>
                                <th class="px-4 py-2 border">Jumlah Transfer</th>
                                <th class="px-4 py-2 border">Komisi</th>
                                <th class="px-4 py-2 border">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($transaksis as $transaksi)
                                <tr>
                                    <td class="px-4 py-2 border">{{ $transaksi->donatur->name }}</td>
                                    <td class="px-4 py-2 border">{{ $transaksi->donasi->nama }}</td>
                                    <td class="px-4 py-2 border">{{ $transaksi->bank->nama_bank }}</td>
                                    <td class="px-4 py-2 border">Rp. {{ number_format($transaksi->jumlah, 0, ',', '.') }}</td>
                                    <td class="px-4 py-2 border">{{ $transaksi->kode_unik }}</td>
                                    <td class="px-4 py-2 border">Rp. {{ number_format($transaksi->total, 0, ',', '.') }}</td>
                                    <td class="px-4 py-2 border">Rp. {{ number_format($transaksi->jumlah_transfer, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-2 border">Rp. {{ number_format($transaksi->komisi, 0, ',', '.') }}</td>
                                    <td class="px-4 py-2 border">{{ $transaksi->status }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="px-4 py-2 text-center border text-gray-500">
                                        Belum ada transaksi affiliator.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $transaksis->links() }}
                </div>

                <script src="https://code.highcharts.com/highcharts.js"></script>
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        Highcharts.chart('grafik-komisi', {
                            chart: {
                                type: 'column'
                            },
                            title: {
                                text: 'Komisi Affiliator per Bulan ({{ $selectedYear }})'
                            },
                            xAxis: {
                                categories: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt',
                                    'Nov', 'Des'
                                ],
                                crosshair: true
                            },
                            yAxis: {
                                min: 0,
                                title: {
                                    text: 'Total Komisi (Rp)'
                                }
                            },
                            tooltip: {
                                pointFormat: 'Total: <b>Rp. {point.y:,.0f}</b>'
                            },
                            series: [{
                                name: 'Komisi',
                                data: @json(array_values($dataGrafik)),
                                color: '#16a34a'
                            }]
                        });
                    });
                </script>
            </div>
        </div>

    @endif

@endsection


@section('custom-javascript')
@endsection
