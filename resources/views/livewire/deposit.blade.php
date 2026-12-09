<div wire:ignore.self class="tab-pane active" id="deposit" role="tabpanel" aria-labelledby="deposit-tab">
    <div class="px-md-3 py-4">
        <div class="col-md-8 mx-auto">
            <div class="card border-0 shadow-sm rounded">
                <div class="card-body">
                    <div class="mb-4">
                        <h4>
                            {{ __('Make a Deposit') }}
                        </h4>
                    </div>

                    <form wire:submit="deposit">
                        <div class="mb-3">
                            <x-label for="">
                                {{ __('Deposit Type:') }}
                            </x-label>

                            <div class="bg-secondary bg-opacity-10 p-3 rounded">
                                <div class="d-md-flex d-grid gap-3">
                                    <input wire:model="method_id" type="radio" class="btn-check" name="deposit-type" id="paypal"
                                        autocomplete="off" checked>
                                    <label class="btn bg-white shadow-sm" for="paypal">
                                        <svg width="150" height="60">
                                            <image
                                                href="https://www.paypalobjects.com/digitalassets/c/website/logo/full-text/pp_fc_hl.svg"
                                                width="100%" height="100%"></image>
                                        </svg>
                                    </label>

                                    <input wire:model="method_id" type="radio" class="btn-check" name="deposit-type" id="stripe"
                                        autocomplete="off">
                                    <label class="btn bg-white shadow-sm" for="stripe">
                                        <svg width="150" height="60">
                                            <image
                                                href="https://upload.wikimedia.org/wikipedia/commons/thumb/b/ba/Stripe_Logo%2C_revised_2016.svg/768px-Stripe_Logo%2C_revised_2016.svg.png"
                                                width="100%" height="100%"></image>
                                        </svg>
                                    </label>
                                </div>
                            </div>

                            {{-- <select form id=""></select> --}}
                        </div>

                        <div class="mb-3">
                            <x-label for="amount">
                                {{ __('Amount:') }}
                            </x-label>
                            <x-input wire:model="amount" type="number" id="amount" step="0.01" min="0"
                                required />
                            <x-input-error for="amount" />
                        </div>

                        <div>
                            <x-button>
                                {{ __('Deposit') }}
                            </x-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
