@props(['value'])

<label {{ $attributes->merge(['class' => 'fw-bold']) }} {{ $attributes }}>
    {{ $value ?? $slot }}
</label>