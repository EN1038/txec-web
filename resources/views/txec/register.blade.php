@extends('layouts.txec')

@section('title', 'สมัครสมาชิก TXEC — Thailand Threat eXchange and Enhanced Cybersecurity')

@section('styles')
  <link rel="stylesheet" href="{{ asset('css/txec/register.css') }}">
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
      grid-template-columns: repeat(3, 1fr);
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
    .pkg-radio-desc { font-size: 11.5px; color: var(--gray, #6B7280); margin-top: 2px; line-height: 1.4; }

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

    @media (max-width: 640px) {
      .pkg-selector { grid-template-columns: 1fr 1fr; }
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
        <div class="base-grid">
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
        <button class="carousel-arrow prev" id="pkg-prev" onclick="pkgSlide(-1)" aria-label="Previous">&#8249;</button>
        <div class="pkg-carousel">
          <div class="pkg-track" id="pkg-track">

            {{-- Free --}}
            <div class="pkg-card" data-num="F" style="background:linear-gradient(145deg,#F0FDF4,#D1FAE5);border-color:#6EE7B7;">
              <span class="pkg-card-badge" style="background:#065F46;"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-3px; margin-right:4px;"><polyline points="20 12 20 22 4 22 4 12"></polyline><rect x="2" y="7" width="20" height="5"></rect><line x1="12" y1="22" x2="12" y2="7"></line><path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"></path><path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"></path></svg> Free</span>
              <div class="pkg-card-title" style="color:#064E3B;">เริ่มต้นฟรี ไม่มีค่าใช้จ่าย</div>
              <div class="pkg-card-desc" style="color:#047857;">เหมาะกับองค์กรที่ต้องการทดลองใช้งาน หรือต้องการ Threat Intelligence พื้นฐานก่อน</div>
              <div class="quota-rows">
                <div class="quota-row" style="background:rgba(255,255,255,0.7);">
                  <span style="font-size:13px;"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-3px; margin-right:4px;"><polyline points="20 12 20 22 4 22 4 12"></polyline><rect x="2" y="7" width="20" height="5"></rect><line x1="12" y1="22" x2="12" y2="7"></line><path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"></path><path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"></path></svg></span>
                  <span style="font-size:13px;font-weight:700;color:#065F46;">สิทธิ์พื้นฐานครบทุกอย่าง</span>
                </div>
                <div class="quota-row" style="opacity:0.4;">
                  <span class="qr-step-badge" style="background:#C4B5FD;color:#5B21B6;">Step 1</span>
                  <span class="qr-none">ไม่รวมในแพ็คเกจนี้</span>
                </div>
              </div>
              <div class="pkg-services">
                <span style="font-size:11px;color:#065F46;width:100%;margin-bottom:2px;font-weight:600;">ได้รับทันทีเมื่อสมัคร:</span>
                <span class="svc-chip" style="background:rgba(255,255,255,0.7);color:#064E3B;">Common IOC / MISP</span>
                <span class="svc-chip" style="background:rgba(255,255,255,0.7);color:#064E3B;">Threat News</span>
                <span class="svc-chip" style="background:rgba(255,255,255,0.7);color:#064E3B;">Monthly Report</span>
                <span class="svc-chip" style="background:rgba(255,255,255,0.7);color:#064E3B;">Workshop</span>
              </div>
            </div>

            {{-- Tier 1 --}}
            <div class="pkg-card tier1" data-num="1">
              <span class="pkg-card-badge"><svg width="16" height="16" viewBox="0 0 24 24" fill="#FBBF24" stroke="#FBBF24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px; margin-right:2px;"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg> Tier 1</span>
              <div class="pkg-card-title">เริ่มต้นความปลอดภัย</div>
              <div class="pkg-card-desc">เหมาะกับองค์กรที่ต้องการวางรากฐาน Cyber Security ครั้งแรก</div>
              <div class="quota-rows">
                <div class="quota-row qr-s1">
                  <span class="qr-step-badge">Step 1</span>
                  <div class="qr-tokens">
                    <span class="tok-filled tok-s1"></span><span class="tok-filled tok-s1"></span>
                    <span class="tok-empty"></span><span class="tok-empty"></span><span class="tok-empty"></span><span class="tok-empty"></span>
                  </div>
                  <span class="qr-label">เลือกได้ 2 จาก 6 บริการ</span>
                </div>
                <div class="quota-row qr-s2" style="opacity:0.4;">
                  <span class="qr-step-badge" style="background:#C4B5FD;color:#5B21B6;">Step 2</span>
                  <span class="qr-none">ไม่รวมในแพ็คเกจนี้</span>
                </div>
              </div>
            </div>

            {{-- Tier 2 --}}
            <div class="pkg-card tier2" data-num="2">
              <span class="pkg-card-badge"><svg width="16" height="16" viewBox="0 0 24 24" fill="#FBBF24" stroke="#FBBF24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px; margin-right:2px;"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg><svg width="16" height="16" viewBox="0 0 24 24" fill="#FBBF24" stroke="#FBBF24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px; margin-right:2px;"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg> Tier 2</span>
              <div class="pkg-card-title">รักษาความปลอดภัยเชิงรุก</div>
              <div class="pkg-card-desc">เพิ่มมิติการทดสอบเชิงรุก พร้อมรับมือกับ Cyber Threat ขั้นต้น</div>
              <div class="quota-rows">
                <div class="quota-row qr-s1">
                  <span class="qr-step-badge">Step 1</span>
                  <div class="qr-tokens">
                    <span class="tok-filled tok-s1"></span><span class="tok-filled tok-s1"></span>
                    <span class="tok-empty"></span><span class="tok-empty"></span><span class="tok-empty"></span><span class="tok-empty"></span>
                  </div>
                  <span class="qr-label">เลือกได้ 2 จาก 6</span>
                </div>
                <div class="quota-row qr-s2">
                  <span class="qr-step-badge">Step 2</span>
                  <div class="qr-tokens">
                    <span class="tok-filled tok-s2"></span>
                    <span class="tok-empty"></span><span class="tok-empty"></span><span class="tok-empty"></span><span class="tok-empty"></span>
                  </div>
                  <span class="qr-label">เลือกได้ 1 จาก 5</span>
                </div>
              </div>
            </div>

            {{-- Tier 3 --}}
            <div class="pkg-card tier3" data-num="3">
              <span class="pkg-card-badge"><svg width="16" height="16" viewBox="0 0 24 24" fill="#FBBF24" stroke="#FBBF24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px; margin-right:2px;"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg><svg width="16" height="16" viewBox="0 0 24 24" fill="#FBBF24" stroke="#FBBF24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px; margin-right:2px;"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg><svg width="16" height="16" viewBox="0 0 24 24" fill="#FBBF24" stroke="#FBBF24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px; margin-right:2px;"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg> Tier 3</span>
              <div class="pkg-card-title">ความปลอดภัยระดับกลาง</div>
              <div class="pkg-card-desc">ครอบคลุม 3 Step ครั้งแรก เหมาะกับองค์กรที่ต้องการ Coverage หลายด้าน</div>
              <div class="quota-rows">
                <div class="quota-row qr-s1">
                  <span class="qr-step-badge">Step 1</span>
                  <div class="qr-tokens">
                    <span class="tok-filled tok-s1"></span><span class="tok-filled tok-s1"></span><span class="tok-filled tok-s1"></span>
                    <span class="tok-empty"></span><span class="tok-empty"></span><span class="tok-empty"></span>
                  </div>
                  <span class="qr-label">เลือกได้ 3 จาก 6</span>
                </div>
                <div class="quota-row qr-s2">
                  <span class="qr-step-badge">Step 2</span>
                  <div class="qr-tokens">
                    <span class="tok-filled tok-s2"></span>
                    <span class="tok-empty"></span><span class="tok-empty"></span><span class="tok-empty"></span><span class="tok-empty"></span>
                  </div>
                  <span class="qr-label">เลือกได้ 1 จาก 5</span>
                </div>
                <div class="quota-row qr-s3">
                  <span class="qr-step-badge">Step 3</span>
                  <div class="qr-tokens">
                    <span class="tok-filled tok-s3"></span>
                    <span class="tok-empty"></span><span class="tok-empty"></span><span class="tok-empty"></span>
                  </div>
                  <span class="qr-label">เลือกได้ 1 จาก 7</span>
                </div>
              </div>
            </div>

            {{-- Tier 4 --}}
            <div class="pkg-card tier4" data-num="4">
              <span class="pkg-card-badge"><svg width="16" height="16" viewBox="0 0 24 24" fill="#FBBF24" stroke="#FBBF24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px; margin-right:2px;"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg><svg width="16" height="16" viewBox="0 0 24 24" fill="#FBBF24" stroke="#FBBF24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px; margin-right:2px;"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg><svg width="16" height="16" viewBox="0 0 24 24" fill="#FBBF24" stroke="#FBBF24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px; margin-right:2px;"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg><svg width="16" height="16" viewBox="0 0 24 24" fill="#FBBF24" stroke="#FBBF24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px; margin-right:2px;"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg> Tier 4</span>
              <div class="pkg-card-title">ความปลอดภัยขั้นสูง</div>
              <div class="pkg-card-desc">ขยาย Step 2 เป็น 2 บริการ ตอบโจทย์องค์กรที่ต้องการ Proactive Security จริงจัง</div>
              <div class="quota-rows">
                <div class="quota-row qr-s1">
                  <span class="qr-step-badge">Step 1</span>
                  <div class="qr-tokens">
                    <span class="tok-filled tok-s1"></span><span class="tok-filled tok-s1"></span><span class="tok-filled tok-s1"></span>
                    <span class="tok-empty"></span><span class="tok-empty"></span><span class="tok-empty"></span>
                  </div>
                  <span class="qr-label">เลือกได้ 3 จาก 6</span>
                </div>
                <div class="quota-row qr-s2">
                  <span class="qr-step-badge">Step 2</span>
                  <div class="qr-tokens">
                    <span class="tok-filled tok-s2"></span><span class="tok-filled tok-s2"></span>
                    <span class="tok-empty"></span><span class="tok-empty"></span><span class="tok-empty"></span>
                  </div>
                  <span class="qr-label">เลือกได้ 2 จาก 5</span>
                </div>
                <div class="quota-row qr-s3">
                  <span class="qr-step-badge">Step 3</span>
                  <div class="qr-tokens">
                    <span class="tok-filled tok-s3"></span>
                    <span class="tok-empty"></span><span class="tok-empty"></span><span class="tok-empty"></span>
                  </div>
                  <span class="qr-label">เลือกได้ 1 จาก 7</span>
                </div>
              </div>
            </div>

            {{-- Enterprise --}}
            <div class="pkg-card enterprise" data-num="★">
              <span class="pkg-card-badge"><svg width="16" height="16" viewBox="0 0 24 24" fill="#60A5FA" stroke="#60A5FA" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px; margin-right:2px;"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg> Enterprise</span>
              <div class="pkg-card-title" style="color:#fff;">ปรับแต่งได้ทุกมิติ</div>
              <div class="pkg-card-desc">ออกแบบแพ็คเกจร่วมกับทีม TXEC — ไม่มีข้อจำกัดด้าน Step หรือจำนวนบริการ</div>
              <div class="quota-rows">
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
              </div>
            </div>

          </div>
        </div>
        <button class="carousel-arrow next" id="pkg-next" onclick="pkgSlide(1)" aria-label="Next">&#8250;</button>
      </div>
      <div class="carousel-nav" id="pkg-nav">
        <button class="nav-dot active" onclick="pkgGoTo(0)"></button>
        <button class="nav-dot" onclick="pkgGoTo(1)"></button>
        <button class="nav-dot" onclick="pkgGoTo(2)"></button>
        <button class="nav-dot" onclick="pkgGoTo(3)"></button>
        <button class="nav-dot" onclick="pkgGoTo(4)"></button>
        <button class="nav-dot" onclick="pkgGoTo(5)"></button>
      </div>
      <div class="carousel-counter" id="pkg-counter">1 / 6</div>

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

        <hr class="divider" style="margin:20px 0;">

        {{-- Section 1: Personal Info --}}
        <p style="font-size:12px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase;color:var(--blue);margin-bottom:14px;">ข้อมูลส่วนตัว</p>
        <div class="form-grid">

          <div class="form-group">
            <label for="firstname">ชื่อ <span class="req">*</span></label>
            <input type="text" id="firstname" name="firstname" placeholder="เช่น สมชาย" required>
          </div>

          <div class="form-group">
            <label for="lastname">นามสกุล <span class="req">*</span></label>
            <input type="text" id="lastname" name="lastname" placeholder="เช่น ใจดี" required>
          </div>

          <div class="form-group">
            <label for="birthdate">วันเกิด</label>
            <input type="date" id="birthdate" name="birthdate">
          </div>

          <div class="form-group">
            <label for="gender">เพศ</label>
            <select id="gender" name="gender">
              <option value="" disabled selected>— เลือกเพศ —</option>
              <option>ชาย</option>
              <option>หญิง</option>
              <option>ไม่ระบุ</option>
            </select>
          </div>

          <div class="form-group full">
            <label for="phone">เบอร์โทรศัพท์</label>
            <input type="tel" id="phone" name="phone" placeholder="0812345678">
          </div>

        </div>

        <hr class="divider" style="margin:20px 0;">

        {{-- Section 2: Organization Info --}}
        <p style="font-size:12px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase;color:var(--blue);margin-bottom:14px;">ข้อมูลองค์กร</p>
        <div class="form-grid">

          <div class="form-group">
            <label for="org_name">ชื่อองค์กร / บริษัท <span class="req">*</span></label>
            <input type="text" id="org_name" name="org_name" placeholder="เช่น บริษัท ABC จำกัด" required>
          </div>

          <div class="form-group">
            <label for="position">ตำแหน่ง</label>
            <input type="text" id="position" name="position" placeholder="เช่น CISO, IT Manager">
          </div>

          <div class="form-group">
            <label for="industry">อุตสาหกรรม <span class="req">*</span></label>
            <select id="industry" name="industry" required>
              <option value="" disabled selected>— เลือกอุตสาหกรรม —</option>
              <option>การเงิน / ธนาคาร / ประกันภัย</option>
              <option>โทรคมนาคม / เทคโนโลยี</option>
              <option>สาธารณสุข / โรงพยาบาล</option>
              <option>ภาครัฐ / รัฐวิสาหกิจ</option>
              <option>ค้าปลีก / E-Commerce</option>
              <option>พลังงาน / สาธารณูปโภค</option>
              <option>การศึกษา</option>
              <option>โลจิสติกส์ / ขนส่ง</option>
              <option>อสังหาริมทรัพย์ / ก่อสร้าง</option>
              <option>สื่อ / บันเทิง</option>
              <option>อื่นๆ</option>
            </select>
          </div>

          <div class="form-group">
            <label for="org_size">ขนาดองค์กร <span class="req">*</span></label>
            <select id="org_size" name="org_size" required>
              <option value="" disabled selected>— เลือกขนาด —</option>
              <option>1–50 คน (SME)</option>
              <option>51–200 คน</option>
              <option>201–500 คน</option>
              <option>501–1,000 คน</option>
              <option>1,001–5,000 คน</option>
              <option>5,000+ คน (Enterprise)</option>
            </select>
          </div>

        </div>

        <hr class="divider" style="margin:20px 0;">

        {{-- Section 3: Package Selection --}}
        <p style="font-size:12px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase;color:var(--blue);margin-bottom:6px;">แพ็คเกจที่สนใจ <span class="req">*</span></p>
        <p style="font-size:13px;color:#6B7280;margin-bottom:16px;">เลือกแพ็คเกจเริ่มต้น — สามารถเปลี่ยนแปลงได้ภายหลัง</p>

        <div class="pkg-selector">

          <div>
            <input type="radio" name="selected_pkg" id="pkg_free" value="Free" class="pkg-radio" checked>
            <label for="pkg_free" class="pkg-radio-label">
              <span class="pkg-check"></span>
              <span class="pkg-radio-tier" style="background:#D1FAE5;color:#065F46;">Free</span>
              <div class="pkg-radio-name">Starter</div>
              <div class="pkg-radio-desc">Threat Intelligence พื้นฐาน + Exclusive Blog</div>
            </label>
          </div>

          <div>
            <input type="radio" name="selected_pkg" id="pkg_t1" value="Tier 1" class="pkg-radio">
            <label for="pkg_t1" class="pkg-radio-label">
              <span class="pkg-check"></span>
              <span class="pkg-radio-tier" style="background:#DBEAFE;color:#1d4ed8;">Tier 1</span>
              <div class="pkg-radio-name">Essential</div>
              <div class="pkg-radio-desc">Step 1 — วางรากฐานความปลอดภัย</div>
            </label>
          </div>

          <div>
            <input type="radio" name="selected_pkg" id="pkg_t2" value="Tier 2" class="pkg-radio">
            <label for="pkg_t2" class="pkg-radio-label">
              <span class="pkg-check"></span>
              <span class="pkg-radio-tier" style="background:#EDE9FE;color:#5b21b6;">Tier 2</span>
              <div class="pkg-radio-name">Professional</div>
              <div class="pkg-radio-desc">Step 1+2 — เพิ่มมิติเชิงรุก</div>
            </label>
          </div>

          <div>
            <input type="radio" name="selected_pkg" id="pkg_t3" value="Tier 3" class="pkg-radio">
            <label for="pkg_t3" class="pkg-radio-label">
              <span class="pkg-check"></span>
              <span class="pkg-radio-tier" style="background:#FED7AA;color:#92400e;">Tier 3</span>
              <div class="pkg-radio-name">Advanced</div>
              <div class="pkg-radio-desc">Step 1+2+3 — Coverage ครบทุกด้าน</div>
            </label>
          </div>

          <div>
            <input type="radio" name="selected_pkg" id="pkg_t4" value="Tier 4" class="pkg-radio">
            <label for="pkg_t4" class="pkg-radio-label">
              <span class="pkg-check"></span>
              <span class="pkg-radio-tier" style="background:#FECACA;color:#991b1b;">Tier 4</span>
              <div class="pkg-radio-name">Premium</div>
              <div class="pkg-radio-desc">Step 1+2+3 ขยาย — Proactive จริงจัง</div>
            </label>
          </div>

          <div>
            <input type="radio" name="selected_pkg" id="pkg_ent" value="Enterprise" class="pkg-radio">
            <label for="pkg_ent" class="pkg-radio-label" style="background:linear-gradient(135deg,#0D0D1A,#1B3A8C);border-color:#2563EB;">
              <span class="pkg-check" style="border-color:rgba(255,255,255,0.3);"></span>
              <span class="pkg-radio-tier" style="background:rgba(37,99,235,0.4);color:#93C5FD;">Enterprise</span>
              <div class="pkg-radio-name" style="color:#fff;">Unlimited</div>
              <div class="pkg-radio-desc" style="color:rgba(255,255,255,0.55);">Custom — ออกแบบร่วมกับทีม TXEC</div>
            </label>
          </div>

        </div>

        {{-- Needs Section (ซ่อนเมื่อเลือก Free) --}}
        <div class="needs-section" id="needs-section">
          <div class="needs-notice">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-3px; margin-right:4px;"><line x1="9" y1="18" x2="15" y2="18"></line><line x1="10" y1="22" x2="14" y2="22"></line><path d="M15.09 14c.18-.98.65-1.74 1.41-2.5A4.65 4.65 0 0 0 18 8 6 6 0 0 0 6 8c0 1 .23 2.23 1.5 3.5A4.61 4.61 0 0 1 8.91 14"></path></svg> เพื่อให้ทีม TXEC จัดทำ Proposal ที่ตรงกับความต้องการ กรุณาเลือกบริการที่องค์กรสนใจเพิ่มเติม
          </div>

          <div class="step-interest-block">
            <div class="step-interest-head s1">
              <span style="background:rgba(255,255,255,0.25);width:20px;height:20px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-size:11px;font-weight:900;">1</span>
              Step 1 — รากฐานความปลอดภัย
            </div>
            <div class="step-interest-body">
              <label class="cb-item"><input type="checkbox" name="interest[]" value="VA SCAN"> VA SCAN</label>
              <label class="cb-item"><input type="checkbox" name="interest[]" value="Cybersecurity Awareness"> Cybersecurity Awareness</label>
              <label class="cb-item"><input type="checkbox" name="interest[]" value="CIS Benchmark"> CIS Benchmark</label>
              <label class="cb-item"><input type="checkbox" name="interest[]" value="Credential Leak Monitoring"> Credential Leak Monitoring</label>
              <label class="cb-item"><input type="checkbox" name="interest[]" value="Cyberrange"> Cyberrange</label>
              <label class="cb-item"><input type="checkbox" name="interest[]" value="Threat Insights S"> Threat Insights S</label>
            </div>
          </div>

          <div class="step-interest-block">
            <div class="step-interest-head s2">
              <span style="background:rgba(255,255,255,0.25);width:20px;height:20px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-size:11px;font-weight:900;">2</span>
              Step 2 — ทดสอบเชิงรุก
            </div>
            <div class="step-interest-body">
              <label class="cb-item"><input type="checkbox" name="interest[]" value="Pentest 15MD"> Pentest</label>
              <label class="cb-item"><input type="checkbox" name="interest[]" value="Phishing Simulation"> E-Mail Phishing Simulation</label>
              <label class="cb-item"><input type="checkbox" name="interest[]" value="SOC 10GB"> SOC Monitoring</label>
              <label class="cb-item"><input type="checkbox" name="interest[]" value="Threat Hunting"> Threat Hunting</label>
              <label class="cb-item"><input type="checkbox" name="interest[]" value="Threat Insights M"> Threat Insights M</label>
            </div>
          </div>

          <div class="step-interest-block">
            <div class="step-interest-head s3">
              <span style="background:rgba(255,255,255,0.25);width:20px;height:20px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-size:11px;font-weight:900;">3</span>
              Step 3 — ระดับองค์กรขั้นสูง
            </div>
            <div class="step-interest-body">
              <label class="cb-item"><input type="checkbox" name="interest[]" value="Cyber Drill"> Cyber Drill – Table Top</label>
              <label class="cb-item"><input type="checkbox" name="interest[]" value="iPentest"> iPentest</label>
              <label class="cb-item"><input type="checkbox" name="interest[]" value="SOC 25GB+IR"> SOC 25 GB + Incident Response</label>
              <label class="cb-item"><input type="checkbox" name="interest[]" value="ASV SCAN"> ASV SCAN</label>
              <label class="cb-item"><input type="checkbox" name="interest[]" value="Threat Insights L"> Threat Insights L</label>
              <label class="cb-item"><input type="checkbox" name="interest[]" value="Pentest 60MD"> Pentest (60 Mandays)</label>
              <label class="cb-item"><input type="checkbox" name="interest[]" value="Attack Simulation"> Table Top + Attack Simulation</label>
            </div>
          </div>

          <hr class="divider" style="margin:20px 0;">

          {{-- ข้อมูลเพิ่มเติม --}}
          <p style="font-size:12px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase;color:var(--blue);margin-bottom:14px;">ข้อมูลเพิ่มเติม</p>
          <div class="form-grid">

            <div class="form-group">
              <label for="timeline">ระยะเวลาที่ต้องการเริ่มใช้งาน</label>
              <select id="timeline" name="timeline">
                <option value="" disabled selected>— เลือกช่วงเวลา —</option>
                <option>ทันที (ภายใน 1 เดือน)</option>
                <option>1–3 เดือน</option>
                <option>3–6 เดือน</option>
                <option>มากกว่า 6 เดือน</option>
                <option>ยังไม่แน่ใจ / ต้องการข้อมูลก่อน</option>
              </select>
            </div>

            <div class="form-group">
              <label for="heard_from">รู้จัก TXEC จากช่องทางใด</label>
              <select id="heard_from" name="heard_from">
                <option value="" disabled selected>— เลือกช่องทาง —</option>
                <option>Threat Talk / งาน Event</option>
                <option>อีเมล / จดหมายข่าว</option>
                <option>แนะนำโดยเพื่อน / คู่ค้า</option>
                <option>SOSECURE Sales Team</option>
                <option>LinkedIn / Social Media</option>
                <option>อื่นๆ</option>
              </select>
            </div>

            <div class="form-group full">
              <label for="notes">ข้อความเพิ่มเติม / คำถามที่ต้องการสอบถาม</label>
              <textarea id="notes" name="notes" placeholder="เช่น มีระบบ SIEM อยู่แล้ว ต้องการเชื่อมต่อกับ MISP, หรือสอบถามรายละเอียดแพ็คเกจ Enterprise..."></textarea>
            </div>

          </div>

        </div>{{-- /needs-section --}}

        {{-- PDPA --}}
        <div class="pdpa-box">
          <p>ข้อมูลที่กรอกจะถูกใช้เพื่อประกอบการจัดทำข้อเสนอและติดต่อกลับโดยทีมงาน TXEC by SOSECURE เท่านั้น ข้อมูลของท่านจะถูกเก็บรักษาอย่างปลอดภัยตาม <a href="#">นโยบายความเป็นส่วนตัว</a> และ พ.ร.บ. คุ้มครองข้อมูลส่วนบุคคล (PDPA)</p>
          <div class="pdpa-consent">
            <input type="checkbox" id="pdpa" name="consent" value="yes" required>
            <label for="pdpa">ข้าพเจ้ายินยอมให้ TXEC by SOSECURE เก็บรวบรวมและใช้ข้อมูลส่วนบุคคลเพื่อวัตถุประสงค์ดังกล่าว <span class="req">*</span></label>
          </div>
        </div>

        {{-- Submit --}}
        <div class="submit-row">
          <button type="submit" class="btn-submit" id="submitBtn">สมัครสมาชิก TXEC</button>
          <p class="submit-note"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px; margin-right:2px;"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg> ข้อมูลของคุณปลอดภัย • ทีมงานจะติดต่อกลับภายใน 1 วันทำการ</p>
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

@endsection

@section('scripts')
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

  /* ── FORM SUBMISSION ── */
  var form = document.getElementById('txec-form');
  var successMsg = document.getElementById('successMsg');
  var submitBtn = document.getElementById('submitBtn');

  if (form) {
    form.addEventListener('submit', function(e) {
      e.preventDefault();
      submitBtn.disabled = true;
      submitBtn.innerHTML = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px; margin-right:4px;"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg> กำลังส่งข้อมูล...';

      // ล้าง error เดิม
      document.querySelectorAll('.field-error').forEach(function(el) { el.remove(); });
      document.querySelectorAll('.input-error').forEach(function(el) { el.classList.remove('input-error'); });

      var formData = new FormData(form);

      // เพิ่ม package value จาก radio
      var selectedPkg = document.querySelector('input[name="selected_pkg"]:checked');
      if (selectedPkg) formData.append('package', selectedPkg.value);

      fetch('/register', {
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
          Object.entries(result.data.errors).forEach(function([field, messages]) {
            var input = form.querySelector('[name="' + field + '"]');
            if (input) {
              input.classList.add('input-error');
              var errEl = document.createElement('div');
              errEl.className = 'field-error';
              errEl.textContent = messages[0];
              input.parentNode.appendChild(errEl);
            }
          });
          // Scroll to first error
          var firstError = form.querySelector('.input-error');
          if (firstError) firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
        } else if (result.data.success) {
          form.style.display = 'none';
          successMsg.style.display = 'block';
          window.scrollTo({ top: successMsg.offsetTop - 150, behavior: 'smooth' });
        } else {
          submitBtn.disabled = false;
          submitBtn.innerHTML = 'สมัครสมาชิก TXEC';
          alert(result.data.message || 'เกิดข้อผิดพลาด กรุณาลองใหม่');
        }
      }).catch(function(err) {
        console.error('Error:', err);
        submitBtn.disabled = false;
        submitBtn.innerHTML = 'สมัครสมาชิก TXEC';
        alert('เกิดข้อผิดพลาดในการเชื่อมต่อ กรุณาลองใหม่');
      });
    });
  }
});
</script>
@endsection
