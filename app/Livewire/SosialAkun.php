<?php

namespace App\Livewire;

use App\Models\Sosial_akun;
use Livewire\Component;

class SosialAkun extends Component
{
    public $search = '';
    public $isOpen = false;
    public $isDeleteOpen = false;
    public $phone, $whatsapp, $instagram, $facebook, $youtobe, $telegram, $email, $sosialId, $deleteId;
    public $rules = [
        'phone' => 'required',
        'whatsapp' => 'required',
        'instagram' => 'required',
        'facebook' => 'required',
        'youtobe' => 'required',
        'telegram' => 'required',
        'email' => 'required|email',
    ];
    public function render()
    {
        $sosials = Sosial_akun::orderBy('id', 'DESC')
            ->paginate(10);
        return view('livewire.sosial-akun', compact('sosials'));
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
        $this->phone = '';
        $this->whatsapp = '';
        $this->instagram = '';
        $this->facebook = '';
        $this->youtobe = '';
        $this->telegram = '';
        $this->email = '';
    }
    public function store()
    {
        $rules = $this->rules;
        $this->validate($rules);
        Sosial_akun::updateOrCreate(
            ['id' => $this->sosialId],
            [
                'phone' => $this->phone,
                'whatsapp' => $this->whatsapp,
                'instagram' => $this->instagram,
                'facebook' => $this->facebook,
                'youtobe' => $this->youtobe,
                'telegram' => $this->telegram,
                'email' => $this->email,
            ]
        );
        session()->flash('success', $this->sosialId ? 'User updated successfully!' : 'User created successfully!');
        $this->closeModal();
    }
    public function openEditModal($id){
        $sosial = Sosial_akun::findOrFail($id);
        $this->sosialId = $sosial->id;
        $this->phone = $sosial->phone;
        $this->whatsapp = $sosial->whatsapp;
        $this->instagram = $sosial->instagram;
        $this->facebook = $sosial->facebook;
        $this->youtobe = $sosial->youtobe;
        $this->telegram = $sosial->telegram;
        $this->email = $sosial->email;
        $this->isOpen = true;
    }
    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $this->isDeleteOpen = true;
    }
    public function delete(){
        Sosial_akun::findOrFail($this->deleteId)->delete();
        session()->flash('success', 'User deleted successfully!');
        $this->isDeleteOpen = false;
    }
}
