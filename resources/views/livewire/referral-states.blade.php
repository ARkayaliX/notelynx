<div class="py-4">
    <div class="table-responsive-lg">
        <div class="d-table w-100" style="border-spacing: 0.25rem;">
            <div
                @class([
                    'd-table-row bg-secondary bg-opacity-10 fw-bold',
                    'd-flex justify-content-around' => !$referrals->count()
                ])
            >
                <div class="d-table-cell p-2">Referrals</div>
                <div class="d-table-cell p-2">Earnings</div>
                <div class="d-table-cell p-2">Date</div>
            </div>
            @forelse ($referrals as $row)
                <div class="d-table-row bg-body">
                    <div class="d-table-cell p-2">{{ $row->count }}</div>
                    <div class="d-table-cell p-2">
                        <span class="text-success">$0.00</span>
                    </div>
                    <div class="d-table-cell p-2">{{ $row->month }}</div>
                </div>
            @empty
                <div class="text-center text-muted p-2 bg-white mt-2 shadow-sm">
                    {{ __('No referrals found.') }}
                </div>
            @endforelse
        </div>
    </div>
</div>