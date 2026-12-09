<footer class="footer bg-body-secondary d-md-flex justify-content-between p-5 align-items-end">
    <div class="mb-3 mb-md-0">
        <h4 class="mb-2">
            {{ config('app.name', 'Onionworkers') }}
        </h4>

        <div class="form-text">
            &copy; {{ now()->format('Y') . ' ' . config('app.name', 'Onionworkers') . __('. All rights reserved. ') }}
        </div>
    </div>

    <div>
        <ul class="navbar-nav flex-row gap-4">
            <li class="nav-item">
                <a href="{{ route('terms.show') }}">
                    {{ __('Terms of use') }}
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('policy.show') }}">
                    {{ __('Privicy policy') }}
                </a>
            </li>
        </ul>
    </div>
</footer>