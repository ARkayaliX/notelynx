<x-app-layout>
    <x-slot name="header">
            {{ __('Create Article') }}
    </x-slot>

    <div class="px-3 py-3">
        @livewire('create-article')
    </div>
</x-app-layout>
