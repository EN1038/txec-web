@extends('layouts.txec')

@section('title', 'TXEC — Thailand Threat eXchange and Enhanced Cybersecurity')

@section('content')
  <!-- ══════════════════ HERO ══════════════════ -->
  <section class="index-hero">
    <div class="index-hero-left">
      {{-- Placeholder for Hero Logo --}}
      <img src="{{ asset('images/artwork/Logo TXEC-03.png') }}" alt="TXEC Logo" class="hero-logo-img">
      <div class="hero-title">
        Thailand Threat eXchange<br>and Enhanced Cybersecurity
      </div>
      <div class="hero-tagline">
        ศูนย์กลางในการแบ่งปันข้อมูล<br>
        ภัยคุกคามทางไซเบอร์<br>
        ให้กับทุกหน่วยงานทุกองค์กร
      </div>
      <div class="hero-cta-row">
        <a href="{{ url('/register') }}" class="hero-btn-primary">สมัครสมาชิก ฟรี</a>
        <a href="{{ url('/packages') }}" class="hero-btn-outline">ดูแพ็คเกจทั้งหมด</a>
      </div>
    </div>

    <!-- Form Card -->
    <div class="index-hero-right">
      <div class="form-card">
        <h2>เข้าร่วมชุมชน TXEC</h2>
        <div class="form-sub">สมัครสมาชิกได้เลย — ฟรี ไม่มีค่าใช้จ่าย</div>
        <label class="form-label">สมัครเพื่อรับ Proposal ที่เหมาะกับองค์กร</label>
        <select class="form-select" id="heroRegion">
          <option value="" disabled selected>— เลือกภูมิภาค —</option>
          <option>กรุงเทพมหานคร</option>
          <option>ภาคกลาง</option>
          <option>ภาคเหนือ</option>
          <option>ภาคอีสาน</option>
          <option>ภาคใต้</option>
        </select>
        <select class="form-select" id="heroIndustry">
          <option value="" disabled selected>— เลือกอุตสาหกรรม —</option>
          <option>การเงิน / ธนาคาร / ประกันภัย</option>
          <option>ภาครัฐ / รัฐวิสาหกิจ</option>
          <option>พลังงาน / สาธารณูปโภค</option>
          <option>สาธารณสุข / โรงพยาบาล</option>
          <option>ค้าปลีก / E-Commerce</option>
          <option>โทรคมนาคม / เทคโนโลยี</option>
          <option>การศึกษา</option>
          <option>โลจิสติกส์ / ขนส่ง</option>
          <option>อื่นๆ</option>
        </select>
        <button class="btn-next" onclick="goToRegForm()">ถัดไป →</button>
      </div>
    </div>
  </section>

  <!-- ══════════════════ STATS BAR ══════════════════ -->
  <div class="stats-bar">
    <div class="container"
      style="display: flex; align-items: center; justify-content: center; flex-wrap: wrap; width: 100%;">
      <div class="stat-item">
        <div class="stat-num">50+</div>
        <div class="stat-label">องค์กรสมาชิก</div>
      </div>
      <div class="stat-divider"></div>
      <div class="stat-item">
        <div class="stat-num">200+</div>
        <div class="stat-label">IOC Shared</div>
      </div>
      <div class="stat-divider"></div>
      <div class="stat-item">
        <div class="stat-num">12</div>
        <div class="stat-label">Threat Reports / ปี</div>
      </div>
      <div class="stat-divider"></div>
      <div class="stat-item">
        <div class="stat-num">4</div>
        <div class="stat-label">Webinar / ปี</div>
      </div>
      <div class="stat-divider"></div>
      <div class="stat-item">
        <div class="stat-num">#1</div>
        <div class="stat-label">ISAC เอกชนในไทย</div>
      </div>
    </div>
  </div>

  <!-- ══════════════════ MEMBER BENEFITS ══════════════════ -->
  <section class="benefits">
    <div class="container">
      <x-txec.section-header title="Member Benefits" centered />

      <div class="benefits-grid-top">
        <x-txec.benefit-card title="Price" desc="ราคาพิเศษเฉพาะสมาชิก สำหรับทุกบริการ Cybersecurity" color="red">
          <svg width="36" height="36" viewBox="0 0 24 24" fill="white">
            <path
              d="M12.5 6.9c1.78 0 2.44.85 2.5 2.1h2.21c-.07-1.72-1.12-3.3-3.21-3.81V3h-3v2.16c-.53.12-1.03.3-1.48.54l1.47 1.47c.41-.17.91-.27 1.51-.27zM5.33 4.06L4.06 5.33 7.5 8.77c0 2.08 1.56 3.21 3.91 3.91l3.51 3.51c-.34.48-1.05.91-2.42.91-2.06 0-2.87-.92-2.98-2.1h-2.2c.12 2.19 1.76 3.42 3.68 3.83V21h3v-2.15c.96-.18 1.82-.55 2.45-1.12l2.22 2.22 1.27-1.27L5.33 4.06z" />
          </svg>
        </x-txec.benefit-card>

        <x-txec.benefit-card title="Sharing" desc="แลกเปลี่ยนข้อมูลกับคู่คุณภาพระหว่างองค์กร" color="red">
          <svg width="36" height="36" viewBox="0 0 24 24" fill="white">
            <path
              d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z" />
          </svg>
        </x-txec.benefit-card>

        <x-txec.benefit-card title="News" desc="ได้รับข้อมูลข่าวสารใหม่ๆ ก่อนใคร" color="red">
          <svg width="36" height="36" viewBox="0 0 24 24" fill="white">
            <path
              d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z" />
          </svg>
        </x-txec.benefit-card>
      </div>

      <div class="benefits-grid-bottom">
        <x-txec.benefit-card title="Report" desc="ได้รับรายงานสรุปผลพิเศษเฉพาะสมาชิก" color="blue">
          <svg width="36" height="36" viewBox="0 0 24 24" fill="white">
            <path
              d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z" />
          </svg>
        </x-txec.benefit-card>

        <x-txec.benefit-card title="Workshop & Training" desc="กิจกรรม Workshop, Training พิเศษเพื่อเพิ่มความรู้"
          color="blue">
          <svg width="36" height="36" viewBox="0 0 24 24" fill="white">
            <path
              d="M20 17.17V4c0-1.1-.9-2-2-2H4c-1.1 0-2 .9-2 2v13c0 1.1.9 2 2 2h14.17l3.54 3.54 1.41-1.41-3.12-3.13zM4 4h14v11.17L16.17 13H4V4zm0 9h10l2 2H4v-2zm6-6H4V5h6v2zm8 0h-6V5h6v2z" />
          </svg>
        </x-txec.benefit-card>
      </div>
    </div>
  </section>

  <!-- ══════════════════ PACKAGES ══════════════════ -->
  <section class="services-section">
    <div class="container">
      <x-txec.section-header title="แพ็คเกจสมาชิก"
        subtitle="เลือกบริการที่ใช่ตามโควต้า — ทุกแพ็คเกจได้รับบริการพื้นฐานครบถ้วน และเลือกเพิ่มจาก Step 1–3" />

      <div class="base-banner">
        <div class="base-banner-label">
          <div class="eyebrow">🎁 บริการพื้นฐาน</div>
          <div class="title">ทุกสมาชิกได้รับทันที</div>
        </div>
        <div class="base-tags">
          <span class="base-tag">✓ Common IOC / MISP</span>
          <span class="base-tag">✓ ข่าวสาร Global</span>
          <span class="base-tag">✓ Summary Report รายเดือน</span>
          <span class="base-tag">✓ Exclusive Workshop</span>
          <span class="base-tag">✓ Free Training</span>
        </div>
      </div>

      <div class="pkg-carousel-wrap">
        <button class="pkg-carousel-arrow prev" id="idxPrev" onclick="idxSlide(-1)">&#8249;</button>
        <button class="pkg-carousel-arrow next" id="idxNext" onclick="idxSlide(1)">&#8250;</button>

        <div class="packages-grid" id="idxTrack" onscroll="idxUpdateDots()">

          <x-txec.package-card tier="Free" name="Starter"
            headerStyle="background:#F0FDF4;border-bottom:1px solid #D1FAE5;"
            includedStyle="background:#ECFDF5;color:#065F46;" footerUrl="/register" footerText="สมัครฟรี"
            footerClass="outline" />

          <x-txec.package-card tier="Tier 1" name="Essential" step1="เลือกได้ 2" step1Slots="6" step1Active="2"
            footerUrl="/packages" footerClass="outline" />

          <x-txec.package-card tier="Tier 2" name="Professional" step1="เลือกได้ 2" step1Slots="6" step1Active="2"
            step2="เลือกได้ 1" step2Slots="5" step2Active="1" footerUrl="/packages" footerClass="outline" />

          <x-txec.package-card tier="Tier 3" name="Advanced" step1="เลือกได้ 3" step1Slots="6" step1Active="3"
            step2="เลือกได้ 1" step2Slots="5" step2Active="1" step3="เลือกได้ 1" step3Slots="4" step3Active="1"
            footerUrl="/packages" footerClass="outline" />

          <x-txec.package-card tier="Tier 4" name="Premium" badge="แนะนำ" featured step1="เลือกได้ 3" step1Slots="6"
            step1Active="3" step2="เลือกได้ 2" step2Slots="5" step2Active="2" step3="เลือกได้ 1" step3Slots="4"
            step3Active="1" footerUrl="/packages" footerClass="outline" />

          <x-txec.package-card tier="Enterprise" name="Custom" enterprise footerUrl="/about#contact"
            footerText="ติดต่อโดยตรง" footerClass="outline" />

        </div><!-- end packages-grid -->
      </div><!-- end pkg-carousel-wrap -->

      <!-- Dots -->
      <div class="pkg-carousel-dots" id="idxDots"></div>

      <div class="services-cta-row">
        <a href="{{ url('/packages') }}" class="svc-cta-btn primary">📋 ดูบริการทั้งหมด & เปรียบเทียบแพ็คเกจ</a>
        <a href="{{ url('/about#contact') }}" class="svc-cta-btn outline">💬 ปรึกษาทีมงาน</a>
      </div>
    </div>
  </section>
