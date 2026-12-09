<div class="p-3">
    <div class="card border-0 shadow-sm rounded">
        <form wire:submit="save">
            <div class="card-body">
                <h5 class="mb-4">
                    {{ __('Payment Addresses') }}
                </h5>

                <div class="mb-3">
                    <x-label for="paypal">
                        {{ __('PayPal Address') }}
                    </x-label>
                    <x-input wire:model="addresses.paypal" id="paypal" />
                    <x-input-error for="addresses.paypal" />
                </div>

                <div class="mb-3">
                    <x-label for="stripe">
                        {{ __('Stripe Address') }}
                    </x-label>
                    <x-input wire:model="addresses.stripe" id="stripe" />
                    <x-input-error for="addresses.stripe" />
                </div>
            </div>

            <div class="card-footer">
                <x-button>
                    {{ __('Save') }}
                </x-button>
            </div>
        </form>
    </div>
</div>