<?php

namespace App\Livewire;

use App\Models\Latar_belakang;
use Livewire\Component;

class LatarBelakang extends Component
{
    public $isOpen = false;
    public $isDeleteOpen = false;
    public $latarBelakangId, $deleteId, $title, $deskripsi;
    protected $rules = [
        'title' => 'required',
        'deskripsi' => 'required',
    ];
    public function render()
    {
        $latars = Latar_belakang::all();
        return view('livewire.latar-belakang', compact('latars'));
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
        $this->title = '';
        $this->deskripsi = '';
    }
    public function store()
    {
        $rules = $this->rules;

        $this->validate($rules);

        Latar_belakang::updateOrCreate(
            ['id' => $this->latarBelakangId],
            [
                'title' => $this->title,
                'deskripsi' => $this->deskripsi,
            ]
        );
        session()->flash('success', $this->latarBelakangId ? 'User updated successfully!' : 'User created successfully!');
        $this->closeModal();
    }
    public function openEditModal($id)
    {
        $LatarBelakang = Latar_belakang::findOrFail($id);
        $this->latarBelakangId = $LatarBelakang->id;
        $this->title = $LatarBelakang->title;
        $this->deskripsi = $LatarBelakang->deskripsi;
        $this->isOpen = true;
    }
    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $this->isDeleteOpen = true;
    }
    public function delete(){
        Latar_belakang::findOrFail($this->deleteId)->delete();
        session()->flash('success', 'User deleted successfully!');
        $this->isDeleteOpen = false;
    }
}
