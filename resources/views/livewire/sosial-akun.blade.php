<div>
    <div class="flex items-center justify-between mb-4">
        <input type="text" wire:model="search" placeholder="Search..." class="w-1/3 p-2 border rounded">
        <button wire:click="openCreateModal" class="px-4 py-2 text-white bg-blue-600 rounded">Add User</button>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white border">
            <thead>
                <tr>
                    <th class="px-4 py-2 border">phone</th>
                    <th class="px-4 py-2 border">whatsapp</th>
                    <th class="px-4 py-2 border">instagram</th>
                    <th class="px-4 py-2 border">facebook</th>
                    <th class="px-4 py-2 border">youtobe</th>
                    <th class="px-4 py-2 border">telegram</th>
                    <th class="px-4 py-2 border">email</th>
                    <th class="px-4 py-2 border">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($sosials as $sosial)
                    <tr>
                        <td class="px-4 py-2 border">{{ $sosial->phone }}</td>
                        <td class="px-4 py-2 border">{{ $sosial->whatsapp }}</td>
                        <td class="px-4 py-2 border">{{ $sosial->instagram }}</td>
                        <td class="px-4 py-2 border">{{ $sosial->facebook }}</td>
                        <td class="px-4 py-2 border">{{ $sosial->youtobe }}</td>
                        <td class="px-4 py-2 border">{{ $sosial->telegram }}</td>
                        <td class="px-4 py-2 border">{{ $sosial->email }}</td>
                        <td class="flex px-4 py-2 space-x-2 border">
                            <button wire:click="openEditModal({{ $sosial->id }})"
                                class="px-2 py-1 text-white bg-green-500 rounded">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button wire:click="confirmDelete({{ $sosial->id }})"
                                class="px-2 py-1 text-white bg-red-500 rounded">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-2 text-center border">No sosial found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="overflow-x-auto">
            @if ($isOpen)
                <div class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50">
                    <div class="w-1/3 p-6 bg-white rounded shadow-lg">
                        <h2 class="mb-4 text-xl font-semibold">{{ $sosialId ? 'Edit Akun' : 'Add Akun' }}</h2>

                        <form wire:submit.prevent="store" class="space-y-4">
                            <!-- Form Fields -->
                            <div>
                                <label class="block font-medium">phone</label>
                                <input type="number" wire:model.defer="phone" class="w-full p-2 border rounded">
                                @error('phone')
                                    <span class="text-red-500">{{ $message }}</span>
                                @enderror
                            </div>
                            <div>
                                <label class="block font-medium">whatsapp</label>
                                <input type="number" wire:model.defer="whatsapp" class="w-full p-2 border rounded">
                                @error('whatsapp')
                                    <span class="text-red-500">{{ $message }}</span>
                                @enderror
                            </div>
                            <div>
                                <label class="block font-medium">instagram</label>
                                <input type="text" wire:model.defer="instagram" class="w-full p-2 border rounded">
                                @error('instagram')
                                    <span class="text-red-500">{{ $message }}</span>
                                @enderror
                            </div>
                            <div>
                                <label class="block font-medium">facebook</label>
                                <input type="text" wire:model.defer="facebook" class="w-full p-2 border rounded">
                                @error('facebook')
                                    <span class="text-red-500">{{ $message }}</span>
                                @enderror
                            </div>
                            <div>
                                <label class="block font-medium">youtobe</label>
                                <input type="text" wire:model.defer="youtobe" class="w-full p-2 border rounded">
                                @error('youtobe')
                                    <span class="text-red-500">{{ $message }}</span>
                                @enderror
                            </div>
                            <div>
                                <label class="block font-medium">telegram</label>
                                <input type="text" wire:model.defer="telegram" class="w-full p-2 border rounded">
                                @error('telegram')
                                    <span class="text-red-500">{{ $message }}</span>
                                @enderror
                            </div>
                            <div>
                                <label class="block font-medium">email</label>
                                <input type="text" wire:model.defer="email" class="w-full p-2 border rounded">
                                @error('email')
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
                            <button type="button" wire:click="delete"
                                class="px-4 py-2 text-white bg-red-600 rounded">Yes, Delete</button>
                        </div>
                    </div>
                </div>
            @endif
        </div>
