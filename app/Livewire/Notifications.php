<?php

namespace App\Livewire;

use Livewire\Component;

class Notifications extends Component
{
    public function render()
    {
        $notifications = auth()->user()->notifications()->paginate();

        return view('livewire.notifications', compact('notifications'));
    }
}
