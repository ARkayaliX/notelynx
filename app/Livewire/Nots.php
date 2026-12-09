<?php

namespace App\Livewire;

use Illuminate\Pagination\Cursor;
use Livewire\Component;
use Livewire\WithPagination;

class Nots extends Component
{
    use WithPagination;

    public array $notifications = [];
    public $unreadCount;
    public bool $hasPages = false;
    public bool $hasMorePages = false;
    public $nextCursor;

    public function mount()
    {
        $this->unreadCount = auth()->user()->unreadNotifications()->count();

        $this->load();
    }

    public function load()
    {
        if ($this->hasMorePages != null && !$this->hasMorePages) {
            return;
        }

        $records = auth()->user()->notifications()
            ->cursorPaginate(
                15,
                ['*'],
                'c',
                Cursor::fromEncoded($this->nextCursor)
            );

        if (count($this->notifications) >= 100) {
            $this->notifications = array_slice($this->notifications, 15);
        }

        $this->notifications = array_merge($this->notifications, $records->toArray()['data']);

        $this->hasPages = $records->hasPages();

        if ($this->hasMorePages = $records->hasMorePages()) {
            $this->nextCursor = $records->nextCursor()->encode();
        }
    }

    public function markRead()
    {
        auth()->user()->unreadNotifications->markAsRead();
    }

    public function render()
    {
        return view('livewire.nots');
    }
}
