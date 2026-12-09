<?php

use App\Livewire\Articles;
use App\Livewire\CreateArticle;
use App\Livewire\Profile;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    // Route::get('/dashboard', function () {
    //     return view('dashboard');
    // })->name('dashboard');

    Route::get('/feeds', function () {
        return view('feeds');
    })->name('feeds');

    Route::get('/article/{id}', Articles::class)->name('article');

    Route::get('/create-article', function() {
        return view('create-article');
    })->name('create-article');

    Route::get('/edit-article/{id}', CreateArticle::class)->name('edit-article');

    Route::get('/my-articles', function() {
        return view('my-articles');
    })->name('my-articles');

    Route::get('/wallet', function() {
        return view('wallet');
    })->name('wallet');

    Route::get('/profile/@{nickname}', Profile::class)->name('profile');
    
    Route::get('/referral', function() {
        return view('referral');
    })->name('referral');
    
    Route::get('/support', function() {
        return view('support');
    })->name('support');

    Route::get('/notifications', function() {
        return view('notifications');
    })->name('notifications');
});

Route::group(['middleware' => config('fortify.middleware', ['web'])], function () {
    Route::get('/@{nickname}', function($nickname) {
        $referrer = User::where('nickname', $nickname)->first();

        if ($referrer) {
            // Store the referrer's ID in the session
            session(['referrer_id' => $referrer->id]);
        }

        return view('auth.register');
    });
});

include 'jetstream.php';