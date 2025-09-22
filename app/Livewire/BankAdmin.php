<?php

namespace App\Livewire;

use App\Models\Bank;
use App\Models\Image;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class BankAdmin extends Component
{
    use WithPagination, WithFileUploads;
    public $search = '';
    public $isOpen = false;
    public $isDeleteOpen = false;
    public $nama_bank, $nomor_rekening, $nama_pemilik_rekening, $cabang, $images_id, $bankId, $image, $deleteId;
    public $rules = [
        'nama_bank' => 'required|string|max:255',
        'nomor_rekening' => 'required|numeric|digits_between:10,20',
        'nama_pemilik_rekening' => 'required|string|max:255',
        'cabang' => 'required|string|max:255',
        'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ];
    public function render()
    {
        $banks = Bank::where('nama_bank', 'like', '%' . $this->search . '%')
            ->orderBy('id', 'DESC')
            ->paginate(10);
        return view('livewire.bank-admin', compact('banks'));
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
        $this->nama_bank = '';
        $this->nomor_rekening = '';
        $this->nama_pemilik_rekening = '';
        $this->cabang = '';
    }
    public function store()
    {
        $validatedData = $this->validate();

        if ($this->image) {
            if ($this->bankId) {
                $bank = Bank::find($this->bankId);
                if ($bank && $bank->image) {
                    Storage::disk('public')->delete($bank->image->file_path);

                    $bank->image->delete();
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
        Bank::updateOrCreate(
            ['id' => $this->bankId],
            $validatedData
        );

        session()->flash('success', $this->bankId ? 'Donasi updated successfully!' : 'Donasi created successfully!');
        $this->closeModal();
    }
    public function openEditModal($id)
    {
        $bank = Bank::findOrFail($id);
        $this->bankId = $bank->id;
        $this->nama_bank = $bank->nama_bank;
        $this->nomor_rekening = $bank->nomor_rekening;
        $this->nama_pemilik_rekening = $bank->nama_pemilik_rekening;
        $this->cabang = $bank->cabang;
        $this->isOpen = true;
    }
    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $this->isDeleteOpen = true;
    }
    public function delete()
    {
        $bank = Bank::findOrFail($this->deleteId);

        if ($bank->image) {
            Storage::disk('public')->delete($bank->image->file_path);
            $bank->image->delete();
        }

        $bank->delete();
        session()->flash('success', 'bank deleted successfully!');
        $this->isDeleteOpen = false;
    }
}
