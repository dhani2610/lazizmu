<?php

namespace App\Livewire;

use App\Models\Bank;
use App\Models\Donatur;
use App\Models\Transaksi;
use Livewire\Component;
use Livewire\WithPagination;

class TransaksiAdmin extends Component
{
    use WithPagination;
    public $search = '';
    public $isOpen = false;
    public $donatur_id, $donasi_id, $bank_id, $jumlah, $kode_unik, $total, $jumlah_transfer, $status, $transaksiId;
    protected $rules = [
        'jumlah_transfer' => 'required|numeric',
        'status' => 'required|in:success,pending,failed',
    ];
    public function searchData(){
        $this->resetPage();
    }
    public function render()
    {
        $query = Transaksi::with('donasi', 'bank', 'donatur');

        if (!empty($this->search)) {
            $query->where(function ($subQuery) {
                $subQuery->where('total', 'like', '%' . $this->search . '%')
                         ->orWhereHas('donatur', function ($nestedQuery) {
                             $nestedQuery->where('name', 'like', '%' . $this->search . '%');
                         });
            });
        }
        $transaksis = $query->orderBy('id', 'DESC')->paginate(10);
        return view('livewire.transaksi-admin', compact('transaksis'));
    }
    public function closeModal()
    {
        $this->isOpen = false;
        $this->resetInput();
    }
    public function openEditModal($id)
    {
        $this->isOpen = true;
        $transaksi = Transaksi::with('bank')
            ->findOrFail($id);
        $this->transaksiId = $transaksi->id;
        $this->donatur_id = $transaksi->donatur_id;
        $this->jumlah = $transaksi->jumlah;
        $this->total = $transaksi->total;
        $this->jumlah_transfer = $transaksi->jumlah_transfer;
        $this->status = $transaksi->status;
    }
    public function resetInput()
    {
        $this->jumlah_transfer = '';
    }
    public function store()
    {
        $rules = $this->rules;

        $this->validate($rules);

        Donatur::updateOrCreate([
            'id' => $this->donatur_id
        ], [
            'status' => $this->status,
        ]);
        Transaksi::updateOrCreate(
            ['id' => $this->transaksiId],
            [
                'jumlah_transfer' => $this->jumlah_transfer,
                'status' => $this->status,
            ]
        );
        session()->flash('success', $this->transaksiId ? 'User updated successfully!' : 'User created successfully!');
        $this->closeModal();
    }
}
