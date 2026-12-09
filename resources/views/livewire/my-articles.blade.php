<div>
    <div class="d-table w-100" style="border-spacing: 0.25rem">
        <div
            @class([
                'd-table-row bg-opacity-10 bg-secondary fw-bold',
                'd-flex justify-content-around' => !$articles->count()
            ])
        >
            <div class="d-table-cell p-2">Title</div>
            <div class="d-table-cell p-2">Upvotes</div>
            <div class="d-table-cell p-2">Support Amount</div>
            <div class="d-table-cell p-2" style="width: 0%">Status</div>
            <div class="d-table-cell p-2" style="width: 0%"></div>
        </div>
        @forelse ($articles as $article)
            <div class="d-table-row bg-white">
                <div class="d-table-cell p-2">{{ $article->title }}</div>
                <div class="d-table-cell p-2">{{ $article->votes_count }}</div>
                <div class="d-table-cell p-2">
                    <span class="text-success">
                        ${{ number_format($article->support_amount ?? 0, 2) }}
                    </span>
                </div>
                <div class="d-table-cell p-2">
                    <span
                        @class([
                            'badge',
                            'bg-primary' => $article->status == \App\ArticleStatus::Published,
                            'bg-warning' => $article->status == \App\ArticleStatus::Draft,
                            // 'bg-primary' => $article->status == \App\ArticleStatus::Published,
                        ])
                    >
                        {{ $article->status->name }}
                    </span>
                </div>
                <div class="d-table-cell p-2">
                    <a href="{{ route('edit-article', $article->id) }}" class="btn btn-dark text-uppercase">
                        {{ __('Edit') }}
                    </a>
                </div>
            </div>
        @empty
            <div class="text-center p-2 bg-white mt-1">
                {{ __('No articles found.') }}
            </div>
        @endforelse
    </div>

    <div class="mt-2">
        {{ $articles->links() }}
    </div>
</div>