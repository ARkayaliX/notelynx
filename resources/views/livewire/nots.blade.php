<div class="dropdown">
    <ul wire:ignore.self class="navbar-nav" data-bs-toggle="dropdown" id="notDropdown">
        <x-nav-link x-data="{
            o() {
                $el.querySelector('.badge.bg-danger').innerHTML = '';
            }
        }" @click="o"
            wire:click="markRead"
            data-bs-toggle="tooltip" data-bs-title="Notifications" data-bs-placement="bottom"
            role="button">
            <span wire:ignore class="position-relative">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                    class="bi bi-bell" viewBox="0 0 16 16">
                    <path
                        d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2zM8 1.918l-.797.161A4.002 4.002 0 0 0 4 6c0 .628-.134 2.197-.459 3.742-.16.767-.376 1.566-.663 2.258h10.244c-.287-.692-.502-1.49-.663-2.258C12.134 8.197 12 6.628 12 6a4.002 4.002 0 0 0-3.203-3.92L8 1.917zM14.22 12c.223.447.481.801.78 1H1c.299-.199.557-.553.78-1C2.68 10.2 3 6.88 3 6c0-2.42 1.72-4.44 4.005-4.901a1 1 0 1 1 1.99 0A5.002 5.002 0 0 1 13 6c0 .88.32 4.2 1.22 6z" />
                </svg>

                @if ($unreadCount > 0)
                    <span class="badge bg-danger position-absolute top-0 start-50 translate-middle p-1 rounded-circle">
                        {{ $unreadCount > 99 ? '+99' : $unreadCount }}
                    </span>
                @endif
            </span>
        </x-nav-link>
    </ul>

    <div class="position-relative w-100">
        <div wire:ignore.self
            class="dropdown-menu dropdown-menu-md-end position-absolute shadow p-2 mob-not overflow-y-auto"
            style="max-height: 350px" aria-labelledby="notDropdown">

            <div class="dropdown-header fw-bold">
                {{ __('Notifications') }}
            </div>

            <div class="d-grid gap-2 p-2">
                @forelse ($notifications as $row)
                    <div class="card border-0 shadow-sm bg-light px-2 py-3">
                        <p class="mb-1">
                            {{ $row['data']['msg'] }}
                        </p>
                        <div class="text-end text-muted small">
                            {{ \Carbon\Carbon::parse($row['created_at'])->diffForHumans() }}
                        </div>
                    </div>
                @empty
                    <div class="text-muted text-center">
                        {{ __('No notifications found.') }}
                    </div>
                @endforelse
            </div>

            @if ($this->hasPages)
                @if ($this->hasMorePages)
                    <div x-intersect.margin.200px="$wire.load" class="text-center">
                        <span wire:loading wire:target="load">
                            <div class="spinner-border text-secondary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </span>
                    </div>
                @else
                    <div class="text-center text-muted">
                        {{ __('All notifications have been loaded.') }}
                    </div>
                @endif
            @endif

            <!-- View All Link -->
            <div class="dropdown-footer text-center mt-3">
                <a href="{{ route('notifications') }}" class="text-decoration-none text-primary">
                    {{ __('View All Notifications') }}
                </a>
            </div>
        </div>
    </div>
</div>
