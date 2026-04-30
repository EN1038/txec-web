@props([
    'tier' => '',
    'name' => '',
    'badge' => null,
    'featured' => false,
    'enterprise' => false,
    'headerStyle' => '',
    'includedText' => '✓ บริการพื้นฐานครบ',
    'includedStyle' => '',
    'step1' => null, // e.g. "เลือกได้ 2"
    'step1Slots' => 0,
    'step1Active' => 0,
    'step2' => null,
    'step2Slots' => 0,
    'step2Active' => 0,
    'step3' => null,
    'step3Slots' => 0,
    'step3Active' => 0,
    'footerUrl' => '#',
    'footerText' => 'ดูรายละเอียด',
    'footerClass' => 'outline'
])

<div {{ $attributes->merge(['class' => 'pkg-card ' . ($featured ? 'featured' : '') . ($enterprise ? 'enterprise' : '')]) }}>
    <div class="pkg-header" style="{{ $headerStyle }}">
        @if($badge)
            <span class="pkg-badge">{{ $badge }}</span>
        @endif
        <div class="pkg-eyebrow">{{ $tier }}</div>
        <div class="pkg-name">{{ $name }}</div>
    </div>
    
    <div class="pkg-body">
        <div class="pkg-included" style="{{ $includedStyle }}">{{ $includedText }}</div>
        
        @if($enterprise)
            <div class="enterprise-custom">
                <div class="ent-icon">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
                </div>
                <div class="ent-title">Fully Customizable</div>
                <div class="ent-desc">เลือกบริการ Step 1–3<br>ได้ตามที่ตกลงกับทีมงาน</div>
            </div>
        @else
            <!-- Step 1 -->
            <div class="step-row-label {{ !$step1 ? 'muted' : '' }}">
                <span class="step-badge {{ $step1 ? 'sb-blue' : '' }}" style="{{ !$step1 ? 'background:#9CA3AF;' : '' }}">1</span>
                Step 1 — {{ $step1 ?? 'ไม่รวม' }}
            </div>
            @if($step1Slots > 0)
                <div class="slot-row">
                    @for($i = 0; $i < $step1Active; $i++) <span class="slot on-blue">✓</span> @endfor
                    @for($i = 0; $i < ($step1Slots - $step1Active); $i++) <span class="slot off">○</span> @endfor
                </div>
            @endif

            <!-- Step 2 -->
            <div class="step-row-label {{ !$step2 ? 'muted' : '' }}" style="margin-top:2px;">
                <span class="step-badge {{ $step2 ? 'sb-purple' : ($step1 ? 'sb-purple op30' : '') }}" style="{{ !$step1 && !$step2 ? 'background:#9CA3AF;' : '' }}">2</span>
                Step 2 — {{ $step2 ?? 'ไม่รวม' }}
            </div>
            @if($step2Slots > 0)
                <div class="slot-row">
                    @for($i = 0; $i < $step2Active; $i++) <span class="slot on-purple">✓</span> @endfor
                    @for($i = 0; $i < ($step2Slots - $step2Active); $i++) <span class="slot off">○</span> @endfor
                </div>
            @endif

            <!-- Step 3 -->
            <div class="step-row-label {{ !$step3 ? 'muted' : '' }}" style="margin-top:2px;">
                <span class="step-badge {{ $step3 ? 'sb-amber' : ($step1 ? 'sb-amber op30' : '') }}" style="{{ !$step1 && !$step2 && !$step3 ? 'background:#9CA3AF;' : '' }}">3</span>
                Step 3 — {{ $step3 ?? 'ไม่รวม' }}
            </div>
            @if($step3Slots > 0)
                <div class="slot-row">
                    @for($i = 0; $i < $step3Active; $i++) <span class="slot on-amber">✓</span> @endfor
                    @for($i = 0; $i < ($step3Slots - $step3Active); $i++) <span class="slot off">○</span> @endfor
                </div>
            @endif
        @endif
    </div>
    
    <div class="pkg-footer">
        <a href="{{ $footerUrl }}" class="pkg-btn {{ $footerClass }}">{{ $footerText }}</a>
    </div>
</div>
