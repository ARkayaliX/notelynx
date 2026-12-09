<div>
    <div class="d-md-flex d-grid justify-content-center mb-4">
        <x-button wire:click="show" wire:loading.attr="disabled">
            {{ __('Create New Ticket') }}
        </x-button>
    </div>

    <div class="table-responsive-lg">
        <div class="d-table w-100" style="border-spacing: 0.25rem">
            <div @class([
                'd-table-row bg-secondary bg-opacity-10 fw-bold',
                'd-flex justify-content-around' => !$tickets->count(),
            ])>
                <div class="d-table-cell p-2">#</div>
                <div class="d-table-cell p-2">{{ __('Reason') }}</div>
                <div class="d-table-cell p-2">{{ __('Subject') }}</div>
                <div class="d-table-cell p-2">{{ __('Status') }}</div>
            </div>
            @forelse ($tickets as $ticket)
                <div wire:click.prevent="showTicket({{ $ticket->id }})" class="d-table-row row-design bg-white" role="button">
                    <div class="d-table-cell p-2">{{ $ticket->id }}</div>
                    <div class="d-table-cell p-2">
                        <span
                            @class([
                                'badge',
                                'bg-success bg-opacity-75' => $ticket->reason_id == \App\TicketReason::Report_a_bug,
                                'bg-warning bg-opacity-75' => $ticket->reason_id == \App\TicketReason::Report_a_violation,
                                'bg-primary bg-opacity-75' => $ticket->reason_id == \App\TicketReason::Suggestion,
                                'bg-danger bg-opacity-75' => $ticket->reason_id == \App\TicketReason::Advertisement,
                            ])
                        >
                            {{ str_replace('_', ' ', $ticket->reason_id->name) }}
                        </span>
                    </div>
                    <div class="d-table-cell p-2">{{ $ticket->subject }}</div>
                    <div class="d-table-cell p-2">
                        <span @class([
                            'badge',
                            'bg-primary' => $ticket->status == \App\TicketStatus::Open,
                            'bg-danger' => $ticket->status == \App\TicketStatus::Closed,
                            'bg-warning' => $ticket->status == \App\TicketStatus::Answered,
                        ])>
                            {{ $ticket->status->name }}
                        </span>
                    </div>
                </div>
            @empty
                <div class="text-center p-2 text-muted mt-2 bg-white shadow-sm">
                    {{ __('No tickets found.') }}
                </div>
            @endforelse
        </div>
    </div>

    <x-modal wire:model="supportModal" id="supportModal">
        <div class="modal-header">
            {{ $this->ticketId ? __('Edit Ticket #' . $this->ticketId) : __('Create New Ticket') }}
        </div>
        <form wire:submit="{{ $this->ticketId ? 'edit' : 'create' }}">
            <div class="modal-body">
                <div class="mb-3">
                    <x-label for="reason_id">
                        {{ __('Reason') }}
                    </x-label>
                    <select @class(['form-select', 'is-invalid' => $errors->has('reason_id')]) wire:model="reason_id" id="reason_id">
                        @foreach (\App\TicketReason::cases() as $row)
                            <option value="{{ $row->value }}">{{ str_replace('_', ' ', $row->name) }}</option>
                        @endforeach
                    </select>
                    <x-input-error for="reason_id" />
                </div>

                <div class="mb-3">
                    <x-label>
                        {{ __('Subject') }}
                    </x-label>
                    <x-input @class(['is-invalid' => $errors->has('subject')]) wire:model="subject" id="subject" required />
                    <x-input-error for="subject" />
                </div>

                <x-label for="description">
                    {{ __('Description') }}
                </x-label>
                <textarea @class(['form-control', 'is-invalid' => $errors->has('description')]) wire:model="description" id="description" rows="5"></textarea>
                <x-input-error for="description" />
            </div>

            <div class="modal-footer justify-content-md-between">
                <div>
                    <x-danger-button x-data="{
                        o() {
                            var con = confirm('Are you sure?');

                            if (con) {
                                $wire.call('delete');
                            }
                        }
                    }" @click="o">
                        {{ __('Delete') }}
                    </x-danger-button>
                </div>

                <div>
                    <x-secondary-button data-bs-dismiss="modal">
                        {{ __('Cancel') }}
                    </x-secondary-button>
    
                    <x-button>
                        {{ $this->ticketId ? __('Edit') : __('Create') }}
                    </x-button>
                </div>
            </div>
        </form>
    </x-modal>
</div>
