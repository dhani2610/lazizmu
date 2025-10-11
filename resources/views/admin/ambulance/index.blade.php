@extends('layout.admin.index')
@section('title', 'Admin | Layanan Ambulance')

@section('content')
    <div class="container mx-auto p-6">
        <h2 class="text-2xl font-bold mb-6 flex items-center gap-2">
            🚑 Layanan Ambulance
        </h2>

        @if (session('success'))
            <div
                class="bg-green-50 border border-green-300 text-green-700 px-4 py-2.5 rounded-lg text-sm mb-5 flex items-center gap-2">
                ✅ <span>{{ session('success') }}</span>
            </div>
        @endif

        <div class="bg-white border rounded-2xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-100 text-gray-700 uppercase text-xs font-semibold">
                        <tr>
                            @if (auth()->user()->role != 'masyarakat')
                                <th class="px-4 py-3 text-center w-20">Aksi</th>
                            @endif
                            <th class="px-4 py-3">Nama</th>
                            <th class="px-4 py-3">NIK</th>
                            <th class="px-4 py-3">TTL</th>
                            <th class="px-4 py-3">Telp</th>
                            <th class="px-4 py-3">Detail</th>
                            <th class="px-4 py-3">Tanggal Berangkat</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3">Operator</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($data as $d)
                            <tr class="hover:bg-gray-50 transition">
                                @if (auth()->user()->role != 'masyarakat')
                                    @if (auth()->user()->role != 'masyarakat')
                                        <td class="px-4 py-3 text-center">
                                            <div class="flex justify-center gap-2">
                                                <button data-id="{{ $d->id }}"
                                                    data-item='@json($d)'
                                                    class="open-edit-modal bg-blue-500 hover:bg-blue-600 text-white px-3 py-1.5 rounded-lg text-xs font-medium transition">
                                                    ✏️ 
                                                </button>

                                                <button data-id="{{ $d->id }}"
                                                    class="delete-ambulance bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-lg text-xs font-medium transition">
                                                    🗑️ 
                                                </button>
                                            </div>
                                        </td>
                                    @endif
                                @endif

                                <td class="px-4 py-3 font-semibold text-gray-800">{{ $d->nama }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $d->nik }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $d->tempat_lahir }}, {{ $d->tgl_lahir }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $d->no_tlp }}</td>
                                <td class="px-4 py-3 text-gray-700">
                                    <div x-data="{ open: false }" class="relative">
                                        <button @click="open = true"
                                            class="text-blue-600 hover:underline text-sm font-medium">
                                            Lihat Detail 🚑
                                        </button>

                                        <!-- Popup Modal -->
                                        <div x-show="open" x-transition
                                            class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
                                            <div class="bg-white rounded-2xl shadow-xl w-11/12 md:w-1/2 p-6 relative"
                                                @click.away="open = false">
                                                <!-- Tombol Close -->
                                                <button @click="open = false"
                                                    class="absolute top-3 right-3 text-gray-400 hover:text-gray-600">
                                                    ✕
                                                </button>

                                                <h2 class="text-lg font-semibold text-gray-800 mb-4">
                                                    Detail Pemesanan Ambulance
                                                </h2>

                                                <div class="space-y-2 text-sm text-gray-700">
                                                    <p><span class="font-semibold">🧩 Jenis:</span> {{ ucfirst($d->type) }}
                                                    </p>
                                                    <p><span class="font-semibold">🩺 Deskripsi Sakit:</span>
                                                        {{ $d->deskripsi_sakit }}</p>
                                                    <p><span class="font-semibold">📍 Alamat Penjemputan:</span>
                                                        {{ $d->alamat_penjemputan }}</p>
                                                    <p><span class="font-semibold">🏥 Alamat Rujukan:</span>
                                                        {{ $d->alamat_rujukan }}</p>
                                                    <p><span class="font-semibold">🏠 Alamat Rumah:</span>
                                                        {{ $d->alamat_rumah }}</p>
                                                    <p class="text-gray-500 text-xs">
                                                        📅
                                                        {{ \Carbon\Carbon::parse($d->tanggal_waktu_pemesanan)->format('d M Y H:i') }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-4 py-3 text-gray-700">
                                    {{ $d->tanggal_waktu_perjalanan ? \Carbon\Carbon::parse($d->tanggal_waktu_perjalanan)->format('d M Y H:i') : '-' }}
                                </td>
                                <td class="px-4 py-3 text-center">
                                    @php
                                        $statusColors = [
                                            0 => 'btn btn-warning text-yellow-800 border border-yellow-300',
                                            1 => 'btn btn-primary text-blue-800 border border-blue-300',
                                            2 => 'btn btn-success text-green-800 border border-green-300',
                                            3 => 'btn btn-danger text-green-800 border border-green-300',
                                        ];
                                        $statusText = ['Menunggu', 'Diproses', 'Selesai', 'Dibatalkan'][$d->status];
                                    @endphp
                                    <span
                                        class="px-3 py-1.5 rounded-full text-xs font-semibold {{ $statusColors[$d->status] }}">
                                        {{ $statusText }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-gray-600">
                                    @php
                                        $driverData = json_decode($d->id_driver ?? '[]', true);
                                    @endphp

                                    @if ($driverData)
                                        <div x-data="{ open: false }" class="relative">
                                            <button @click="open = true"
                                                class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center gap-1">
                                                👨‍✈️ Lihat Petugas
                                            </button>

                                            <!-- Modal -->
                                            <div x-show="open" x-transition
                                                class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
                                                <div class="bg-white rounded-2xl shadow-xl w-11/12 md:w-1/2 p-6 relative"
                                                    @click.away="open = false">
                                                    <!-- Tombol Close -->
                                                    <button @click="open = false"
                                                        class="absolute top-3 right-3 text-gray-400 hover:text-gray-600">
                                                        ✕
                                                    </button>

                                                    <h2 class="text-lg font-semibold text-gray-800 mb-4">
                                                        Daftar Petugas Ambulance
                                                    </h2>

                                                    <div class="divide-y divide-gray-200">
                                                        @foreach ($driverData as $drv)
                                                            @php
                                                                $user = \App\Models\User::find($drv['id_user']);
                                                            @endphp
                                                            <div class="py-2 flex items-start gap-3 text-sm text-gray-700">
                                                                <div class="text-2xl">🚑</div>
                                                                <div>
                                                                    <p><span
                                                                            class="font-semibold">{{ $drv['posisi'] ?? '-' }}</span>
                                                                    </p>
                                                                    <p>👤 {{ $user->name ?? '-' }}</p>
                                                                    @if ($user && $user->phone)
                                                                        <p>📞 {{ $user->phone ?? $user->nowa }}</p>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-gray-400 text-xs italic">Belum ditugaskan</span>
                                    @endif
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="14" class="text-center py-5 text-gray-500">Belum ada data layanan ambulance.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-6 flex justify-end">
            {{ $data->links('pagination::tailwind') }}
        </div>
    </div>

    {{-- MODAL KONFIRMASI HAPUS --}}
    <div id="deleteModal"
        class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 transition-all">
        <div class="bg-white rounded-2xl shadow-2xl p-6 w-[400px] animate-fadeIn text-center">
            <h3 class="text-lg font-bold mb-3 text-gray-800">⚠️ Konfirmasi Hapus</h3>
            <p class="text-sm text-gray-600 mb-5">
                Apakah kamu yakin ingin menghapus data layanan ambulance ini? <br>
                <span class="text-red-500 font-semibold">Tindakan ini tidak dapat dibatalkan.</span>
            </p>

            <form id="deleteForm" method="POST" class="flex justify-center gap-3">
                @csrf
                @method('DELETE')
                <button type="button" id="cancelDelete"
                    class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg">
                    Batal
                </button>
                <button type="submit"
                    class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-semibold shadow">
                    Hapus
                </button>
            </form>
        </div>
    </div>


    {{-- MODAL --}}
    <div id="editModal"
        class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 transition-all">
        <div class="bg-white rounded-2xl shadow-2xl p-6 w-[500px] max-h-[90vh] overflow-y-auto animate-fadeIn">
            <h3 class="text-lg font-bold mb-4 flex items-center gap-2">✏️ Edit Layanan Ambulance</h3>
            <form id="editForm" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block font-semibold text-sm mb-1">Status</label>
                    <select name="status" id="statusSelect"
                        class="border-gray-300 rounded-lg w-full p-2 focus:ring-2 focus:ring-blue-400">
                        <option value="0">Menunggu</option>
                        <option value="1">Diproses</option>
                        <option value="2">Selesai</option>
                        <option value="3">Dibatalkan</option>
                    </select>
                </div>

                <div>
                    <label class="block font-semibold text-sm mb-1">Tanggal & Waktu Berangkat</label>
                    <input type="datetime-local" name="tanggal_waktu_perjalanan" id="tanggalPerjalanan"
                        class="border-gray-300 rounded-lg w-full p-2 focus:ring-2 focus:ring-blue-400">
                </div>

                <div id="drivers-container" class="space-y-2"></div>

                <button type="button" id="addDriverBtn"
                    class="bg-blue-100 text-blue-600 px-3 py-1.5 rounded-lg text-xs font-medium hover:bg-blue-200 transition">
                    + Tambah Operator
                </button>

                <div class="flex justify-end gap-2 pt-3">
                    <button type="button" id="closeModal"
                        class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg">Batal</button>
                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-semibold shadow">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let currentID = null;
        const allDrivers = @json($drivers);

        document.addEventListener('click', e => {
            if (e.target.classList.contains('open-edit-modal')) {
                const item = JSON.parse(e.target.dataset.item);
                currentID = item.id;
                document.getElementById('statusSelect').value = item.status;
                document.getElementById('tanggalPerjalanan').value = item.tanggal_waktu_perjalanan ?
                    item.tanggal_waktu_perjalanan.replace(' ', 'T') : '';

                const container = document.getElementById('drivers-container');
                container.innerHTML = '';
                let drivers = [];
                try {
                    drivers = JSON.parse(item.id_driver ?? '[]');
                } catch (e) {}

                if (drivers.length === 0) drivers = [{}];
                drivers.forEach((drv, index) => {
                    container.insertAdjacentHTML('beforeend', makeDriverInput(drv, index));
                });

                document.getElementById('editForm').action = `/admin/ambulance/assign/${item.id}`;
                document.getElementById('editModal').classList.remove('hidden');
            }

            if (e.target.id === 'closeModal') {
                document.getElementById('editModal').classList.add('hidden');
            }

            if (e.target.classList.contains('remove-driver')) {
                e.target.closest('.driver-card').remove();
            }

            if (e.target.id === 'addDriverBtn') {
                const container = document.getElementById('drivers-container');
                const index = container.querySelectorAll('.driver-card').length;
                container.insertAdjacentHTML('beforeend', makeDriverInput({}, index));
            }
        });

        function makeDriverInput(drv = {}, index) {
            let options = `<option value="">Pilih Driver</option>`;
            allDrivers.forEach(driver => {
                const selected = drv.id_user == driver.id ? 'selected' : '';
                options += `<option value="${driver.id}" ${selected}>${driver.name}</option>`;
            });

            return `
    <div class="driver-card border border-gray-200 rounded-lg p-3 flex gap-2 items-center bg-gray-50">
        <input type="text" name="drivers[${index}][posisi]" value="${drv.posisi ?? ''}" placeholder="Posisi"
            class="border-gray-300 rounded-lg p-1.5 w-1/3 focus:ring-2 focus:ring-blue-300">
        <select name="drivers[${index}][id_user]" class="border-gray-300 rounded-lg p-1.5 w-1/2 focus:ring-2 focus:ring-blue-300">
            ${options}
        </select>
        <button type="button" class="remove-driver bg-red-100 hover:bg-red-200 text-red-600 px-2 py-1 rounded-lg text-xs">Hapus</button>
    </div>`;
        }
        document.addEventListener('click', e => {
            // === Buka modal hapus ===
            if (e.target.classList.contains('delete-ambulance')) {
                const id = e.target.dataset.id;
                document.getElementById('deleteForm').action = `/admin/ambulance/delete/${id}`;
                document.getElementById('deleteModal').classList.remove('hidden');
            }

            // === Tutup modal hapus ===
            if (e.target.id === 'cancelDelete') {
                document.getElementById('deleteModal').classList.add('hidden');
            }
        });
    </script>

    <style>
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .animate-fadeIn {
            animation: fadeIn 0.25s ease-in-out;
        }
    </style>
@endsection
