<div>
    <div class="flex items-center justify-between mb-4">
        <button id="add-data" wire:click="openCreateModal" class="px-4 py-2 text-white bg-blue-600 rounded">Add Visi
            Misi</button>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white border">
            <thead>
                <tr>
                    <th class="px-4 py-2 border">Visi</th>
                    <th class="px-4 py-2 border">Misi</th>
                    <th class="px-4 py-2 border">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($visi_misis as $visi_misi)
                    <tr>
                        <td class="px-4 py-2 border">{{ $visi_misi->visi }}</td>
                        <td class="px-4 py-2 border">{{ $visi_misi->misi }}</td>
                        <td class="flex px-4 py-2 space-x-2 border">
                            <button wire:click="openEditModal({{ $visi_misi->id }})"
                                class="px-2 py-1 text-white bg-green-500 rounded">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button wire:click="confirmDelete({{ $visi_misi->id }})"
                                class="px-2 py-1 text-white bg-red-500 rounded">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-2 text-center border">No Visi Misi found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($isOpen)
        <div class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50">
            <div class="w-1/3 p-6 bg-white rounded shadow-lg">
                <h2 class="mb-4 text-xl font-semibold">{{ $visiMisiId ? 'Update Visi Misi' : 'Create Visi Misi' }}</h2>

                <form wire:submit.prevent="store" class="space-y-4">
                    <!-- Form Fields -->
                    <div>
                        <label class="block font-medium">Visi</label>
                        <textarea id="editorVisi" wire:model.defer="visi" class="w-full p-2 border rounded"></textarea>
                        @error('visi')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label class="block font-medium">Misi</label>
                        <textarea id="editorMisi" wire:model.defer="misi" class="w-full p-2 border rounded"></textarea>
                        @error('misi')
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

<script></script>
