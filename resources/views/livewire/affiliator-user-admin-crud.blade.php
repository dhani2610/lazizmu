<div>
    <!-- Search & Add -->
    <div class="flex items-center justify-between mb-4">
        <input type="text" wire:model="search" placeholder="Cari affiliator..." class="w-1/3 p-2 border rounded">
        <button wire:click="openCreateModal" class="px-4 py-2 text-white bg-blue-600 rounded">+ Tambah Affiliator</button>
    </div>

    <!-- Flash Message -->
@if (session()->has('success'))
    <div
        x-data="{ show: true }"
        x-show="show"
        x-init="setTimeout(() => show = false, 3000)"
        class="mb-4 p-3 text-sm text-green-800 bg-green-100 border border-green-300 rounded"
    >
        {{ session('success') }}
    </div>
@endif


    <!-- Table -->
    <div class="overflow-x-auto bg-white border rounded-lg shadow">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-3 py-2 border">Foto KTP</th>
                    <th class="px-3 py-2 border">Nama</th>
                    <th class="px-3 py-2 border">Email</th>
                    <th class="px-3 py-2 border">WA</th>
                    <th class="px-3 py-2 border">Status</th>
                    <th class="px-3 py-2 border">Type</th>
                    <th class="px-3 py-2 border">% Affiliate</th>
                    <th class="px-3 py-2 border">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr class="hover:bg-gray-50">
                        <td class="px-3 py-2 border text-center">
                            @if ($user->foto_ktp)
                                <img src="{{ asset('storage/' . $user->foto_ktp) }}" class="h-12 w-12 object-cover rounded" alt="KTP">
                            @else
                                <span class="text-gray-400 text-xs">Belum ada</span>
                            @endif
                        </td>
                        <td class="px-3 py-2 border">{{ $user->name }}</td>
                        <td class="px-3 py-2 border">{{ $user->email }}</td>
                        <td class="px-3 py-2 border">{{ $user->wa }}</td>
                        <td class="px-3 py-2 border">
                            <span class="px-2 py-1 text-xs font-semibold rounded 
                                {{ $user->status === 'aktif' ? 'bg-green-100 text-green-700' : 
                                   ($user->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">
                                {{ ucfirst($user->status) }}
                            </span>
                        </td>
                        <td class="px-3 py-2 border">{{ $user->type }}</td>
                        <td class="px-3 py-2 border text-center">{{ $user->persentase_affiliator ?? '-' }}%</td>
                        <td class="flex justify-center px-3 py-2 border space-x-2">
                            <button wire:click="openEditModal({{ $user->id }})" class="px-2 py-1 text-white bg-green-500 rounded">Edit</button>
                            <button wire:click="confirmDelete({{ $user->id }})" class="px-2 py-1 text-white bg-red-500 rounded">Hapus</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="py-3 text-center text-gray-500">Belum ada data affiliator.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $users->links() }}
    </div>

    <!-- Modal Create/Edit -->
    @if ($isOpen)
        <div class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
            <div class="w-full max-w-2xl p-6 bg-white rounded-lg shadow-lg overflow-y-auto max-h-[90vh]">
                <h2 class="mb-4 text-xl font-semibold">
                    {{ $userId ? 'Edit Affiliator' : 'Tambah Affiliator' }}
                </h2>

                <form wire:submit.prevent="store" class="grid grid-cols-2 gap-4">
                    <div>
                        <label>NIK</label>
                        <input type="text" wire:model.defer="nik" class="w-full p-2 border rounded">
                        @error('nik') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label>No KTP</label>
                        <input type="text" wire:model.defer="ktp" class="w-full p-2 border rounded">
                        @error('ktp') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label>Foto KTP</label>
                        <input type="file" wire:model="foto_ktp" class="w-full p-2 border rounded">
                        @error('foto_ktp') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror

                        @if ($foto_ktp)
                            <img src="{{ $foto_ktp->temporaryUrl() }}" alt="Preview KTP" class="mt-2 h-24 rounded shadow">
                        @elseif ($existing_foto_ktp)
                            <img src="{{ asset('storage/' . $existing_foto_ktp) }}" alt="KTP Lama" class="mt-2 h-24 rounded shadow">
                        @endif
                    </div>

                    <div>
                        <label>Link Surat Lamaran</label>
                        <input type="url" wire:model.defer="link_surat_lamaran" class="w-full p-2 border rounded" placeholder="https://...">
                        @error('link_surat_lamaran') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label>Nama</label>
                        <input type="text" wire:model.defer="name" class="w-full p-2 border rounded">
                        @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label>Email</label>
                        <input type="email" wire:model.defer="email" class="w-full p-2 border rounded">
                        @error('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label>No. WhatsApp</label>
                        <input type="text" wire:model.defer="wa" class="w-full p-2 border rounded">
                        @error('wa') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label>Alamat</label>
                        <input type="text" wire:model.defer="alamat" class="w-full p-2 border rounded">
                        @error('alamat') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label>Bank</label>
                        <input type="text" wire:model.defer="bank" class="w-full p-2 border rounded">
                        @error('bank') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label>Nama Rekening</label>
                        <input type="text" wire:model.defer="nama_rekening" class="w-full p-2 border rounded">
                        @error('nama_rekening') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label>No Rekening</label>
                        <input type="text" wire:model.defer="no_rekening" class="w-full p-2 border rounded">
                        @error('no_rekening') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label>Status</label>
                        <select wire:model.defer="status" class="w-full p-2 border rounded">
                            <option value="pending">Pending</option>
                            <option value="aktif">Aktif</option>
                            <option value="nonaktif">Nonaktif</option>
                        </select>
                    </div>

                    <div>
                        <label>Type</label>
                        <select wire:model.defer="type" class="w-full p-2 border rounded">
                            <option value="">-- Pilih Type --</option>
                            <option value="Sahabat Lazizmu Freelance">Sahabat Lazizmu Freelance</option>
                            <option value="Freelance Sahabat Lazizmu dari Amil">Freelance Sahabat Lazizmu dari Amil</option>
                        </select>
                        @error('type') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label>Persentase Affiliate (%)</label>
                        <input type="number" wire:model.defer="persentase_affiliator" class="w-full p-2 border rounded">
                    </div>

                    <div>
                        <label>Password</label>
                        <input type="password" wire:model.defer="password" class="w-full p-2 border rounded">
                        @error('password') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div class="col-span-2 flex justify-end space-x-3 mt-4">
                        <button type="button" wire:click="closeModal" class="px-4 py-2 bg-gray-300 rounded">Batal</button>
                        <button type="submit" class="px-4 py-2 text-white bg-blue-600 rounded">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Delete Modal -->
    @if ($isDeleteOpen)
        <div class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
            <div class="w-1/3 p-6 bg-white rounded shadow-lg">
                <h2 class="mb-4 text-xl font-semibold text-center">Yakin ingin hapus data ini?</h2>
                <div class="flex justify-center space-x-4">
                    <button wire:click="$set('isDeleteOpen', false)" class="px-4 py-2 bg-gray-300 rounded">Batal</button>
                    <button wire:click="delete" class="px-4 py-2 text-white bg-red-600 rounded">Hapus</button>
                </div>
            </div>
        </div>
    @endif
</div>
