@props([
    'title',
    'desc',
    'primaryUrl' => '#',
    'primaryText' => 'สมัครสมาชิก',
    'secondaryUrl' => '#',
    'secondaryText' => 'ติดต่อเรา'
])

<section {{ $attributes->merge(['class' => 'tx-cta-section']) }}>
    <div class="container">
        <h2 class="tx-cta-title">{{ $title }}</h2>
        <p class="tx-cta-desc">{{ $desc }}</p>
        <div class="tx-cta-btns">
            <a href="{{ $primaryUrl }}" class="cta-btn white">{{ $primaryText }}</a>
            <a href="{{ $secondaryUrl }}" class="cta-btn outline">{{ $secondaryText }}</a>
        </div>
    </div>
</section>
