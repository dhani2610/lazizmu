<?php

namespace App\Livewire;

use App\Models\Image;
use App\Models\Profil_lembaga;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class ProfileLembaga extends Component
{
    use  WithFileUploads;
    public $isOpen = false;
    public $isDeleteOpen = false;
    public $profileLembagaId, $logo, $title, $deskripsi, $alamat, $image, $images_id, $deleteId;
    protected $rules = [
        'title' => 'required',
        'deskripsi' => 'required',
        'alamat' => 'required',
        'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ];
    public function render()
    {
        $profiles = Profil_lembaga::with('image')->orderBy('id', 'DESC')
            ->paginate(10);
        return view('livewire.profile-lembaga', compact('profiles'));
    }
    public function openCreateModal()
    {
        $this->isOpen = true;
    }
    public function closeModal()
    {
        $this->isOpen = false;
    }
    public function store(){
        $validatedData = $this->validate();
        if ($this->image) {
            if ($this->profileLembagaId) {
                $profile_lembaga = Profil_lembaga::find($this->profileLembagaId);
                if ($profile_lembaga && $profile_lembaga->image) {
                    Storage::disk('public')->delete($profile_lembaga->image->file_path);

                    $profile_lembaga->image->delete();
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
        Profil_lembaga::updateOrCreate(
            ['id' => $this->profileLembagaId],
            $validatedData
        );
        session()->flash('success', $this->profileLembagaId ? 'profile lembaga updated successfully!' : 'lembaga created successfully!');
        $this->closeModal();
    }
    public function openEditModal($id){
        $this->isOpen = true;
        $profile_lembaga = Profil_lembaga::findOrFail($id);
        $this->profileLembagaId = $profile_lembaga->id;
        $this->title = $profile_lembaga->title;
        $this->deskripsi = $profile_lembaga->deskripsi;
        $this->alamat = $profile_lembaga->alamat;
    }
    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $this->isDeleteOpen = true;
    }
    public function delete()
    {
        $profile_lembaga = Profil_lembaga::findOrFail($this->deleteId);

        if ($profile_lembaga->image) {
            Storage::disk('public')->delete($profile_lembaga->image->file_path);
            $profile_lembaga->image->delete();
        }

        $profile_lembaga->delete();
        session()->flash('success', 'berita deleted successfully!');
        $this->isDeleteOpen = false;
    }
}
