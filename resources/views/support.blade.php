<x-app-layout>
    <x-slot name="header">
            {{ __('Support') }}
    </x-slot>

    <div class="px-3 py-3">
        @livewire('support')
    </div>
</x-app-layout>
