<?php
namespace App\Livewire;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithPagination;

class UserAdminCrud extends Component
{
    use WithPagination;

    public $isOpen = false; // Modal untuk Create/Edit
    public $isDeleteOpen = false; // Modal untuk konfirmasi Delete
    public $search = ''; // Pencarian
    public $userId; // ID untuk Edit
    public $deleteId; // ID untuk Delete
    public $name, $email, $phone, $role, $password,$persentase_affiliator; // Input form

    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'phone' => 'nullable|string|max:15',
        'role' => 'required|in:admin,donatur,affiliator,masyarakat,operator ambulance',
        'password' => 'required',
        'persentase_affiliator' => 'nullable|integer',
    ];

    public function render()
    {
        $users = User::where('name', 'like', '%' . $this->search . '%')
            ->orWhere('email', 'like', '%' . $this->search . '%')
            ->orderBy('id', 'DESC')
            ->paginate(10);

        return view('livewire.user-admin-crud', compact('users'));
    }

    public function openCreateModal()
    {
        $this->resetInput();
        $this->isOpen = true; // Modal Create
    }

    public function openEditModal($id)
    {
        $user = User::findOrFail($id);
        $this->userId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->phone = $user->phone;
        $this->role = $user->role;
        $this->persentase_affiliator = $user->persentase_affiliator;
        $this->isOpen = true; // Modal Edit
    }

    public function closeModal()
    {
        $this->resetInput();
        $this->isOpen = false;
    }

    public function resetInput()
    {
        $this->userId = null;
        $this->name = '';
        $this->email = '';
        $this->phone = '';
        $this->role = '';
        $this->persentase_affiliator = '';
        $this->password = '';
    }

    public function store()
    {
        $rules = $this->rules;
        if ($this->userId) {
            $rules['email'] = 'required|email|unique:users,email,' . $this->userId;
        }

        $this->validate($rules);

        User::updateOrCreate(
            ['id' => $this->userId],
            [
                'name' => $this->name,
                'email' => $this->email,
                'phone' => $this->phone,
                'role' => $this->role,
                'persentase_affiliator' => $this->persentase_affiliator,
                'password' => Hash::make($this->password),
            ]
        );

        session()->flash('success', $this->userId ? 'User updated successfully!' : 'User created successfully!');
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
