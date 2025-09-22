<?php

namespace App\Livewire;

use App\Models\Visi_misi;
use Livewire\Component;

class VisiMisi extends Component
{
    public $isOpen = false, $isDeleteOpen = false;
    public $visi, $misi, $visiMisiId, $deleteId;
    public $rules = [
        'visi' => 'required',
        'misi' => 'required',
    ];
    public function setVisi($value)
    {
        $this->visi = $value;
    }

    public function setMisi($value)
    {
        $this->misi = $value;
    }
    public function render()
    {
        $visi_misis = Visi_misi::orderBy('id', 'DESC')
            ->paginate(10);
        return view('livewire.visi-misi', compact('visi_misis'));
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
        $rules = $this->rules;

        $this->validate($rules);
        Visi_misi::updateOrCreate(
            ['id' => $this->visiMisiId],
            [
                'visi' => $this->visi,
                'misi' => $this->misi,
            ]
        );
        session()->flash('success', $this->visiMisiId ? 'User updated successfully!' : 'User created successfully!');
        $this->closeModal();
    }
    public function openEditModal($id)
    {
        $this->isOpen = true;
        $visi_misi = Visi_misi::findOrFail($id);
        $this->visiMisiId = $visi_misi->id;
        $this->visi = $visi_misi->visi;
        $this->misi = $visi_misi->misi;
    }
    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $this->isDeleteOpen = true;
    }
    public function delete()
    {
        Visi_misi::findOrFail($this->deleteId)->delete();
        session()->flash('success', 'User deleted successfully!');
        $this->isDeleteOpen = false;
    }
}
