@props(['active', 'navigate'])

@php
$classes = ($active ?? false)
            ? 'nav-link active fw-bold'
            : 'nav-link';

$navigate = $attributes->has('href') ? 'wire:navigate' : null;
@endphp

<li class="nav-item">
    <a {{ $navigate }} {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
</li>