<?php

namespace App\Providers;

use App\Actions\Jetstream\DeleteUser;
use App\Livewire\Jetstream\DeleteUserForm;
use App\Livewire\Jetstream\LogoutOtherBrowserSessionsForm;
use App\Livewire\Jetstream\TwoFactorAuthenticationForm;
use App\Livewire\Jetstream\UpdatePasswordForm;
use App\Livewire\Jetstream\UpdateProfileInformationForm;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;
use Laravel\Jetstream\Jetstream;
use Livewire\Livewire;

class JetstreamServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        Jetstream::ignoreRoutes();
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Livewire::component('account.update-profile-information-form', UpdateProfileInformationForm::class);
        Livewire::component('account.update-password-form', UpdatePasswordForm::class);
        Livewire::component('account.two-factor-authentication-form', TwoFactorAuthenticationForm::class);
        Livewire::component('account.logout-other-browser-sessions-form', LogoutOtherBrowserSessionsForm::class);
        Livewire::component('account.delete-user-form', DeleteUserForm::class);

        $this->configurePermissions();

        Jetstream::deleteUsersUsing(DeleteUser::class);

        Vite::prefetch(concurrency: 3);
    }

    /**
     * Configure the permissions that are available within the application.
     */
    protected function configurePermissions(): void
    {
        Jetstream::defaultApiTokenPermissions(['read']);

        Jetstream::permissions([
            'create',
            'read',
            'update',
            'delete',
        ]);
    }
}
