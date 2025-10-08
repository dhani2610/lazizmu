<?php

namespace App\Livewire;

use App\Models\Berita;
use App\Models\Donasi;
use App\Models\Image;
use App\Models\Kategori_berita;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class BeritaAdmin extends Component
{
    use WithPagination, WithFileUploads;

    public $search = '';
    public $isOpen = false;
    public $isDeleteOpen = false;
    public $beritaId = null;

    public $judul, $isi, $status, $kategori_berita_id, $donasi_id, $image, $deleteId, $persentase;

    protected $rules = [
        'judul' => 'required|string|max:255',
        'isi' => 'required|string',
        'status' => 'required|in:active,inactive',
        'kategori_berita_id' => 'required|exists:kategori_berita,id',
        'donasi_id' => 'nullable|exists:donasi,id',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'persentase' => 'nullable|numeric|min:0|max:100',
    ];

    public function render()
    {
        $kategori_beritas = Kategori_berita::all();
        $donasi = Donasi::where('status', 'active')->get();

        $query = Berita::with(['image', 'kategori_berita'])
            ->where('judul', 'like', '%' . $this->search . '%');

        if (Auth::user()->role == 'affiliator') {
            $query->where('created_by', Auth::user()->id);
        }

        $beritas = $query->latest()->paginate(10);

        return view('livewire.berita-admin', compact('beritas', 'kategori_beritas', 'donasi'));
    }

    public function openCreateModal()
    {
        $this->resetInput();
        if (Auth::user()->role === 'affiliator') {
            $this->status = 'inactive'; // langsung set di backend
        }
        $this->isOpen = true;
    }

    public function openEditModal($id)
    {
        $berita = Berita::with('image')->findOrFail($id);
        $this->beritaId = $berita->id;
        $this->judul = $berita->judul;
        $this->isi = $berita->isi;
        $this->status = $berita->status;
        $this->kategori_berita_id = $berita->kategori_berita_id;
        $this->donasi_id = $berita->donasi_id;
        $this->persentase = $berita->persentase;
        $this->isOpen = true;
    }


    public function closeModal()
    {
        $this->resetInput();
        $this->isOpen = false;
    }

    private function resetInput()
    {
        $this->reset(['beritaId', 'judul', 'isi', 'status', 'kategori_berita_id', 'donasi_id', 'image', 'persentase']);
        $this->resetErrorBag();
        $this->resetValidation();
    }


    public function store()
    {
        $validatedData = $this->validate();

        // Upload atau ganti gambar
        if ($this->image) {
            // Jika edit, hapus image lama
            if ($this->beritaId) {
                $old = Berita::with('image')->find($this->beritaId);
                if ($old && $old->image) {
                    Storage::disk('public')->delete($old->image->file_path);
                    $old->image->delete();
                }
            }

            $filePath = $this->image->store('images', 'public');
            $image = Image::create([
                'file_path' => $filePath,
                'file_name' => $this->image->getClientOriginalName(),
                'file_size' => $this->image->getSize(),
                'mime_type' => $this->image->getMimeType(),
            ]);

            $validatedData['images_id'] = $image->id;
        }

        // Jika user affiliator, pastikan persentase null
        if (Auth::user()->role == 'affiliator') {
            $validatedData['persentase'] = 0;
        }

        // --- Bedakan antara create dan update ---
        if ($this->beritaId) {
            // Update (tanpa ubah created_by)
            $berita = Berita::findOrFail($this->beritaId);
            $berita->update($validatedData);
        } else {
            // Create baru
            $validatedData['created_by'] = Auth::id();
            Berita::create($validatedData);
        }

        session()->flash('success', $this->beritaId ? 'Berita berhasil diperbarui!' : 'Berita berhasil ditambahkan!');
        $this->closeModal();
    }



    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $this->isDeleteOpen = true;
    }

    public function delete()
    {
        $berita = Berita::with('image')->findOrFail($this->deleteId);

        if ($berita->image) {
            Storage::disk('public')->delete($berita->image->file_path);
            $berita->image->delete();
        }

        $berita->delete();
        session()->flash('success', 'Berita berhasil dihapus!');
        $this->isDeleteOpen = false;
    }
}
