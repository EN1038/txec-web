@extends('layouts.txec')

@section('title', 'สมัครสมาชิก TXEC')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/txec/register.css') }}">
@endsection

@section('content')
  <!-- ══ PAGE HERO ══ -->
  <section class="page-hero centered">
  <div class="container">
    <h1>สมัครสมาชิก <span class="accent">TXEC</span> วันนี้</h1>
    <p>ร่วมเป็นส่วนหนึ่งของเครือข่ายแลกเปลี่ยนข้อมูลภัยคุกคามที่แข็งแกร่งที่สุด เพื่อยกระดับความปลอดภัยให้องค์กรของคุณ</p>
  </div>
</section>

  <div class="page-wrap">
    <div class="container">
      <!-- ─── PITCH SECTION ─── -->
      <div class="pitch-section">

        <!-- Base Services -->
        <div class="sec-label">
          <div class="label-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
          </div>
          สิทธิพื้นฐาน — สมาชิกทุกคนได้รับทันที
        </div>
        <div class="base-banner">
          <div class="base-banner-title">
            <div class="title-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 12 20 22 4 22 4 12"></polyline><rect x="2" y="7" width="20" height="5"></rect><line x1="12" y1="22" x2="12" y2="7"></line><path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"></path><path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"></path></svg>
            </div>
            สมาชิกทุกระดับได้รับบริการพื้นฐานเหล่านี้โดยไม่ต้องเลือก
          </div>
          <div class="reg-base-grid">
            <div class="base-item">
              <div class="check-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
              </div>
              Common IOC / MISP
            </div>
            <div class="base-item">
              <div class="check-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
              </div>
              ข่าวสาร Global Threat
            </div>
            <div class="base-item">
              <div class="check-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
              </div>
              Monthly Summary Report
            </div>
            <div class="base-item">
              <div class="check-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
              </div>
              Exclusive Workshop
            </div>
            <div class="base-item">
              <div class="check-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
              </div>
              Free Training & Workshop
            </div>
          </div>
        </div>

        <!-- Step Services -->
        <div class="sec-label">
          <div class="label-icon blue">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
          </div>
          บริการเพิ่มเติม — เลือกตาม Need ขององค์กร
        </div>
        <p style="font-size:14px;color:var(--text-muted);margin-bottom:18px;">แต่ละแพ็คเกจจะได้รับโควต้าเลือกบริการจาก Step 1–3 ตามจำนวนที่กำหนด ไม่ต้องจ่ายสำหรับสิ่งที่ไม่ต้องการ</p>
        <div class="steps-grid">

          <!-- Step 1 -->
          <div class="step-card s1">
            <div class="step-card-head">
              <span class="step-num">1</span>
              Step 1 — รากฐานความปลอดภัย
            </div>
            <div class="step-card-body">
              <div class="step-svc"><span class="step-dot"></span>VA SCAN (10 IP / ปี)</div>
              <div class="step-svc"><span class="step-dot"></span>Cybersecurity Awareness (1 session)</div>
              <div class="step-svc"><span class="step-dot"></span>CIS Benchmark (10 IP)</div>
              <div class="step-svc"><span class="step-dot"></span>Credential Leak Monitoring (1 Domain)</div>
              <div class="step-svc"><span class="step-dot"></span>Cyberrange (3 User)</div>
              <div class="step-svc"><span class="step-dot"></span>Threat Insights S</div>
            </div>
          </div>

          <!-- Step 2 -->
          <div class="step-card s2">
            <div class="step-card-head">
              <span class="step-num">2</span>
              Step 2 — ทดสอบเชิงรุก
            </div>
            <div class="step-card-body">
              <div class="step-svc"><span class="step-dot"></span>Pentest (15 Mandays)</div>
              <div class="step-svc"><span class="step-dot"></span>E-Mail Phishing Simulation (100 User)</div>
              <div class="step-svc"><span class="step-dot"></span>SOC Monitoring (10 GB)</div>
              <div class="step-svc"><span class="step-dot"></span>Threat Hunting (1 Time)</div>
              <div class="step-svc"><span class="step-dot"></span>Threat Insights M</div>
            </div>
          </div>

          <!-- Step 3 -->
          <div class="step-card s3">
            <div class="step-card-head">
              <span class="step-num">3</span>
              Step 3 — ระดับองค์กรขั้นสูง
            </div>
            <div class="step-card-body">
              <div class="step-svc"><span class="step-dot"></span>Cyber Drill (1 Scenario)</div>
              <div class="step-svc"><span class="step-dot"></span>iPentest (1 Scenario)</div>
              <div class="step-svc"><span class="step-dot"></span>SOC 25 GB + Incident Response</div>
              <div class="step-svc"><span class="step-dot"></span>ASV SCAN (30 IP)</div>
              <div class="step-svc"><span class="step-dot"></span>Threat Insights L</div>
              <div class="step-svc"><span class="step-dot"></span>Pentest (60 Mandays)</div>
              <div class="step-svc"><span class="step-dot"></span>Table Top + Attack Simulation</div>
            </div>
          </div>

        </div>

        <!-- Package Carousel -->
        <div class="sec-label">
          <div class="label-icon orange">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
          </div>
          โควต้าตามแพ็คเกจ
        </div>
        <p style="font-size:14px;color:var(--text-muted);margin-bottom:20px;">เลื่อนดูแต่ละแพ็คเกจ — เลือกจำนวนบริการจาก Step ตามโควต้าที่กำหนด</p>

        <div class="pkg-carousel-wrap">
          <button class="carousel-arrow prev" id="pkg-prev" onclick="pkgSlide(-1)" aria-label="Previous">&#8249;</button>

          <div class="pkg-carousel">
            <div class="pkg-track" id="pkg-track">

              <!-- Free -->
              <div class="pkg-card" data-num="F" style="background:linear-gradient(145deg,#F0FDF4,#D1FAE5);border-color:#6EE7B7;">
                <span class="pkg-card-badge" style="background:#065F46;">
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="margin-right:4px;"><polyline points="20 12 20 22 4 22 4 12"></polyline><rect x="2" y="7" width="20" height="5"></rect><line x1="12" y1="22" x2="12" y2="7"></line><path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"></path><path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"></path></svg>
                  Free
                </span>
                <div class="pkg-card-title" style="color:#064E3B;">เริ่มต้นฟรี ไม่มีค่าใช้จ่าย</div>
                <div class="pkg-card-desc" style="color:#047857;">เหมาะกับองค์กรที่ต้องการทดลองใช้งาน หรือต้องการ Threat Intelligence พื้นฐานก่อน</div>
                <div class="quota-rows">
                  <div class="quota-row" style="background:rgba(255,255,255,0.7);">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#065F46" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 12 20 22 4 22 4 12"></polyline><rect x="2" y="7" width="20" height="5"></rect><line x1="12" y1="22" x2="12" y2="7"></line><path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"></path><path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"></path></svg>
                    <span style="font-size:13px;font-weight:700;color:#065F46;">สิทธิ์พื้นฐานครบทุกอย่าง</span>
                  </div>
                  <div class="quota-row" style="opacity:0.4;">
                    <span class="qr-step-badge" style="background:#C4B5FD;color:#5B21B6;">Step 1</span>
                    <span class="qr-none">ไม่รวมในแพ็คเกจนี้</span>
                  </div>
                </div>
                <div class="pkg-services">
                  <span class="svc-chip">Common IOC</span>
                  <span class="svc-chip">Threat News</span>
                  <span class="svc-chip">Monthly Report</span>
                  <span class="svc-chip">Workshop</span>
                </div>
              </div>

              <!-- Tier 1 -->
              <div class="pkg-card tier1" data-num="1">
                <span class="pkg-card-badge">
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor" style="margin-right:4px;"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                  Tier 1
                </span>
                <div class="pkg-card-title">Essential</div>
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
                </div>
              </div>

              <!-- Tier 2 -->
              <div class="pkg-card tier2" data-num="2">
                <span class="pkg-card-badge">
                   <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                   <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor" style="margin-right:4px;"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                   Tier 2
                </span>
                <div class="pkg-card-title">Professional</div>
                <div class="pkg-card-desc">เพิ่มมิติการทดสอบเชิงรุก พร้อมรับมือกับ Cyber Threat ขั้นต้น</div>
                <div class="quota-rows">
                  <div class="quota-row qr-s1">
                    <span class="qr-step-badge">Step 1</span>
                    <div class="qr-tokens">
                      <span class="tok-filled tok-s1"></span><span class="tok-filled tok-s1"></span>
                      <span class="tok-empty"></span><span class="tok-empty"></span><span class="tok-empty"></span><span class="tok-empty"></span>
                    </div>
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

              <!-- Tier 3 -->
              <div class="pkg-card tier3" data-num="3">
                <span class="pkg-card-badge">
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor" style="margin-right:4px;"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                  Tier 3
                </span>
                <div class="pkg-card-title">Advanced</div>
                <div class="pkg-card-desc">ครอบคลุม 3 Step ครั้งแรก เหมาะกับองค์กรที่ต้องการ Coverage หลายด้าน</div>
                <div class="quota-rows">
                  <div class="quota-row qr-s1">
                    <span class="qr-step-badge">Step 1</span>
                    <div class="qr-tokens">
                      <span class="tok-filled tok-s1"></span><span class="tok-filled tok-s1"></span><span class="tok-filled tok-s1"></span>
                      <span class="tok-empty"></span><span class="tok-empty"></span><span class="tok-empty"></span>
                    </div>
                  </div>
                  <div class="quota-row qr-s2">
                    <span class="qr-step-badge">Step 2</span>
                    <div class="qr-tokens">
                      <span class="tok-filled tok-s2"></span>
                      <span class="tok-empty"></span><span class="tok-empty"></span><span class="tok-empty"></span><span class="tok-empty"></span>
                    </div>
                  </div>
                  <div class="quota-row qr-s3">
                    <span class="qr-step-badge">Step 3</span>
                    <div class="qr-tokens">
                      <span class="tok-filled tok-s3"></span>
                      <span class="tok-empty"></span><span class="tok-empty"></span><span class="tok-empty"></span><span class="tok-empty"></span><span class="tok-empty"></span><span class="tok-empty"></span>
                    </div>
                    <span class="qr-label">เลือกได้ 1 จาก 7</span>
                  </div>
                </div>
              </div>

              <!-- Tier 4 -->
              <div class="pkg-card tier4" data-num="4">
                <span class="pkg-card-badge">
                  <svg width="11" height="11" viewBox="0 0 24 24" fill="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                  <svg width="11" height="11" viewBox="0 0 24 24" fill="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                  <svg width="11" height="11" viewBox="0 0 24 24" fill="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                  <svg width="11" height="11" viewBox="0 0 24 24" fill="currentColor" style="margin-right:4px;"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                  Tier 4
                </span>
                <div class="pkg-card-title">Premium</div>
                <div class="pkg-card-desc">ขยาย Step 2 เป็น 2 บริการ ตอบโจทย์องค์กรที่ต้องการ Proactive Security จริงจัง</div>
                <div class="quota-rows">
                  <div class="quota-row qr-s1">
                    <span class="qr-step-badge">Step 1</span>
                    <div class="qr-tokens">
                      <span class="tok-filled tok-s1"></span><span class="tok-filled tok-s1"></span><span class="tok-filled tok-s1"></span>
                      <span class="tok-empty"></span><span class="tok-empty"></span><span class="tok-empty"></span>
                    </div>
                  </div>
                  <div class="quota-row qr-s2">
                    <span class="qr-step-badge">Step 2</span>
                    <div class="qr-tokens">
                      <span class="tok-filled tok-s2"></span><span class="tok-filled tok-s2"></span>
                      <span class="tok-empty"></span><span class="tok-empty"></span><span class="tok-empty"></span>
                    </div>
                  </div>
                  <div class="quota-row qr-s3">
                    <span class="qr-step-badge">Step 3</span>
                    <div class="qr-tokens">
                      <span class="tok-filled tok-s3"></span>
                      <span class="tok-empty"></span><span class="tok-empty"></span><span class="tok-empty"></span><span class="tok-empty"></span><span class="tok-empty"></span><span class="tok-empty"></span>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Enterprise -->
              <div class="pkg-card enterprise" data-num="★">
                <span class="pkg-card-badge">
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor" style="margin-right:6px;"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                  Enterprise
                </span>
                <div class="pkg-card-title" style="color:#fff;">ปรับแต่งได้ทุกมิติ</div>
                <div class="pkg-card-desc" style="color:rgba(255,255,255,0.6);">ออกแบบแพ็คเกจร่วมกับทีม TXEC — ไม่มีข้อจำกัดด้าน Step หรือจำนวนบริการ</div>
                <div class="quota-rows">
                  <div class="quota-row" style="background:rgba(255,255,255,0.08);">
                    <span class="qr-step-badge" style="background:#2563EB;color:#fff;">Step 1</span>
                    <span style="font-size:13px;font-weight:700;color:#93C5FD;">ไม่จำกัดจำนวนบริการ</span>
                  </div>
                  <div class="quota-row" style="background:rgba(255,255,255,0.08);">
                    <span class="qr-step-badge" style="background:#7C3AED;color:#fff;">Step 2</span>
                    <span style="font-size:13px;font-weight:700;color:#A78BFA;">ไม่จำกัดจำนวนบริการ</span>
                  </div>
                  <div class="quota-row" style="background:rgba(255,255,255,0.08);">
                    <span class="qr-step-badge" style="background:#D97706;color:#fff;">Step 3</span>
                    <span style="font-size:13px;font-weight:700;color:#FCD34D;">ไม่จำกัดจำนวนบริการ</span>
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

        <hr class="divider">
        <div class="sec-label">
          <div class="label-icon blue">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18h6"></path><path d="M10 22h4"></path><path d="M15.09 14c.18-.98.37-1.74.37-2.5a3.5 3.5 0 0 0-7 0c0 .76.19 1.52.37 2.5a1 1 0 0 1-.13.7l-.24.36c-.45.68-.45 1.56-.45 2.44h8c0-.88 0-1.76-.45-2.44l-.24-.36a1 1 0 0 1-.13-.7z"></path></svg>
          </div>
          ทำไมต้องเป็นสมาชิก TXEC?
        </div>
        <div class="feature-grid">
          <div style="background:var(--light-bg);border-radius:10px;padding:16px 18px;">
            <div class="feature-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L4.5 20.29L5.21 21L12 18L18.79 21L19.5 20.29L12 2Z"/></svg>
            </div>
            <div style="font-size:13px;font-weight:700;color:var(--navy);margin-bottom:4px;">บริบทไทย</div>
            <div style="font-size:13px;color:var(--text);">IOC และ Threat Behavior จากเหตุการณ์จริงในไทย</div>
          </div>
          <div style="background:var(--light-bg);border-radius:10px;padding:16px 18px;">
            <div class="feature-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
            </div>
            <div style="font-size:13px;font-weight:700;color:var(--navy);margin-bottom:4px;">Real-time Alert</div>
            <div style="font-size:13px;color:var(--text);">รู้ก่อนระบบถูกโจมตี ไม่ใช่รู้หลังจากเกิดเหตุ</div>
          </div>
          <div style="background:var(--light-bg);border-radius:10px;padding:16px 18px;">
            <div class="feature-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
            </div>
            <div style="font-size:13px;font-weight:700;color:var(--navy);margin-bottom:4px;">Community Model</div>
            <div style="font-size:13px;color:var(--text);">ยิ่งมีสมาชิกมาก ข้อมูลยิ่งดี ทุกคนได้ประโยชน์ร่วมกัน</div>
          </div>
          <div style="background:var(--light-bg);border-radius:10px;padding:16px 18px;">
            <div class="feature-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18h6"></path><path d="M10 22h4"></path><path d="M15.09 14c.18-.98.37-1.74.37-2.5a3.5 3.5 0 0 0-7 0c0 .76.19 1.52.37 2.5a1 1 0 0 1-.13.7l-.24.36c-.45.68-.45 1.56-.45 2.44h8c0-.88 0-1.76-.45-2.44l-.24-.36a1 1 0 0 1-.13-.7z"></path></svg>
            </div>
            <div style="font-size:13px;font-weight:700;color:var(--navy);margin-bottom:4px;">เลือกบริการได้</div>
            <div style="font-size:13px;color:var(--text);">ไม่ต้องจ่ายสำหรับสิ่งที่ไม่ต้องการ เลือกตาม Need จริง</div>
          </div>
        </div>

      </div>

      <!-- ══ FORM SECTION ══ -->
      <section class="form-section" id="registration-form">
        <span class="form-header-badge">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="margin-right:6px;"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path><rect x="8" y="2" width="8" height="4" rx="1" ry="1"></rect></svg>
          แบบฟอร์มลงทะเบียน
        </span>
        <div class="sec-title">กรอกข้อมูลเพื่อรับ Proposal</div>
        <p class="sec-sub">ทีมงาน TXEC จะติดต่อกลับเพื่อจัดทำข้อเสนอที่เหมาะกับองค์กรของคุณภายใน 1 วันทำการ</p>

        <form id="regForm">
          <p style="font-size:12px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase;color:var(--blue);margin-bottom:14px;">ข้อมูลองค์กร</p>
          <div class="form-grid">
            <div class="form-group full">
              <label for="company_name">ชื่อองค์กร / บริษัท <span class="req">*</span></label>
              <input type="text" id="company_name" name="company_name" required placeholder="เช่น บริษัท ABC จำกัด">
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

          <hr class="divider">

          <p style="font-size:12px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase;color:var(--blue);margin-bottom:14px;">ข้อมูลผู้ติดต่อ</p>
          <div class="form-grid">
            <div class="form-group">
              <label for="contact_name">ชื่อ-นามสกุล <span class="req">*</span></label>
              <input type="text" id="contact_name" name="contact_name" required placeholder="เช่น สมชาย ใจดี">
            </div>
            <div class="form-group">
              <label for="position">ตำแหน่ง</label>
              <input type="text" id="position" name="position" placeholder="เช่น CISO, IT Manager">
            </div>
            <div class="form-group">
              <label for="email">อีเมล <span class="req">*</span></label>
              <input type="email" id="email" name="email" required placeholder="yourname@company.com">
            </div>
            <div class="form-group">
              <label for="phone">เบอร์โทรศัพท์ <span class="req">*</span></label>
              <input type="tel" id="phone" name="phone" required placeholder="081-234-5678">
            </div>
          </div>

          <hr class="divider">

          <p style="font-size:12px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase;color:var(--blue);margin-bottom:14px;">แพ็คเกจและบริการที่สนใจ</p>
          <div class="form-grid">
            <div class="form-group full">
              <label for="package">แพ็คเกจที่สนใจ <span class="req">*</span></label>
              <select id="package" name="package" required>
                <option value="Starter (Free)">Starter (Free)</option>
                <option value="Tier 1 · Essential">Tier 1 · Essential</option>
                <option value="Tier 2 · Professional">Tier 2 · Professional</option>
                <option value="Tier 3 · Advanced">Tier 3 · Advanced</option>
                <option value="Tier 4 · Premium">Tier 4 · Premium</option>
                <option value="Enterprise · Unlimited">Enterprise · Unlimited</option>
              </select>
            </div>
          </div>

          <div class="interest-section">
            <p style="font-size:13px;color:var(--text-muted);margin-bottom:16px;">เลือกบริการที่องค์กรของคุณสนใจ (เลือกได้มากกว่า 1 รายการ)</p>
            <div class="step-interest-block">
              <div class="step-interest-head s1">Step 1 — Intelligence & Protection</div>
              <div class="step-interest-body">
                <label class="cb-item"><input type="checkbox" name="interests[]" value="VA SCAN"> VA SCAN</label>
                <label class="cb-item"><input type="checkbox" name="interests[]" value="Cyber Awareness"> Cybersecurity Awareness</label>
                <label class="cb-item"><input type="checkbox" name="interests[]" value="CIS Benchmark"> CIS Benchmark</label>
                <label class="cb-item"><input type="checkbox" name="interests[]" value="Leak Monitoring"> Credential Leak Monitoring</label>
                <label class="cb-item"><input type="checkbox" name="interests[]" value="Cyberrange"> Cyberrange</label>
                <label class="cb-item"><input type="checkbox" name="interests[]" value="Threat Insights S"> Threat Insights S</label>
              </div>
            </div>
            <div class="step-interest-block">
              <div class="step-interest-head s2">Step 2 — Active Defense</div>
              <div class="step-interest-body">
                <label class="cb-item"><input type="checkbox" name="interests[]" value="Pentest"> Penetration Testing</label>
                <label class="cb-item"><input type="checkbox" name="interests[]" value="Phishing"> Phishing Simulation</label>
                <label class="cb-item"><input type="checkbox" name="interests[]" value="SOC Monitoring"> SOC Monitoring</label>
                <label class="cb-item"><input type="checkbox" name="interests[]" value="Threat Hunting"> Threat Hunting</label>
                <label class="cb-item"><input type="checkbox" name="interests[]" value="Threat Insights M"> Threat Insights M</label>
              </div>
            </div>
            <div class="step-interest-block">
              <div class="step-interest-head s3">Step 3 — Full Response</div>
              <div class="step-interest-body">
                <label class="cb-item"><input type="checkbox" name="interests[]" value="Cyber Drill"> Cyber Drill</label>
                <label class="cb-item"><input type="checkbox" name="interests[]" value="iPentest"> iPentest</label>
                <label class="cb-item"><input type="checkbox" name="interests[]" value="SOC + IR"> SOC + Incident Response</label>
                <label class="cb-item"><input type="checkbox" name="interests[]" value="ASV SCAN"> ASV SCAN</label>
                <label class="cb-item"><input type="checkbox" name="interests[]" value="Threat Insights L"> Threat Insights L</label>
              </div>
            </div>
          </div>

          <hr class="divider">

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
                <option>ยังไม่แน่ใจ</option>
              </select>
            </div>
            <div class="form-group">
              <label for="heard_from">รู้จัก TXEC จากช่องทางใด</label>
              <select id="heard_from" name="heard_from">
                <option value="" disabled selected>— เลือกช่องทาง —</option>
                <option>Event / Seminar</option>
                <option>Social Media</option>
                <option>แนะนำโดยเพื่อน / คู่ค้า</option>
                <option>อื่นๆ</option>
              </select>
            </div>
            <div class="form-group full">
              <label for="message">ข้อความเพิ่มเติม / คำถาม</label>
              <textarea id="message" name="message" placeholder="ระบุรายละเอียดเพิ่มเติมที่ท่านต้องการให้เราทราบ..."></textarea>
            </div>
          </div>

          <div class="pdpa-box">
            <p>ข้อมูลที่กรอกจะถูกใช้เพื่อการติดต่อกลับโดยทีมงาน TXEC เท่านั้น โปรดศึกษารายละเอียด <a href="#">นโยบายความเป็นส่วนตัว</a></p>
            <div class="pdpa-consent">
              <input type="checkbox" id="consent" name="consent" required>
              <label for="consent">ข้าพเจ้ายินยอมให้ TXEC เก็บรวบรวมและใช้ข้อมูลเพื่อวัตถุประสงค์ดังกล่าว <span class="req">*</span></label>
            </div>
          </div>

          <div class="submit-row">
            <button type="submit" class="btn-submit" id="submitBtn">ส่งข้อมูลสมัครสมาชิก</button>
            <p class="submit-note">🔒 ข้อมูลของคุณปลอดภัย • ทีมงานจะติดต่อกลับภายใน 1 วันทำการ</p>
          </div>
        </form>

        <div id="successMsg" class="success-msg">
          <div style="width: 64px; height: 64px; background: #10B981; color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 24px; padding: 12px;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
          </div>
          <h3>ขอบคุณที่ลงทะเบียน!</h3>
          <p>ทีมงาน TXEC ได้รับข้อมูลของคุณเรียบร้อยแล้ว เราจะติดต่อกลับหาท่านโดยเร็วที่สุด</p>
          <div style="display:flex;gap:12px;justify-content:center;">
            <a href="{{ url('/') }}" class="svc-cta-btn primary" style="padding:12px 32px; text-decoration:none; display:inline-block; border-radius:8px; background:var(--navy); color:#fff;">กลับหน้าแรก</a>
          </div>
        </div>
      </section>
    </div>
  </div>
