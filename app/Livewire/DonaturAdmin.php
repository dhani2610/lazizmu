<?php

namespace App\Livewire;

use App\Models\Donatur;
use Livewire\Component;

class DonaturAdmin extends Component
{
    public $search;
    public function render()
    {
        $donaturs = Donatur::where('name', 'like', '%' . $this->search . '%')
            ->where('status', 'success')
            ->orderBy('id', 'DESC')
            ->paginate(10);
        return view('livewire.donatur-admin', compact('donaturs'));
    }
}
