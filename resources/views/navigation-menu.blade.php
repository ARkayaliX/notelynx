<nav x-data="{ open: false }" @class([
    'navbar navbar-expand-md bg-white sticky-top',
    'border-bottom' => Auth::check(),
    'p-3' => Auth::guest(),
])>
    <!-- Primary Navigation Menu -->
    <div class="container-fluid">
        <!-- Logo -->
        <a class="navbar-brand me-md-4 me-1" href="/">
            <x-application-mark width="36" />
            <span class="ms-2 fw-bold">{{ config('app.name') }}</span>
        </a>

        @auth
            <ul class="navbar-nav order-md-2 align-items-baseline flex-row gap-2 gap-md-0">
                <x-nav-link x-data="{
                    init() {
                        const html = document.documentElement;
                        const savedTheme = localStorage.getItem('theme') || 'light'; // Default to 'light' if no theme is saved
                        html.setAttribute('data-bs-theme', savedTheme);
                    
                        const flag = document.getElementById('mode-flag');
                        flag.setAttribute('href', savedTheme === 'light' ? '#moon' : '#sun');
                    },
                    toggle() {
                        const html = document.documentElement;
                        const flag = document.getElementById('mode-flag');
                    
                        const currentTheme = html.getAttribute('data-bs-theme');
                        const newTheme = currentTheme === 'light' ? 'dark' : 'light';
                    
                        html.setAttribute('data-bs-theme', newTheme);
                        flag.setAttribute('href', newTheme === 'light' ? '#moon' : '#sun');
                    
                        localStorage.setItem('theme', newTheme); // Save the new theme in local storage
                    }
                }" @click="toggle()" data-bs-toggle="tooltip" data-bs-title="Dark Mode"
                    data-bs-placement="bottom" role="button">
                    <span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                            class="bi bi-moon" viewBox="0 0 16 16">
                            <symbol id="moon">
                                <path
                                    d="M6 .278a.768.768 0 0 1 .08.858 7.208 7.208 0 0 0-.878 3.46c0 4.021 3.278 7.277 7.318 7.277.527 0 1.04-.055 1.533-.16a.787.787 0 0 1 .81.316.733.733 0 0 1-.031.893A8.349 8.349 0 0 1 8.344 16C3.734 16 0 12.286 0 7.71 0 4.266 2.114 1.312 5.124.06A.752.752 0 0 1 6 .278zM4.858 1.311A7.269 7.269 0 0 0 1.025 7.71c0 4.02 3.279 7.276 7.319 7.276a7.316 7.316 0 0 0 5.205-2.162c-.337.042-.68.063-1.029.063-4.61 0-8.343-3.714-8.343-8.29 0-1.167.242-2.278.681-3.286z" />
                            </symbol>

                            <symbol id="sun">
                                <path
                                    d="M8 11a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm0 1a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM8 0a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 0zm0 13a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 13zm8-5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2a.5.5 0 0 1 .5.5zM3 8a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2A.5.5 0 0 1 3 8zm10.657-5.657a.5.5 0 0 1 0 .707l-1.414 1.415a.5.5 0 1 1-.707-.708l1.414-1.414a.5.5 0 0 1 .707 0zm-9.193 9.193a.5.5 0 0 1 0 .707L3.05 13.657a.5.5 0 0 1-.707-.707l1.414-1.414a.5.5 0 0 1 .707 0zm9.193 2.121a.5.5 0 0 1-.707 0l-1.414-1.414a.5.5 0 0 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .707zM4.464 4.465a.5.5 0 0 1-.707 0L2.343 3.05a.5.5 0 1 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .708z" />
                            </symbol>

                            <use href="#moon" id="mode-flag">
                        </svg>
                    </span>
                </x-nav-link>

                @livewire('nots')

                @livewire('balance')

                <!-- Settings Dropdown -->
                <x-dropdown position="position-absolute" id="settingsDropdown">
                    <x-slot name="trigger">
                        @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                            <img width="35" height="35" class="rounded-circle"
                                src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" />
                        @else
                            <span class="inline-flex rounded-md">
                                <button type="button"
                                    class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition">
                                    {{ Auth::user()->name }}

                                    <svg class="ms-2" width="18" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </span>
                        @endif
                    </x-slot>

                    <x-slot name="content">
                        <!-- Account Management -->
                        <div class="dropdown-header">
                            {{ __('Manage Account') }}
                        </div>

                        <x-dropdown-link href="{{ route('account.show') }}" wire:navigate>
                            {{ __('Account') }}
                        </x-dropdown-link>

                        <x-dropdown-link href="{{ route('profile', Auth::user()->nickname) }}" wire:navigate>
                            {{ __('My Profile') }}
                        </x-dropdown-link>

                        <x-dropdown-link href="{{ route('referral') }}" wire:navigate>
                            {{ __('Referral') }}
                        </x-dropdown-link>

                        <x-dropdown-link href="{{ route('support') }}" wire:navigate>
                            {{ __('Support') }}
                        </x-dropdown-link>

                        <hr class="dropdown-divider">

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}" x-data>
                            @csrf

                            <a class="dropdown-item px-4" href="{{ route('logout') }}" @click.prevent="$root.submit();">
                                {{ __('Log Out') }}
                            </a>
                        </form>
                    </x-slot>
                </x-dropdown>
            </ul>
        @endauth

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-between" id="navbarSupportedContent">
            <!-- Navigation Links -->
            <ul @class(['navbar-nav', 'ms-auto' => Auth::guest()])>
                @auth
                    <li class="nav-item">
                        <x-nav-link href="{{ route('feeds') }}" :active="request()->routeIs('feeds')" wire:navigate>
                            {{ __('Feeds') }}
                        </x-nav-link>
                    </li>

                    <li class="nav-item">
                        <x-nav-link href="{{ route('wallet') }}" :active="request()->routeIs('wallet')" wire:navigate>
                            {{ __('Wallet') }}
                        </x-nav-link>
                    </li>

                    <x-dropdown class="dropdown-toggle" id="my-articles">
                        <x-slot name="trigger">
                            {{ __('Articles') }}
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link href="{{ route('my-articles') }}">
                                {{ __('My Articles') }}
                            </x-dropdown-link>

                            <hr class="dropdown-divider">

                            <x-dropdown-link href="{{ route('create-article') }}">
                                {{ __('Create Article') }}
                            </x-dropdown-link>
                        </x-slot>
                    </x-dropdown>
                @else
                    <li class="nav-item">
                        <x-nav-link href="{{ route('login') }}">
                            {{ __('Log in') }}
                        </x-nav-link>
                    </li>

                    <li class="nav-item">
                        <x-nav-link href="{{ route('register') }}">
                            {{ __('Register') }}
                        </x-nav-link>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>
