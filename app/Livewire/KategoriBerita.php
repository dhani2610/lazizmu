<?php

namespace App\Livewire;

use App\Models\Kategori_berita;
use Livewire\Component;
use Livewire\WithPagination;

class KategoriBerita extends Component
{
    use WithPagination;
    public $search = '';
    public $isOpen = false;
    public $isDeleteOpen = false;
    public $nama;
    public $kategoriBeritaId, $deleteId;
    public $rules = [
        'nama' => 'required|string|max:255',
    ];
    public function render()
    {
        $kategori_beritas = Kategori_berita::where('nama', 'like', '%' . $this->search . '%')
            ->orderBy('id', 'DESC')
            ->paginate(10);
        return view('livewire.kategori-berita', compact('kategori_beritas'));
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
        $this->nama = '';
    }
    public function store()
    {
        $rules = $this->rules;

        $this->validate($rules);

        Kategori_berita::updateOrCreate(
            ['id' => $this->kategoriBeritaId],
            [
                'nama' => $this->nama,
            ]
        );
        session()->flash('success', $this->kategoriBeritaId ? 'User updated successfully!' : 'User created successfully!');
        $this->closeModal();
    }
    public function openEditModal($id)
    {
        $kategori_berita = Kategori_berita::findOrFail($id);
        $this->kategoriBeritaId = $kategori_berita->id;
        $this->nama = $kategori_berita->nama;
        $this->isOpen = true;
    }
    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $this->isDeleteOpen = true;
    }
    public function delete(){
        Kategori_berita::findOrFail($this->deleteId)->delete();
        session()->flash('success', 'User deleted successfully!');
        $this->isDeleteOpen = false;
    }
}
