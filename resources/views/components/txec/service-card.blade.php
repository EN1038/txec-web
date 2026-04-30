@props([
    'step' => 1,
    'title',
    'desc',
    'tag' => null,
])

@php
    $stepVal = (string)$step;
    $stepClass = match($stepVal) {
        '1' => 'blue',
        '2' => 'purple',
        '3' => 'orange',
        default => 'blue'
    };

    $iconClass = match($stepVal) {
        '1' => 'icon-s1',
        '2' => 'icon-s2',
        '3' => 'icon-s3',
        default => 'icon-s1'
    };

    $tagClass = match($stepVal) {
        '1' => 'tag-s1',
        '2' => 'tag-s2',
        '3' => 'tag-s3',
        default => 'tag-s1'
    };
    
    $iconColor = match($stepVal) {
        '1' => '#1D66B0',
        '2' => '#7C3AED',
        '3' => '#EA580C',
        default => '#1D66B0'
    };
@endphp

<div class="svc-card {{ $stepClass }}">
    <div class="svc-icon-wrap {{ $iconClass }}">
        {{ $slot }}
    </div>
    <div class="svc-content">
        <div class="svc-title">{{ $title }}</div>
        <div class="svc-desc">{{ $desc }}</div>
        @if($tag)
            <span class="svc-tag {{ $tagClass }}">{{ $tag }}</span>
        @endif
    </div>
</div>
