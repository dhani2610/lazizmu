<div>
    <div class="flex items-center justify-between mb-4">
        <input type="text" wire:model="search" placeholder="Search..." class="w-1/3 p-2 border rounded">
        <button wire:click="openCreateModal" class="px-4 py-2 text-white bg-blue-600 rounded">Add Berita</button>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white border">
            <thead>
                <tr>
                    <th class="px-4 py-2 border">Judul</th>
                    <th class="px-4 py-2 border">Isi</th>
                    <th class="px-4 py-2 border">Status</th>
                    <th class="px-4 py-2 border">Images</th>
                    <th class="px-4 py-2 border">Kategori Berita</th>
                    <th class="px-4 py-2 border">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($beritas as $berita)
                    <tr>
                        <td class="px-4 py-2 border">{{ $berita->judul }}</td>
                        <td class="px-4 py-2 border">{{ Str::limit($berita->isi, 200, '...') }}</td>
                        <td class="px-4 py-2 border">{{ $berita->status }}</td>
                        <td class="px-4 py-2 border">
                            <img class="w-[50px] h-[50px]" src="{{ asset(Storage::url($berita->image->file_path)) }}"
                                alt="Image">
                        </td>
                        <td class="px-4 py-2 border">{{ $berita->kategori_berita->nama }}</td>
                        <td class="flex px-4 py-2 space-x-2 border">
                            <button wire:click="openEditModal({{ $berita->id }})"
                                class="px-2 py-1 text-white bg-green-500 rounded">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button wire:click="confirmDelete({{ $berita->id }})"
                                class="px-2 py-1 text-white bg-red-500 rounded">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-2 text-center border">Berita not found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">
        {{ $beritas->links() }}
    </div>
    @if ($isOpen)
        <div class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50">
            <div class="w-1/3 p-6 bg-white rounded shadow-lg">
                <h2 class="mb-4 text-xl font-semibold">{{ $beritaId ? 'Edit Kategori' : 'Add Kategori' }}</h2>

                <form wire:submit.prevent="store" class="space-y-4">
                    <!-- Form Fields -->
                    <div>
                        <label class="block font-medium">Judul</label>
                        <input type="text" wire:model.defer="judul" class="w-full p-2 border rounded">
                        @error('judul')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label class="block font-medium">Isi Berita</label>
                        <textarea x-ref="editor" wire:model.defer="isi" class="w-full p-2 border rounded" id="editor"></textarea>
                        @error('isi')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label class="block font-medium">Status</label>
                        <select wire:model.defer="status" class="w-full p-2 border rounded">
                            <option value="">Pilih Status</option>
                            <option value="active">active</option>
                            <option value="inactive">inactive</option>
                        </select>
                        @error('status')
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
                    <div>
                        <label class="block font-medium">Kategori Berita</label>
                        <select wire:model.defer="kategori_berita_id" class="w-full p-2 border rounded">
                            <option value="">Pilih Kategori Berita</option>
                            @foreach ($kategori_beritas as $kategori_berita)
                                <option value="{{ $kategori_berita->id }}">{{ $kategori_berita->nama }}</option>
                            @endforeach
                        </select>
                        @error('kategori_berita_id')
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
