<x-app-layout>
    <x-slot name="header">
            {{ __('Notifications') }}
    </x-slot>

    <div class="px-3 py-3">
        @livewire('notifications')
    </div>
</x-app-layout>
