@props([
    'num' => null,
    'label' => null,
    'full' => false
])

<div class="stat-card {{ $full ? 'full' : '' }}">
    @if($num)
        <div class="num">{{ $num }}</div>
    @endif
    @if($label)
        <div class="lbl">{{ $label }}</div>
    @endif
    {{ $slot }}
</div>
