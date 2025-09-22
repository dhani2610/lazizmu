<div>
    <div class="flex items-center justify-between mb-4">
        <button wire:click="openCreateModal" class="px-4 py-2 text-white bg-blue-600 rounded">Add Profil Lembaga</button>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white border">
            <thead>
                <tr>
                    <th class="px-4 py-2 border">logo</th>
                    <th class="px-4 py-2 border">title</th>
                    <th class="px-4 py-2 border">deskripsi</th>
                    <th class="px-4 py-2 border">alamat</th>
                    <th class="px-4 py-2 border">Actions</th>
                </tr>
            </thead>
            <tbody>

                @forelse ($profiles as $profile)
                    <tr>
                        <td class="px-4 py-2 border">
                            <img class="w-[50px] h-[50px]" src="{{ asset(Storage::url($profile->image->file_path)) }}"
                                alt="Image">
                        </td>
                        <td class="px-4 py-2 border">{{ $profile->title }}</td>
                        <td class="px-4 py-2 border">{{ $profile->deskripsi }}</td>
                        <td class="px-4 py-2 border">{{ $profile->alamat }}</td>
                        <td class="flex px-4 py-2 space-x-2 border">
                            <button wire:click="openEditModal({{ $profile->id }})"
                                class="px-2 py-1 text-white bg-green-500 rounded">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button wire:click="confirmDelete({{ $profile->id }})"
                                class="px-2 py-1 text-white bg-red-500 rounded">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-2 text-center border">No Profile lembaga found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($isOpen)
        <div class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50">
            <div class="w-1/3 p-6 bg-white rounded shadow-lg">
                <h2 class="mb-4 text-xl font-semibold">{{ $profileLembagaId ? 'Edit Transaksi' : 'Add Transaksi' }}
                </h2>

                <form wire:submit.prevent="store" class="space-y-4">
                    <div>
                        <label class="block font-medium">title</label>
                        <input type="text" wire:model.defer="title" class="w-full p-2 border rounded">
                        @error('title')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label class="block font-medium">deskripsi</label>
                        <textarea id="editor1" wire:model.defer="deskripsi" class="w-full p-2 border rounded"></textarea>
                        @error('deskripsi')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label class="block font-medium">alamat</label>
                        <textarea id="editor2" wire:model.defer="alamat" class="w-full p-2 border rounded"></textarea>
                        @error('alamat')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label class="block font-medium">logo</label>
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
