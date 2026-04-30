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
          <option value="" disabled selected>เลือกภูมิภาค</option>
          <option>กรุงเทพมหานคร</option>
          <option>ภาคกลาง</option>
          <option>ภาคเหนือ</option>
          <option>ภาคอีสาน</option>
          <option>ภาคใต้</option>
        </select>
        <select class="form-select" id="heroIndustry">
          <option value="" disabled selected>เลือกอุตสาหกรรม</option>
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
        <button class="btn-next" onclick="goToRegForm()"
          style="display:flex;align-items:center;justify-content:center;gap:8px;">
          ถัดไป
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"
            stroke-linecap="round" stroke-linejoin="round">
            <polyline points="9 18 15 12 9 6"></polyline>
          </svg>
        </button>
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
        <x-txec.benefit-card title="ราคาพิเศษสมาชิก" desc="เข้าถึงบริการ Cybersecurity ชั้นนำในราคาพิเศษเฉพาะสมาชิก ประหยัดกว่าราคาปกติอย่างมีนัยสำคัญ" color="red">
          <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
        </x-txec.benefit-card>

        <x-txec.benefit-card title="Community Sharing" desc="แลกเปลี่ยน Threat Intelligence กับองค์กรสมาชิกอื่นในชุมชน เสริมพลังการป้องกันแบบรวมกลุ่ม" color="red">
          <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
        </x-txec.benefit-card>

        <x-txec.benefit-card title="ข่าวสารก่อนใคร" desc="รับข้อมูลภัยคุกคาม แจ้งเตือน และ IOC ก่อนเผยแพร่สู่สาธารณะ เพื่อรับมือได้ทันเวลา" color="red">
          <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m22 2-7 20-4-9-9-4Z"></path><path d="M22 2 11 13"></path></svg>
        </x-txec.benefit-card>
      </div>

      <div class="benefits-grid-bottom">
        <x-txec.benefit-card title="Exclusive Reports" desc="รายงานเชิงลึกเฉพาะสมาชิก วิเคราะห์ภัยคุกคามรายเดือนและรายไตรมาส" color="blue">
          <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.21 15.89A10 10 0 1 1 8 2.83"></path><path d="M22 12A10 10 0 0 0 12 2v10z"></path></svg>
        </x-txec.benefit-card>

        <x-txec.benefit-card title="Workshop & Training" desc="กิจกรรม Workshop และ Training พิเศษสำหรับทีม Security ปีละ 4+ ครั้ง" color="blue">
          <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg>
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
          <div class="eyebrow" style="display:flex;align-items:center;gap:6px;">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 12 20 22 4 22 4 12"></polyline><rect x="2" y="7" width="20" height="5"></rect><line x1="12" y1="22" x2="12" y2="7"></line><path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"></path><path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"></path></svg>
            บริการพื้นฐาน
          </div>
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
        <button class="pkg-carousel-arrow prev" id="idxPrev" onclick="idxSlide(-1)">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"
            stroke-linecap="round" stroke-linejoin="round">
            <polyline points="15 18 9 12 15 6"></polyline>
          </svg>
        </button>
        <button class="pkg-carousel-arrow next" id="idxNext" onclick="idxSlide(1)">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"
            stroke-linecap="round" stroke-linejoin="round">
            <polyline points="9 18 15 12 9 6"></polyline>
          </svg>
        </button>

        <style>
          .pkg-carousel-arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            z-index: 10;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #fff;
            border: 1px solid #E5E7EB;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--navy);
            transition: all 0.2s;
          }

          .pkg-carousel-dots {
            display: none;
          }
        </style>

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
        <a href="{{ url('/packages') }}" class="svc-cta-btn primary">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path><rect x="8" y="2" width="8" height="4" rx="1" ry="1"></rect></svg>
          ดูบริการทั้งหมด & เปรียบเทียบแพ็คเกจ
        </a>
        <a href="{{ url('/about#contact') }}" class="svc-cta-btn outline">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.1a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
          ปรึกษาทีมงาน
        </a>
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
      var regionEl = document.getElementById('heroRegion');
      var industryEl = document.getElementById('heroIndustry');
      var region = regionEl.value;
      var industry = industryEl.value;

      if (!region || !industry) {
        Swal.fire({
          icon: 'warning',
          title: 'ข้อมูลไม่ครบถ้วน',
          text: 'กรุณาเลือกภูมิภาคและอุตสาหกรรมให้ครบถ้วน',
          confirmButtonColor: '#002C6A',
          confirmButtonText: 'ตกลง'
        });
        if (!region) regionEl.style.borderColor = 'var(--red)';
        if (!industry) industryEl.style.borderColor = 'var(--red)';
        return;
      }

      var url = '{{ url('/register') }}';
      var params = [];
      params.push('region=' + encodeURIComponent(region));
      params.push('industry=' + encodeURIComponent(industry));
      window.location.href = url + '?' + params.join('&');
    }

    // Reset border color on change
    document.getElementById('heroRegion').addEventListener('change', function () { this.style.borderColor = ''; });
    document.getElementById('heroIndustry').addEventListener('change', function () { this.style.borderColor = ''; });
  </script>
@endsection