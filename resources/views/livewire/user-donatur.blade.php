<div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white border">
            <thead>
                <tr>
                    <th class="px-4 py-2 border">Name</th>
                    <th class="px-4 py-2 border">Email</th>
                    <th class="px-4 py-2 border">Role</th>
                    <th class="px-4 py-2 border">Phone</th>
                    <th class="px-4 py-2 border">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td class="px-4 py-2 border">{{ $user->name }}</td>
                        <td class="px-4 py-2 border">{{ $user->email }}</td>
                        <td class="px-4 py-2 border">{{ ucfirst($user->role) }}</td>
                        <td class="px-4 py-2 border">{{ ucfirst($user->phone) }}</td>
                        <td class="flex px-4 py-2 space-x-2 border">
                            <button wire:click="openEditModal({{ $user->id }})"
                                class="px-2 py-1 text-white bg-green-500 rounded">
                                <i class="bi bi-pencil"></i>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-2 text-center border">No users found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <!-- Pagination -->
    <div class="mt-4">
        {{ $users->links() }}
    </div>


    <!-- Edit Modal -->
    @if ($isOpen && $userId)
        <div class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50">
            <div class="w-1/3 p-6 bg-white rounded shadow-lg">
                <h2 class="mb-4 text-xl font-semibold">Edit User</h2>

                <form wire:submit.prevent="store" class="space-y-4">
                    <!-- Form Fields (Similar to Create Modal) -->
                    <div>
                        <label class="block font-medium">Name</label>
                        <input type="text" wire:model.defer="name" class="w-full p-2 border rounded">
                        @error('name')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="block font-medium">Email</label>
                        <input type="email" wire:model.defer="email" class="w-full p-2 border rounded">
                        @error('email')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="block font-medium">Phone</label>
                        <input type="text" wire:model.defer="phone" class="w-full p-2 border rounded">
                        @error('phone')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <input type="hidden" wire:model.defer="role" class="w-full p-2 border rounded" value="donatur">
                    @error('role')
                        <span class="text-red-500">{{ $message }}</span>
                    @enderror
                    <div>
                        <label class="block font-medium">Password</label>
                        <input type="password" wire:model.defer="password" class="w-full p-2 border rounded">
                        @error('password')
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