@endsection

@section('scripts')
  <script>
    /* ── PACKAGE CAROUSEL ── */
    (function() {
      var current = 0;
      var total = 6;
      var track = document.getElementById('pkg-track');
      var dots = document.querySelectorAll('#pkg-nav .nav-dot');
      var counter = document.getElementById('pkg-counter');
      var prevBtn = document.getElementById('pkg-prev');
      var nextBtn = document.getElementById('pkg-next');

      function updateCarousel(animate) {
        if (!track) return;
        if (animate === false) {
          track.style.transition = 'none';
        } else {
          track.style.transition = 'transform 0.42s cubic-bezier(0.4, 0, 0.2, 1)';
        }
        track.style.transform = 'translateX(-' + (current * 100) + '%)';
        dots.forEach(function(d, i) { d.classList.toggle('active', i === current); });
        if (counter) counter.textContent = (current + 1) + ' / ' + total;
        if (prevBtn) prevBtn.disabled = current === 0;
        if (nextBtn) nextBtn.disabled = current === total - 1;
      }

      window.pkgSlide = function(dir) {
        current = Math.max(0, Math.min(total - 1, current + dir));
        updateCarousel();
      };
      window.pkgGoTo = function(idx) {
        current = idx;
        updateCarousel();
      };

      updateCarousel(false);
    })();

    /* ── FORM SUBMISSION ── */
    document.addEventListener('DOMContentLoaded', function () {
      const form = document.getElementById('regForm');
      const successMsg = document.getElementById('successMsg');
      const submitBtn = document.getElementById('submitBtn');

      // Pre-fill from URL params
      const urlParams = new URLSearchParams(window.location.search);
      const pkgParam = urlParams.get('pkg');
      if (pkgParam) {
        const pkgSelect = document.getElementById('package');
        if (pkgSelect) {
          for (let i = 0; i < pkgSelect.options.length; i++) {
            if (pkgSelect.options[i].value.toLowerCase().includes(pkgParam.toLowerCase())) {
              pkgSelect.selectedIndex = i;
              break;
            }
          }
        }
      }

      if (form) {
        form.addEventListener('submit', function (e) {
          e.preventDefault();
          submitBtn.disabled = true;
          submitBtn.innerHTML = '⏳ กำลังส่งข้อมูล...';

          const scriptURL = 'https://script.google.com/macros/s/AKfycbwtlNwXPC5jdnVcbtyAeiHv5xZZy2EbRvweirNQUk9jXonFHuXQRbLYJdSllRZ8fciw3w/exec';
          const formData = new FormData(form);
          const interests = [];
          formData.getAll('interests[]').forEach(val => interests.push(val));

          const finalData = {
            org_name: formData.get('company_name') || '-',
            industry: formData.get('industry') || '-',
            org_size: formData.get('org_size') || '-',
            contact_name: formData.get('contact_name') || '-',
            position: formData.get('position') || '-',
            email: formData.get('email') || '-',
            phone: formData.get('phone') || '-',
            services: interests.join(', ') || '-',
            timeline: formData.get('timeline') || 'ทันที',
            source: formData.get('heard_from') || 'register_form',
            notes: 'Package: ' + (formData.get('package') || '-') + ' | ' + (formData.get('message') || '-'),
            pdpa: 'yes'
          };

          fetch(scriptURL, {
            method: 'POST',
            mode: 'no-cors',
            cache: 'no-cache',
            body: JSON.stringify(finalData)
          }).then(() => {
            form.style.display = 'none';
            successMsg.style.display = 'block';
            window.scrollTo({ top: successMsg.offsetTop - 150, behavior: 'smooth' });
          }).catch(err => {
            console.error('Error:', err);
            submitBtn.disabled = false;
            submitBtn.innerHTML = 'ส่งข้อมูลสมัครสมาชิก';
          });
        });
      }
    });
  </script>
@endsection