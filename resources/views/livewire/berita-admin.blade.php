<div>
    @if (session()->has('success'))
        <div class="p-3 mb-4 text-white bg-green-500 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="flex items-center justify-between mb-4">
        <input type="text" wire:model.live="search" placeholder="Search..." class="w-1/3 p-2 border rounded">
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
                    <th class="px-4 py-2 border">Detail Program</th>
                    <th class="px-4 py-2 border">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($beritas as $berita)
                    <tr>
                        <td class="px-4 py-2 border">
                            {{ $berita->judul }}

                        </td>
                        <td class="px-4 py-2 border">{{ Str::limit($berita->isi, 200, '...') }}</td>
                        <td class="px-4 py-2 border">{{ $berita->status }}</td>
                        <td class="px-4 py-2 border">
                            @if ($berita->image)
                                <img src="{{ asset('storage/' . $berita->image->file_path) }}"
                                    class="w-[50px] h-[50px] object-cover">
                            @endif
                        </td>
                        <td class="px-4 py-2 border">{{ $berita->kategori_berita->nama ?? '-' }}</td>
                        <td>
                            @if ($berita->donasi_id)
                                <div class="bg-primary text-white p-2 rounded m-3">
                                    @php
                                        $donasis = \App\Models\Donasi::find($berita->donasi_id);
                                        $aff = \App\Models\User::find($berita->created_by);
                                    @endphp
                                    <p>Affiliator : {{ $aff->name ?? '-' }}</p>
                                    <hr>
                                    <p>Program Donasi : {{ $donasis->nama ?? '-' }}</p>
                                    <hr>
                                    <p>Persen Komisi : {{ $berita->persentase }}%</p>
                                    <hr>
                                </div>
                            @else
                                <p>-</p>
                            @endif
                        </td>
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
                        <td colspan="6" class="px-4 py-2 text-center border">Tidak ada berita.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $beritas->links() }}
    </div>

    {{-- Modal Create/Edit --}}
    @if ($isOpen)
        <div class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50">
            <div class="w-1/3 p-6 bg-white rounded shadow-lg">
                <h2 class="mb-4 text-xl font-semibold">{{ $beritaId ? 'Edit Konten' : 'Tambah Konten' }}</h2>

                <form wire:submit.prevent="store" class="space-y-4">
                    <div>
                        <label class="block font-medium">Judul</label>
                        <input type="text" wire:model.defer="judul" class="w-full p-2 border rounded">
                        @error('judul')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="block font-medium">Isi Berita</label>
                        <textarea wire:model.defer="isi" class="w-full p-2 border rounded" rows="4"></textarea>
                        @error('isi')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    @if (Auth::user()->role != 'affiliator')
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
                    @else
                        {{-- affiliator: langsung set properti status tanpa input --}}
                        @php
                            $status = 'inactive';
                        @endphp
                    @endif

                    <div>
                        <label class="block font-medium">Image</label>
                        <input type="file" wire:model="image" class="w-full p-2 border rounded">
                        @if ($image)
                            <img src="{{ $image->temporaryUrl() }}" class="w-[100px] mt-2 rounded">
                        @endif
                        @error('image')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="block font-medium">Kategori Berita</label>
                        <select wire:model.defer="kategori_berita_id" class="w-full p-2 border rounded">
                            <option value="">Pilih Kategori</option>
                            @foreach ($kategori_beritas as $kategori)
                                <option value="{{ $kategori->id }}">{{ $kategori->nama }}</option>
                            @endforeach
                        </select>
                        @error('kategori_berita_id')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="block font-medium">Donasi (opsional)</label>
                        <select wire:model.defer="donasi_id" class="w-full p-2 border rounded">
                            <option value="">Pilih Donasi</option>
                            @foreach ($donasi as $d)
                                <option value="{{ $d->id }}">{{ $d->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    @if (Auth::user()->role != 'affiliator')
                        <div>
                            <label class="block font-medium">Persentase Program</label>
                            <input type="number" wire:model.defer="persentase" class="w-full p-2 border rounded"
                                placeholder="Masukkan persentase (misal: 10)">
                            @error('persentase')
                                <span class="text-red-500">{{ $message }}</span>
                            @enderror
                            <p class="mt-1 text-sm text-gray-500">*Info: Hanya untuk admin, affiliator tidak bisa
                                mengubah persentase program.</p>
                        </div>
                    @else
                        <div class="p-2 text-sm text-gray-600 bg-gray-100 rounded">
                            Info: Persentase program ditentukan oleh admin.
                        </div>
                    @endif

                    <div class="flex justify-end space-x-4">
                        <button type="button" wire:click="closeModal"
                            class="px-4 py-2 bg-gray-300 rounded">Cancel</button>
                        <button type="submit" class="px-4 py-2 text-white bg-blue-600 rounded">Save</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Modal Delete --}}
    @if ($isDeleteOpen)
        <div class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50">
            <div class="w-1/3 p-6 bg-white rounded shadow-lg">
                <h2 class="mb-4 text-xl font-semibold">Yakin ingin hapus?</h2>
                <div class="flex justify-end space-x-4">
                    <button type="button" wire:click="$set('isDeleteOpen', false)"
                        class="px-4 py-2 bg-gray-300 rounded">Cancel</button>
                    <button type="button" wire:click="delete"
                        class="px-4 py-2 text-white bg-red-600 rounded">Hapus</button>
                </div>
            </div>
        </div>
    @endif
</div>
