<x-app-layout>
    <x-slot name="header">
        
            {{ __('Wallet') }}
    </x-slot>

    <div class="px-3 py-3">
        <!-- Nav tabs -->
        <ul class="nav nav-tabs nav-fill" id="myTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button
                    wire:ignore.self
                    class="nav-link active"
                    id="deposit-tab"
                    data-bs-toggle="tab"
                    data-bs-target="#deposit"
                    type="button"
                    role="tab"
                    aria-controls="deposit"
                    aria-selected="true"
                >
                    Deposit
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button
                    wire:ignore.self
                    class="nav-link"
                    id="withdrawal-tab"
                    data-bs-toggle="tab"
                    data-bs-target="#withdrawal"
                    type="button"
                    role="tab"
                    aria-controls="withdrawal"
                    aria-selected="false"
                >
                    Withdrawal
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button
                    wire:ignore.self
                    class="nav-link"
                    id="transactions-tab"
                    data-bs-toggle="tab"
                    data-bs-target="#transactions"
                    type="button"
                    role="tab"
                    aria-controls="transactions"
                    aria-selected="false"
                >
                    Transactions Log
                </button>
            </li>
        </ul>
        
        <div class="tab-content">
  
            @livewire('deposit')

            @livewire('withdrawal')
            
            @livewire('transactions')
        </div>
        
    </div>
</x-app-layout>
