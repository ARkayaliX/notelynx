<x-app-layout>
    <x-slot name="header">

        {{ __('Referral') }}
    </x-slot>

    <div class="px-md-3 py-3">
        <!-- Nav tabs -->
        <ul class="nav nav-pills nav-fill" id="myTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="referral-tab" data-bs-toggle="tab" data-bs-target="#referral"
                    type="button" role="tab" aria-controls="referral" aria-selected="true">
                    Referral Link
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="referral-stats-tab" data-bs-toggle="tab" data-bs-target="#referral-stats"
                    type="button" role="tab" aria-controls="referral-stats" aria-selected="false">
                    Referral Statistics
                </button>
            </li>
        </ul>

        <!-- Tab panes -->
        <div class="tab-content">
            <div class="tab-pane active" id="referral" role="tabpanel" aria-labelledby="referral-tab">
                <div class="px-md-3 py-3 col-md-8 mx-auto">
                    <div class="card border-0 shadow-sm rounded">
                        <div class="card-body">
                            <div class="col-lg-8 mx-auto">
                                <span class="fw-bold">Referral Link:</span>

                                <div class="input-group mb-4">
                                    <!-- Input Field -->
                                    <x-input value="{{ config('app.url') . '/@' . Auth::user()->nickname }}"
                                        id="ref_li" readonly />

                                    <!-- Copy Button with Alpine.js -->
                                    <span x-data="{
                                        copyToClipboard() {
                                                let ref = document.getElementById('ref_li');
                                    
                                                // Select text
                                                ref.select();
                                                ref.setSelectionRange(0, 99999); // For mobile devices
                                    
                                                // Attempt to use the Clipboard API
                                                if (navigator.clipboard && navigator.clipboard.writeText) {
                                                    navigator.clipboard.writeText(ref.value)
                                                        .then(() => {
                                                            this.showTooltip('Copied');
                                                        })
                                                        .catch(() => {
                                                            this.showTooltip('Failed to copy');
                                                        });
                                                } else {
                                                    // Fallback for unsupported browsers
                                                    try {
                                                        document.execCommand('copy');
                                                        this.showTooltip('Copied');
                                                    } catch (err) {
                                                        this.showTooltip('Failed to copy');
                                                    }
                                                }
                                            },
                                            showTooltip(message) {
                                                let tooltip = bootstrap.Tooltip.getInstance($el);
                                                tooltip.setContent({ '.tooltip-inner': message });
                                    
                                                $el.addEventListener('mouseleave', () => {
                                                    tooltip.setContent({ '.tooltip-inner': 'Copy' });
                                                });
                                            }
                                    }" @click="copyToClipboard" data-bs-toggle="tooltip"
                                        data-bs-title="Copy" class="input-group-text" role="button" id="copy">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            fill="currentColor" class="bi bi-clipboard" viewBox="0 0 16 16">
                                            <path
                                                d="M4 1.5H3a2 2 0 0 0-2 2V14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V3.5a2 2 0 0 0-2-2h-1v1h1a1 1 0 0 1 1 1V14a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V3.5a1 1 0 0 1 1-1h1z" />
                                            <path
                                                d="M9.5 1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-3a.5.5 0 0 1-.5-.5v-1a.5.5 0 0 1 .5-.5zm-3-1A1.5 1.5 0 0 0 5 1.5v1A1.5 1.5 0 0 0 6.5 4h3A1.5 1.5 0 0 0 11 2.5v-1A1.5 1.5 0 0 0 9.5 0z" />
                                        </svg>
                                    </span>
                                </div>


                                <div class="d-md-flex justify-content-center text-center">
                                    <div class="card bg-light shadow-sm p-3">
                                        <div class="mb-1">
                                            <span class="fw-bold">Total Referrals:</span>
                                            <span>{{ App\Models\User::where('referrer_id', Auth::id())->count() }}</span>
                                        </div>

                                        <hr class="my-1">

                                        <div>
                                            <span class="fw-bold">Total Earnings:</span>
                                            <span class="text-success">0</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane" id="referral-stats" role="tabpanel" aria-labelledby="referral-stats-tab">
                @livewire('referral-states')
            </div>
        </div>

    </div>
</x-app-layout>
