<div>
    <div class="mb-4">
        <div class="row gy-3">
            <div class="col-md-6">
                <div class="input-group">
                    <x-input wire:keydown.enter="search" wire:keyup.backspace="search" wire:model="s" type="search"
                        placeholder="Search..." />
                    <button wire:click="search" class="input-group-text" role="button">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                            class="bi bi-search" viewBox="0 0 16 16">
                            <path
                                d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0" />
                        </svg>
                    </button>
                </div>
            </div>

            <div class="col-md-3">
                <select wire:model.change="sort" class="form-select">
                    <option value="-1">Sort By</option>
                    <option value="0">Latest</option>
                    <option value="1">Oldest</option>
                    <option value="2">Support</option>
                    <option value="3">Upvote</option>
                </select>
            </div>
        </div>
    </div>

    <div class="row gy-3">
        @forelse ($articles as $article)
            <a href="{{ route('article', $article['id']) }}" class="col-md-3 text-decoration-none" wire:navigate>
                <div class="card border-0 shadow-sm hover-opacity-100 hover-trans">
                    <svg width="100%" height="200" class="card-img-top border-2 border-bottom" alt="...">
                        <image
                            href="{{ $article['photo'] ? asset('storage/' . $article['photo']) : 'https://storage.googleapis.com/proudcity/mebanenc/uploads/2021/03/placeholder-image.png' }}"
                            width="100%" height="100%"></image>
                    </svg>

                    <div class="card-body">
                        <h3 class="text-center mb-3">{{ $article['title'] }}</h3>

                        <p class="text-muted">{!! Str::limit($article['content'], 30) !!}</p>

                        <div class="d-flex justify-content-center">
                            <div class="p-2 card bg-secondary bg-opacity-10 shadow-sm">
                                <span class="text-success fs-4">
                                    ${{ number_format($article['votes_sum_support_amount'] ?? 0, 2) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        @empty
            <div class="mt-5">
                <div class="d-md-flex d-grid justify-content-center">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <span class="text-muted">
                                {{ __('No articles found.') }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        @endforelse

        @if ($this->total)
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
                        {{ __('All articles have been loaded.') }}
                    </div>
                @endif
            @endif
        @endif
    </div>
</div>
