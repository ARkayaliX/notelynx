<x-app-layout>
    <x-slot name="header">
        {{ __('Account') }}
    </x-slot>

    <div class="d-flex align-items-start">
        <ul class="nav flex-column nav-pills me-3 gap-3 text-center" id="v-pills-tab" role="tablist"
            aria-orientation="vertical">
            <li class="nav-item bg-white rounded" data-bs-toggle="tooltip" data-bs-title="{{ __('Personal Info') }}" data-bs-placement="right">
                <a class="nav-link active" id="v-pills-home-tab" data-bs-toggle="pill" data-bs-target="#v-pills-home"
                    type="button" role="tab" aria-controls="v-pills-home" aria-selected="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="45" height="45" fill="currentColor"
                        class="bi bi-person-fill" viewBox="0 0 16 16">
                        <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H3zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6z" />
                    </svg>
                </a>
            </li>

            <li class="nav-item bg-white rounded" data-bs-toggle="tooltip" data-bs-title="{{ __('Security') }}" data-bs-placement="right">
                <a class="nav-link" id="v-pills-password-tab" data-bs-toggle="pill" data-bs-target="#v-pills-password"
                    type="button" role="tab" aria-controls="v-pills-password" aria-selected="false">
                    <svg xmlns="http://www.w3.org/2000/svg" width="45" height="45" fill="currentColor"
                        class="bi bi-shield-fill" viewBox="0 0 16 16">
                        <path
                            d="M5.072.56C6.157.265 7.31 0 8 0s1.843.265 2.928.56c1.11.3 2.229.655 2.887.87a1.54 1.54 0 0 1 1.044 1.262c.596 4.477-.787 7.795-2.465 9.99a11.775 11.775 0 0 1-2.517 2.453 7.159 7.159 0 0 1-1.048.625c-.28.132-.581.24-.829.24s-.548-.108-.829-.24a7.158 7.158 0 0 1-1.048-.625 11.777 11.777 0 0 1-2.517-2.453C1.928 10.487.545 7.169 1.141 2.692A1.54 1.54 0 0 1 2.185 1.43 62.456 62.456 0 0 1 5.072.56z" />
                    </svg>
                </a>
            </li>

            <li class="nav-item bg-white rounded" data-bs-toggle="tooltip" data-bs-title="{{ __('Mute List') }}" data-bs-placement="right">
                <a class="nav-link" id="v-pills-messages-tab" data-bs-toggle="pill" data-bs-target="#v-pills-messages"
                    type="button" role="tab" aria-controls="v-pills-messages" aria-selected="false">
                    <svg xmlns="http://www.w3.org/2000/svg" width="45" height="45" fill="currentColor"
                        class="bi bi-person-fill-dash" viewBox="0 0 16 16">
                        <path
                            d="M12.5 16a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7M11 12h3a.5.5 0 0 1 0 1h-3a.5.5 0 0 1 0-1m0-7a3 3 0 1 1-6 0 3 3 0 0 1 6 0" />
                        <path
                            d="M2 13c0 1 1 1 1 1h5.256A4.5 4.5 0 0 1 8 12.5a4.5 4.5 0 0 1 1.544-3.393Q8.844 9.002 8 9c-5 0-6 3-6 4" />
                    </svg>
                </a>
            </li>

            <li class="nav-item bg-white rounded" data-bs-toggle="tooltip" data-bs-title="{{ __('Payment Addresses') }}" data-bs-placement="right">
                <a class="nav-link" id="v-pills-addresses-tab" data-bs-toggle="pill" data-bs-target="#v-pills-addresses"
                    type="button" role="tab" aria-controls="v-pills-addresses" aria-selected="false">
                    <svg xmlns="http://www.w3.org/2000/svg" width="45" height="45" fill="currentColor" class="bi bi-wallet" viewBox="0 0 16 16">
                        <path d="M0 3a2 2 0 0 1 2-2h13.5a.5.5 0 0 1 0 1H15v2a1 1 0 0 1 1 1v8.5a1.5 1.5 0 0 1-1.5 1.5h-12A2.5 2.5 0 0 1 0 12.5zm1 1.732V12.5A1.5 1.5 0 0 0 2.5 14h12a.5.5 0 0 0 .5-.5V5H2a2 2 0 0 1-1-.268M1 3a1 1 0 0 0 1 1h12V2H2a1 1 0 0 0-1 1"/>
                      </svg>
                </a>
            </li>
        </ul>

        <div class="tab-content w-100" id="v-pills-tabContent">
            <div class="tab-pane fade show active" id="v-pills-home" role="tabpanel" aria-labelledby="v-pills-home-tab"
                tabindex="0">
                @if (Laravel\Fortify\Features::canUpdateProfileInformation())
                    <div class="col-md-8">
                        @livewire('account.update-profile-information-form')
                    </div>
                @endif

                @if (Laravel\Jetstream\Jetstream::hasAccountDeletionFeatures())
                    <x-section-border />

                    @livewire('account.delete-user-form')
                @endif
            </div>
            <div class="tab-pane fade" id="v-pills-password" role="tabpanel" aria-labelledby="v-pills-password-tab"
                tabindex="0">
                @if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::updatePasswords()))
                    @livewire('account.update-password-form')

                    <x-section-border />
                @endif

                @if (Laravel\Fortify\Features::canManageTwoFactorAuthentication())
                    @livewire('account.two-factor-authentication-form')

                    <x-section-border />
                @endif

                @livewire('account.logout-other-browser-sessions-form')
            </div>

            <div class="tab-pane fade" id="v-pills-messages" role="tabpanel" aria-labelledby="v-pills-messages-tab"
                tabindex="0">
                <div class="card border-0 shadow-sm rounded p-3">
                    <h5>
                        {{ __('Mute List') }}
                    </h5>

                    <div class="table-responsive-lg">
                        <div class="d-table w-100" style="border-spacing: 0.25rem">
                            @php
                                $mutes = Auth::user()->mutes()->paginate();
                            @endphp

                            <div
                                @class([
                                    'd-table-row bg-secondary bg-opacity-10 fw-bold',
                                    'd-flex justify-content-around' => !$mutes->count()
                                ])
                            >
                                <div class="d-table-cell p-2">#</div>
                                <div class="d-table-cell p-2">Name</div>
                                <div class="d-table-cell p-2">Date</div>
                            </div>

                            @forelse ($mutes as $row)
                                <a href="{{ route('profile', $row->muted->nickname) }}" class="d-table-row row-design bg-white text-decoration-none">
                                    <div class="d-table-cell p-2">{{ $row->id }}</div>
                                    <div class="d-table-cell p-2">{{ $row->muted->name . ' (@'. $row->muted->nickname .')' }}</div>
                                    <div class="d-table-cell p-2">{{ $row->created_at->diffForHumans() }}</div>
                                </a>
                            @empty
                                <div class="text-center text-muted p-2 bg-white mt-1">
                                    {{ __('No muted users found.') }}
                                </div>
                            @endforelse
                        </div>

                        <div class="mt-2">
                            {{ $mutes->links() }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="v-pills-addresses" role="tabpanel" aria-labelledby="v-pills-addresses-tab"
                tabindex="0">
                @livewire('addresses')
            </div>
        </div>
    </div>
</x-app-layout>
