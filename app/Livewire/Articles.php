<?php

namespace App\Livewire;

use App\Models\Article;
use App\Models\User;
use App\Models\Vote;
use App\Notifications\NewComment;
use App\Notifications\ReceiveSupport;
use App\VoteStatus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Livewire\Component;
use Livewire\WithPagination;

class Articles extends Component
{
    use WithPagination;

    public $articleId, $commentId;
    public bool $commentForm = false, $supportModal = false, $supportersList = false;
    public string $content;
    public float $amount = 0;
    public bool $is_visible = true;

    // private $COMMENT_RATE = 10;
    // private $COMMENT_REPLIES_RATE = 50;

    public function mount($id)
    {
        $this->articleId = $id;
    }

    public function postComment()
    {
        $this->validate([
            'content' => 'required|string|max:1500'
        ]);

        $article = Article::findOrFail($this->articleId);

        // Reply to comment ELSE create new one.
        if ($this->commentId) {
            $article->comments()->findOrFail($this->commentId)->replies()->create([
                'user_id' => auth()->id(),
                'content' => $this->content
            ]);
        } else {
            $article->comments()->create([
                'user_id' => auth()->id(),
                'content' => $this->content
            ]);
            
            if ($article->author->id != auth()->id()) {
                $article->author->notify(new NewComment(auth()->user()->nickname, $article->id));
            }
        }

        $this->commentId = 0;
        $this->content = '';

        $this->notify('Comment has been posted.');
    }

    public function sendSupport()
    {
        $this->validate([
            'amount' => 'required|numeric|min:0.01|lte:'. auth()->user()->balance,
            'is_visible' => 'required|boolean'
        ]);

        $article = Article::whereNot('user_id', auth()->id())->findOrFail($this->articleId);

        // Group support operations into one per user.

        $article->votes()->upsert(
            ['user_id' => auth()->id(), 'support_amount' => $this->amount, 'is_visible' => $this->is_visible],
            ['user_id', 'article_id'],
            ['support_amount' => DB::raw('support_amount + ' . $this->amount), 'is_visible' => $this->is_visible]
        );
        $article->author()->increment('balance', $this->amount);
        User::find(auth()->id())->decrement('balance', $this->amount);

        $this->dispatch('balance');

        $article->author->notify(new ReceiveSupport(auth()->user()->nickname, $article->id, $this->amount));

        $this->notify('$'. $this->amount .' has been sent.');

        $this->amount = 0;
    }

    public function vote(VoteStatus $type)
    {
        $article = Article::whereNot('user_id', auth()->id())->findOrFail($this->articleId);

        // The user can change his interaction.

        $article->votes()->upsert(
            ['user_id' => auth()->id(), 'status' => $type],
            ['user_id', 'article_id']
        );
    }

    private function notify($msg)
    {
        $this->dispatch('swal', details: [
            'title' => 'Success!',
            'text' => $msg,
            'icon' => 'success'
        ]);
    }

    public function render()
    {
        $article = Article::findOrFail($this->articleId);

        $comments = $article->comments()->latest('id')->paginate(15);

        $supporters = $article->votes()->whereNotNull('support_amount')->paginate();

        $userVote = $article->votes()->where('user_id', auth()->id())->first();

        $upvote_count = $article->votes()->where('status', VoteStatus::Upvote)->count();

        $downvote_count = $article->votes()->where('status', VoteStatus::Downvote)->count();

        return view('livewire.articles', compact('article', 'supporters', 'comments', 'userVote', 'upvote_count', 'downvote_count'))->layout('layouts.app');
    }
}
