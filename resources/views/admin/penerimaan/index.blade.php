@extends('layout.admin.index')
@section('title', 'lazismu | Data Penerimaan')

@section('content')
    <div class="container mx-auto px-4 py-6">
        <h1 class="text-2xl font-bold mb-4">📥 Data Penerimaan</h1>

        {{-- Form Import --}}
        <form action="{{ route('admin.penerimaan.import') }}" method="POST" enctype="multipart/form-data"
            class="mb-6 bg-white shadow p-4 rounded-lg">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block font-semibold mb-1">Pilih Bulan & Tahun</label>
                    <input type="month" name="bulan_tahun" class="w-full border rounded p-2" required>
                </div>
                <div>
                    <label class="block font-semibold mb-1">File Excel</label>
                    <input type="file" name="file" class="w-full border rounded p-2" required>
                </div>
                <div class="flex items-end">
                    <button type="submit"
                        class="btn btn-success hover:bg-green-700 text-white font-semibold px-4 py-2 rounded-lg w-full">
                        Import Excel
                    </button>
                </div>
            </div>
        </form>

        {{-- Filter --}}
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
                        <th class="border px-3 py-2">Kode</th>
                        <th class="border px-3 py-2">Tanggal</th>
                        <th class="border px-3 py-2">Keterangan</th>
                        <th class="border px-3 py-2">Dana</th>
                        <th class="border px-3 py-2">Program</th>
                        <th class="border px-3 py-2">No Rekening</th>
                        <th class="border px-3 py-2">Cash/Bank</th>
                        <th class="border px-3 py-2">Setoran</th>
                        <th class="border px-3 py-2">Saldo</th>
                        <th class="border px-3 py-2">AR</th>
                        <th class="border px-3 py-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($penerimaans as $p)
                        <tr>
                            <td class="border px-3 py-2">{{ $p->kode }}</td>
                            <td class="border px-3 py-2">{{ $p->tanggal }}</td>
                            <td class="border px-3 py-2">{{ $p->keterangan }}</td>
                            <td class="border px-3 py-2">{{ $p->dana }}</td>
                            <td class="border px-3 py-2">{{ $p->program }}</td>
                            <td class="border px-3 py-2">{{ $p->no_rekening }}</td>
                            <td class="border px-3 py-2">{{ $p->cash_bank }}</td>
                            <td class="border px-3 py-2">Rp {{ number_format($p->setoran, 0, ',', '.') }}</td>
                            <td class="border px-3 py-2">Rp {{ number_format($p->saldo, 0, ',', '.') }}</td>
                            <td class="border px-3 py-2">{{ $p->ar }}</td>
                            <td class="border px-3 py-2 text-center">
                                <form action="{{ route('admin.penerimaan.destroy', $p->id) }}" method="POST"
                                    onsubmit="return confirm('Yakin hapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="text-center py-3 text-gray-500">Belum ada data.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $penerimaans->links() }}
        </div>
    </div>
@endsection
