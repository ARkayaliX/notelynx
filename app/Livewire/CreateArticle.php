<?php

namespace App\Livewire;

use App\ArticleStatus;
use Livewire\Attributes\On;
use Livewire\Component;
use HTMLPurifier;
use HTMLPurifier_Config;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

class CreateArticle extends Component
{
    use WithFileUploads;

    public $title, $photo, $content, $status, $checkPhoto;
    public $id;

    public function mount()
    {
        if ($this->id) {
            $this->loadArticle();
        }
    }

    private function loadArticle()
    {
        $article = auth()->user()->articles()->findOrFail($this->id);

        $this->checkPhoto = Storage::disk('public')->url($article->photo);

        $this->fill([
            'title' => $article->title,
            'content' => $article->content,
            'status' => $article->status,
        ]);
    }

    protected function rules()
    {
        return [
            'title' => 'required|string|max:255',
            'photo' => 'nullable|image|max:2048',
            'content' => 'required|string|max:100000'
        ];
    }

    #[On('tinymceChange')]
    public function setContent($content)
    {
        $config = HTMLPurifier_Config::createDefault();
        $purifier = new HTMLPurifier($config);
        $this->content = $purifier->purify($content);
    }

    public function publishArticle()
    {
        $r = $this->validate();

        if (isset($this->photo)) {
            $r['photo'] = $this->photo->store('articles-img', 'public');
        } else {
            unset($r['photo']);
        }

        $r['id'] = $this->id;
        $r['status'] = ArticleStatus::Published;

        auth()->user()->articles()->upsert($r, ['id'], array_keys($r));

        if (!$this->id) {
            $this->reset(['title', 'photo', 'content']);
        }

        $this->status = ArticleStatus::Published;

        $this->notify('Article has been published.');
    }

    public function saveDraft()
    {
        if ($this->id) {
            $status = auth()->user()->articles()->findOrFail($this->id)->value('status');

            if ($status == ArticleStatus::Draft) {
                return;
            }
        }

        $r = $this->validate();

        if (isset($this->photo)) {
            $r['photo'] = $this->photo->store('articles-img', 'public');
        } else {
            unset($r['photo']);
        }

        $r['id'] = $this->id;
        $r['status'] = ArticleStatus::Draft;

        auth()->user()->articles()->upsert($r, ['id'], ['status']);

        $this->status = ArticleStatus::Draft;

        $this->notify('Article has been converted to draft.');
    }

    public function cancelArticle()
    {
        if ($this->id) {
            auth()->user()->articles()->findOrFail($this->id)->delete();

            $this->redirect(route('my-articles'), true);
        } else {
            $this->redirect(route('feeds'), true);
        }
    }

    private function notify($message)
    {
        $this->dispatch('swal', details: [
            'title' => 'Success!',
            'text' => $message,
            'icon' => 'success',
        ]);
    }

    public function render()
    {
        return view('livewire.create-article')->layout('layouts.app');
    }
}
