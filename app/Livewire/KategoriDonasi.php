<?php

namespace App\Livewire;

use App\Models\Kategori_donasi;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithPagination;

class KategoriDonasi extends Component
{

    use WithPagination;

    public $search = '';
    public $isOpen = false;
    public $nama;
    public $kategoriDonasiId;
    public $deleteId;
    public $isDeleteOpen = false;

    protected $rules = [
        'nama' => 'required|string|max:255',
    ];

    public function render()
    {
        $kategori_donasi = Kategori_donasi::where('nama', 'like', '%' . $this->search . '%')
            ->orderBy('id', 'DESC')
            ->paginate(10);
        return view('livewire.kategori-donasi', compact('kategori_donasi'));
    }
    public function updatedSearch()
    {
        $this->resetPage();
    }
    public function openCreateModal()
    {
        $this->resetInput();
        $this->isOpen = true;
    }
    public function resetInput()
    {
        $this->nama = '';
    }
    public function closeModal()
    {
        $this->isOpen = false;
    }
    public function store()
    {
        $rules = $this->rules;

        $this->validate($rules);

        Kategori_donasi::updateOrCreate(
            ['id' => $this->kategoriDonasiId],
            [
                'nama' => $this->nama,
            ]
        );
        session()->flash('success', $this->kategoriDonasiId ? 'User updated successfully!' : 'User created successfully!');
        $this->closeModal();
    }
    public function openEditModal($id)
    {
        $kategori_donasi = Kategori_donasi::findOrFail($id);
        $this->kategoriDonasiId = $kategori_donasi->id;
        $this->nama = $kategori_donasi->nama;
        $this->isOpen = true;
    }
    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $this->isDeleteOpen = true;
    }
    public function delete(){
        Kategori_donasi::findOrFail($this->deleteId)->delete();
        session()->flash('success', 'User deleted successfully!');
        $this->isDeleteOpen = false;
    }
}
