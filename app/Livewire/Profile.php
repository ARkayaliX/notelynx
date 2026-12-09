<?php

namespace App\Livewire;

use App\FollowStatus;
use App\Models\User;
use App\MuteStatus;
use Livewire\Component;
use Livewire\WithPagination;

class Profile extends Component
{
    use WithPagination;

    public $nickname;

    public function follow()
    {
        $user = User::where('nickname', $this->nickname)->firstOrFail();

        if ($user->id == auth()->id()) {
            return;
        }

        auth()->user()->followings()->upsert(
            ['status' => FollowStatus::Follow, 'followed_id' => $user->id],
            ['follower_id', 'followed_id'],
            ['status']
        );

        // $user->followings()->upsert([
        //     ['status' => FollowStatus::Follow],
        //     ['follower_id', 'followed_id'],
        //     ['status']
        // ]);

        $this->notifiy('User has been followed.');
    }

    public function unfollow()
    {
        $user = User::where('nickname', $this->nickname)->firstOrFail();

        if ($user->id == auth()->id()) {
            return;
        }

        // $user->followings()->upsert([
        //     ['follower_id' => $user->id],
        //     ['follower_id', 'followed_id']
        // ]);

        auth()->user()->followings()->where('followed_id', $user->id)->firstOrFail()->update([
            'status' => FollowStatus::Unfollow
        ]);

        $this->notifiy('User has been unfollowed.');
    }

    public function mute()
    {
        $user = User::where('nickname', $this->nickname)->firstOrFail();

        if ($user->id == auth()->id()) {
            return;
        }

        $user->muted()->upsert(
            ['status' => MuteStatus::Mute, 'muter_id' => auth()->id()],
            ['muter_id', 'muted_id'],
            ['status']
        );

        $this->notifiy('User has been muted.');
    }

    public function unmute()
    {
        $user = User::where('nickname', $this->nickname)->firstOrFail();

        if ($user->id == auth()->id()) {
            return;
        }

        $user->muted()->where('muter_id', auth()->id())->firstOrFail()->update([
            'status' => MuteStatus::Unmute
        ]);

        $this->notifiy('User has been unmuted.');
    }

    public function notifiy($msg)
    {
        $this->dispatch('swal', details: [
            'title' => 'Success!',
            'text' => $msg,
            'icon' => 'success'
        ]);
    }

    public function render()
    {
        $user = User::where('nickname', $this->nickname)->firstOrFail();

        $user_articles = $user->articles()
            ->latest('id')
            ->paginate();

        $follow_status = $user->followers()
            ->where([
                'follower_id' => auth()->id(),
                'status' => \App\FollowStatus::Follow
            ])->exists();

        $mute_status = $user->muted()
            ->where([
                'muter_id' => auth()->id(),
                'status' => \App\MuteStatus::Mute
            ])->exists();

        return view('livewire.profile', compact('user', 'user_articles', 'follow_status', 'mute_status'))->layout('layouts.app');
    }
}
