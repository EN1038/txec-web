@extends('layouts.txec')

@section('title', 'แพ็คเกจสมาชิก — TXEC')

@section('content')
<!-- ══ PAGE HERO ══ -->
<section class="page-hero centered">
  <div class="container">
    <div class="page-hero-eyebrow">📦 Membership</div>
    <h1>แพ็คเกจสมาชิก TXEC</h1>
    <p>เริ่มต้นฟรี ขยายได้ตามความต้องการ — ทุกแพ็คเกจครอบคลุมบริการพื้นฐานครบถ้วน และเลือกเพิ่มบริการจาก Step 1–3</p>
    <div class="hero-pill-row">
      <a class="hero-pill" href="#benefits">🎯 สิทธิประโยชน์</a>
      <a class="hero-pill" href="#packages">📋 แพ็คเกจ</a>
      <a class="hero-pill" href="#compare">⚖️ เปรียบเทียบ</a>
    </div>
  </div>
</section>

<!-- ══ BENEFITS ══ -->
<section class="benefits-section" id="benefits">
  <div class="container">
    <x-txec.section-header title="สิทธิประโยชน์สมาชิก" subtitle="เมื่อเป็นสมาชิก TXEC คุณได้รับมากกว่าแค่ข้อมูล — คุณได้เป็นส่วนหนึ่งของชุมชน Cyber Security ที่แข็งแกร่งที่สุดในไทย" centered />

    <div class="benefits-grid">
      <x-txec.benefit-card title="ราคาพิเศษสมาชิก" desc="เข้าถึงบริการ Cybersecurity ชั้นนำในราคาพิเศษเฉพาะสมาชิก ประหยัดกว่าราคาปกติอย่างมีนัยสำคัญ" color="red">
        <svg width="34" height="34" viewBox="0 0 24 24" fill="white"><path d="M12.5 6.9c1.78 0 2.44.85 2.5 2.1h2.21c-.07-1.72-1.12-3.3-3.21-3.81V3h-3v2.16c-.53.12-1.03.3-1.48.54l1.47 1.47c.41-.17.91-.27 1.51-.27zM5.33 4.06L4.06 5.33 7.5 8.77c0 2.08 1.56 3.21 3.91 3.91l3.51 3.51c-.34.48-1.05.91-2.42.91-2.06 0-2.87-.92-2.98-2.1h-2.2c.12 2.19 1.76 3.42 3.68 3.83V21h3v-2.15c.96-.18 1.82-.55 2.45-1.12l2.22 2.22 1.27-1.27L5.33 4.06z"/></svg>
      </x-txec.benefit-card>

      <x-txec.benefit-card title="Community Sharing" desc="แลกเปลี่ยน Threat Intelligence กับองค์กรสมาชิกอื่นในชุมชน เสริมพลังการป้องกันแบบรวมกลุ่ม" color="red">
        <svg width="34" height="34" viewBox="0 0 24 24" fill="white"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
      </x-txec.benefit-card>

      <x-txec.benefit-card title="ข่าวสารก่อนใคร" desc="รับข้อมูลภัยคุกคาม แจ้งเตือน และ IOC ก่อนเผยแพร่สู่สาธารณะ เพื่อรับมือได้ทันเวลา" color="red">
        <svg width="34" height="34" viewBox="0 0 24 24" fill="white"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/></svg>
      </x-txec.benefit-card>
    </div>

    <div class="benefits-grid-2">
      <x-txec.benefit-card title="Exclusive Reports" desc="รายงานเชิงลึกเฉพาะสมาชิก วิเคราะห์ภัยคุกคามรายเดือนและรายไตรมาส" color="blue">
        <svg width="34" height="34" viewBox="0 0 24 24" fill="white"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z"/></svg>
      </x-txec.benefit-card>

      <x-txec.benefit-card title="Workshop & Training" desc="กิจกรรม Workshop และ Training พิเศษสำหรับทีม Security ปีละ 4+ ครั้ง" color="blue">
        <svg width="34" height="34" viewBox="0 0 24 24" fill="white"><path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"/></svg>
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
          <div class="eyebrow">🎁 รวมทุกแพ็คเกจ</div>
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
    <p class="section-subtitle" style="margin-bottom:36px;">ทุกแพ็คเกจได้รับบริการพื้นฐานครบถ้วน — เลือกเพิ่มจาก Step 1–3 ตามโควต้าที่กำหนด</p>

  <!-- Carousel wrapper -->
  <div style="position:relative;margin-bottom:28px;">
    <!-- Arrow Left -->
    <button id="pkgPrev" onclick="slidePkg(-1)" style="position:absolute;left:-20px;top:50%;transform:translateY(-50%);z-index:10;width:38px;height:38px;border-radius:50%;background:#fff;border:2px solid #E5E7EB;box-shadow:0 2px 10px rgba(0,0,0,0.1);cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:16px;color:var(--navy);transition:all 0.15s;">‹</button>
    <!-- Arrow Right -->
    <button id="pkgNext" onclick="slidePkg(1)" style="position:absolute;right:-20px;top:50%;transform:translateY(-50%);z-index:10;width:38px;height:38px;border-radius:50%;background:#fff;border:2px solid #E5E7EB;box-shadow:0 2px 10px rgba(0,0,0,0.1);cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:16px;color:var(--navy);transition:all 0.15s;">›</button>
    <!-- Scroll track -->
    <div id="pkgTrack" style="display:flex;gap:20px;overflow-x:auto;scroll-snap-type:x mandatory;scroll-behavior:smooth;padding:20px 4px 32px;scrollbar-width:none;-ms-overflow-style:none;" onscroll="updatePkgDots()">

    <x-txec.package-card 
        tier="Free" name="Starter" 
        headerStyle="background:#F0FDF4;padding:14px 16px 10px;border-bottom:1px solid #D1FAE5;"
        includedStyle="background:#ECFDF5;color:#065F46;"
        footerUrl="/register" footerText="สมัครฟรี" footerClass="outline"
        style="flex:0 0 280px;scroll-snap-align:center;"
    />

    <x-txec.package-card 
        tier="Tier 1" name="Essential" 
        step1="เลือกได้ 2" step1Slots="6" step1Active="2" 
        footerUrl="/about#contact" footerText="ติดต่อเรา" footerClass="outline"
        style="flex:0 0 280px;scroll-snap-align:center;"
    />

    <x-txec.package-card 
        tier="Tier 2" name="Professional" 
        step1="เลือกได้ 2" step1Slots="6" step1Active="2" 
        step2="เลือกได้ 1" step2Slots="5" step2Active="1" 
        footerUrl="/about#contact" footerText="ติดต่อเรา" footerClass="outline"
        style="flex:0 0 280px;scroll-snap-align:center;"
    />

    <x-txec.package-card 
        tier="Tier 3" name="Advanced" 
        step1="เลือกได้ 3" step1Slots="6" step1Active="3" 
        step2="เลือกได้ 1" step2Slots="5" step2Active="1" 
        step3="เลือกได้ 1" step3Slots="4" step3Active="1" 
        footerUrl="/about#contact" footerText="ติดต่อเรา" footerClass="outline"
        style="flex:0 0 280px;scroll-snap-align:center;"
    />

    <x-txec.package-card 
        tier="Tier 4" name="Premium" badge="⭐ แนะนำ" featured
        step1="เลือกได้ 3" step1Slots="4" step1Active="3" 
        step2="เลือกได้ 2" step2Slots="3" step2Active="2" 
        step3="เลือกได้ 1" step3Slots="2" step3Active="1" 
        headerStyle="background:#FEF2F2;border-bottom:1px solid #FECACA;"
        footerUrl="/about#contact" footerText="ติดต่อเรา" footerClass="outline"
        style="flex:0 0 280px;scroll-snap-align:center;"
    />

    <x-txec.package-card 
        tier="Enterprise" name="Unlimited" enterprise
        headerStyle="background:var(--navy);color:#fff;"
        footerUrl="/about#contact" footerText="ขอใบเสนอราคา" footerClass="outline"
        style="flex:0 0 280px;scroll-snap-align:center;"
    />

    </div><!-- end pkgTrack -->
  </div><!-- end carousel wrapper -->

  <!-- Dot indicators -->
  <div id="pkgDots" style="display:flex;justify-content:center;gap:7px;margin-bottom:24px;"></div>

  <p class="no-price-note">
    💡 <strong>หมายเหตุ:</strong> TXEC ไม่แสดงราคาบนเว็บไซต์ เพื่อให้สามารถออกแบบแพ็คเกจที่เหมาะสมกับแต่ละองค์กรได้อย่างเฉพาะเจาะจง<br>
    กรุณาติดต่อทีมงานเพื่อรับใบเสนอราคาที่ตรงกับความต้องการของคุณ
    </div>
  </div>
