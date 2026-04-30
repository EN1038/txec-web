@props([
    'icon' => '🛡️',
    'title' => '',
    'desc' => ''
])

<div {{ $attributes->merge(['class' => 'lib-item']) }}>
    <span class="lib-icon">{{ $icon }}</span>
    <div class="lib-info">
        <div class="lib-title">{{ $title }}</div>
        <div class="lib-desc">{{ $desc }}</div>
    </div>
</div>
