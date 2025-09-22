<?php

namespace App\Livewire;

use App\Models\History;
use Livewire\Component;

class HistoryDonatur extends Component
{
    public function render()
    {
        $histories = History::with(['transaksi.donasi'])
            ->whereHas('transaksi', function ($query) {
                $query->where('status', 'success');
            })
            ->orderBy('id', 'DESC')
            ->paginate(50);
        return view('livewire.history-donatur', compact('histories'));
    }
}