</section>

<!-- ══ QUOTA TABLE ══ -->
  <div class="container">
    <h2 class="section-title">โควต้าบริการแต่ละแพ็คเกจ</h2>
    <p class="section-subtitle">ดูจำนวนบริการที่เลือกได้ใน Step 1–3 ตามแต่ละ Tier</p>
    <div style="background:#fff;border-radius:14px;overflow:hidden;border:1px solid #E5E7EB;box-shadow:0 2px 20px rgba(27,58,140,0.08);margin-bottom:48px;overflow-x:auto;">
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
<x-txec.cta-block 
    title="พร้อมยกระดับความปลอดภัยหรือยัง?" 
    desc="เลือกแพ็คเกจที่เหมาะกับองค์กร หรือปรึกษาทีมงานเพื่อออกแบบบริการที่ใช่"
    primaryUrl="/register"
    primaryText="สมัครสมาชิกฟรี →"
    secondaryUrl="/about#contact"
    secondaryText="ปรึกษาทีมงาน"
/>
@endsection

@section('scripts')
<script>
(function(){
  var track = document.getElementById('pkgTrack');
  var cards = track ? track.children : [];
  var total = cards.length;
  var dotsWrap = document.getElementById('pkgDots');

  for(var i=0;i<total;i++){
    var d = document.createElement('button');
    d.setAttribute('data-i', i);
    d.style.cssText = 'width:8px;height:8px;border-radius:50%;border:none;cursor:pointer;transition:all 0.2s;padding:0;background:#D1D5DB;';
    d.onclick = (function(idx){ return function(){ goTo(idx); }; })(i);
    dotsWrap.appendChild(d);
  }

  function goTo(idx){
    if(!track||!cards[idx]) return;
    track.scrollTo({ left: cards[idx].offsetLeft - 4, behavior:'smooth' });
  }

  window.slidePkg = function(dir){
    if(!track) return;
    var cardW = cards[0] ? cards[0].offsetWidth + 12 : 200;
    track.scrollBy({ left: dir * cardW, behavior:'smooth' });
  };

  window.updatePkgDots = function(){
    if(!track||!dotsWrap) return;
    var scrollX = track.scrollLeft;
    var cardW = cards[0] ? cards[0].offsetWidth + 12 : 1;
    var active = Math.round(scrollX / cardW);
    active = Math.max(0, Math.min(active, total-1));
    var dots = dotsWrap.querySelectorAll('button');
    dots.forEach(function(d,i){
      d.style.background = (i===active) ? 'var(--navy)' : '#D1D5DB';
      d.style.width = (i===active) ? '22px' : '8px';
      d.style.borderRadius = (i===active) ? '4px' : '50%';
    });
    document.getElementById('pkgPrev').style.opacity = scrollX < 10 ? '0.3' : '1';
    document.getElementById('pkgNext').style.opacity = (scrollX + track.clientWidth >= track.scrollWidth - 10) ? '0.3' : '1';
  };

  updatePkgDots();
  track.addEventListener('scroll', updatePkgDots);
})();
</script>
@endsection
