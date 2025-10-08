<div>
    {{-- ALERT MESSAGE --}}
    @if (session()->has('success'))
        <div class="p-3 mb-4 text-green-800 bg-green-200 border border-green-400 rounded">
            {{ session('success') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="p-3 mb-4 text-red-800 bg-red-200 border border-red-400 rounded">
            {{ session('error') }}
        </div>
    @endif
    <div class="flex items-center justify-between mb-4">
        <input type="text" wire:model="search" placeholder="Cari affiliator..." class="w-1/3 p-2 border rounded">
        @if (Auth::user()->role === 'affiliator')
            <button wire:click="openCreateModal" class="px-4 py-2 text-white bg-blue-600 rounded">Ajukan
                Pencairan</button>
        @endif
    </div>

    <table class="w-full border bg-white">
        <thead>
            <tr>
                <th class="border px-4 py-2">Affiliator</th>
                <th class="border px-4 py-2">Nominal</th>
                <th class="border px-4 py-2">Status</th>
                <th class="border px-4 py-2">Bukti Transfer</th>
                @if (Auth::user()->role === 'admin')
                    <th class="border px-4 py-2">Aksi</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse ($pencairans as $item)
                <tr>
                    <td class="border px-4 py-2">{{ $item->affiliator->name ?? '-' }}</td>
                    <td class="border px-4 py-2">Rp {{ number_format($item->nominal) }}</td>
                    <td class="border px-4 py-2">
                        <span
                            class="px-2 py-1 text-white rounded
                            @if ($item->status == 'pending') bg-warning 
                            @elseif($item->status == 'approve') bg-success 
                            @else bg-gray-400 @endif">
                            {{ ucfirst($item->status) }}
                        </span>
                    </td>
                    <td class="border px-4 py-2">
                        @if ($item->bukti_tf_pencairan)
                            <a href="{{ asset('storage/' . $item->bukti_tf_pencairan) }}" target="_blank"
                                class="text-blue-600 underline">Lihat</a>
                        @else
                            <span>-</span>
                        @endif
                    </td>
                    @if (Auth::user()->role === 'admin')
                        <td class="border px-4 py-2 text-center">
                            @if ($item->status == 'pending')
                                <button wire:click="openApproveModal({{ $item->id }})"
                                    class="px-3 py-1 btn btn-success text-white rounded">Approve</button>
                            @endif
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="border px-4 py-2 text-center">Tidak ada data.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">{{ $pencairans->links() }}</div>

    {{-- Modal Ajukan Pencairan --}}
    @if ($isOpen)
        <div class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center">
            <div class="bg-white p-6 rounded w-1/3">
                <h2 class="text-xl font-bold mb-4">Ajukan Pencairan Komisi</h2>
                @if (session()->has('success'))
                    <div class="p-3 mb-4 text-green-800 bg-green-200 border border-green-400 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session()->has('error'))
                    <div class="p-3 mb-4 text-red-800 bg-red-200 border border-red-400 rounded">
                        {{ session('error') }}
                    </div>
                @endif
                <form wire:submit.prevent="store">
                    <label>Nominal</label>
                    <input type="number" wire:model="nominal" class="w-full p-2 border rounded mb-3">
                    @error('nominal')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror

                    <div class="flex justify-end space-x-2">
                        <button type="button" wire:click="closeModal"
                            class="bg-gray-400 px-4 py-2 rounded">Batal</button>
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Kirim</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Modal Approve --}}
    @if ($isApproveModal)
        <div class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center">
            <div class="bg-white p-6 rounded w-1/3">
                <h2 class="text-xl font-bold mb-4">Upload Bukti Transfer</h2>
                <form wire:submit.prevent="approve">
                    <input type="file" wire:model="bukti_tf_pencairan" class="w-full p-2 border rounded mb-3">
                    @error('bukti_tf_pencairan')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                    <div class="flex justify-end space-x-2">
                        <button type="button" wire:click="closeModal"
                            class="btn btn-danger px-4 py-2 rounded">Batal</button>
                        <button type="submit" class="btn btn-success text-white px-4 py-2 rounded">Approve</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
<script>
    document.addEventListener('livewire:navigated', () => {
        setTimeout(() => {
            document.querySelectorAll('[role="alert"]').forEach(el => el.remove());
        }, 3000);
    });
</script>
