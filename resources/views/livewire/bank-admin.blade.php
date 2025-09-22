<div>
    <div class="flex items-center justify-between mb-4">
        <input type="text" wire:model="search" placeholder="Search..." class="w-1/3 p-2 border rounded">
        <button wire:click="openCreateModal" class="px-4 py-2 text-white bg-blue-600 rounded">Add Bank</button>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white border">
            <thead>
                <tr>
                    <th class="px-4 py-2 border">Nama Bank</th>
                    <th class="px-4 py-2 border">Nomor Rekening</th>
                    <th class="px-4 py-2 border">Nama Rekening</th>
                    <th class="px-4 py-2 border">Cabang</th>
                    <th class="px-4 py-2 border">Gambar</th>
                    <th class="px-4 py-2 border">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($banks as $bank)
                    <tr>
                        <td class="px-4 py-2 border">{{ $bank->nama_bank }}</td>
                        <td class="px-4 py-2 border">{{ $bank->nomor_rekening }}</td>
                        <td class="px-4 py-2 border">{{ $bank->nama_pemilik_rekening }}</td>
                        <td class="px-4 py-2 border">{{ $bank->cabang }}</td>
                        <td class="px-4 py-2 border">
                            <img class="w-[50px] h-[50px]" src="{{ asset(Storage::url($bank->image->file_path)) }}" alt="Image">
                        </td>
                        <td class="flex px-4 py-2 space-x-2 border">
                            <button wire:click="openEditModal({{ $bank->id }})"
                                class="px-2 py-1 text-white bg-green-500 rounded">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button wire:click="confirmDelete({{ $bank->id }})"
                                class="px-2 py-1 text-white bg-red-500 rounded">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-2 text-center border">No Banks found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">
        {{ $banks->links() }}
    </div>

    @if ($isOpen)
        <div class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50">
            <div class="w-1/3 p-6 bg-white rounded shadow-lg">
                <h2 class="mb-4 text-xl font-semibold">{{ $bankId ? 'Edit Kategori' : 'Add Kategori' }}</h2>

                <form wire:submit.prevent="store" class="space-y-4">

                    <div>
                        <label class="block font-medium">Bank</label>
                        <input type="text" wire:model.defer="nama_bank" class="w-full p-2 border rounded">
                        @error('nama_bank')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label class="block font-medium">Nomer Rekening</label>
                        <input type="number" wire:model.defer="nomor_rekening" class="w-full p-2 border rounded">
                        @error('nomor_rekening')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label class="block font-medium">Nama Pemilik Rekening</label>
                        <input type="text" wire:model.defer="nama_pemilik_rekening"
                            class="w-full p-2 border rounded">
                        @error('nama_pemilik_rekening')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label class="block font-medium">Cabang</label>
                        <input type="text" wire:model.defer="cabang" class="w-full p-2 border rounded">
                        @error('cabang')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label class="block font-medium">Image</label>
                        <input type="file" wire:model.defer="image" class="w-full p-2 border rounded">
                        @error('image')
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
    @if ($isDeleteOpen)
        <div class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50">
            <div class="w-1/3 p-6 bg-white rounded shadow-lg">
                <h2 class="mb-4 text-xl font-semibold">Are you sure?</h2>
                <div class="flex justify-end space-x-4">
                    <button type="button" wire:click="$set('isDeleteOpen', false)"
                        class="px-4 py-2 bg-gray-300 rounded">Cancel</button>
                    <button type="button" wire:click="delete" class="px-4 py-2 text-white bg-red-600 rounded">Yes,
                        Delete</button>
                </div>
            </div>
        </div>
    @endif
</div>
