
@extends('layout.admin.index')
@section('title', 'lazismu | Dashboard Donasi')
@section('custom-css')
@endsection
@section('content-name')

@endsection

@section('content')
<div class="container mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold mb-4">📊 Data Pengeluaran</h1>

    {{-- Form Import --}}
    <form action="{{ route('admin.pengeluaran.import') }}" method="POST" enctype="multipart/form-data" class="mb-6 bg-white shadow p-4 rounded-lg">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block font-semibold mb-1">Pilih Bulan & Tahun</label>
                <input type="month" name="bulan_tahun" class="w-full border rounded p-2" value="{{ old('bulan_tahun') }}" required>
            </div>
            <div>
                <label class="block font-semibold mb-1">File Excel</label>
                <input type="file" name="file" class="w-full border rounded p-2" required>
            </div>
            <div class="flex items-end">
                <button type="submit" class="btn btn-success hover:bg-green-700 text-white font-semibold px-4 py-2 rounded-lg w-full">
                    Import Excel
                </button>
            </div>
        </div>
    </form>

    {{-- Filter Bulan Tahun --}}
    <form method="GET" class="mb-4">
        <div class="flex gap-2">
            <input type="month" name="bulan_tahun" value="{{ $bulan_tahun }}" class="border rounded p-2">
            <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Filter</button>
        </div>
    </form>

    {{-- Tabel Data --}}
    <div class="bg-white shadow rounded-lg overflow-x-auto">
        <table class="min-w-full border">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border px-3 py-2">Tanggal</th>
                    <th class="border px-3 py-2">Keterangan</th>
                    <th class="border px-3 py-2">Tipe</th>
                    <th class="border px-3 py-2">Program</th>
                    <th class="border px-3 py-2">Kredit</th>
                    <th class="border px-3 py-2">Saldo</th>
                    <th class="border px-3 py-2">Lokasi</th>
                    <th class="border px-3 py-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pengeluarans as $p)
                <tr>
                    <td class="border px-3 py-2">{{ $p->tanggal }}</td>
                    <td class="border px-3 py-2">{{ $p->keterangan }}</td>
                    <td class="border px-3 py-2">{{ $p->tipe }}</td>
                    <td class="border px-3 py-2">{{ $p->program }}</td>
                    <td class="border px-3 py-2">Rp {{ number_format($p->kredit, 0, ',', '.') }}</td>
                    <td class="border px-3 py-2">Rp {{ number_format($p->saldo, 0, ',', '.') }}</td>
                    <td class="border px-3 py-2">Lat : {{ $p->longitude ?? '-' }} | Long : {{ $p->longitude ?? '-' }}</td>

                    <td class="border px-3 py-2 text-center">
                        <form action="{{ route('admin.pengeluaran.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Yakin hapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-3">Belum ada data.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $pengeluarans->links() }}
    </div>
</div>

@endsection


@section('custom-javascript')
@endsection
