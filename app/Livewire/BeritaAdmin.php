<?php

namespace App\Livewire;

use App\Models\Berita;
use App\Models\Image;
use App\Models\Kategori_berita;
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
    public $beritaId, $judul, $isi, $status, $kategori_berita_id, $image, $deleteId;
    protected $rules = [
        'judul' => 'required|string|max:255',
        'isi' => 'required|string',
        'status' => 'required|in:active,inactive',
        'kategori_berita_id' => 'required|exists:kategori_berita,id',
        'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
    ];
    public function render()
    {
        $kategori_beritas = Kategori_berita::all();
        $beritas = Berita::where('judul', 'like', '%' . $this->search . '%')
            ->orderBy('id', 'DESC')
            ->paginate(10);
        return view('livewire.berita-admin', compact('beritas', 'kategori_beritas'));
    }
    public function openCreateModal()
    {
        $this->resetInput();
        $this->isOpen = true;
        // $this->emit('editorReady');
    }
    public function closeModal()
    {
        $this->resetInput();
        $this->isOpen = false;
    }
    public function resetInput()
    {
        $this->judul = '';
        $this->isi = '';
        $this->status = '';
        $this->kategori_berita_id = '';
    }
    public function store()
    {
        
        $validatedData = $this->validate();
        if ($this->image) {
            if ($this->beritaId) {
                $berita = Berita::find($this->beritaId);
                if ($berita && $berita->image) {
                    Storage::disk('public')->delete($berita->image->file_path);

                    $berita->image->delete();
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
        Berita::updateOrCreate(
            ['id' => $this->beritaId],
            $validatedData
        );

        session()->flash('success', $this->beritaId ? 'Donasi updated successfully!' : 'Donasi created successfully!');
        $this->closeModal();
    }
    public function openEditModal($id)
    {
        $berita = Berita::findOrFail($id);
        $this->beritaId = $berita->id;
        $this->judul = $berita->judul;
        $this->isi = $berita->isi;
        $this->status = $berita->status;
        $this->kategori_berita_id = $berita->kategori_berita_id;
        $this->isOpen = true;
    }
    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $this->isDeleteOpen = true;
    }
    public function delete()
    {
        $berita = Berita::findOrFail($this->deleteId);

        if ($berita->image) {
            Storage::disk('public')->delete($berita->image->file_path);
            $berita->image->delete();
        }

        $berita->delete();
        session()->flash('success', 'berita deleted successfully!');
        $this->isDeleteOpen = false;
    }
}
