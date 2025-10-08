<?php

namespace App\Livewire;

use App\Models\PencairanKomisi;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class PencairanKomisiAdmin extends Component
{
    use WithPagination, WithFileUploads;

    public $search = '';
    public $isOpen = false;
    public $isApproveModal = false;
    public $bukti_tf_pencairan, $pencairanId;
    public $nominal, $status, $affiliator_user_id;

    public function render()
    {
        $query = PencairanKomisi::with('affiliator');

        // Admin lihat semua, affiliator lihat punya sendiri
        if (Auth::user()->role === 'affiliator') {
            $query->where('affiliator_user_id', Auth::id());
        }

        $pencairans = $query->orderBy('id', 'DESC')->paginate(10);
        return view('livewire.pencairan-komisi-admin', compact('pencairans'));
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
        $this->isApproveModal = false;
    }

    public function resetInput()
    {
        $this->nominal = '';
        $this->bukti_tf_pencairan = null;
        $this->pencairanId = null;
    }

    public function store()
    {
        $this->validate([
            'nominal' => 'required|numeric|min:1000',
        ]);

        // Hitung saldo affiliator
        $saldoTotal = \App\Models\Transaksi::where('id_reff', Auth::id())->where('status','success')->get()->sum('komisi');
        $totalApproved = PencairanKomisi::where('affiliator_user_id', Auth::id())
                            ->where('status', 'approve')
                            ->sum('nominal');
        $saldoTersedia = $saldoTotal - $totalApproved;


        if ($this->nominal > $saldoTersedia) {
            session()->flash('error', 'Saldo tidak mencukupi. Maksimal pencairan Rp ' . number_format($saldoTersedia));
            return;
        }

        PencairanKomisi::create([
            'affiliator_user_id' => Auth::id(),
            'nominal' => $this->nominal,
            'status' => 'pending',
        ]);

        session()->flash('success', 'Pengajuan pencairan berhasil. Menunggu persetujuan admin.');
        $this->closeModal();
    }

    public function openApproveModal($id)
    {
        $this->pencairanId = $id;
        $this->isApproveModal = true;
    }

    public function approve()
    {
        $this->validate([
            'bukti_tf_pencairan' => 'required|image|max:2048',
        ]);

        $pencairan = PencairanKomisi::findOrFail($this->pencairanId);
        $filePath = $this->bukti_tf_pencairan->store('bukti_tf', 'public');

        $pencairan->update([
            'status' => 'approve',
            'bukti_tf_pencairan' => $filePath,
        ]);

        session()->flash('success', 'Pencairan disetujui & bukti transfer diunggah.');
        $this->closeModal();
    }
}
