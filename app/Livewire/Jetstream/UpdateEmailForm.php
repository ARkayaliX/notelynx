<?php

namespace App\Livewire\Jetstream;

use App\Contracts\UpdatesUserEmails;
use App\Notifications\sendToken;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Illuminate\Support\Str;

class UpdateEmailForm extends Component
{
    public $state = [
        'current_email' => '',
        'email' => '',
        'email_confirmation',
        'token' => ''
    ];

    // public $token;

    public function sendToken()
    {
        $token = Str::random(8);

        DB::table('users_settings')
            ->where('user_id', auth()->id())
            ->update([
                'otp' => $token
            ]);

        auth()->user()->notify(new sendToken($token));

        $this->dispatch('swal:toast', [
            'title' => 'Token has been sent.',
            'icon' => 'success'
        ]);
    }

    public function updateEmail(UpdatesUserEmails $updater)
    {
        // $this->validate();

        $this->resetErrorBag();

        // unset($this->state['token']);

        $updater->update(auth()->user(), $this->state);

        // if (request()->hasSession()) {
        //     request()->session()->put([
        //         'password_hash_'.Auth::getDefaultDriver() => Auth::user()->getAuthPassword(),
        //     ]);
        // }

        DB::table('users_settings')
            ->where('user_id', auth()->id())
            ->update([
                'otp' => null
            ]);

        $this->state = [
            'current_email' => '',
            'email' => '',
            'email_confirmation' => '',
        ];

        $this->dispatch('saved');

        redirect()->route('verification.notice');

        // $user = auth()->user();

        // $user->forceFill([
        //     'email' => $this->email,
        //     'email_verified_at' => null,
        // ])->save();

        // $user->sendEmailVerificationNotification();
    }

    public function render()
    {
        return view('account.update-email-form');
    }
}
