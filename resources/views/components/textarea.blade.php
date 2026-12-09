@props(['rows' => 4])

<textarea {!! $attributes->merge(['class' => 'form-control']) !!} rows="{{ $rows }}" {{ $attributes }}>{{ $slot }}</textarea>