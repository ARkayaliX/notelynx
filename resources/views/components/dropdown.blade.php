@props(['id', 'position' => null])

<li class="nav-item dropdown">
    <a id="{{ $id }}" {!! $attributes->merge(['class' => 'nav-link']) !!} role="button" rel="button" data-bs-toggle="dropdown" aria-expanded="false">
        {{ $trigger }}
    </a>

    <div class="dropdown-menu dropdown-menu-end animate slideIn shadow {{ $position }}" aria-labelledby="{{ $id }}">
        {{ $content }}
    </div>
</li>