<?php

namespace App\Livewire;

use App\Models\Image;
use App\Models\Struktur_organisasi;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class StrukturOrganisasi extends Component
{
    use WithFileUploads;
    public $isOpen = false;
    public $isDeleteOpen = false;
    public $images_id;
    public $strukturOrganisasiId, $deleteId, $image;
    public $rules = [
        'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
    ];
    public function render()
    {
        $strukturs = Struktur_organisasi::with('image')->get();
        return view('livewire.struktur-organisasi', compact('strukturs'));
    }
    public function openCreateModal()
    {
        $this->isOpen = true;
    }
    public function closeModal()
    {
        $this->isOpen = false;
    }
    public function store()
    {
        
        $validatedData = $this->validate();
        if ($this->image) {
            if ($this->strukturOrganisasiId) {
                $struktur = Struktur_organisasi::find($this->strukturOrganisasiId);
                if ($struktur && $struktur->image) {
                    Storage::disk('public')->delete($struktur->image->file_path);

                    $struktur->image->delete();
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
        Struktur_organisasi::updateOrCreate(
            ['id' => $this->strukturOrganisasiId],
            $validatedData
        );

        session()->flash('success', $this->strukturOrganisasiId ? 'struktur updated successfully!' : 'Donasi created successfully!');
        $this->closeModal();
    }
    public function openEditModal($id){
        $strukturs = Struktur_organisasi::findOrFail($id);
        $this->strukturOrganisasiId = $strukturs->id;
        $this->isOpen = true;
    }
    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $this->isDeleteOpen = true;
    }
    public function delete(){
        $struktur = Struktur_organisasi::findOrFail($this->deleteId);

        if ($struktur->image) {
            Storage::disk('public')->delete($struktur->image->file_path);
            $struktur->image->delete();
        }

        $struktur->delete();
        session()->flash('success', 'bank deleted successfully!');
        $this->isDeleteOpen = false;
    }
}
