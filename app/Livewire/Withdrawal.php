<?php

namespace App\Livewire;

use App\PaymentMethods;
use App\TransactionStatus;
use App\TransactionType;
use App\WithdrawalStatus;
use Illuminate\Validation\Rules\Enum;
use Livewire\Component;

class Withdrawal extends Component
{
    public $method_id, $address, $amount;
    
    public function mount()
    {
        $q = auth()->user()->addresses;

        if ($q) {
            $this->address = $q->addresses['paypal'];
        }

        $this->method_id = PaymentMethods::PayPal;
    }

    protected function rules()
    {
        return [
            'method_id' => ['required', new Enum(PaymentMethods::class)],
            'amount' => 'required|numeric|min:5.00|decimal:0,2|lte:' . auth()->user()->balance
        ];
    }

    public function withdrawal()
    {
        // Validate Data.
        $r = $this->validate();
        $r['status'] = WithdrawalStatus::Pending;

        // Create New Withdrawal Data.
        $u = auth()->user();
        $u->withdrawals()->create($r);
        $u->decrement('balance', $this->amount);
        $u->transactions()->create([
            'type' => TransactionType::Withdrawal,
            'description' => 'Withdrawal request of $' . $this->amount,
            'status' => TransactionStatus::Pending,
        ]);

        // Feedback Operations.

        $this->dispatch('balance');

        $this->dispatch('swal', details: [
            'title' => 'success!',
            'text' => 'Withdrawal has been sent',
            'icon' => 'success'
        ]);
    }

    public function render()
    {
        return view('livewire.withdrawal');
    }
}
