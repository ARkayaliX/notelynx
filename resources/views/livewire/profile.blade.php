<div class="row gy-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm text-center mb-4">
            <div class="card-body">
                <img class="rounded-circle border border-2 mb-3" width="150px" height="150px"
                    src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}'s photo">

                <div class="text-center mb-3">
                    <div class="mb-2">
                        <span>{{ $user->name }} ({{ '@' . $user->nickname }})</span>

                        @if ($user->nickname == 'admin')
                            <span data-bs-toggle="tooltip" data-bs-title="{{ __('Admin') }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    fill="currentColor" class="bi bi-shield-fill-check" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd"
                                        d="M8 0c-.69 0-1.843.265-2.928.56-1.11.3-2.229.655-2.887.87a1.54 1.54 0 0 0-1.044 1.262c-.596 4.477.787 7.795 2.465 9.99a11.8 11.8 0 0 0 2.517 2.453c.386.273.744.482 1.048.625.28.132.581.24.829.24s.548-.108.829-.24a7 7 0 0 0 1.048-.625 11.8 11.8 0 0 0 2.517-2.453c1.678-2.195 3.061-5.513 2.465-9.99a1.54 1.54 0 0 0-1.044-1.263 63 63 0 0 0-2.887-.87C9.843.266 8.69 0 8 0m2.146 5.146a.5.5 0 0 1 .708.708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7.5 7.793z" />
                                </svg>
                            </span>
                        @endif
                    </div>

                    @if ($user->id != Auth::id())
                        <div class="d-md-flex d-grid gap-2 justify-content-center">
                            <button @class([
                                'btn text-uppercase',
                                'btn-primary' => !$follow_status,
                                'btn-warning' => $follow_status,
                            ])
                                wire:click="{{ $follow_status ? 'unfollow' : 'follow' }}" wire:loading.attr="disabled">
                                {{ $follow_status ? __('UnFollow') : __('Follow') }}
                            </button>

                            <button @class([
                                'btn text-uppercase',
                                'btn-danger' => !$mute_status,
                                'bg-secondary' => $mute_status,
                            ]) x-data="{
                                con(fun) {
                                    var con = confirm('Are you sure?');
                            
                                    if (con) { $wire.call(fun) }
                                }
                            }"
                                @click="con({{ $mute_status ? "'unmute'" : "'mute'" }})" wire:loading.attr="disabled">
                                {{ $mute_status ? __('Unmute') : __('Mute') }}
                            </button>
                        </div>
                    @endif
                </div>

                <div class="row gy-2">
                    <div class="col-md-6">
                        <div class="card border-0 bg-light shadow-sm">
                            <div class="card-body">
                                <h5>{{ $user->followers()->where('status', \App\FollowStatus::Follow)->count() }}</h5>
                                <div>
                                    {{ __('Followers') }}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 bg-light shadow-sm">
                            <div class="card-body">
                                <h5>{{ $user->followings()->where('status', \App\FollowStatus::Follow)->count() }}</h5>
                                <div>
                                    {{ __('Followings') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="mb-3">
                    <h4>{{ __('Profile Info') }}</h4>
                </div>

                <div class="row gy-3">
                    <div class="col-md-6">
                        <span class="fw-bold">{{ __('Total Articles:') }}</span>
                        <span>{{ $user_articles->total() }}</span>
                    </div>

                    <div class="col-md-6">
                        <span class="fw-bold">{{ __('Total Comments:') }}</span>
                        <span>{{ $user->comments()->count() }}</span>
                    </div>

                    <div class="col-md-6">
                        <span class="fw-bold">{{ __('Created At:') }}</span>
                        <span>{{ $user->created_at->diffForHumans() }}</span>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <span class="fw-bold">
                                {{ __('Last Seen:') }}
                            </span>

                            <span>{{ $user->last_login ? $user->last_login->diffForHumans() : '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8 mx-auto">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h4>{{ __('Articles') }}</h4>

                <div class="mt-4">
                    <div class="d-grid gap-3">
                        @forelse ($user_articles as $row)
                            <a href="{{ route('article', $row->id) }}"
                                class="card border-0 shadow-sm text-decoration-none hover-opacity-dark-25"
                                wire:navigate>

                                <svg width="100%" height="150" class="card-img-top border-2 border-bottom"
                                    alt="...">
                                    <image
                                        href="{{ asset('storage/' . $row->photo) ?? 'https://placeholder.co/200x200' }}"
                                        width="100%" height="100%"></image>
                                </svg>

                                <div class="card-body text-center">
                                    <h4>
                                        {{ $row->title }}
                                    </h4>

                                    <hr>

                                    <div class="text-muted small">{{ Str::limit(strip_tags($row->content), 50) }}</div>
                                </div>
                            </a>
                        @empty
                            <div class="text-center text-muted">
                                {{ __('No articles found.') }}
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="mt-2">
                    {{ $user_articles->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
