@extends('layouts.txec')

@section('title', 'สมัครสมาชิก TXEC — Thailand Threat eXchange and Enhanced Cybersecurity')

@section('styles')
  <link rel="stylesheet" href="{{ asset('css/txec/register.css?v='.time()) }}">
  <style>
    /* ── BASE SERVICES ── */
    .base-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
      gap: 6px 16px;
    }
    .base-item {
      font-size: 13.5px;
      color: #064E3B;
      display: flex;
      align-items: center;
      gap: 6px;
    }

    /* ── PACKAGE SELECTOR CARDS ── */
    .pkg-selector {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 10px;
      margin-bottom: 8px;
    }
    .pkg-radio { display: none; }
    .pkg-radio-label {
      display: block;
      border: 2px solid #E5E7EB;
      border-radius: 10px;
      padding: 12px 14px 12px 38px;
      cursor: pointer;
      transition: border-color 0.15s, background 0.15s;
      position: relative;
    }
    .pkg-radio-label:hover { border-color: var(--blue); background: var(--light-bg); }
    .pkg-radio:checked + .pkg-radio-label { border-color: var(--blue); background: var(--light-bg); }
    .pkg-radio:checked + .pkg-radio-label .pkg-check { background: var(--blue); border-color: var(--blue); }
    .pkg-radio:checked + .pkg-radio-label .pkg-check::after { display: block; }
    .pkg-check {
      width: 18px; height: 18px; border-radius: 50%;
      border: 2px solid #E5E7EB;
      position: absolute; top: 50%; left: 12px;
      transform: translateY(-50%);
      transition: all 0.15s;
    }
    .pkg-check::after {
      content: ''; display: none;
      width: 8px; height: 8px; background: #fff; border-radius: 50%;
      position: absolute; top: 50%; left: 50%;
      transform: translate(-50%, -50%);
    }
    .pkg-radio-tier {
      font-size: 10px; font-weight: 800; letter-spacing: 1px;
      text-transform: uppercase; padding: 2px 8px; border-radius: 20px;
      display: inline-block; margin-bottom: 4px;
    }
    .pkg-radio-name { font-size: 13px; font-weight: 700; color: var(--navy); }
    .pkg-radio-desc { 
      font-size: 11.5px; 
      color: var(--gray, #6B7280); 
      margin-top: 2px; 
      line-height: 1.4; 
      white-space: nowrap; 
      overflow: hidden; 
      text-overflow: ellipsis; 
    }

    /* ── NEEDS SECTION (conditional) ── */
    .needs-section {
      display: none;
      margin-top: 16px;
      animation: fadeSlideIn 0.25s ease;
    }
    .needs-section.show { display: block; }
    @keyframes fadeSlideIn {
      from { opacity: 0; transform: translateY(-8px); }
      to   { opacity: 1; transform: translateY(0); }
    }
    .needs-notice {
      background: #EFF6FF; border: 1.5px solid #BFDBFE;
      border-radius: 10px; padding: 12px 16px;
      font-size: 13px; color: var(--navy); margin-bottom: 14px;
    }

    @media (max-width: 992px) {
      .pkg-selector { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 576px) {
      .pkg-selector { grid-template-columns: minmax(0, 1fr); }
      .pkg-radio-desc { white-space: normal; overflow: visible; text-overflow: unset; }
      .page-hero h1 { font-size: 24px; }
    }

    /* Error state */
    .input-error { border-color: #EF4444 !important; }
    .field-error { color: #EF4444; font-size: 12px; margin-top: 4px; }
  </style>
@endsection

@section('content')

  {{-- ══ HERO ══ --}}
  <div class="page-hero centered">
    <div class="hero-inner">
      <h1>สมัครสมาชิก <span style="color:var(--blue)">T</span><span style="color:#fff">X</span><span style="color:var(--red)">E</span><span style="color:var(--blue)">C</span></h1>
      <p>รับข้อมูลภัยคุกคามไซเบอร์บริบทไทยแบบ Real-time<br>กรอกแบบฟอร์มด้านล่างเพื่อให้ทีมงานจัดทำ Proposal ที่เหมาะกับองค์กรของคุณ</p>
    </div>
  </div>

  <div class="page-wrap">

    {{-- ══ PITCH SECTION ══ --}}
    <div class="pitch-section">

      {{-- Base Services --}}
      <div class="sec-label"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-3px; margin-right:4px;"><polyline points="20 6 9 17 4 12"></polyline></svg> สิทธิพื้นฐาน — สมาชิกทุกคนได้รับทันที</div>
      <div class="base-banner" style="background:#F0FDF4;border:1.5px solid #BBF7D0;border-radius:12px;padding:20px 24px;margin-bottom:32px;">
        <div class="base-banner-title" style="font-size:13px;font-weight:800;color:#065F46;margin-bottom:12px;"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-3px; margin-right:4px;"><polyline points="20 12 20 22 4 22 4 12"></polyline><rect x="2" y="7" width="20" height="5"></rect><line x1="12" y1="22" x2="12" y2="7"></line><path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"></path><path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"></path></svg> สมาชิกทุกระดับได้รับบริการพื้นฐานเหล่านี้โดยไม่ต้องเลือก</div>
        <div class="reg-base-grid">
          <div class="base-item"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-3px; margin-right:4px;"><polyline points="20 6 9 17 4 12"></polyline></svg> Common IOC / MISP</div>
          <div class="base-item"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-3px; margin-right:4px;"><polyline points="20 6 9 17 4 12"></polyline></svg> ข่าวสาร Global Threat</div>
          <div class="base-item"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-3px; margin-right:4px;"><polyline points="20 6 9 17 4 12"></polyline></svg> Monthly Summary Report</div>
          <div class="base-item"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-3px; margin-right:4px;"><polyline points="20 6 9 17 4 12"></polyline></svg> Exclusive Workshop</div>
          <div class="base-item"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-3px; margin-right:4px;"><polyline points="20 6 9 17 4 12"></polyline></svg> Free Training &amp; Workshop</div>
        </div>
      </div>

      {{-- Step Services --}}
      <div class="sec-label"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-3px; margin-right:4px;"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg> บริการเพิ่มเติม — เลือกตาม Need ขององค์กร</div>
      <p style="font-size:14px;color:#6B7280;margin-bottom:18px;">แต่ละแพ็คเกจจะได้รับโควต้าเลือกบริการจาก Step 1–3 ตามจำนวนที่กำหนด ไม่ต้องจ่ายสำหรับสิ่งที่ไม่ต้องการ</p>
      <div class="steps-grid">
        <div class="step-card s1">
          <div class="step-card-head"><span class="step-num">1</span> Step 1 — รากฐานความปลอดภัย</div>
          <div class="step-card-body">
            <div class="step-svc"><span class="step-dot"></span>VA SCAN (10 IP / ปี)</div>
            <div class="step-svc"><span class="step-dot"></span>Cybersecurity Awareness (1 session)</div>
            <div class="step-svc"><span class="step-dot"></span>CIS Benchmark (10 IP)</div>
            <div class="step-svc"><span class="step-dot"></span>Credential Leak Monitoring (1 Domain)</div>
            <div class="step-svc"><span class="step-dot"></span>Cyberrange (3 User)</div>
            <div class="step-svc"><span class="step-dot"></span>Threat Insights S</div>
          </div>
        </div>
        <div class="step-card s2">
          <div class="step-card-head"><span class="step-num">2</span> Step 2 — ทดสอบเชิงรุก</div>
          <div class="step-card-body">
            <div class="step-svc"><span class="step-dot"></span>Pentest (15 Mandays)</div>
            <div class="step-svc"><span class="step-dot"></span>E-Mail Phishing Simulation (100 User)</div>
            <div class="step-svc"><span class="step-dot"></span>SOC Monitoring (10 GB)</div>
            <div class="step-svc"><span class="step-dot"></span>Threat Hunting (1 Time)</div>
            <div class="step-svc"><span class="step-dot"></span>Threat Insights M</div>
          </div>
        </div>
        <div class="step-card s3">
          <div class="step-card-head"><span class="step-num">3</span> Step 3 — ระดับองค์กรขั้นสูง</div>
          <div class="step-card-body">
            <div class="step-svc"><span class="step-dot"></span>Cyber Drill – Table Top (1 Scenario)</div>
            <div class="step-svc"><span class="step-dot"></span>iPentest (1 Scenario)</div>
            <div class="step-svc"><span class="step-dot"></span>SOC 25 GB + Incident Response</div>
            <div class="step-svc"><span class="step-dot"></span>ASV SCAN (30 IP)</div>
            <div class="step-svc"><span class="step-dot"></span>Threat Insights L</div>
            <div class="step-svc"><span class="step-dot"></span>Pentest (60 Mandays)</div>
            <div class="step-svc"><span class="step-dot"></span>Table Top + Attack Simulation</div>
          </div>
        </div>
      </div>

      {{-- Package Carousel --}}
      <div class="sec-label"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-3px; margin-right:4px;"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg> โควต้าตามแพ็คเกจ</div>
      <p style="font-size:14px;color:#6B7280;margin-bottom:20px;">เลื่อนดูแต่ละแพ็คเกจ — เลือกจำนวนบริการจาก Step ตามโควต้าที่กำหนด</p>
      <div class="pkg-carousel-wrap">
        <button class="carousel-arrow prev" id="pkg-prev" onclick="pkgSlide(-1)" aria-label="Previous">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
        </button>
        <div class="pkg-carousel">
          <div class="pkg-track" id="pkg-track">
            @foreach($packages as $pkg)
              <div class="pkg-card" style="background:{{ $pkg->card_bg }}; @if($pkg->is_enterprise) border-color:#60A5FA; @elseif($pkg->tier_level==0) border-color:#6EE7B7; @endif">
                @if($pkg->badge_text)
                  <span class="pkg-card-badge" style="background:{{ $pkg->badge_bg }}; color:{{ $pkg->badge_color }};">{{ $pkg->badge_text }}</span>
                @endif
                <div class="pkg-card-title" @if($pkg->is_enterprise) style="color:#fff;" @endif>{{ $pkg->name }}</div>
                <div class="pkg-card-desc" @if($pkg->is_enterprise) style="color:#BFDBFE;" @endif>{{ $pkg->description }}</div>
                
                <div class="quota-rows">
                  @if($pkg->is_enterprise)
                    <div class="quota-row" style="background:rgba(255,255,255,0.1);">
                      <span class="qr-step-badge" style="background:#2563EB;">Step 1</span>
                      <span style="font-size:13px;font-weight:700;color:#93C5FD;">เลือกได้ไม่จำกัด</span>
                    </div>
                    <div class="quota-row" style="background:rgba(255,255,255,0.1);">
                      <span class="qr-step-badge" style="background:#7C3AED;">Step 2</span>
                      <span style="font-size:13px;font-weight:700;color:#C4B5FD;">เลือกได้ไม่จำกัด</span>
                    </div>
                    <div class="quota-row" style="background:rgba(255,255,255,0.1);">
                      <span class="qr-step-badge" style="background:#D97706;">Step 3</span>
                      <span style="font-size:13px;font-weight:700;color:#FCD34D;">เลือกได้ไม่จำกัด</span>
                    </div>
                  @elseif($pkg->tier_level == 0)
                    <div class="quota-row" style="background:rgba(255,255,255,0.7);">
                      <span style="font-size:13px;font-weight:700;color:#065F46;">สิทธิ์พื้นฐานครบทุกอย่าง</span>
                    </div>
                    <div class="quota-row" style="opacity:0.4;">
                      <span class="qr-step-badge" style="background:#C4B5FD;color:#5B21B6;">Step 1</span>
                      <span class="qr-none">ไม่รวมในแพ็คเกจนี้</span>
                    </div>
                  @else
                    {{-- Step 1 --}}
                    <div class="quota-row qr-s1" @if($pkg->step1_quota == 0) style="opacity:0.4;" @endif>
                      <span class="qr-step-badge">Step 1</span>
                      @if($pkg->step1_quota > 0)
                        <div class="qr-tokens">
                          @for($i=0; $i<$pkg->step1_quota; $i++) <span class="tok-filled tok-s1"></span> @endfor
                          @for($i=0; $i<(6-$pkg->step1_quota); $i++) <span class="tok-empty"></span> @endfor
                        </div>
                        <span class="qr-label">เลือกได้ {{ $pkg->step1_quota }} จาก 6</span>
                      @else
                        <span class="qr-none">ไม่รวมในแพ็คเกจนี้</span>
                      @endif
                    </div>
                    
                    {{-- Step 2 --}}
                    <div class="quota-row qr-s2" @if($pkg->step2_quota == 0) style="opacity:0.4;" @endif>
                      <span class="qr-step-badge">Step 2</span>
                      @if($pkg->step2_quota > 0)
                        <div class="qr-tokens">
                          @for($i=0; $i<$pkg->step2_quota; $i++) <span class="tok-filled tok-s2"></span> @endfor
                          @for($i=0; $i<(5-$pkg->step2_quota); $i++) <span class="tok-empty"></span> @endfor
                        </div>
                        <span class="qr-label">เลือกได้ {{ $pkg->step2_quota }} จาก 5</span>
                      @else
                        <span class="qr-none">ไม่รวมในแพ็คเกจนี้</span>
                      @endif
                    </div>

                    {{-- Step 3 --}}
                    @if($pkg->step3_quota > 0 || $pkg->tier_level >= 3)
                    <div class="quota-row qr-s3" @if($pkg->step3_quota == 0) style="opacity:0.4;" @endif>
                      <span class="qr-step-badge">Step 3</span>
                      @if($pkg->step3_quota > 0)
                        <div class="qr-tokens">
                          @for($i=0; $i<$pkg->step3_quota; $i++) <span class="tok-filled tok-s3"></span> @endfor
                          @for($i=0; $i<(7-$pkg->step3_quota); $i++) <span class="tok-empty"></span> @endfor
                        </div>
                        <span class="qr-label">เลือกได้ {{ $pkg->step3_quota }} จาก 7</span>
                      @else
                        <span class="qr-none">ไม่รวมในแพ็คเกจนี้</span>
                      @endif
                    </div>
                    @endif
                  @endif
                </div>

                @if(!empty($pkg->details))
                  <div class="pkg-services" style="margin-top:12px;">
                    <span style="font-size:11px;color:{{ $pkg->is_enterprise ? 'rgba(255,255,255,0.7)' : '#065F46' }};width:100%;margin-bottom:6px;font-weight:600;display:block;">รายละเอียดเพิ่มเติม:</span>
                    <div style="display:flex;flex-wrap:wrap;gap:4px;">
                      @foreach(array_map('trim', preg_split('/\r\n|\r|\n|,/', $pkg->details)) as $detail)
                        @if($detail)
                        <span class="svc-chip" style="background:{{ $pkg->is_enterprise ? 'rgba(255,255,255,0.15)' : 'rgba(255,255,255,0.7)' }};color:{{ $pkg->is_enterprise ? '#fff' : '#064E3B' }};font-size:11px;padding:4px 8px;border-radius:20px;white-space:nowrap;display:inline-flex;align-items:center;gap:4px;"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg> {{ $detail }}</span>
                        @endif
                      @endforeach
                    </div>
                  </div>
                @endif

              </div>
            @endforeach
          </div>
        </div>
        <button class="carousel-arrow next" id="pkg-next" onclick="pkgSlide(1)" aria-label="Next">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
        </button>
      </div>
      <div class="carousel-nav" id="pkg-nav">
        @foreach($packages as $index => $pkg)
          <button class="nav-dot {{ $loop->first ? 'active' : '' }}" onclick="pkgGoTo({{ $index }})"></button>
        @endforeach
      </div>
      <div class="carousel-counter" id="pkg-counter">1 / {{ count($packages) }}</div>

      {{-- Why Join --}}
      <hr class="divider">
      <div class="sec-label"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-3px; margin-right:4px;"><line x1="9" y1="18" x2="15" y2="18"></line><line x1="10" y1="22" x2="14" y2="22"></line><path d="M15.09 14c.18-.98.65-1.74 1.41-2.5A4.65 4.65 0 0 0 18 8 6 6 0 0 0 6 8c0 1 .23 2.23 1.5 3.5A4.61 4.61 0 0 1 8.91 14"></path></svg> ทำไมต้องเป็นสมาชิก TXEC?</div>
      <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:16px;margin-bottom:8px;">
        <div style="background:var(--light-bg);border-radius:10px;padding:16px 18px;">
          <div style="font-size:20px;margin-bottom:8px;"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-4px;"><circle cx="12" cy="12" r="10"></circle><path d="M2 12h20"></path><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg></div>
          <div style="font-size:13px;font-weight:700;color:var(--navy);margin-bottom:4px;">บริบทไทย</div>
          <div style="font-size:13px;color:#4B5563;">IOC และ Threat Behavior จากเหตุการณ์จริงในไทยและ ASEAN</div>
        </div>
        <div style="background:var(--light-bg);border-radius:10px;padding:16px 18px;">
          <div style="font-size:20px;margin-bottom:8px;"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-4px;"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg></div>
          <div style="font-size:13px;font-weight:700;color:var(--navy);margin-bottom:4px;">Real-time Alert</div>
          <div style="font-size:13px;color:#4B5563;">รู้ก่อนระบบถูกโจมตี ไม่ใช่รู้หลังจากเกิดเหตุ</div>
        </div>
        <div style="background:var(--light-bg);border-radius:10px;padding:16px 18px;">
          <div style="font-size:20px;margin-bottom:8px;"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-4px;"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg></div>
          <div style="font-size:13px;font-weight:700;color:var(--navy);margin-bottom:4px;">Community Model</div>
          <div style="font-size:13px;color:#4B5563;">ยิ่งมีสมาชิกมาก ข้อมูลยิ่งดี ทุกคนได้ประโยชน์ร่วมกัน</div>
        </div>
        <div style="background:var(--light-bg);border-radius:10px;padding:16px 18px;">
          <div style="font-size:20px;margin-bottom:8px;"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-3px; margin-right:4px;"><line x1="9" y1="18" x2="15" y2="18"></line><line x1="10" y1="22" x2="14" y2="22"></line><path d="M15.09 14c.18-.98.65-1.74 1.41-2.5A4.65 4.65 0 0 0 18 8 6 6 0 0 0 6 8c0 1 .23 2.23 1.5 3.5A4.61 4.61 0 0 1 8.91 14"></path></svg></div>
          <div style="font-size:13px;font-weight:700;color:var(--navy);margin-bottom:4px;">เลือกบริการได้</div>
          <div style="font-size:13px;color:#4B5563;">ไม่ต้องจ่ายสำหรับสิ่งที่ไม่ต้องการ เลือกตาม Need จริง</div>
        </div>
      </div>

    </div>{{-- /pitch-section --}}

    {{-- ══ REGISTRATION FORM ══ --}}
    <div class="form-section" id="registration-form">

      <span class="form-header-badge"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-3px; margin-right:4px;"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg> สมัครสมาชิก TXEC</span>
      <div class="sec-title">สร้างบัญชีผู้ใช้</div>
      <p class="sec-sub">สมัครฟรีวันนี้ — เข้าถึง Exclusive Content และ Threat Intelligence บริบทไทย</p>

      <form id="txec-form" novalidate>
        @csrf

        {{-- Section 0: Account Info --}}
        <p style="font-size:12px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase;color:var(--blue);margin-bottom:14px;">ข้อมูลบัญชีผู้ใช้</p>
        <div class="form-grid">

          <div class="form-group full">
            <label for="reg_email">อีเมล (ใช้สำหรับ Login) <span class="req">*</span></label>
            <input type="email" id="reg_email" name="email" placeholder="yourname@company.com" required>
          </div>

          <div class="form-group">
            <label for="reg_password">รหัสผ่าน <span class="req">*</span></label>
            <input type="password" id="reg_password" name="password" placeholder="อย่างน้อย 8 ตัวอักษร" required minlength="8">
          </div>

          <div class="form-group">
            <label for="reg_password_confirm">ยืนยันรหัสผ่าน <span class="req">*</span></label>
            <input type="password" id="reg_password_confirm" name="password_confirmation" placeholder="พิมพ์รหัสผ่านอีกครั้ง" required>
          </div>

        </div>


        @if(isset($registerForm))
        <div style="margin-bottom: 20px; padding: 20px; background: var(--light-bg); border-radius: 10px;">
          <p style="font-size:12px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase;color:var(--blue);margin-bottom:14px;">ข้อมูลทั่วไป (General Information)</p>
          <div class="form-grid">
            @php
              $placeholderMap = [
                'firstname' => 'เช่น สมชาย',
                'lastname' => 'เช่น ใจดี',
                'phone' => '0812345678',
                'org_name' => 'เช่น บริษัท ABC จำกัด',
                'position' => 'เช่น CISO, IT Manager'
              ];
            @endphp
            @foreach($registerForm->customFields as $field)
              @php 
                $value = old('custom_fields.'.$field->name); 
                $ph = $placeholderMap[$field->name] ?? '';
              @endphp
              @if($field->type === 'html_script')
                <div class="form-group full script-embed-card">
                    {!! $field->options !!}
                </div>
              @else
                <div class="form-group {{ in_array($field->type, ['textarea', 'radio', 'checkbox']) ? 'full' : '' }}">
                  <label for="cf_{{ $field->name }}">{{ $field->label }} @if($field->is_required) <span class="req">*</span> @endif</label>
                  @if($field->type === 'textarea')
                    <textarea id="cf_{{ $field->name }}" name="custom_fields[{{ $field->name }}]" {{ $field->is_required ? 'required' : '' }}>{{ $value }}</textarea>
                  @elseif($field->type === 'select')
                    <select id="cf_{{ $field->name }}" name="custom_fields[{{ $field->name }}]" {{ $field->is_required ? 'required' : '' }} style="box-sizing: border-box; width: 100%; display: block;">
                      <option value="" disabled {{ !$value ? 'selected' : '' }}>-- เลือก --</option>
                      @foreach(array_map('trim', preg_split('/\r\n|\r|\n/', $field->options ?? '')) as $opt)
                        @if($opt)
                        <option value="{{ $opt }}" {{ $value == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                        @endif
                      @endforeach
                    </select>
                  @elseif($field->type === 'radio')
                    <div style="display:flex;gap:15px;flex-wrap:wrap;margin-top:6px;">
                      @foreach(array_map('trim', preg_split('/\r\n|\r|\n/', $field->options ?? '')) as $opt)
                        @if($opt)
                        <label style="display:flex;align-items:center;gap:6px;cursor:pointer;"><input type="radio" name="custom_fields[{{ $field->name }}]" value="{{ $opt }}" {{ $value == $opt ? 'checked' : '' }} {{ $field->is_required ? 'required' : '' }}> {{ $opt }}</label>
                        @endif
                      @endforeach
                    </div>
                  @elseif($field->type === 'checkbox')
                    @php $valArray = is_array($value) ? $value : []; @endphp
                    <div style="display:flex;gap:15px;flex-wrap:wrap;margin-top:6px;">
                      @foreach(array_map('trim', preg_split('/\r\n|\r|\n/', $field->options ?? '')) as $opt)
                        @if($opt)
                        <label style="display:flex;align-items:center;gap:6px;cursor:pointer;"><input type="checkbox" name="custom_fields[{{ $field->name }}][]" value="{{ $opt }}" {{ in_array($opt, $valArray) ? 'checked' : '' }}> {{ $opt }}</label>
                        @endif
                      @endforeach
                    </div>
                  @else
                    @php
                      $isPhone = $field->type === 'tel' || stripos($field->name, 'phone') !== false || stripos($field->name, 'tel') !== false;
                    @endphp
                    <input type="{{ $field->type === 'email' ? 'email' : ($isPhone ? 'tel' : ($field->type === 'date' ? 'date' : 'text')) }}" id="cf_{{ $field->name }}" name="custom_fields[{{ $field->name }}]" value="{{ $value }}" placeholder="{{ $ph }}" {{ $field->is_required ? 'required' : '' }} {!! $isPhone ? 'maxlength="10" oninput="this.value=this.value.replace(/[^0-9]/g,\'\')"' : '' !!} style="box-sizing: border-box; width: 100%; display: block;">
                  @endif
                </div>
              @endif
            @endforeach
          </div>
        </div>
        @endif

        {{-- Section 3: Package Selection --}}
        <hr class="divider" style="margin:20px 0;">
        <p style="font-size:12px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase;color:var(--blue);margin-bottom:6px;">เลือกแพ็คเกจที่สนใจ <span class="req">*</span></p>
        <p style="font-size:13px;color:#6B7280;margin-bottom:16px;">เลือกแพ็คเกจเริ่มต้น — สามารถเปลี่ยนแปลงได้ภายหลัง</p>
        
        <div class="pkg-selector">
          @foreach($packages as $pkg)
          <div style="height: 100%; display: flex; flex-direction: column;">
            <input type="radio" name="selected_pkg" id="pkg_{{ $pkg->id }}" value="{{ $pkg->name }}" class="pkg-radio" {{ $loop->first ? 'checked' : '' }}>
            <label for="pkg_{{ $pkg->id }}" class="pkg-radio-label" title="{{ $pkg->description }}" style="flex: 1; @if($pkg->is_enterprise) background:linear-gradient(135deg,#0D0D1A,#1B3A8C);border-color:#2563EB; @endif">
              <span class="pkg-check" @if($pkg->is_enterprise) style="border-color:rgba(255,255,255,0.3);" @endif></span>
              <span class="pkg-radio-tier" style="background:{{ $pkg->badge_bg ?? '#D1FAE5' }};color:{{ $pkg->badge_color ?? '#065F46' }};">{{ $pkg->badge_text ?? $pkg->name }}</span>
              <div class="pkg-radio-name" @if($pkg->is_enterprise) style="color:#fff;" @endif>{{ $pkg->name }}</div>
              <div class="pkg-radio-desc" @if($pkg->is_enterprise) style="color:rgba(255,255,255,0.55);" @endif>{{ $pkg->description }}</div>
            </label>
          </div>
          @endforeach
        </div>

        {{-- PDPA --}}
        <div class="pdpa-box">
          <p>ข้อมูลที่กรอกจะถูกใช้เพื่อประกอบการจัดทำข้อเสนอและติดต่อกลับโดยทีมงาน TXEC by SOSECURE เท่านั้น ข้อมูลของท่านจะถูกเก็บรักษาอย่างปลอดภัยตาม <a href="{{ route('txec.privacy', app()->getLocale() ?? 'th') }}" target="_blank">นโยบายความเป็นส่วนตัว</a> และ พ.ร.บ. คุ้มครองข้อมูลส่วนบุคคล (PDPA)</p>
          <div class="pdpa-consent">
            <input type="checkbox" id="pdpa" name="consent" value="yes" required>
            <label for="pdpa">ข้าพเจ้ายินยอมให้ TXEC by SOSECURE เก็บรวบรวมและใช้ข้อมูลส่วนบุคคลเพื่อวัตถุประสงค์ดังกล่าว <span class="req">*</span></label>
          </div>
        </div>

        {{-- Submit --}}
        <div class="submit-row">
          <button type="submit" class="btn-submit" id="submitBtn">สมัครสมาชิก TXEC</button>
          <div style="font-size:11px; color:#9CA3AF; text-align:center; margin-top:8px;">This site is protected by reCAPTCHA and the Google <a href="https://policies.google.com/privacy" target="_blank" style="color:#9CA3AF;text-decoration:underline;">Privacy Policy</a> and <a href="https://policies.google.com/terms" target="_blank" style="color:#9CA3AF;text-decoration:underline;">Terms of Service</a> apply.</div>
          <p class="submit-note" style="margin-top:8px;"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px; margin-right:2px;"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg> ข้อมูลของคุณปลอดภัย • ทีมงานจะติดต่อกลับภายใน 1 วันทำการ</p>
        </div>

      </form>

      {{-- Success Message --}}
      <div id="successMsg" class="success-msg" style="display:none;background:#F0FDF4;border:1.5px solid #BBF7D0;border-radius:12px;padding:40px 24px;text-align:center;margin-top:20px;">
        <div style="width:64px;height:64px;background:#10B981;color:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;font-size:28px;"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg></div>
        <h3 style="color:#065F46;font-size:22px;margin-bottom:10px;">ลงทะเบียนสำเร็จ!</h3>
        <p style="color:#064E3B;font-size:15px;margin-bottom:24px;">ทีมงาน TXEC ได้รับข้อมูลของคุณเรียบร้อยแล้ว<br>เราจะติดต่อกลับหาท่านโดยเร็วที่สุด</p>
        <a href="{{ url('/') }}" style="display:inline-block;padding:12px 32px;background:var(--navy);color:#fff;border-radius:8px;text-decoration:none;font-weight:700;">กลับหน้าแรก</a>
      </div>

    </div>{{-- /form-section --}}

  </div>{{-- /page-wrap --}}

  {{-- OTP Modal Overlay --}}
  <div id="otpOverlay" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.6);z-index:9998;backdrop-filter:blur(4px);"></div>
  
  {{-- OTP Modal Box --}}
  <div id="otpModal" style="display:none;position:fixed;top:50%;left:50%;transform:translate(-50%,-50%);background:#fff;border-radius:16px;box-shadow:0 25px 50px -12px rgba(0,0,0,0.25);z-index:9999;width:90%;max-width:400px;padding:32px;text-align:center;">
    <button type="button" onclick="document.getElementById('otpOverlay').style.display='none'; document.getElementById('otpModal').style.display='none'; clearInterval(otpCountdownInterval);" style="position:absolute; top:16px; right:16px; background:none; border:none; cursor:pointer; color:#9CA3AF; padding:4px; border-radius:50%; display:flex; align-items:center; justify-content:center; transition:background 0.2s, color 0.2s;" onmouseover="this.style.background='#F3F4F6';this.style.color='#4B5563'" onmouseout="this.style.background='none';this.style.color='#9CA3AF'">
      <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
    </button>
    <div style="width:64px;height:64px;background:#EFF6FF;color:#2563EB;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;">
      <svg width="32" height="32" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
    </div>
    <h3 style="font-size:22px;color:var(--navy);font-weight:700;margin-bottom:8px;">ยืนยันอีเมลของคุณ</h3>
    <p style="color:#6B7280;font-size:14px;margin-bottom:16px;">เราได้ส่งรหัส OTP 6 หลักไปที่อีเมลของคุณแล้ว<br>กรุณากรอกรหัสเพื่อเสร็จสิ้นการสมัครสมาชิก</p>
    
    <div id="otpRefDisplay" style="color:#4B5563;font-size:15px;font-weight:600;margin-bottom:8px;display:none;">
      Ref: <span id="otpRefCode"></span>
    </div>
    
    <div id="otpTimerDisplay" style="color:#F59E0B;font-size:15px;font-weight:600;margin-bottom:16px;display:none;">
      รหัสจะหมดอายุใน <span id="otpCountdown">05:00</span>
    </div>

    <form id="otpForm">
      <input type="text" inputmode="numeric" autocomplete="one-time-code" id="otpInput" maxlength="6" pattern="\d{6}" required placeholder="000000" style="width:100%;text-align:center;font-size:28px;letter-spacing:10px;padding:12px;border:2px solid #E5E7EB;border-radius:8px;margin-bottom:16px;outline:none;transition:border-color 0.2s;" onfocus="this.style.borderColor='var(--blue)'" onblur="this.style.borderColor='#E5E7EB'" oninvalid="this.setCustomValidity('โปรดกรอกจำนวนให้ครบ')" oninput="this.value=this.value.replace(/[^0-9]/g,''); this.setCustomValidity('');">
      <div id="otpErrorMsg" style="color:#EF4444;font-size:13px;margin-bottom:16px;display:none;">รหัส OTP ไม่ถูกต้อง กรุณาลองใหม่</div>
      
      <button type="submit" id="btnVerifyOtp" style="width:100%;padding:14px;background:var(--blue);color:#fff;border:none;border-radius:8px;font-weight:700;cursor:pointer;font-size:16px;margin-bottom:16px;transition:background 0.2s;">
        ยืนยันรหัส OTP
      </button>
    </form>
    
    <div id="resendOtpContainer" style="font-size:13px;color:#6B7280;display:none;">
      ไม่ได้รับอีเมล? <button type="button" id="btnResendOtp" style="background:none;border:none;color:var(--blue);font-weight:600;cursor:pointer;padding:0;text-decoration:underline;">ส่งรหัสใหม่</button>
    </div>
  </div>

@endsection

@section('scripts')
@if(!empty(config('services.recaptcha.site_key')))
<script src="https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.site_key') }}"></script>
@endif
<script>
/* ── PACKAGE CAROUSEL ── */
(function() {
  var current = 0, total = 6;
  var track = document.getElementById('pkg-track');
  var dots = document.querySelectorAll('#pkg-nav .nav-dot');
  var counter = document.getElementById('pkg-counter');
  var prevBtn = document.getElementById('pkg-prev');
  var nextBtn = document.getElementById('pkg-next');

  function updateCarousel(animate) {
    if (!track) return;
    track.style.transition = animate === false ? 'none' : 'transform 0.42s cubic-bezier(0.4,0,0.2,1)';
    track.style.transform = 'translateX(-' + (current * 100) + '%)';
    dots.forEach(function(d, i) { d.classList.toggle('active', i === current); });
    if (counter) counter.textContent = (current + 1) + ' / ' + total;
    if (prevBtn) prevBtn.disabled = current === 0;
    if (nextBtn) nextBtn.disabled = current === total - 1;
  }

  window.pkgSlide = function(dir) { current = Math.max(0, Math.min(total - 1, current + dir)); updateCarousel(); };
  window.pkgGoTo = function(idx) { current = idx; updateCarousel(); };
  updateCarousel(false);
})();

/* ── PACKAGE RADIO → SHOW/HIDE NEEDS SECTION ── */
document.addEventListener('DOMContentLoaded', function() {
  var radios = document.querySelectorAll('input[name="selected_pkg"]');
  var needsSection = document.getElementById('needs-section');

  function toggleNeeds() {
    if (!needsSection) return;
    var selected = document.querySelector('input[name="selected_pkg"]:checked');
    if (selected && selected.value !== 'Free') {
      needsSection.classList.add('show');
    } else {
      needsSection.classList.remove('show');
    }
  }

  radios.forEach(function(r) { r.addEventListener('change', toggleNeeds); });
  toggleNeeds(); // ตั้งค่าเริ่มต้น

  /* ── PRE-FILL FROM URL PARAM ── */
  var urlParams = new URLSearchParams(window.location.search);
  var pkgParam = urlParams.get('pkg');
  if (pkgParam) {
    radios.forEach(function(r) {
      if (r.value.toLowerCase().includes(pkgParam.toLowerCase())) {
        r.checked = true;
        toggleNeeds();
      }
    });
  }

  var indParam = urlParams.get('industry');
  if (indParam) {
      var indEl = document.getElementById('cf_industry');
      if (indEl) {
          Array.from(indEl.options).forEach(function(opt) {
              if (opt.value === indParam) opt.selected = true;
          });
      }
  }

  var regParam = urlParams.get('region');
  if (regParam) {
      var regEl = document.getElementById('cf_region');
      if (regEl) {
          Array.from(regEl.options).forEach(function(opt) {
              if (opt.value === regParam) opt.selected = true;
          });
      }
  }

  /* ── PDPA CHECKBOX LOGIC ── */
  var pdpaCheckbox = document.getElementById('pdpa');
  var submitBtn = document.getElementById('submitBtn');
  if (pdpaCheckbox && submitBtn) {
      submitBtn.disabled = !pdpaCheckbox.checked;
      submitBtn.style.opacity = pdpaCheckbox.checked ? '1' : '0.5';
      submitBtn.style.cursor = pdpaCheckbox.checked ? 'pointer' : 'not-allowed';
      pdpaCheckbox.addEventListener('change', function() {
          submitBtn.disabled = !this.checked;
          submitBtn.style.opacity = this.checked ? '1' : '0.5';
          submitBtn.style.cursor = this.checked ? 'pointer' : 'not-allowed';
      });
  }

  /* ── FORM SUBMISSION ── */
  var form = document.getElementById('txec-form');
  var successMsg = document.getElementById('successMsg');

  if (form) {
    var clearError = function(e) {
      var el = e.target;
      if (el.classList && el.classList.contains('input-error')) {
          el.classList.remove('input-error');
      }
      var group = el.closest ? el.closest('.form-group') : null;
      if (group) {
          var err = group.querySelector('.field-error');
          if (err) err.remove();
      } else if (el.parentNode) {
          var err = el.parentNode.querySelector('.field-error');
          if (err) err.remove();
      }
    };
    form.addEventListener('input', clearError);
    form.addEventListener('change', clearError);

    form.addEventListener('submit', function(e) {
      e.preventDefault();

      var emailInput = document.getElementById('reg_email');
      if (emailInput && emailInput.value) {
          var freeDomains = ['gmail.com', 'yahoo.com', 'hotmail.com', 'outlook.com', 'live.com', 'icloud.com', 'mail.com', 'aol.com', 'protonmail.com'];
          var domain = emailInput.value.split('@')[1];
          if (domain && freeDomains.includes(domain.toLowerCase())) {
              emailInput.classList.add('input-error');
              emailInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
              Swal.fire({
                  icon: 'warning',
                  title: 'อีเมลไม่รองรับ',
                  text: 'กรุณาใช้อีเมลขององค์กร (ไม่อนุญาตให้อีเมลฟรี เช่น @gmail.com)',
                  confirmButtonColor: '#002C6A',
                  returnFocus: false
              }).then(function() {
                  emailInput.focus();
              });
              return;
          }
      }

      submitBtn.disabled = true;
      submitBtn.innerHTML = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px; margin-right:4px;"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg> กำลังส่งข้อมูล...';

      // ล้าง error เดิม
      document.querySelectorAll('.field-error').forEach(function(el) { el.remove(); });
      document.querySelectorAll('.input-error').forEach(function(el) { el.classList.remove('input-error'); });

      var formData = new FormData(form);

      // เพิ่ม package value จาก radio
      var selectedPkg = document.querySelector('input[name="selected_pkg"]:checked');
      if (selectedPkg) formData.append('package', selectedPkg.value);

      function sendRegisterRequest() {
          fetch('{{ route('txec.register.submit', ['locale' => app()->getLocale()]) }}', {
            method: 'POST',
            headers: {
              'Accept': 'application/json',
              'X-CSRF-TOKEN': formData.get('_token') || ''
            },
            body: formData
          }).then(function(res) {
            return res.json().then(function(data) { return { status: res.status, data: data }; });
          }).then(function(result) {
            if (result.status === 422 && result.data.errors) {
              // แสดง validation errors
              submitBtn.disabled = false;
              submitBtn.innerHTML = 'สมัครสมาชิก TXEC';
              var errorMessages = [];
              Object.entries(result.data.errors).forEach(function([field, messages]) {
                errorMessages.push(messages[0]);
                var searchField = field;
                if (field.includes('.')) {
                  var parts = field.split('.');
                  searchField = parts[0] + '[' + parts.slice(1).join('][') + ']';
                }
                
                var targetInputs = [];
                var mainInput = form.querySelector('[name="' + searchField + '"]');
                if (mainInput) targetInputs.push(mainInput);
                
                // If it's a password mismatch error, also highlight password_confirmation
                if (field === 'password' && messages[0].includes('ไม่ตรงกัน')) {
                    var confirmInput = form.querySelector('[name="password_confirmation"]');
                    if (confirmInput) targetInputs.push(confirmInput);
                }

                targetInputs.forEach(function(input) {
                  input.classList.add('input-error');
                  var errEl = document.createElement('div');
                  errEl.className = 'field-error';
                  errEl.textContent = messages[0];
                  // If it's a radio/checkbox group, we might want to append to the parent
                  if (input.type === 'radio' || input.type === 'checkbox') {
                      input.closest('.form-group') ? input.closest('.form-group').appendChild(errEl) : input.parentNode.appendChild(errEl);
                  } else {
                      input.parentNode.appendChild(errEl);
                  }
                });
              });
              // Scroll to first error
              var firstError = form.querySelector('.input-error');
              if (firstError) {
                  firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
              } else {
                  if (typeof Swal !== 'undefined') {
                      Swal.fire({
                          toast: true, position: 'top-end', icon: 'error',
                          title: 'พบข้อผิดพลาด', html: errorMessages.join('<br>'),
                          showConfirmButton: false, timer: 6000, timerProgressBar: true
                      });
                  } else {
                      alert("พบข้อผิดพลาด:\n" + errorMessages.join("\n"));
                  }
              }
            } else if (result.data.success) {
              if (result.data.require_otp) {
                  // แสดง OTP Modal
                  submitBtn.disabled = false;
                  submitBtn.innerHTML = 'สมัครสมาชิก TXEC'; // คืนค่าปุ่ม
                  document.getElementById('otpOverlay').style.display = 'block';
                  document.getElementById('otpModal').style.display = 'block';
                  document.getElementById('otpInput').focus();
                  
                  if (result.data.ref) {
                      document.getElementById('otpRefCode').textContent = result.data.ref;
                      document.getElementById('otpRefDisplay').style.display = 'block';
                  }
                  
                  // เริ่มจับเวลา 5 นาที (300 วินาที)
                  if (typeof startOtpTimer === 'function') startOtpTimer(300);
              } else if (result.data.redirect) {
                  window.location.href = result.data.redirect;
              } else {
                  form.style.display = 'none';
                  successMsg.style.display = 'block';
                  window.scrollTo({ top: successMsg.offsetTop - 150, behavior: 'smooth' });
              }
            } else {
              submitBtn.disabled = false;
              submitBtn.innerHTML = 'สมัครสมาชิก TXEC';
              if (typeof Swal !== 'undefined') {
                  Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: 'ผิดพลาด', text: result.data.message || 'เกิดข้อผิดพลาด กรุณาลองใหม่', showConfirmButton: false, timer: 5000, timerProgressBar: true });
              } else {
                  alert(result.data.message || 'เกิดข้อผิดพลาด กรุณาลองใหม่');
              }
            }
          }).catch(function(err) {
            console.error('Error:', err);
            submitBtn.disabled = false;
            submitBtn.innerHTML = 'สมัครสมาชิก TXEC';
            if (typeof Swal !== 'undefined') {
                Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: 'การเชื่อมต่อขัดข้อง', text: 'เกิดข้อผิดพลาดในการเชื่อมต่อ กรุณาลองใหม่', showConfirmButton: false, timer: 5000, timerProgressBar: true });
            } else {
                alert('เกิดข้อผิดพลาดในการเชื่อมต่อ กรุณาลองใหม่');
            }
          });
      } // end sendRegisterRequest

      if (typeof grecaptcha !== 'undefined' && '{{ config('services.recaptcha.site_key') }}') {
          grecaptcha.ready(function() {
              grecaptcha.execute('{{ config('services.recaptcha.site_key') }}', {action: 'submit'}).then(function(token) {
                  if (typeof Swal !== 'undefined') {
                      Swal.fire({
                          toast: true,
                          position: 'top-end',
                          icon: 'success',
                          title: 'ตรวจสอบระบบความปลอดภัยสำเร็จ',
                          showConfirmButton: false,
                          timer: 2000
                      });
                  }
                  formData.append('g-recaptcha-response', token);
                  sendRegisterRequest();
              }).catch(function(error) {
                  submitBtn.disabled = false;
                  submitBtn.innerHTML = 'สมัครสมาชิก TXEC';
                  if (typeof Swal !== 'undefined') {
                      Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: 'การตรวจสอบล้มเหลว', text: 'ไม่สามารถยืนยันตัวตนผ่าน reCAPTCHA ได้', showConfirmButton: false, timer: 5000 });
                  }
              });
          });
      } else {
          sendRegisterRequest();
      }
    });
  }

  /* ── OTP LOGIC ── */
  var otpForm = document.getElementById('otpForm');
  var otpCountdownInterval;
  
  function startOtpTimer(durationSeconds) {
      clearInterval(otpCountdownInterval);
      var timerDisplay = document.getElementById('otpTimerDisplay');
      var countdownEl = document.getElementById('otpCountdown');
      var btnVerify = document.getElementById('btnVerifyOtp');
      var otpInput = document.getElementById('otpInput');
      var errormsg = document.getElementById('otpErrorMsg');
      var resendContainer = document.getElementById('resendOtpContainer');
      
      timerDisplay.style.display = 'block';
      btnVerify.disabled = false;
      otpInput.disabled = false;
      if (resendContainer) resendContainer.style.display = 'none';
      
      var timer = durationSeconds, minutes, seconds;
      otpCountdownInterval = setInterval(function () {
          minutes = parseInt(timer / 60, 10);
          seconds = parseInt(timer % 60, 10);

          minutes = minutes < 10 ? "0" + minutes : minutes;
          seconds = seconds < 10 ? "0" + seconds : seconds;

          countdownEl.textContent = minutes + ":" + seconds;

          if (--timer < 0) {
              clearInterval(otpCountdownInterval);
              countdownEl.textContent = "00:00";
              timerDisplay.style.color = '#EF4444';
              btnVerify.disabled = true;
              otpInput.disabled = true;
              errormsg.textContent = 'รหัส OTP หมดอายุแล้ว กรุณากดส่งรหัสใหม่';
              errormsg.style.display = 'block';
              if (resendContainer) resendContainer.style.display = 'block';
          } else {
              timerDisplay.style.color = '#F59E0B';
          }
      }, 1000);
  }

  if (otpForm) {
      otpForm.addEventListener('submit', function(e) {
          e.preventDefault();
          var otp = document.getElementById('otpInput').value;
          var btnVerify = document.getElementById('btnVerifyOtp');
          var errormsg = document.getElementById('otpErrorMsg');
          
          btnVerify.disabled = true;
          btnVerify.innerHTML = 'กำลังตรวจสอบ...';
          errormsg.style.display = 'none';
          
          fetch('{{ route("txec.register.verify-otp", ["locale" => app()->getLocale()]) }}', {
              method: 'POST',
              headers: {
                  'Content-Type': 'application/json',
                  'Accept': 'application/json',
                  'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
              },
              body: JSON.stringify({ otp: otp })
          }).then(res => res.json()).then(data => {
              if (data.success) {
                  clearInterval(otpCountdownInterval);
                  document.getElementById('otpModal').innerHTML = '<div style="padding: 20px;"><div style="width:64px;height:64px;background:#10B981;color:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;font-size:28px;"><svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg></div><h3 style="color:#065F46;font-size:22px;margin-bottom:10px;">ยืนยันสำเร็จ</h3></div>';
                  setTimeout(() => {
                      if (data.redirect) window.location.href = data.redirect;
                  }, 1500);
              } else {
                  btnVerify.disabled = false;
                  btnVerify.innerHTML = 'ยืนยันรหัส OTP';
                  errormsg.textContent = data.message || 'รหัส OTP ไม่ถูกต้อง';
                  errormsg.style.display = 'block';
              }
          }).catch(err => {
              btnVerify.disabled = false;
              btnVerify.innerHTML = 'ยืนยันรหัส OTP';
              errormsg.textContent = 'เกิดข้อผิดพลาดในการเชื่อมต่อ';
              errormsg.style.display = 'block';
          });
      });
      
      document.getElementById('btnResendOtp').addEventListener('click', function() {
          var btnResend = this;
          var errormsg = document.getElementById('otpErrorMsg');
          btnResend.disabled = true;
          btnResend.textContent = 'กำลังส่ง...';
          
          fetch('{{ route("txec.register.resend-otp", ["locale" => app()->getLocale()]) }}', {
              method: 'POST',
              headers: {
                  'Accept': 'application/json',
                  'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
              }
          }).then(res => res.json()).then(data => {
              if (data.success) {
                  // รีเซ็ตการแจ้งเตือนและการนับเวลา
                  errormsg.style.display = 'none';
                  document.getElementById('otpInput').value = '';
                  if (data.ref) {
                      document.getElementById('otpRefCode').textContent = data.ref;
                      document.getElementById('otpRefDisplay').style.display = 'block';
                  }
                  startOtpTimer(300); // 5 นาที = 300 วินาที
                  
                  btnResend.textContent = 'ส่งรหัสใหม่';
                  btnResend.disabled = false;
              } else {
                  alert(data.message || 'เกิดข้อผิดพลาดในการขอรหัสใหม่');
                  btnResend.disabled = false;
                  btnResend.textContent = 'ส่งรหัสใหม่';
              }
          });
      });
  }
});
function autoFillFromUrl() {
  var params = new URLSearchParams(window.location.search);
  var region = params.get('region');
  var industry = params.get('industry');

  if (region) {
    var regionEl = document.getElementById('cf_region');
    if (regionEl) regionEl.value = region;
  }

  if (industry) {
    var industryEl = document.getElementById('cf_industry');
    if (industryEl) industryEl.value = industry;
  }
}

window.addEventListener('pageshow', function() {
  var form = document.getElementById('txec-form');
  if (form) form.reset();
  
  // Apply auto-fill after reset
  autoFillFromUrl();
});

document.addEventListener('DOMContentLoaded', autoFillFromUrl);


</script>
@endsection