@endsection

@section('scripts')
  <script>
    (function () {
      var track = document.getElementById('idxTrack');
      var dotsWrap = document.getElementById('idxDots');
      if (!track) return;
      var cards = track.querySelectorAll('.pkg-card');
      var total = cards.length;

      for (var i = 0; i < total; i++) {
        var d = document.createElement('button');
        if (i === 0) d.classList.add('active');
        d.setAttribute('data-i', i);
        (function (idx) { d.onclick = function () { goTo(idx); }; })(i);
        dotsWrap.appendChild(d);
      }

      function goTo(idx) {
        if (!cards[idx]) return;
        track.scrollTo({ left: cards[idx].offsetLeft - 4, behavior: 'smooth' });
      }

      window.idxSlide = function (dir) {
        var cw = cards[0] ? cards[0].offsetWidth + 12 : 200;
        track.scrollBy({ left: dir * cw, behavior: 'smooth' });
      };

      window.idxUpdateDots = function () {
        var cw = cards[0] ? cards[0].offsetWidth + 12 : 1;
        var active = Math.min(Math.round(track.scrollLeft / cw), total - 1);
        dotsWrap.querySelectorAll('button').forEach(function (d, i) {
          d.classList.toggle('active', i === active);
        });
        document.getElementById('idxPrev').style.opacity = track.scrollLeft < 10 ? '0.3' : '1';
        document.getElementById('idxNext').style.opacity = (track.scrollLeft + track.clientWidth >= track.scrollWidth - 10) ? '0.3' : '1';
      };

      idxUpdateDots();
      track.addEventListener('scroll', idxUpdateDots);
    })();

    function goToRegForm() {
      var region = document.getElementById('heroRegion').value;
      var industry = document.getElementById('heroIndustry').value;
      var url = '{{ url('/register') }}';
      var params = [];
      if (region) params.push('region=' + encodeURIComponent(region));
      if (industry) params.push('industry=' + encodeURIComponent(industry));
      if (params.length) url += '?' + params.join('&');
      window.location.href = url;
    }
  </script>
@endsection