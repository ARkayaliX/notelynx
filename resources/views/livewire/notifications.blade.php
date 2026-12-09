<div class="py-3">
    <div class="table-responsive-lg">
        <div class="d-table w-100" style="border-spacing: 0.25rem">
            <div class="d-table-row bg-secondary bg-opacity-10 fw-bold">
                <div class="d-table-cell p-2">#</div>
                <div class="d-table-cell p-2">Description</div>
                <div class="d-table-cell p-2">Date</div>
            </div>
            @forelse ($notifications as $row)
                <div class="d-table-row bg-body">
                    <div class="d-table-cell p-2">{{ $row->id }}</div>
                    <div class="d-table-cell p-2">{{ $row['data']['msg'] }}</div>
                    <div class="d-table-cell p-2">{{ $row->created_at->diffForHumans() }}</div>
                </div>
            @empty
                <div class="text-center text-muted">
                    {{ __('No notifications found.') }}
                </div>
            @endforelse
        </div>
    </div>

    <div class="mt-2">
        {{ $notifications->links() }}
    </div>
</div>