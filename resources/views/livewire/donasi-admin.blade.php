<div>
    <div class="flex items-center justify-between mb-4">
        <input type="text" wire:model="search" placeholder="Search..." class="w-1/3 p-2 border rounded">
        <button wire:click="openCreateModal" class="px-4 py-2 text-white bg-blue-600 rounded">Add Donasi</button>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white border">
            <thead>
                <tr>
                    <th class="px-4 py-2 border">Nama</th>
                    <th class="px-4 py-2 border">Target</th>
                    <th class="px-4 py-2 border">Terkumpul</th>
                    <th class="px-4 py-2 border">Status</th>
                    <th class="px-4 py-2 border">Kategori</th>
                    <th class="px-4 py-2 border">Gambar</th>
                    <th class="px-4 py-2 border">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($donasis as $donasi)
                    <tr>
                        <td class="px-4 py-2 border">{{ $donasi->nama }}</td>
                        <td class="px-4 py-2 border">{{ $donasi->target }}</td>
                        <td class="px-4 py-2 border">{{ $donasi->terkumpul }}</td>
                        <td class="px-4 py-2 border">{{ $donasi->status }}</td>
                        <td class="px-4 py-2 border">{{ $donasi->kategori_donasi->nama }}</td>
                        <td class="px-4 py-2 border">
                            @if ($donasi->image?->file_path)
                                <img class="w-[50px] h-[50px]" src="{{ asset(Storage::url($donasi->image->file_path)) }}" alt="Image">
                            @else
                                <span class="text-gray-500">No Image</span>
                            @endif
                        </td>

                        <td class="flex px-4 py-2 space-x-2 border">
                            <button wire:click="openEditModal({{ $donasi->id }})"
                                class="px-2 py-1 text-white bg-green-500 rounded">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button wire:click="confirmDelete({{ $donasi->id }})"
                                class="px-2 py-1 text-white bg-red-500 rounded">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-2 text-center border">No Donasi found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">
        {{ $donasis->links() }}
    </div>
    @if ($isOpen)
        <div class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50">
            <div class="w-1/3 p-6 bg-white rounded shadow-lg">
                <h2 class="mb-4 text-xl font-semibold">{{ $donasiId ? 'Edit Donasi' : 'Add Donasi' }}</h2>

                <form wire:submit.prevent="store" class="space-y-4">
                    <!-- Form Fields -->
                    <div>
                        <label class="block font-medium">Nama</label>
                        <input type="text" wire:model.defer="nama" class="w-full p-2 border rounded">
                        @error('nama')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="block font-medium">Deskripsi</label>
                        <textarea wire:model.defer="deskripsi" class="w-full p-2 border rounded"></textarea>
                        @error('deskripsi')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="block font-medium">Target</label>
                        <input type="number" wire:model.defer="target" class="w-full p-2 border rounded">
                        @error('target')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="block font-medium">Terkumpul</label>
                        <input type="number" wire:model.defer="terkumpul" class="w-full p-2 border rounded">
                        @error('terkumpul')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="block font-medium">Status</label>
                        <select wire:model.defer="status" class="w-full p-2 border rounded">
                            <option value="">Pilih Status</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                        @error('status')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="block font-medium">kategori</label>
                        <select wire:model.defer="kategori_donasi_id" class="w-full p-2 border rounded">
                            <option value="">Pilih Kategori</option>
                            @foreach ($kategoris as $kategori)
                                <option value="{{ $kategori->id }}">{{ $kategori->nama }}</option>
                            @endforeach
                        </select>
                        @error('kategori_donasi_id')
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
