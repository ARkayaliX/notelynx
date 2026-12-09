<?php

namespace App\Livewire;

use App\VoteStatus;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;

class MyArticles extends Component
{
    use WithPagination;

    public function render()
    {
        $articles = auth()->user()->articles()
            ->withSum('votes as support_amount', 'support_amount')
            ->withCount(['votes' => function (Builder $q) {
                $q->where('status', VoteStatus::Upvote);
            }])
            ->paginate();

        return view('livewire.my-articles', compact('articles'));
    }
}
