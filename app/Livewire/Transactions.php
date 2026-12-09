<?php

namespace App\Livewire;

use App\TransactionType;
use Livewire\Component;
use Livewire\WithPagination;

class Transactions extends Component
{
    use WithPagination;

    public int $type = 0;

    public function render()
    {
        $transactions = auth()->user()
            ->transactions()
            ->when($this->type, function($q) {
                $q->where('type', $this->type);
            })
            ->latest('id')
            ->paginate(15, ['*'], 'tran');

        return view('livewire.transactions', compact('transactions'));
    }
}
