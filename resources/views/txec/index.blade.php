@extends('layouts.txec')

@section('title', 'TXEC — Thailand Threat eXchange and Enhanced Cybersecurity')

@section('content')
  <!-- ══════════════════ HERO ══════════════════ -->
  <section class="index-hero">
    <div class="index-hero-left">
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
        <x-txec.benefit-card title="ราคาพิเศษสมาชิก"
          desc="เข้าถึงบริการ Cybersecurity ชั้นนำในราคาพิเศษเฉพาะสมาชิก ประหยัดกว่าราคาปกติอย่างมีนัยสำคัญ" color="red">
          <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round">
            <line x1="12" y1="1" x2="12" y2="23"></line>
            <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
          </svg>
        </x-txec.benefit-card>
        <x-txec.benefit-card title="Community Sharing"
          desc="แลกเปลี่ยน Threat Intelligence กับองค์กรสมาชิกอื่นในชุมชน เสริมพลังการป้องกันแบบรวมกลุ่ม" color="red">
          <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round">
            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
            <circle cx="9" cy="7" r="4"></circle>
            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
          </svg>
        </x-txec.benefit-card>
        <x-txec.benefit-card title="ข่าวสารก่อนใคร"
          desc="รับข้อมูลภัยคุกคาม แจ้งเตือน และ IOC ก่อนเผยแพร่สู่สาธารณะ เพื่อรับมือได้ทันเวลา" color="red">
          <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round">
            <path d="m22 2-7 20-4-9-9-4Z"></path>
            <path d="M22 2 11 13"></path>
          </svg>
        </x-txec.benefit-card>
      </div>
      <div class="benefits-grid-bottom">
        <x-txec.benefit-card title="Exclusive Reports"
          desc="รายงานเชิงลึกเฉพาะสมาชิก วิเคราะห์ภัยคุกคามรายเดือนและรายไตรมาส" color="blue">
          <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round">
            <path d="M21.21 15.89A10 10 0 1 1 8 2.83"></path>
            <path d="M22 12A10 10 0 0 0 12 2v10z"></path>
          </svg>
        </x-txec.benefit-card>
        <x-txec.benefit-card title="Workshop & Training"
          desc="กิจกรรม Workshop และ Training พิเศษสำหรับทีม Security ปีละ 4+ ครั้ง" color="blue">
          <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round">
            <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
            <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
          </svg>
        </x-txec.benefit-card>
      </div>
    </div>
  </section>

  <!-- ══════════════════ PACKAGES (SYNCED WITH PACKAGES PAGE) ══════════════════ -->
  <section class="services-section">
    <div class="container">
      <x-txec.section-header title="แพ็คเกจสมาชิก"
        subtitle="เลือกบริการที่ใช่ตามโควต้า — ทุกแพ็คเกจได้รับบริการพื้นฐานครบถ้วน และเลือกเพิ่มจาก Step 1–3" />

      <!-- Base Banner (Mint Green) -->
      <div class="base-banner"
        style="background:#F0FDF4; border:1px solid #D1FAE5; border-radius:14px; padding:20px 28px; display:flex; align-items:center; gap:24px; flex-wrap:wrap; box-shadow:0 4px 20px rgba(5,150,105,0.06); margin-bottom: 40px;">
        <div class="base-banner-label">
          <div class="eyebrow"
            style="display:flex;align-items:center;gap:6px; color:#059669; font-size:11px; font-weight:700; letter-spacing:1px; text-transform:uppercase;">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"
              stroke-linecap="round" stroke-linejoin="round">
              <polyline points="20 12 20 22 4 22 4 12"></polyline>
              <rect x="2" y="7" width="20" height="5"></rect>
              <line x1="12" y1="22" x2="12" y2="7"></line>
              <path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"></path>
              <path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"></path>
            </svg>
            รวมทุกแพ็คเกจ
          </div>
          <div class="title" style="font-size:17px; font-weight:800; color:#065F46;">บริการพื้นฐาน — ทุกสมาชิกได้รับทันที
          </div>
        </div>
        <div class="base-tags">
          <span class="base-tag"
            style="background:rgba(5,150,105,0.05); border:1px solid rgba(5,150,105,0.1); color:#065F46;">✓ Common IOC /
            MISP</span>
          <span class="base-tag"
            style="background:rgba(5,150,105,0.05); border:1px solid rgba(5,150,105,0.1); color:#065F46;">✓ ข่าวสาร Global
            Threat</span>
          <span class="base-tag"
            style="background:rgba(5,150,105,0.05); border:1px solid rgba(5,150,105,0.1); color:#065F46;">✓ Summary
            Report</span>
          <span class="base-tag"
            style="background:rgba(5,150,105,0.05); border:1px solid rgba(5,150,105,0.1); color:#065F46;">✓ Exclusive
            Workshop</span>
          <span class="base-tag"
            style="background:rgba(5,150,105,0.05); border:1px solid rgba(5,150,105,0.1); color:#065F46;">✓ Free
            Training</span>
        </div>
      </div>

      <div class="pkg-carousel-wrap" style="position:relative; margin-bottom:28px;">
        <button class="pkg-carousel-arrow prev" id="idxPrev" onclick="idxSlide(-1)"
          style="position:absolute;left:10px;top:50%;transform:translateY(-50%);z-index:10;width:40px;height:40px;border-radius:50%;background:#fff;border:1px solid #E5E7EB;box-shadow:0 4px 12px rgba(0, 0, 0, 0.1);cursor:pointer;display:flex;align-items:center;justify-content:center;color:var(--navy);transition:all 0.2s;">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"
            stroke-linecap="round" stroke-linejoin="round">
            <polyline points="15 18 9 12 15 6"></polyline>
          </svg>
        </button>
        <button class="pkg-carousel-arrow next" id="idxNext" onclick="idxSlide(1)"
          style="position:absolute;right:10px;top:50%;transform:translateY(-50%);z-index:10;width:40px;height:40px;border-radius:50%;background:#fff;border:1px solid #E5E7EB;box-shadow:0 4px 12px rgba(0, 0, 0, 0.1);cursor:pointer;display:flex;align-items:center;justify-content:center;color:var(--navy);transition:all 0.2s;">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"
            stroke-linecap="round" stroke-linejoin="round">
            <polyline points="9 18 15 12 9 6"></polyline>
          </svg>
        </button>

        <div class="packages-grid" id="idxTrack"
          style="display:flex;gap:12px;overflow-x:auto;scroll-snap-type:x mandatory;scroll-behavior:smooth;padding:8px 4px 12px;scrollbar-width:none;-ms-overflow-style:none;">
          <!-- Starter -->
          <div class="raw-pkg-card"
            style="flex:0 0 280px;background:#fff;border:2px solid #E5E7EB;border-radius:14px;overflow:hidden;display:flex;flex-direction:column;scroll-snap-align:center;transition:all 0.2s;">
            <div style="background:#F0FDF4;padding:14px 16px 10px;border-bottom:1px solid #D1FAE5;">
              <div
                style="font-size:9.5px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase;color:#059669;margin-bottom:4px;">
                Free</div>
              <div style="font-size:15px;font-weight:800;color:#065F46;">Starter</div>
            </div>
            <div style="padding:14px 16px;flex:1;">
              <div
                style="background:#ECFDF5;border-radius:7px;padding:6px 10px;font-size:11px;font-weight:700;color:#065F46;margin-bottom:12px;">
                ✓ บริการพื้นฐานครบ</div>
              <div style="font-size:10.5px;color:#D1D5DB;padding:3px 0;display:flex;align-items:center;gap:6px;">
                <span
                  style="background:#9CA3AF;color:#fff;width:16px;height:16px;border-radius:4px;display:inline-flex;align-items:center;justify-content:center;font-size:9px;font-weight:900;">1</span>Step
                1 — ไม่รวม
              </div>
              <div style="font-size:10.5px;color:#D1D5DB;padding:3px 0;display:flex;align-items:center;gap:6px;">
                <span
                  style="background:#9CA3AF;color:#fff;width:16px;height:16px;border-radius:4px;display:inline-flex;align-items:center;justify-content:center;font-size:9px;font-weight:900;">2</span>Step
                2 — ไม่รวม
              </div>
              <div style="font-size:10.5px;color:#D1D5DB;padding:3px 0;display:flex;align-items:center;gap:6px;">
                <span
                  style="background:#9CA3AF;color:#fff;width:16px;height:16px;border-radius:4px;display:inline-flex;align-items:center;justify-content:center;font-size:9px;font-weight:900;">3</span>Step
                3 — ไม่รวม
              </div>
            </div>
            <div style="padding:10px 16px 14px;"><a href="/register"
                style="display:block;width:100%;padding:9px;border-radius:7px;font-size:12.5px;font-weight:700;background:#059669;color:#fff;text-align:center;text-decoration:none;">สมัครฟรี</a>
            </div>
          </div>
          <!-- Essential -->
          <div class="raw-pkg-card"
            style="flex:0 0 280px;background:#fff;border:2px solid #E5E7EB;border-radius:14px;overflow:hidden;display:flex;flex-direction:column;scroll-snap-align:center;transition:all 0.2s;">
            <div style="background:#F8FAFF;padding:14px 16px 10px;border-bottom:1px solid #F3F4F6;">
              <div
                style="font-size:9.5px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase;color:var(--blue);margin-bottom:4px;">
                Tier 1</div>
              <div style="font-size:15px;font-weight:800;color:var(--navy);">Essential</div>
            </div>
            <div style="padding:14px 16px;flex:1;">
              <div
                style="background:#F0FDF4;border-radius:7px;padding:6px 10px;font-size:11px;font-weight:700;color:#065F46;margin-bottom:12px;">
                ✓ บริการพื้นฐานครบ</div>
              <div
                style="font-size:10.5px;font-weight:700;color:#6B7280;margin-bottom:5px;display:flex;align-items:center;gap:6px;">
                <span
                  style="background:#2563EB;color:#fff;width:16px;height:16px;border-radius:4px;display:inline-flex;align-items:center;justify-content:center;font-size:9px;font-weight:900;">1</span>Step
                1 — เลือกได้ 2</div>
              <div style="font-size:10.5px;color:#D1D5DB;padding:3px 0;display:flex;align-items:center;gap:6px;"><span
                  style="background:#9CA3AF;color:#fff;width:16px;height:16px;border-radius:4px;display:inline-flex;align-items:center;justify-content:center;font-size:9px;font-weight:900;">2</span>Step
                2 — ไม่รวม</div>
            </div>
            <div style="padding:10px 16px 14px;"><a href="/about#contact"
                style="display:block;width:100%;padding:9px;border-radius:7px;font-size:12.5px;font-weight:700;border:1.5px solid var(--navy);color:var(--navy);text-align:center;text-decoration:none;">ติดต่อเรา</a>
            </div>
          </div>
          <!-- Professional -->
          <div class="raw-pkg-card"
            style="flex:0 0 280px;background:#fff;border:2px solid #E5E7EB;border-radius:14px;overflow:hidden;display:flex;flex-direction:column;scroll-snap-align:center;transition:all 0.2s;">
            <div style="background:#F8FAFF;padding:14px 16px 10px;border-bottom:1px solid #F3F4F6;">
              <div
                style="font-size:9.5px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase;color:var(--blue);margin-bottom:4px;">
                Tier 2</div>
              <div style="font-size:15px;font-weight:800;color:var(--navy);">Professional</div>
            </div>
            <div style="padding:14px 16px;flex:1;">
              <div
                style="background:#F0FDF4;border-radius:7px;padding:6px 10px;font-size:11px;font-weight:700;color:#065F46;margin-bottom:12px;">
                ✓ บริการพื้นฐานครบ</div>
              <div
                style="font-size:10.5px;font-weight:700;color:#6B7280;margin-bottom:5px;display:flex;align-items:center;gap:6px;">
                <span
                  style="background:#2563EB;color:#fff;width:16px;height:16px;border-radius:4px;display:inline-flex;align-items:center;justify-content:center;font-size:9px;font-weight:900;">1</span>Step
                1 — เลือกได้ 2</div>
              <div
                style="font-size:10.5px;font-weight:700;color:#6B7280;margin-bottom:5px;display:flex;align-items:center;gap:6px;">
                <span
                  style="background:#7C3AED;color:#fff;width:16px;height:16px;border-radius:4px;display:inline-flex;align-items:center;justify-content:center;font-size:9px;font-weight:900;">2</span>Step
                2 — เลือกได้ 1</div>
            </div>
            <div style="padding:10px 16px 14px;"><a href="/about#contact"
                style="display:block;width:100%;padding:9px;border-radius:7px;font-size:12.5px;font-weight:700;border:1.5px solid var(--navy);color:var(--navy);text-align:center;text-decoration:none;">ติดต่อเรา</a>
            </div>
          </div>
          <!-- Advanced -->
          <div class="raw-pkg-card"
            style="flex:0 0 280px;background:#fff;border:2px solid #E5E7EB;border-radius:14px;overflow:hidden;display:flex;flex-direction:column;scroll-snap-align:center;transition:all 0.2s;">
            <div style="background:#F8FAFF;padding:14px 16px 10px;border-bottom:1px solid #F3F4F6;">
              <div
                style="font-size:9.5px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase;color:var(--blue);margin-bottom:4px;">
                Tier 3</div>
              <div style="font-size:15px;font-weight:800;color:var(--navy);">Advanced</div>
            </div>
            <div style="padding:14px 16px;flex:1;">
              <div
                style="background:#F0FDF4;border-radius:7px;padding:6px 10px;font-size:11px;font-weight:700;color:#065F46;margin-bottom:12px;">
                ✓ บริการพื้นฐานครบ</div>
              <div
                style="font-size:10.5px;font-weight:700;color:#6B7280;margin-bottom:5px;display:flex;align-items:center;gap:6px;">
                <span
                  style="background:#2563EB;color:#fff;width:16px;height:16px;border-radius:4px;display:inline-flex;align-items:center;justify-content:center;font-size:9px;font-weight:900;">1</span>Step
                1 — เลือกได้ 3</div>
              <div
                style="font-size:10.5px;font-weight:700;color:#6B7280;margin-bottom:5px;display:flex;align-items:center;gap:6px;">
                <span
                  style="background:#7C3AED;color:#fff;width:16px;height:16px;border-radius:4px;display:inline-flex;align-items:center;justify-content:center;font-size:9px;font-weight:900;">2</span>Step
                2 — เลือกได้ 1</div>
            </div>
            <div style="padding:10px 16px 14px;"><a href="/about#contact"
                style="display:block;width:100%;padding:9px;border-radius:7px;font-size:12.5px;font-weight:700;border:1.5px solid var(--navy);color:var(--navy);text-align:center;text-decoration:none;">ติดต่อเรา</a>
            </div>
          </div>
          <!-- Premium -->
          <div class="raw-pkg-card"
            style="flex:0 0 280px;background:#EFF6FF;border:2px solid #2563EB;border-radius:14px;overflow:hidden;display:flex;flex-direction:column;scroll-snap-align:center;position:relative;">
            <div
              style="position:absolute;top:10px;right:10px;background:#2563EB;color:#fff;font-size:9px;font-weight:800;padding:2px 8px;border-radius:10px;">
              ⭐ แนะนำ</div>
            <div style="background:#EFF6FF;padding:14px 16px 10px;border-bottom:1px solid #DBEAFE;">
              <div
                style="font-size:9.5px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase;color:#2563EB;margin-bottom:4px;">
                Tier 4</div>
              <div style="font-size:15px;font-weight:800;color:var(--navy);">Premium</div>
            </div>
            <div style="padding:14px 16px;flex:1;">
              <div
                style="background:#F0FDF4;border-radius:7px;padding:6px 10px;font-size:11px;font-weight:700;color:#065F46;margin-bottom:12px;">
                ✓ บริการพื้นฐานครบ</div>
              <div
                style="font-size:10.5px;font-weight:700;color:#6B7280;margin-bottom:5px;display:flex;align-items:center;gap:6px;">
                <span
                  style="background:#2563EB;color:#fff;width:16px;height:16px;border-radius:4px;display:inline-flex;align-items:center;justify-content:center;font-size:9px;font-weight:900;">1</span>Step
                1 — เลือกได้ 3</div>
              <div
                style="font-size:10.5px;font-weight:700;color:#6B7280;margin-bottom:5px;display:flex;align-items:center;gap:6px;">
                <span
                  style="background:#7C3AED;color:#fff;width:16px;height:16px;border-radius:4px;display:inline-flex;align-items:center;justify-content:center;font-size:9px;font-weight:900;">2</span>Step
                2 — เลือกได้ 2</div>
            </div>
            <div style="padding:10px 16px 14px;"><a href="/about#contact"
                style="display:block;width:100%;padding:9px;border-radius:7px;font-size:12.5px;font-weight:700;background:#2563EB;color:#fff;text-align:center;text-decoration:none;">ติดต่อเรา</a>
            </div>
          </div>
          <!-- Enterprise -->
          <div class="raw-pkg-card"
            style="flex:0 0 280px;background:#fff;border:2px solid var(--navy);border-radius:14px;overflow:hidden;display:flex;flex-direction:column;scroll-snap-align:center;">
            <div style="background:var(--navy);padding:14px 16px 10px;">
              <div
                style="font-size:9.5px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase;color:rgba(255,255,255,0.6);margin-bottom:4px;">
                Enterprise</div>
              <div style="font-size:15px;font-weight:800;color:#fff;">Unlimited</div>
            </div>
            <div style="padding:14px 16px;flex:1;">
              <div
                style="background:#F0FDF4;border-radius:7px;padding:6px 10px;font-size:11px;font-weight:700;color:#065F46;margin-bottom:12px;">
                ✓ บริการพื้นฐานครบ</div>
              <div
                style="font-size:11px;color:var(--text-muted);line-height:1.6;display:flex;gap:8px;align-items:flex-start;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                  style="margin-top:2px;flex-shrink:0;">
                  <circle cx="12" cy="12" r="3"></circle>
                  <path
                    d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z">
                  </path>
                </svg>
                <span>ออกแบบได้ตามต้องการ (Fully Customizable)</span>
              </div>
            </div>
            <div style="padding:10px 16px 14px;"><a href="/about#contact"
                style="display:block;width:100%;padding:9px;border-radius:7px;font-size:12.5px;font-weight:700;background:var(--navy);color:#fff;text-align:center;text-decoration:none;">ขอใบเสนอราคา</a>
            </div>
          </div>
        </div><!-- end packages-grid -->
      </div><!-- end pkg-carousel-wrap -->

      <div class="services-cta-row">
        <a href="{{ url('/packages') }}" class="svc-cta-btn primary">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
            stroke-linecap="round" stroke-linejoin="round">
            <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path>
            <rect x="8" y="2" width="8" height="4" rx="1" ry="1"></rect>
          </svg>
          ดูบริการทั้งหมด & เปรียบเทียบแพ็คเกจ
        </a>
        <a href="{{ url('/about#contact') }}" class="svc-cta-btn outline">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
            stroke-linecap="round" stroke-linejoin="round">
            <path
              d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.1a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z">
            </path>
          </svg>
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
      var cards = track ? track.children : [];
      var prevBtn = document.getElementById('idxPrev');
      var nextBtn = document.getElementById('idxNext');

      window.idxSlide = function (dir) {
        if (!track) return;
        var cardW = cards[0] ? cards[0].offsetWidth + 12 : 280;
        track.scrollBy({ left: dir * cardW, behavior: 'smooth' });
      };

      function updateArrows() {
        if (!track || !prevBtn || !nextBtn) return;
        var scrollX = track.scrollLeft;
        prevBtn.style.opacity = scrollX < 10 ? '0.3' : '1';
        nextBtn.style.opacity = (scrollX + track.clientWidth >= track.scrollWidth - 10) ? '0.3' : '1';
      }

      if (track) {
        track.addEventListener('scroll', updateArrows);
        updateArrows();
      }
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

      var url = '{{ route("txec.register", ["locale" => app()->getLocale()]) }}';
      var params = [];
      params.push('region=' + encodeURIComponent(region));
      params.push('industry=' + encodeURIComponent(industry));
      window.location.href = url + '?' + params.join('&');
    }

    document.getElementById('heroRegion').addEventListener('change', function () { this.style.borderColor = ''; });
    document.getElementById('heroIndustry').addEventListener('change', function () { this.style.borderColor = ''; });
  </script>
@endsection