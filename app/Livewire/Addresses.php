<?php

namespace App\Livewire;

use Livewire\Component;

class Addresses extends Component
{
    public array $addresses = [];
    private $numOfMethods = 2;

    public function mount()
    {
        $q = auth()->user()->addresses;

        if ($q) {
            $this->addresses = $q->addresses;
        }
    }

    public function save()
    {
        $r = $this->validate([
            'addresses' => 'required|array|max:' . $this->numOfMethods,
            'addresses.*' => 'required|string|max:255'
        ]);

        // dd(json_encode($r));

        auth()->user()->addresses()->upsert(
            ['addresses' => json_encode($r['addresses'])],
            ['user_id'],
            ['addresses']
        );

        $this->dispatch('swal', details: [
            'title' => 'Success!',
            'text' => 'Addresses has been saved',
            'icon' => 'success'
        ]);
    }

    public function render()
    {
        return view('livewire.addresses');
    }
}
