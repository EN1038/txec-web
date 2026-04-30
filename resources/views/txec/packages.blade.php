@extends('layouts.txec')

@section('title', 'แพ็คเกจสมาชิก — TXEC')

@section('content')
  <!-- ══ PAGE HERO ══ -->
  <section class="page-hero centered">
  <div class="container">
    <h1>แพ็คเกจสมาชิก TXEC</h1>
    <p>เริ่มต้นฟรี ขยายได้ตามความต้องการ — ทุกแพ็คเกจครอบคลุมบริการพื้นฐานครบถ้วน และเลือกเพิ่มบริการจาก Step 1–3</p>
  </div>
</section>

  <!-- ══ BENEFITS ══ -->
  <section class="benefits-section" id="benefits">
    <div class="container">
      <x-txec.section-header title="สิทธิประโยชน์สมาชิก"
        subtitle="เมื่อเป็นสมาชิก TXEC คุณได้รับมากกว่าแค่ข้อมูล — คุณได้เป็นส่วนหนึ่งของชุมชน Cyber Security ที่แข็งแกร่งที่สุดในไทย"
        centered />

      <div class="benefits-grid">
        <x-txec.benefit-card title="ราคาพิเศษสมาชิก"
          desc="เข้าถึงบริการ Cybersecurity ชั้นนำในราคาพิเศษเฉพาะสมาชิก ประหยัดกว่าราคาปกติอย่างมีนัยสำคัญ" color="red">
          <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
        </x-txec.benefit-card>

        <x-txec.benefit-card title="Community Sharing"
          desc="แลกเปลี่ยน Threat Intelligence กับองค์กรสมาชิกอื่นในชุมชน เสริมพลังการป้องกันแบบรวมกลุ่ม" color="red">
          <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
        </x-txec.benefit-card>

        <x-txec.benefit-card title="ข่าวสารก่อนใคร"
          desc="รับข้อมูลภัยคุกคาม แจ้งเตือน และ IOC ก่อนเผยแพร่สู่สาธารณะ เพื่อรับมือได้ทันเวลา" color="red">
          <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m22 2-7 20-4-9-9-4Z"></path><path d="M22 2 11 13"></path></svg>
        </x-txec.benefit-card>
      </div>

      <div class="benefits-grid-2">
        <x-txec.benefit-card title="Exclusive Reports"
          desc="รายงานเชิงลึกเฉพาะสมาชิก วิเคราะห์ภัยคุกคามรายเดือนและรายไตรมาส" color="blue">
          <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.21 15.89A10 10 0 1 1 8 2.83"></path><path d="M22 12A10 10 0 0 0 12 2v10z"></path></svg>
        </x-txec.benefit-card>

        <x-txec.benefit-card title="Workshop & Training"
          desc="กิจกรรม Workshop และ Training พิเศษสำหรับทีม Security ปีละ 4+ ครั้ง" color="blue">
          <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg>
        </x-txec.benefit-card>
      </div>
    </div>
  </section>

  <!-- ══ BASE BANNER ══ -->
  <div style="background:#fff;padding-top:48px;" id="packages">
    <div class="container">
      <div class="base-banner-wrap">
        <div class="base-banner">
          <div class="base-banner-label">
            <div class="eyebrow" style="display:flex;align-items:center;gap:6px;">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 12 20 22 4 22 4 12"></polyline><rect x="2" y="7" width="20" height="5"></rect><line x1="12" y1="22" x2="12" y2="7"></line><path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"></path><path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"></path></svg>
              รวมทุกแพ็คเกจ
            </div>
            <div class="title">บริการพื้นฐาน — ทุกสมาชิกได้รับทันที</div>
          </div>
          <div class="base-tags">
            <span class="base-tag">✓ Common IOC / MISP</span>
            <span class="base-tag">✓ ข่าวสาร Global Threat</span>
            <span class="base-tag">✓ Monthly Summary Report</span>
            <span class="base-tag">✓ Exclusive Workshop</span>
            <span class="base-tag">✓ Free Training</span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ══ PACKAGE CARDS + QUOTA TABLE + SERVICE LIBRARY ══ -->
  <section class="packages-section">
    <div class="container">
      <h2 class="section-title" style="margin-bottom:8px;">เลือกแพ็คเกจที่เหมาะกับองค์กร</h2>
      <p class="section-subtitle" style="margin-bottom:36px;">ทุกแพ็คเกจได้รับบริการพื้นฐานครบถ้วน — เลือกเพิ่มจาก Step
        1–3 ตามโควต้าที่กำหนด</p>

      <!-- Carousel wrapper -->
      <div style="position:relative;margin-bottom:28px;">
        <!-- Arrow Left -->
        <button id="pkgPrev" class="pkg-nav-btn" onclick="slidePkg(-1)" style="left:-20px;">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"
            stroke-linecap="round" stroke-linejoin="round">
            <polyline points="15 18 9 12 15 6"></polyline>
          </svg>
        </button>
        <!-- Arrow Right -->
        <button id="pkgNext" class="pkg-nav-btn" onclick="slidePkg(1)" style="right:-20px;">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"
            stroke-linecap="round" stroke-linejoin="round">
            <polyline points="9 18 15 12 9 6"></polyline>
          </svg>
        </button>

        <style>
          .pkg-nav-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            z-index: 10;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #fff;
            border: 2px solid #E5E7EB;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--navy);
            transition: all 0.15s;
          }

          #pkgDots {
            display: none;
          }
        </style>

        <!-- Scroll track -->
        <div id="pkgTrack"
          style="display:flex;gap:20px;overflow-x:auto;scroll-snap-type:x mandatory;scroll-behavior:smooth;padding:20px 4px 32px;scrollbar-width:none;-ms-overflow-style:none;"
          onscroll="updatePkgDots()">

          <x-txec.package-card tier="Free" name="Starter"
            headerStyle="background:#F0FDF4;padding:14px 16px 10px;border-bottom:1px solid #D1FAE5;"
            includedStyle="background:#ECFDF5;color:#065F46;" footerUrl="/register" footerText="สมัครฟรี"
            footerClass="outline" style="flex:0 0 280px;scroll-snap-align:center;" />

          <x-txec.package-card tier="Tier 1" name="Essential" step1="เลือกได้ 2" step1Slots="6" step1Active="2"
            footerUrl="/about#contact" footerText="ติดต่อเรา" footerClass="outline"
            style="flex:0 0 280px;scroll-snap-align:center;" />

          <x-txec.package-card tier="Tier 2" name="Professional" step1="เลือกได้ 2" step1Slots="6" step1Active="2"
            step2="เลือกได้ 1" step2Slots="5" step2Active="1" footerUrl="/about#contact" footerText="ติดต่อเรา"
            footerClass="outline" style="flex:0 0 280px;scroll-snap-align:center;" />

          <x-txec.package-card tier="Tier 3" name="Advanced" step1="เลือกได้ 3" step1Slots="6" step1Active="3"
            step2="เลือกได้ 1" step2Slots="5" step2Active="1" step3="เลือกได้ 1" step3Slots="4" step3Active="1"
            footerUrl="/about#contact" footerText="ติดต่อเรา" footerClass="outline"
            style="flex:0 0 280px;scroll-snap-align:center;" />

          <x-txec.package-card tier="Tier 4" name="Premium" badge="⭐ แนะนำ" featured step1="เลือกได้ 3" step1Slots="4"
            step1Active="3" step2="เลือกได้ 2" step2Slots="3" step2Active="2" step3="เลือกได้ 1" step3Slots="2"
            step3Active="1" headerStyle="background:#FEF2F2;border-bottom:1px solid #FECACA;" footerUrl="/about#contact"
            footerText="ติดต่อเรา" footerClass="outline" style="flex:0 0 280px;scroll-snap-align:center;" />

          <x-txec.package-card tier="Enterprise" name="Unlimited" enterprise
            headerStyle="background:var(--navy);color:#fff;" footerUrl="/about#contact" footerText="ขอใบเสนอราคา"
            footerClass="outline" style="flex:0 0 280px;scroll-snap-align:center;" />

        </div><!-- end pkgTrack -->
      </div><!-- end carousel wrapper -->

      <!-- Dot indicators -->
      <div id="pkgDots"></div>

      <p class="no-price-note">
        💡 <strong>หมายเหตุ:</strong> TXEC ไม่แสดงราคาบนเว็บไซต์
        เพื่อให้สามารถออกแบบแพ็คเกจที่เหมาะสมกับแต่ละองค์กรได้อย่างเฉพาะเจาะจง<br>
        กรุณาติดต่อทีมงานเพื่อรับใบเสนอราคาที่ตรงกับความต้องการของคุณ
    </div>
    </div>
  </section>

  <!-- ══ QUOTA TABLE ══ -->
  <div class="container">
    <h2 class="section-title">โควต้าบริการแต่ละแพ็คเกจ</h2>
    <p class="section-subtitle">ดูจำนวนบริการที่เลือกได้ใน Step 1–3 ตามแต่ละ Tier</p>
    <div
      style="background:#fff;border-radius:14px;overflow:hidden;border:1px solid #E5E7EB;box-shadow:0 2px 20px rgba(27,58,140,0.08);margin-bottom:48px;overflow-x:auto;">
      <table style="width:100%;border-collapse:collapse;min-width:600px;">
        <thead>
          <tr style="background:var(--navy);color:#fff;">
            <th style="padding:14px 20px;text-align:left;font-size:13px;font-weight:700;">แพ็คเกจ</th>
            <th style="padding:14px 16px;text-align:center;font-size:13px;font-weight:700;">Step 1</th>
            <th style="padding:14px 16px;text-align:center;font-size:13px;font-weight:700;">Step 2</th>
            <th style="padding:14px 16px;text-align:center;font-size:13px;font-weight:700;">Step 3</th>
          </tr>
        </thead>
        <tbody>
          <tr style="border-bottom:1px solid #F3F4F6;">
            <td style="padding:14px 20px;font-size:14px;font-weight:700;color:var(--navy);">Tier 1 · Essential</td>
            <td style="padding:14px 16px;text-align:center;font-size:18px;font-weight:900;color:#2563EB;">2</td>
            <td style="padding:14px 16px;text-align:center;color:#D1D5DB;">—</td>
            <td style="padding:14px 16px;text-align:center;color:#D1D5DB;">—</td>
          </tr>
          <tr style="border-bottom:1px solid #F3F4F6;background:#FAFAFA;">
            <td style="padding:14px 20px;font-size:14px;font-weight:700;color:var(--navy);">Tier 2 · Professional</td>
            <td style="padding:14px 16px;text-align:center;font-size:18px;font-weight:900;color:#2563EB;">2</td>
            <td style="padding:14px 16px;text-align:center;font-size:18px;font-weight:900;color:#7C3AED;">1</td>
            <td style="padding:14px 16px;text-align:center;color:#D1D5DB;">—</td>
          </tr>
          <tr style="border-bottom:1px solid #F3F4F6;">
            <td style="padding:14px 20px;font-size:14px;font-weight:700;color:var(--navy);">Tier 3 · Advanced</td>
            <td style="padding:14px 16px;text-align:center;font-size:18px;font-weight:900;color:#2563EB;">3</td>
            <td style="padding:14px 16px;text-align:center;font-size:18px;font-weight:900;color:#7C3AED;">1</td>
            <td style="padding:14px 16px;text-align:center;font-size:18px;font-weight:900;color:#F59E0B;">1</td>
          </tr>
          <tr style="border-bottom:1px solid #F3F4F6;background:#EFF6FF;">
            <td style="padding:14px 20px;font-size:14px;font-weight:700;color:var(--navy);">Tier 4 · Premium</td>
            <td style="padding:14px 16px;text-align:center;font-size:18px;font-weight:900;color:#2563EB;">3</td>
            <td style="padding:14px 16px;text-align:center;font-size:18px;font-weight:900;color:#7C3AED;">2</td>
            <td style="padding:14px 16px;text-align:center;font-size:18px;font-weight:900;color:#F59E0B;">1</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
  </section>

  <!-- ══ CTA SECTION ══ -->
  <x-txec.cta-block title="พร้อมยกระดับความปลอดภัยหรือยัง?"
    desc="เลือกแพ็คเกจที่เหมาะกับองค์กร หรือปรึกษาทีมงานเพื่อออกแบบบริการที่ใช่" primaryUrl="/register"
    primaryText="สมัครสมาชิกฟรี →" secondaryUrl="/about#contact" secondaryText="ปรึกษาทีมงาน" />
