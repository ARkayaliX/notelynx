<?php

namespace App\Livewire\Jetstream;

use App\Notifications\sendToken;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Laravel\Fortify\Contracts\UpdatesUserPasswords;
use Livewire\Component;

class UpdatePasswordForm extends Component
{
    public $confirmingPassword = false;
    
    /**
     * The component's state.
     *
     * @var array
     */
    public $state = [
        'current_password' => '',
        'password' => '',
        'password_confirmation' => '',
    ];

    // public function sendToken()
    // {
    //     $token = Str::random(8);

    //     DB::table('users_settings')
    //         ->where('user_id', auth()->id())
    //         ->update([
    //             'otp' => $token
    //         ]);

    //     auth()->user()->notify(new sendToken($token));

    //     $this->dispatch('swal:toast', [
    //         'title' => 'Token has been sent.',
    //         'icon' => 'success'
    //     ]);
    // }

    /**
     * Update the user's password.
     *
     * @param  \Laravel\Fortify\Contracts\UpdatesUserPasswords  $updater
     * @return void
     */
    public function updatePassword(UpdatesUserPasswords $updater)
    {
        $this->resetErrorBag();

        $updater->update(Auth::user(), $this->state);

        if (request()->hasSession()) {
            request()->session()->put([
                'password_hash_'.Auth::getDefaultDriver() => Auth::user()->getAuthPassword(),
            ]);
        }

        // DB::table('users_settings')
        //     ->where('user_id', auth()->id())
        //     ->update([
        //         'otp' => null
        //     ]);

        $this->state = [
            'current_password' => '',
            'password' => '',
            'password_confirmation' => '',
        ];

        $this->dispatch('swal', details: [
            'title' => 'Success!',
            'text' => 'Password has been changed.',
            'icon' => 'success'
        ]);

        // $this->dispatch('saved');
    }

    /**
     * Get the current user of the application.
     *
     * @return mixed
     */
    public function getUserProperty()
    {
        return Auth::user();
    }

    /**
     * Render the component.
     *
     * @return \Illuminate\View\View
     */
    public function render()
    {
        return view('account.update-password-form');
    }
}
