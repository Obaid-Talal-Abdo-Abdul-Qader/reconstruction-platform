@props([
    'progress' => 0,
    'color' => null,
    'showLabel' => true,
    'height' => '20px',
    'animated' => false
])

@php
    if (!$color) {
        if ($progress < 25) {
            $color = 'danger';
        } elseif ($progress < 50) {
            $color = 'warning';
        } elseif ($progress < 75) {
            $color = 'info';
        } else {
            $color = 'success';
        }
    }

    $animationClass = $animated ? 'progress-bar-animated' : '';
@endphp

<div class="progress" style="height: {{ $height }}">
    <div class="progress-bar bg-{{ $color }} {{ $animationClass }}"
         role="progressbar"
         style="width: {{ $progress }}%"
         aria-valuenow="{{ $progress }}"
         aria-valuemin="0"
         aria-valuemax="100">
        @if($showLabel)
            {{ $progress }}%
        @endif
    </div>
</div>
