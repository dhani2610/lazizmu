<?php

namespace App\Livewire;

use App\Models\Donasi;
use App\Models\Image;
use App\Models\Kategori_donasi;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class DonasiAdmin extends Component
{
    use WithPagination, WithFileUploads;
    public $search = '';
    public $isOpen = false;
    public $nama, $deskripsi, $target, $terkumpul, $status, $kategori_donasi_id, $images_id, $image;
    public $donasiId;
    public $deleteId;
    public $isDeleteOpen = false;

    protected $rules = [
        'nama' => 'required|string|max:255',
        'deskripsi' => 'required|string|max:1000',
        'target' => 'required|numeric|min:1',
        'terkumpul' => 'nullable|numeric|min:0',
        'kategori_donasi_id' => 'required|exists:kategori_donasi,id',
        'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
    ];
    public function render()
    {
        $kategoris = Kategori_donasi::all();
        $donasis = Donasi::with('image', 'kategori_donasi')
            ->where('nama', 'like', '%' . $this->search . '%')
            ->orderBy('id', 'DESC')
            ->paginate(10);
        return view('livewire.donasi-admin', compact('donasis', 'kategoris'));
    }

    public function openCreateModal()
    {

        $this->resetInput();
        $this->isOpen = true;
    }
    public function closeModal()
    {
        $this->resetInput();
        $this->isOpen = false;
    }
    public function resetInput()
    {
        $this->donasiId = null;
        $this->nama = '';
        $this->deskripsi = '';
        $this->target = '';
        $this->terkumpul = '';
        $this->status = 'active';
        $this->kategori_donasi_id = null;
        $this->images_id = null;
    }
    public function store()
    {
        $validatedData = $this->validate();

        if ($this->image) {
            if ($this->donasiId) {
                $donasi = Donasi::find($this->donasiId);
                if ($donasi && $donasi->image) {
                    // Hapus file fisik dari storage
                    Storage::disk('public')->delete($donasi->image->file_path);

                    // Hapus data gambar dari database
                    $donasi->image->delete();
                }
            }
            $filePath = $this->image->store('images', 'public');
            $fileName = $this->image->getClientOriginalName();
            $fileSize = $this->image->getSize();
            $mimeType = $this->image->getMimeType();

            $image = Image::create([
                'file_path' => $filePath,
                'file_name' => $fileName,
                'file_size' => $fileSize,
                'mime_type' => $mimeType,
            ]);

            $validatedData['images_id'] = $image->id;
        }
        Donasi::updateOrCreate(
            ['id' => $this->donasiId],
            $validatedData
        );

        session()->flash('success', $this->donasiId ? 'Donasi updated successfully!' : 'Donasi created successfully!');
        $this->closeModal();
    }
    public function openEditModal($id)
    {

        $donasis = Donasi::findOrFail($id);
        $this->donasiId = $donasis->id;
        $this->nama = $donasis->nama;
        $this->deskripsi = $donasis->deskripsi;
        $this->target = $donasis->target;
        $this->terkumpul = $donasis->terkumpul;
        $this->status = $donasis->status;
        $this->kategori_donasi_id = $donasis->kategori_donasi_id;
        $this->isOpen = true;
    }
    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $this->isDeleteOpen = true;
    }
    public function delete()
    {
        $donasi = Donasi::findOrFail($this->deleteId);

        // Cek jika donasi memiliki gambar
        if ($donasi->image) {
            // Hapus file gambar dari storage
            Storage::disk('public')->delete($donasi->image->file_path);

            // Hapus data gambar dari tabel images
            $donasi->image->delete();
        }

        // Hapus data donasi
        $donasi->delete();

        session()->flash('success', 'Donasi deleted successfully!');
        $this->isDeleteOpen = false;
    }
}
