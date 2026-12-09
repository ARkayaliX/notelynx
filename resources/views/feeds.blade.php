<x-app-layout>
    <x-slot name="header">
        
            {{ __('Feeds') }}
    </x-slot>

    <div class="px-3 py-3">
        @livewire('feeds')
    </div>
</x-app-layout>
