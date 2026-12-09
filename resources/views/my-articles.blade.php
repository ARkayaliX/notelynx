<x-app-layout>
    <x-slot name="header">
            {{ __('My Articles') }}
    </x-slot>

    <div class="px-3 py-3">
        @livewire('my-articles')
    </div>
</x-app-layout>
