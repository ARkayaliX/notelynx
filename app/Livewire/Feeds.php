<?php

namespace App\Livewire;

use App\ArticleStatus;
use App\Models\Article;
use App\MuteStatus;
use App\VoteStatus;
use Illuminate\Pagination\Cursor;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Feeds extends Component
{
    public $nextCursor;
    public bool $hasMorePages = false, $hasPages = false;
    public array $articles = [];
    public int $total = 0;
    public string $s = '';
    public int $sort = -1;

    public function mount()
    {
        $total = $this->totalArticles();

        $this->total = $total;

        if ($total) {
            $this->load();
        }
    }

    private function totalArticles()
    {
        return Article::query()
            ->where('status', ArticleStatus::Published)
            ->where('articles.title', 'like', "%$this->s%")
            ->count();
    }

    private function changes()
    {
        $this->reset([
            'articles',
            'nextCursor',
            'hasMorePages'
        ]);
        $total = $this->totalArticles();

        $this->total = $total;

        if (!$total) {
            return;
        }

        $this->load();
    }

    public function updatedSort()
    {
        $this->changes();
    }

    public function search()
    {
        $this->changes();
    }

    public function load()
    {
        if ($this->hasMorePages != null && !$this->hasMorePages) {
            return;
        }

        $sort = [
            ['id', 'desc'], // Latest
            ['id', 'asc'], // Oldest
            ['votes_sum_support_amount', 'desc'], // High support amount to low
            ['votes_count', 'desc']
        ];


        $records = Article::query()
            ->where('articles.status', ArticleStatus::Published)
            ->withSum('votes', 'support_amount')
            ->withCount(['votes' => function($q) {
                $q->where('status', VoteStatus::Upvote);
            }])
            ->where('articles.title', 'like', "%$this->s%")
            ->whereDoesntHave('author.muted', function($q) {
                $q->where([
                    'muter_id' => auth()->id(),
                    'status' => MuteStatus::Mute
                ]);
            })
            ->when(in_array($this->sort, array_keys($sort)), function($q) use($sort) {
                $q->orderBy($sort[$this->sort][0], $sort[$this->sort][1]);
            })
            ->cursorPaginate(15, ['*'], 'c', Cursor::fromEncoded($this->nextCursor));


        if (count($this->articles) >= 100) {
            $this->articles = array_slice($this->articles, 15);
        }

        $this->articles = array_merge($this->articles, $records->toArray()['data']);

        $this->hasPages = $records->hasPages();

        if ($this->hasMorePages = $records->hasMorePages()) {
            $this->nextCursor = $records->nextCursor()->encode();
        }
    }

    public function render()
    {
        return view('livewire.feeds');
    }
}