@endsection

@section('scripts')
  <script>
    (function () {
      var track = document.getElementById('pkgTrack');
      var cards = track ? track.children : [];
      var total = cards.length;
      var dotsWrap = document.getElementById('pkgDots');
      var prevBtn = document.getElementById('pkgPrev');
      var nextBtn = document.getElementById('pkgNext');

      // Add relative position to ensure offset calculations (if any) are stable, 
      // though we will use getBoundingClientRect for the main logic now.
      if (track) track.style.position = 'relative';

      function renderDots() {
        if (!track || !dotsWrap) return;
        dotsWrap.innerHTML = '';
        for (var i = 0; i < total; i++) {
          var d = document.createElement('button');
          d.setAttribute('data-i', i);
          d.style.cssText = 'width:8px;height:8px;border-radius:50%;border:none;cursor:pointer;transition:all 0.2s;padding:0;background:#D1D5DB;';
          d.onclick = (function (idx) { return function () { goTo(idx); }; })(i);
          dotsWrap.appendChild(d);
        }
        updatePkgDots();
      }

      function goTo(idx) {
        if (!track || !cards[idx]) return;
        var cardRect = cards[idx].getBoundingClientRect();
        var trackRect = track.getBoundingClientRect();
        track.scrollBy({ left: cardRect.left - trackRect.left - 4, behavior: 'smooth' });
      }

      window.slidePkg = function (dir) {
        if (!track) return;
        var cardW = cards[0] ? cards[0].offsetWidth + 20 : 300;
        track.scrollBy({ left: dir * cardW, behavior: 'smooth' });
      };

      window.updatePkgDots = function () {
        if (!track || !dotsWrap || cards.length === 0) return;

        var trackRect = track.getBoundingClientRect();
        var trackRight = trackRect.right;

        // Check every card: which one is the last one whose left edge is inside the track?
        var active = 0;
        for (var i = 0; i < total; i++) {
          var cardRect = cards[i].getBoundingClientRect();
          // If the card has started appearing from the right (left edge < track right edge)
          // We use a small 40px buffer to ensure it's meaningfully visible
          if (cardRect.left < trackRight - 40) {
            active = i;
          }
        }

        var dots = dotsWrap.querySelectorAll('button');
        if (dots.length === 0) return;
        active = Math.max(0, Math.min(total - 1, active));

        dots.forEach(function (d, i) {
          d.style.background = (i === active) ? 'var(--navy)' : '#D1D5DB';
          d.style.width = (i === active) ? '22px' : '8px';
          d.style.borderRadius = (i === active) ? '4px' : '50%';
        });

        var scrollX = track.scrollLeft;
        var maxScroll = track.scrollWidth - track.clientWidth;
        if (prevBtn) prevBtn.style.opacity = scrollX < 10 ? '0.3' : '1';
        if (nextBtn) nextBtn.style.opacity = (scrollX >= maxScroll - 10) ? '0.3' : '1';
      };

      renderDots();
      window.addEventListener('resize', renderDots);
      track.addEventListener('scroll', updatePkgDots);
    })();

  </script>
@endsection