<div>
    <div class="flex items-center mb-4">
        <input type="text" wire:model="search" placeholder="Search..." class="w-1/3 p-2 border rounded">
        <button wire:click="searchData" class="px-4 py-2 ml-2 text-white bg-blue-500 rounded hover:bg-blue-600">
            <i class="bi bi-search"></i>
        </button>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white border">
            <thead>
                <tr>
                    <th class="px-4 py-2 border">Nama Donatur</th>
                    <th class="px-4 py-2 border">Donasi</th>
                    <th class="px-4 py-2 border">Bank</th>
                    <th class="px-4 py-2 border">Jumlah Donasi</th>
                    <th class="px-4 py-2 border">Kode Unik</th>
                    <th class="px-4 py-2 border">Total Donasi</th>
                    <th class="px-4 py-2 border">Jumlah Transfer</th>
                    <th class="px-4 py-2 border">Status</th>
                    <th class="px-4 py-2 border">Action</th>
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
                        <td class="px-4 py-2 border">{{ $transaksi->status }}</td>

                        <td class="flex px-4 py-2 space-x-2 border">
                            <button wire:click="openEditModal({{ $transaksi->id }})"
                                class="px-2 py-1 text-white bg-green-500 rounded">
                                <i class="bi bi-pencil"></i>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-2 text-center border">No Kategori Berita found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">
        {{ $transaksis->links() }}
    </div>
    @if ($isOpen)
        <div class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50">
            <div class="w-1/3 p-6 bg-white rounded shadow-lg">
                <h2 class="mb-4 text-xl font-semibold">{{ $transaksiId ? 'Edit Transaksi' : 'Add Transaksi' }}</h2>

                <form wire:submit.prevent="store" class="space-y-4">
                    <!-- Form Fields -->
                    {{-- <div>
                        <label class="block font-medium">donasi_id</label>
                        <input type="text" wire:model.defer="donasi_id" class="w-full p-2 border rounded">
                        @error('donasi_id')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div> --}}
                    {{-- <div>
                        <label class="block font-medium">Bank</label>
                        <select wire:model.defer="bank_id" class="w-full p-2 border rounded">
                            <option value="">Pilih Bank</option>
                        </select>
                        @error('bank_id')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div> --}}
                    <input type="hidden" wire:model.defer="donatur_id" class="w-full p-2 border rounded" readonly>
                    <div>
                        <label class="block font-medium">Jumlah</label>
                        <input type="text" wire:model.defer="jumlah" class="w-full p-2 border rounded" readonly>
                        @error('jumlah')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label class="block font-medium">Total</label>
                        <input type="number" wire:model.defer="total" class="w-full p-2 border rounded" readonly>
                        @error('total')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label class="block font-medium">Jumlah Transfer</label>
                        <input type="number" wire:model.defer="jumlah_transfer" class="w-full p-2 border rounded">
                        @error('jumlah_transfer')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label class="block font-medium">status</label>
                        <select wire:model.defer="status" class="w-full p-2 border rounded">
                            <option value="">Pilih Status</option>
                            <option value="success">Success</option>
                            <option value="pending">Pending</option>
                            <option value="failed">Failed</option>
                        </select>
                        @error('status')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>


                    <div class="flex justify-end space-x-4">
                        <button type="button" wire:click="closeModal"
                            class="px-4 py-2 bg-gray-300 rounded">Cancel</button>
                        <button type="submit" class="px-4 py-2 text-white bg-blue-600 rounded">Save</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
