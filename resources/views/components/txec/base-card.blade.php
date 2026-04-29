@props([
    'title',
    'desc',
])

<div class="base-card">
    <div class="free-badge">FREE</div>
    <div class="base-card-icon">
        {{ $slot }}
    </div>
    <div class="base-card-title">{{ $title }}</div>
    <div class="base-card-desc">{{ $desc }}</div>
</div>
