<div wire:ignore.self class="tab-pane" id="transactions" role="tabpanel" aria-labelledby="transactions-tab">
    <div class="px-md-3 py-4">

        <div class="mb-3">
            <select wire:model.live="type" class="form-select">
                <option value="">Select Type</option>
                @foreach (\App\TransactionType::cases() as $row)
                    <option value="{{ $row->value }}">{{ $row->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="d-table w-100" style="border-spacing: 0.25rem;">
            <div @class([
                'd-table-row bg-secondary bg-opacity-10 fw-bold',
                'd-flex justify-content-around' => !$transactions->count(),
            ])>
                <div class="d-table-cell p-2">Type</div>
                <div class="d-table-cell p-2">Description</div>
                <div class="d-table-cell p-2">Status</div>
            </div>
            @forelse ($transactions as $row)
                <div class="d-table-row bg-body">
                    <div class="d-table-cell p-2">
                        <span @class([
                            'badge',
                            'bg-primary' => $row->type == \App\TransactionType::Withdrawal,
                            'bg-success' => $row->type == \App\TransactionType::Deposit,
                        ])>
                            {{ $row->type->name }}
                        </span>
                    </div>
                    <div class="d-table-cell p-2 text-break">{{ $row->description }}</div>
                    <div class="d-table-cell p-2">
                        <span @class([
                            'badge',
                            'bg-secondary' => $row->status == \App\TransactionStatus::Pending,
                            'bg-primary' => $row->status == \App\TransactionStatus::Paid,
                            'bg-danger' => $row->status == \App\TransactionStatus::Declined,
                        ])>
                            {{ $row->status->name }}
                        </span>
                    </div>
                </div>
            @empty
                <div class="bg-white mt-1 text-center p-2 text-muted">
                    {{ __('No transactions found.') }}
                </div>
            @endforelse
        </div>

        <div class="mt-2">
            {{ $transactions->links() }}
        </div>
    </div>
</div>
