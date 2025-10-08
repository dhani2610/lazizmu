<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;

class AffiliatorUserAdminCrud extends Component
{
    use WithPagination, WithFileUploads;

    public $isOpen = false, $isDeleteOpen = false;
    public $search = '', $userId, $deleteId;

    public $nik, $ktp, $foto_ktp, $existing_foto_ktp, $link_surat_lamaran;
    public $name, $email, $wa, $alamat, $bank, $nama_rekening, $no_rekening;
    public $status = 'pending', $type, $role = 'affiliator', $password, $persentase_affiliator;

    protected $rules = [
        'nik' => 'nullable|string|max:50',
        'ktp' => 'nullable|string|max:50',
        'foto_ktp' => 'nullable|image|max:2048',
        'link_surat_lamaran' => 'nullable|url|max:255',
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'wa' => 'nullable|string|max:20',
        'alamat' => 'nullable|string|max:255',
        'bank' => 'nullable|string|max:50',
        'nama_rekening' => 'nullable|string|max:100',
        'no_rekening' => 'nullable|string|max:50',
        'status' => 'required|in:pending,aktif,nonaktif',
        'type' => 'required|in:Sahabat Lazizmu Freelance,Freelance Sahabat Lazizmu dari Amil',
        'role' => 'required|in:admin,donatur,affiliator',
        'password' => 'required|min:6',
        'persentase_affiliator' => 'nullable|integer|min:0|max:100',
    ];

    public function render()
    {
        $users = User::where(function ($query) {
            $query->where('name', 'like', '%' . $this->search . '%')
                ->orWhere('email', 'like', '%' . $this->search . '%')
                ->orWhere('nik', 'like', '%' . $this->search . '%');
        })->where('role', 'affiliator')
            ->orderBy('id', 'DESC')
            ->paginate(10);

        return view('livewire.affiliator-user-admin-crud', compact('users'));
    }

    public function openCreateModal()
    {
        $this->resetInput();
        $this->isOpen = true;
    }

    public function openEditModal($id)
    {
        $user = User::findOrFail($id);
        $this->userId = $user->id;
        $this->nik = $user->nik;
        $this->ktp = $user->foto_ktp;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->wa = $user->wa;
        $this->alamat = $user->alamat;
        $this->bank = $user->bank;
        $this->nama_rekening = $user->nama_rekening;
        $this->no_rekening = $user->nomor_rekening;
        $this->status = $user->status;
        $this->type = $user->type;
        $this->role = $user->role;
        $this->persentase_affiliator = $user->persentase_affiliator;
        $this->existing_foto_ktp = $user->foto_ktp;
        $this->link_surat_lamaran = $user->link_surat_lamaran;
        $this->isOpen = true;
    }

    public function closeModal()
    {
        $this->resetInput();
        $this->isOpen = false;
    }

    private function resetInput()
    {
        $this->userId = null;
        $this->nik = $this->ktp = $this->foto_ktp = $this->existing_foto_ktp = $this->link_surat_lamaran = '';
        $this->name = $this->email = $this->wa = $this->alamat = $this->bank = '';
        $this->nama_rekening = $this->no_rekening = '';
        $this->status = 'pending';
        $this->type = '';
        $this->role = 'affiliator';
        $this->persentase_affiliator = '';
        $this->password = '';
    }

    public function store()
    {
        $rules = $this->rules;
        if ($this->userId) {
            $rules['email'] = 'required|email|unique:users,email,' . $this->userId;
            $rules['password'] = 'nullable|min:6';
        }

        $this->validate($rules);

        $data = [
            'nik' => $this->nik,
            'foto_ktp' => $this->ktp,
            'name' => $this->name,
            'email' => $this->email,
            'wa' => $this->wa,
            'alamat' => $this->alamat,
            'bank' => $this->bank,
            'nama_rekening' => $this->nama_rekening,
            'nomor_rekening' => $this->no_rekening,
            'status' => $this->status,
            'type' => $this->type,
            'role' => $this->role,
            'persentase_affiliator' => $this->persentase_affiliator,
            'link_surat_lamaran' => $this->link_surat_lamaran,
        ];

        if ($this->foto_ktp) {
            $path = $this->foto_ktp->store('ktp', 'public');
            $data['foto_ktp'] = $path;
        }

        if ($this->password) {
            $data['password'] = Hash::make($this->password);
        }

        User::updateOrCreate(['id' => $this->userId], $data);

        $this->dispatch('notify', $this->userId ? 'Affiliator berhasil diperbarui!' : 'Affiliator baru berhasil ditambahkan!');
        $this->closeModal();
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $this->isDeleteOpen = true;
    }

    public function delete()
    {
        User::findOrFail($this->deleteId)->delete();
        session()->flash('success', 'User deleted successfully!');
        $this->isDeleteOpen = false;
    }
}
