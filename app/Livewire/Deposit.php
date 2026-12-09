<?php

namespace App\Livewire;

use App\PaymentMethods;
use App\TransactionStatus;
use App\TransactionType;
use Illuminate\Validation\Rules\Enum;
use Livewire\Component;

class Deposit extends Component
{
    public $amount = 5;

    protected function rules()
    {
        return [
            'method_id' => ['required', new Enum(PaymentMethods::class)],
            'amount' => 'required|numeric|decimal:0,2|min:5'
        ];
    }

    public function deposit()
    {
        $this->validate();

        auth()->user()->deposits()->create();
        auth()->user()->transactions()->create([
            'type' => TransactionType::Deposit,
            'description' => 'Deposit request of $' . $this->amount,
            'status' => TransactionStatus::Pending
        ]);

        // API Payment Services

        // Redirect to the payment page.
    }

    public function render()
    {
        return view('livewire.deposit');
    }
}
