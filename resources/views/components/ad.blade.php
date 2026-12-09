@props(['width' => 'auto', 'height' => 90])

<div class="bg-b1 d-flex justify-content-center align-items-center flex-column" style="width: {{ $width }}; height: {{ $height }}px;">
    <span class="fs-4">{{ __('AD SPACE') }}</span>
    
    <div>
        <span class="small text-muted">
            {{ __('Want it? Please go to support and open ticket as advertising request') }}
        </span>
    </div>
</div>