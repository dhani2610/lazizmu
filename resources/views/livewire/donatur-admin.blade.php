<div>
    <div class="flex items-center justify-between mb-4">
        <input type="text" wire:model="search" placeholder="Search..." class="w-1/3 p-2 border rounded">
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white border">
            <thead>
                <tr>
                    <th class="px-4 py-2 border">Name</th>
                    <th class="px-4 py-2 border">Email</th>
                    <th class="px-4 py-2 border">Phone</th>
                    <th class="px-4 py-2 border">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($donaturs as $donatur)
                    <tr>
                        <td class="px-4 py-2 border">{{ $donatur->name }}</td>
                        <td class="px-4 py-2 border">{{ $donatur->email }}</td>
                        <td class="px-4 py-2 border">{{ $donatur->phone }}</td>
                        <td class="px-4 py-2 border">{{ $donatur->status }}</td>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-2 text-center border">No donatur found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">
        {{ $donaturs->links() }}
    </div>
</div>
