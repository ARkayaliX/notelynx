<?php

namespace App\Livewire;

use Livewire\Component;

class Balance extends Component
{
    protected $listeners = [
        'balance' => '$refresh'
    ];

    public function render()
    {
        return view('livewire.balance');
    }
}
