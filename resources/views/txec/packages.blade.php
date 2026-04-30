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
        <div class="base-banner" style="background:#F0FDF4; border:1px solid #D1FAE5; border-radius:14px; padding:20px 28px; display:flex; align-items:center; gap:24px; flex-wrap:wrap; box-shadow:0 4px 20px rgba(5,150,105,0.06);">
          <div class="base-banner-label">
            <div class="eyebrow" style="display:flex;align-items:center;gap:6px; color:#059669; font-size:11px; font-weight:700; letter-spacing:1px; text-transform:uppercase;">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 12 20 22 4 22 4 12"></polyline><rect x="2" y="7" width="20" height="5"></rect><line x1="12" y1="22" x2="12" y2="7"></line><path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"></path><path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"></path></svg>
              รวมทุกแพ็คเกจ
            </div>
            <div class="title" style="font-size:17px; font-weight:800; color:#065F46;">บริการพื้นฐาน — ทุกสมาชิกได้รับทันที</div>
          </div>
          <div class="base-tags">
            <span class="base-tag" style="background:rgba(5,150,105,0.05); border:1px solid rgba(5,150,105,0.1); color:#065F46;">✓ Common IOC / MISP</span>
            <span class="base-tag" style="background:rgba(5,150,105,0.05); border:1px solid rgba(5,150,105,0.1); color:#065F46;">✓ ข่าวสาร Global Threat</span>
            <span class="base-tag" style="background:rgba(5,150,105,0.05); border:1px solid rgba(5,150,105,0.1); color:#065F46;">✓ Monthly Summary Report</span>
            <span class="base-tag" style="background:rgba(5,150,105,0.05); border:1px solid rgba(5,150,105,0.1); color:#065F46;">✓ Exclusive Workshop</span>
            <span class="base-tag" style="background:rgba(5,150,105,0.05); border:1px solid rgba(5,150,105,0.1); color:#065F46;">✓ Free Training</span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ══ PACKAGE CARDS SECTION ══ -->
  <section class="packages-section">
    <div class="container">
      <h2 class="section-title" style="margin-bottom:8px;">เลือกแพ็คเกจที่เหมาะกับองค์กร</h2>
      <p class="section-subtitle" style="margin-bottom:36px;">ทุกแพ็คเกจได้รับบริการพื้นฐานครบถ้วน — เลือกเพิ่มจาก Step 1–3 ตามโควต้าที่กำหนด</p>

      <!-- Carousel wrapper -->
      <div style="position:relative;margin-bottom:28px;">
        <!-- Arrow Left -->
        <button id="pkgPrev" onclick="slidePkg(-1)" style="position:absolute;left:-20px;top:50%;transform:translateY(-50%);z-index:10;width:38px;height:38px;border-radius:50%;background:#fff;border:2px solid #E5E7EB;box-shadow:0 2px 10px rgba(0,0,0,0.1);cursor:pointer;display:flex;align-items:center;justify-content:center;color:var(--navy);transition:all 0.15s;">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
        </button>
        <!-- Arrow Right -->
        <button id="pkgNext" onclick="slidePkg(1)" style="position:absolute;right:-20px;top:50%;transform:translateY(-50%);z-index:10;width:38px;height:38px;border-radius:50%;background:#fff;border:2px solid #E5E7EB;box-shadow:0 2px 10px rgba(0,0,0,0.1);cursor:pointer;display:flex;align-items:center;justify-content:center;color:var(--navy);transition:all 0.15s;">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
        </button>
        
        <!-- Scroll track -->
        <div id="pkgTrack" style="display:flex;gap:12px;overflow-x:auto;scroll-snap-type:x mandatory;scroll-behavior:smooth;padding:8px 4px 12px;scrollbar-width:none;-ms-overflow-style:none;">

          <!-- Free -->
          <div class="raw-pkg-card" style="flex:0 0 280px;background:#fff;border:2px solid #E5E7EB;border-radius:14px;overflow:hidden;display:flex;flex-direction:column;scroll-snap-align:center;transition:all 0.2s;">
            <div style="background:#F0FDF4;padding:14px 16px 10px;border-bottom:1px solid #D1FAE5;">
              <div style="font-size:9.5px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase;color:#059669;margin-bottom:4px;">Free</div>
              <div style="font-size:15px;font-weight:800;color:#065F46;">Starter</div>
            </div>
            <div style="padding:14px 16px;flex:1;">
              <div style="background:#ECFDF5;border-radius:7px;padding:6px 10px;font-size:11px;font-weight:700;color:#065F46;margin-bottom:12px;">✓ บริการพื้นฐานครบ</div>
              <div style="font-size:10.5px;color:#D1D5DB;padding:3px 0;display:flex;align-items:center;gap:6px;">
                <span style="background:#9CA3AF;color:#fff;width:16px;height:16px;border-radius:4px;display:inline-flex;align-items:center;justify-content:center;font-size:9px;font-weight:900;flex-shrink:0;">1</span>Step 1 — ไม่รวม
              </div>
              <div style="font-size:10.5px;color:#D1D5DB;padding:3px 0;display:flex;align-items:center;gap:6px;">
                <span style="background:#9CA3AF;color:#fff;width:16px;height:16px;border-radius:4px;display:inline-flex;align-items:center;justify-content:center;font-size:9px;font-weight:900;flex-shrink:0;">2</span>Step 2 — ไม่รวม
              </div>
              <div style="font-size:10.5px;color:#D1D5DB;padding:3px 0;display:flex;align-items:center;gap:6px;">
                <span style="background:#9CA3AF;color:#fff;width:16px;height:16px;border-radius:4px;display:inline-flex;align-items:center;justify-content:center;font-size:9px;font-weight:900;flex-shrink:0;">3</span>Step 3 — ไม่รวม
              </div>
            </div>
            <div style="padding:10px 16px 14px;">
              <a href="/register" style="display:block;width:100%;padding:9px;border-radius:7px;font-size:12.5px;font-weight:700;background:#059669;color:#fff;text-align:center;text-decoration:none;transition:all 0.15s;">สมัครฟรี</a>
            </div>
          </div>

          <!-- Tier 1 -->
          <div class="raw-pkg-card" style="flex:0 0 280px;background:#fff;border:2px solid #E5E7EB;border-radius:14px;overflow:hidden;display:flex;flex-direction:column;scroll-snap-align:center;transition:all 0.2s;">
            <div style="background:#F8FAFF;padding:14px 16px 10px;border-bottom:1px solid #F3F4F6;">
              <div style="font-size:9.5px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase;color:var(--blue);margin-bottom:4px;">Tier 1</div>
              <div style="font-size:15px;font-weight:800;color:var(--navy);">Essential</div>
            </div>
            <div style="padding:14px 16px;flex:1;">
              <div style="background:#F0FDF4;border-radius:7px;padding:6px 10px;font-size:11px;font-weight:700;color:#065F46;margin-bottom:12px;">✓ บริการพื้นฐานครบ</div>
              <div style="font-size:10.5px;font-weight:700;color:#6B7280;margin-bottom:5px;display:flex;align-items:center;gap:6px;">
                <span style="background:#2563EB;color:#fff;width:16px;height:16px;border-radius:4px;display:inline-flex;align-items:center;justify-content:center;font-size:9px;font-weight:900;flex-shrink:0;">1</span>Step 1 — เลือกได้ 2
              </div>
              <div style="font-size:10.5px;color:#D1D5DB;padding:3px 0;display:flex;align-items:center;gap:6px;">
                <span style="background:#9CA3AF;color:#fff;width:16px;height:16px;border-radius:4px;display:inline-flex;align-items:center;justify-content:center;font-size:9px;font-weight:900;flex-shrink:0;">2</span>Step 2 — ไม่รวม
              </div>
            </div>
            <div style="padding:10px 16px 14px;">
              <a href="/about#contact" style="display:block;width:100%;padding:9px;border-radius:7px;font-size:12.5px;font-weight:700;border:1.5px solid var(--navy);color:var(--navy);text-align:center;text-decoration:none;transition:all 0.15s;">ติดต่อเรา</a>
            </div>
          </div>

          <!-- Tier 2 -->
          <div class="raw-pkg-card" style="flex:0 0 280px;background:#fff;border:2px solid #E5E7EB;border-radius:14px;overflow:hidden;display:flex;flex-direction:column;scroll-snap-align:center;transition:all 0.2s;">
            <div style="background:#F8FAFF;padding:14px 16px 10px;border-bottom:1px solid #F3F4F6;">
              <div style="font-size:9.5px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase;color:var(--blue);margin-bottom:4px;">Tier 2</div>
              <div style="font-size:15px;font-weight:800;color:var(--navy);">Professional</div>
            </div>
            <div style="padding:14px 16px;flex:1;">
              <div style="background:#F0FDF4;border-radius:7px;padding:6px 10px;font-size:11px;font-weight:700;color:#065F46;margin-bottom:12px;">✓ บริการพื้นฐานครบ</div>
              <div style="font-size:10.5px;font-weight:700;color:#6B7280;margin-bottom:5px;display:flex;align-items:center;gap:6px;">
                <span style="background:#2563EB;color:#fff;width:16px;height:16px;border-radius:4px;display:inline-flex;align-items:center;justify-content:center;font-size:9px;font-weight:900;flex-shrink:0;">1</span>Step 1 — เลือกได้ 2
              </div>
              <div style="font-size:10.5px;font-weight:700;color:#6B7280;margin-bottom:5px;display:flex;align-items:center;gap:6px;">
                <span style="background:#7C3AED;color:#fff;width:16px;height:16px;border-radius:4px;display:inline-flex;align-items:center;justify-content:center;font-size:9px;font-weight:900;flex-shrink:0;">2</span>Step 2 — เลือกได้ 1
              </div>
            </div>
            <div style="padding:10px 16px 14px;">
              <a href="/about#contact" style="display:block;width:100%;padding:9px;border-radius:7px;font-size:12.5px;font-weight:700;border:1.5px solid var(--navy);color:var(--navy);text-align:center;text-decoration:none;transition:all 0.15s;">ติดต่อเรา</a>
            </div>
          </div>

          <!-- Tier 3 -->
          <div class="raw-pkg-card" style="flex:0 0 280px;background:#fff;border:2px solid #E5E7EB;border-radius:14px;overflow:hidden;display:flex;flex-direction:column;scroll-snap-align:center;transition:all 0.2s;">
            <div style="background:#F8FAFF;padding:14px 16px 10px;border-bottom:1px solid #F3F4F6;">
              <div style="font-size:9.5px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase;color:var(--blue);margin-bottom:4px;">Tier 3</div>
              <div style="font-size:15px;font-weight:800;color:var(--navy);">Advanced</div>
            </div>
            <div style="padding:14px 16px;flex:1;">
              <div style="background:#F0FDF4;border-radius:7px;padding:6px 10px;font-size:11px;font-weight:700;color:#065F46;margin-bottom:12px;">✓ บริการพื้นฐานครบ</div>
              <div style="font-size:10.5px;font-weight:700;color:#6B7280;margin-bottom:5px;display:flex;align-items:center;gap:6px;">
                <span style="background:#2563EB;color:#fff;width:16px;height:16px;border-radius:4px;display:inline-flex;align-items:center;justify-content:center;font-size:9px;font-weight:900;flex-shrink:0;">1</span>Step 1 — เลือกได้ 3
              </div>
              <div style="font-size:10.5px;font-weight:700;color:#6B7280;margin-bottom:5px;display:flex;align-items:center;gap:6px;">
                <span style="background:#7C3AED;color:#fff;width:16px;height:16px;border-radius:4px;display:inline-flex;align-items:center;justify-content:center;font-size:9px;font-weight:900;flex-shrink:0;">2</span>Step 2 — เลือกได้ 1
              </div>
              <div style="font-size:10.5px;font-weight:700;color:#6B7280;margin-bottom:5px;display:flex;align-items:center;gap:6px;">
                <span style="background:#F59E0B;color:#fff;width:16px;height:16px;border-radius:4px;display:inline-flex;align-items:center;justify-content:center;font-size:9px;font-weight:900;flex-shrink:0;">3</span>Step 3 — เลือกได้ 1
              </div>
            </div>
            <div style="padding:10px 16px 14px;">
              <a href="/about#contact" style="display:block;width:100%;padding:9px;border-radius:7px;font-size:12.5px;font-weight:700;border:1.5px solid var(--navy);color:var(--navy);text-align:center;text-decoration:none;transition:all 0.15s;">ติดต่อเรา</a>
            </div>
          </div>

          <!-- Tier 4 -->
          <div class="raw-pkg-card" style="flex:0 0 280px;background:#EFF6FF;border:2px solid #2563EB;border-radius:14px;overflow:hidden;display:flex;flex-direction:column;scroll-snap-align:center;position:relative;">
            <div style="position:absolute;top:10px;right:10px;background:#2563EB;color:#fff;font-size:9px;font-weight:800;padding:2px 8px;border-radius:10px;">⭐ แนะนำ</div>
            <div style="background:#EFF6FF;padding:14px 16px 10px;border-bottom:1px solid #DBEAFE;">
              <div style="font-size:9.5px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase;color:#2563EB;margin-bottom:4px;">Tier 4</div>
              <div style="font-size:15px;font-weight:800;color:var(--navy);">Premium</div>
            </div>
            <div style="padding:14px 16px;flex:1;">
              <div style="background:#F0FDF4;border-radius:7px;padding:6px 10px;font-size:11px;font-weight:700;color:#065F46;margin-bottom:12px;">✓ บริการพื้นฐานครบ</div>
              <div style="font-size:10.5px;font-weight:700;color:#6B7280;margin-bottom:5px;display:flex;align-items:center;gap:6px;">
                <span style="background:#2563EB;color:#fff;width:16px;height:16px;border-radius:4px;display:inline-flex;align-items:center;justify-content:center;font-size:9px;font-weight:900;flex-shrink:0;">1</span>Step 1 — เลือกได้ 3
              </div>
              <div style="font-size:10.5px;font-weight:700;color:#6B7280;margin-bottom:5px;display:flex;align-items:center;gap:6px;">
                <span style="background:#7C3AED;color:#fff;width:16px;height:16px;border-radius:4px;display:inline-flex;align-items:center;justify-content:center;font-size:9px;font-weight:900;flex-shrink:0;">2</span>Step 2 — เลือกได้ 2
              </div>
              <div style="font-size:10.5px;font-weight:700;color:#6B7280;margin-bottom:5px;display:flex;align-items:center;gap:6px;">
                <span style="background:#F59E0B;color:#fff;width:16px;height:16px;border-radius:4px;display:inline-flex;align-items:center;justify-content:center;font-size:9px;font-weight:900;flex-shrink:0;">3</span>Step 3 — เลือกได้ 1
              </div>
            </div>
            <div style="padding:10px 16px 14px;">
              <a href="/about#contact" style="display:block;width:100%;padding:9px;border-radius:7px;font-size:12.5px;font-weight:700;background:#2563EB;color:#fff;text-align:center;text-decoration:none;transition:all 0.15s;">ติดต่อเรา</a>
            </div>
          </div>

          <!-- Enterprise -->
          <div class="raw-pkg-card" style="flex:0 0 280px;background:#fff;border:2px solid var(--navy);border-radius:14px;overflow:hidden;display:flex;flex-direction:column;scroll-snap-align:center;">
            <div style="background:var(--navy);padding:14px 16px 10px;">
              <div style="font-size:9.5px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase;color:rgba(255,255,255,0.6);margin-bottom:4px;">Enterprise</div>
              <div style="font-size:15px;font-weight:800;color:#fff;">Unlimited</div>
            </div>
            <div style="padding:14px 16px;flex:1;">
              <div style="background:#F0FDF4;border-radius:7px;padding:6px 10px;font-size:11px;font-weight:700;color:#065F46;margin-bottom:12px;">✓ บริการพื้นฐานครบ</div>
              <div style="font-size:11px;color:var(--text-muted);line-height:1.6;display:flex;gap:8px;align-items:flex-start;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-top:2px;flex-shrink:0;"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
                <span>ออกแบบได้ตามต้องการ (Fully Customizable)</span>
              </div>
            </div>
            <div style="padding:10px 16px 14px;">
              <a href="/about#contact" style="display:block;width:100%;padding:9px;border-radius:7px;font-size:12.5px;font-weight:700;background:var(--navy);color:#fff;text-align:center;text-decoration:none;transition:all 0.15s;">ขอใบเสนอราคา</a>
            </div>
          </div>

        </div><!-- end pkgTrack -->
      </div><!-- end carousel wrapper -->

      <p class="no-price-note">
        💡 <strong>หมายเหตุ:</strong> TXEC ไม่แสดงราคาบนเว็บไซต์ เพื่อให้สามารถออกแบบแพ็คเกจที่เหมาะสมกับแต่ละองค์กรได้อย่างเฉพาะเจาะจง<br>
        กรุณาติดต่อทีมงานเพื่อรับใบเสนอราคาที่ตรงกับความต้องการของคุณ
      </p>
    </div>
  </section>

  <!-- ══ QUOTA TABLE (EXACT SYNC WITH REFERENCE) ══ -->
  <section class="compare-section" id="compare" style="padding-bottom: 60px;">
    <div class="container">
      <h2 class="section-title">โควต้าบริการแต่ละแพ็คเกจ</h2>
      <p class="section-subtitle">ดูจำนวนบริการที่เลือกได้ใน Step 1–3 ตามแต่ละ Tier</p>
      <div style="background:#fff;border-radius:14px;overflow:hidden;border:1px solid #E5E7EB;box-shadow:0 2px 20px rgba(27,58,140,0.08);margin-bottom:48px;overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;min-width:700px;">
          <thead>
            <tr style="background:var(--navy);color:#fff;">
              <th style="padding:14px 20px;text-align:left;font-size:13px;font-weight:700;">แพ็คเกจ</th>
              <th style="padding:14px 16px;text-align:center;font-size:13px;font-weight:700;">
                <span style="display:inline-flex;align-items:center;justify-content:center;gap:5px;">
                  <span style="background:#2563EB;color:#fff;width:16px;height:16px;border-radius:4px;display:inline-flex;align-items:center;justify-content:center;font-size:9px;font-weight:900;">1</span>
                  Step 1 <span style="font-size:11px;color:rgba(255,255,255,0.5);font-weight:400;">(จาก 6)</span>
                </span>
              </th>
              <th style="padding:14px 16px;text-align:center;font-size:13px;font-weight:700;">
                <span style="display:inline-flex;align-items:center;justify-content:center;gap:5px;">
                  <span style="background:#7C3AED;color:#fff;width:16px;height:16px;border-radius:4px;display:inline-flex;align-items:center;justify-content:center;font-size:9px;font-weight:900;">2</span>
                  Step 2 <span style="font-size:11px;color:rgba(255,255,255,0.5);font-weight:400;">(จาก 5)</span>
                </span>
              </th>
              <th style="padding:14px 16px;text-align:center;font-size:13px;font-weight:700;">
                <span style="display:inline-flex;align-items:center;justify-content:center;gap:5px;">
                  <span style="background:#F59E0B;color:#fff;width:16px;height:16px;border-radius:4px;display:inline-flex;align-items:center;justify-content:center;font-size:9px;font-weight:900;">3</span>
                  Step 3 <span style="font-size:11px;color:rgba(255,255,255,0.5);font-weight:400;">(จาก 7)</span>
                </span>
              </th>
            </tr>
          </thead>
          <tbody>
            <tr style="border-bottom:1px solid #F3F4F6;">
              <td style="padding:14px 20px;font-size:14px;font-weight:700;color:var(--navy);">Tier 1 · Essential</td>
              <td style="padding:14px 16px;text-align:center;">
                <span style="font-size:22px;font-weight:900;color:#2563EB;">2</span>
                <div style="display:flex;justify-content:center;gap:3px;margin-top:4px;">
                  <span style="width:10px;height:10px;border-radius:3px;background:#2563EB;display:inline-block;"></span><span style="width:10px;height:10px;border-radius:3px;background:#2563EB;display:inline-block;"></span><span style="width:10px;height:10px;border-radius:3px;background:#E5E7EB;display:inline-block;"></span><span style="width:10px;height:10px;border-radius:3px;background:#E5E7EB;display:inline-block;"></span><span style="width:10px;height:10px;border-radius:3px;background:#E5E7EB;display:inline-block;"></span><span style="width:10px;height:10px;border-radius:3px;background:#E5E7EB;display:inline-block;"></span>
                </div>
              </td>
              <td style="padding:14px 16px;text-align:center;color:#D1D5DB;font-size:20px;">—</td>
              <td style="padding:14px 16px;text-align:center;color:#D1D5DB;font-size:20px;">—</td>
            </tr>
            <tr style="border-bottom:1px solid #F3F4F6;background:#FAFAFA;">
              <td style="padding:14px 20px;font-size:14px;font-weight:700;color:var(--navy);">Tier 2 · Professional</td>
              <td style="padding:14px 16px;text-align:center;">
                <span style="font-size:22px;font-weight:900;color:#2563EB;">2</span>
                <div style="display:flex;justify-content:center;gap:3px;margin-top:4px;">
                  <span style="width:10px;height:10px;border-radius:3px;background:#2563EB;display:inline-block;"></span><span style="width:10px;height:10px;border-radius:3px;background:#2563EB;display:inline-block;"></span><span style="width:10px;height:10px;border-radius:3px;background:#E5E7EB;display:inline-block;"></span><span style="width:10px;height:10px;border-radius:3px;background:#E5E7EB;display:inline-block;"></span><span style="width:10px;height:10px;border-radius:3px;background:#E5E7EB;display:inline-block;"></span><span style="width:10px;height:10px;border-radius:3px;background:#E5E7EB;display:inline-block;"></span>
                </div>
              </td>
              <td style="padding:14px 16px;text-align:center;">
                <span style="font-size:22px;font-weight:900;color:#7C3AED;">1</span>
                <div style="display:flex;justify-content:center;gap:3px;margin-top:4px;">
                  <span style="width:10px;height:10px;border-radius:3px;background:#7C3AED;display:inline-block;"></span><span style="width:10px;height:10px;border-radius:3px;background:#E5E7EB;display:inline-block;"></span><span style="width:10px;height:10px;border-radius:3px;background:#E5E7EB;display:inline-block;"></span><span style="width:10px;height:10px;border-radius:3px;background:#E5E7EB;display:inline-block;"></span><span style="width:10px;height:10px;border-radius:3px;background:#E5E7EB;display:inline-block;"></span>
                </div>
              </td>
              <td style="padding:14px 16px;text-align:center;color:#D1D5DB;font-size:20px;">—</td>
            </tr>
            <tr style="border-bottom:1px solid #F3F4F6;">
              <td style="padding:14px 20px;font-size:14px;font-weight:700;color:var(--navy);">Tier 3 · Advanced</td>
              <td style="padding:14px 16px;text-align:center;">
                <span style="font-size:22px;font-weight:900;color:#2563EB;">3</span>
                <div style="display:flex;justify-content:center;gap:3px;margin-top:4px;">
                  <span style="width:10px;height:10px;border-radius:3px;background:#2563EB;display:inline-block;"></span><span style="width:10px;height:10px;border-radius:3px;background:#2563EB;display:inline-block;"></span><span style="width:10px;height:10px;border-radius:3px;background:#2563EB;display:inline-block;"></span><span style="width:10px;height:10px;border-radius:3px;background:#E5E7EB;display:inline-block;"></span><span style="width:10px;height:10px;border-radius:3px;background:#E5E7EB;display:inline-block;"></span><span style="width:10px;height:10px;border-radius:3px;background:#E5E7EB;display:inline-block;"></span>
                </div>
              </td>
              <td style="padding:14px 16px;text-align:center;">
                <span style="font-size:22px;font-weight:900;color:#7C3AED;">1</span>
                <div style="display:flex;justify-content:center;gap:3px;margin-top:4px;">
                  <span style="width:10px;height:10px;border-radius:3px;background:#7C3AED;display:inline-block;"></span><span style="width:10px;height:10px;border-radius:3px;background:#E5E7EB;display:inline-block;"></span><span style="width:10px;height:10px;border-radius:3px;background:#E5E7EB;display:inline-block;"></span><span style="width:10px;height:10px;border-radius:3px;background:#E5E7EB;display:inline-block;"></span><span style="width:10px;height:10px;border-radius:3px;background:#E5E7EB;display:inline-block;"></span>
                </div>
              </td>
              <td style="padding:14px 16px;text-align:center;">
                <span style="font-size:22px;font-weight:900;color:#F59E0B;">1</span>
                <div style="display:flex;justify-content:center;gap:3px;margin-top:4px;">
                  <span style="width:10px;height:10px;border-radius:3px;background:#F59E0B;display:inline-block;"></span><span style="width:10px;height:10px;border-radius:3px;background:#E5E7EB;display:inline-block;"></span><span style="width:10px;height:10px;border-radius:3px;background:#E5E7EB;display:inline-block;"></span><span style="width:10px;height:10px;border-radius:3px;background:#E5E7EB;display:inline-block;"></span><span style="width:10px;height:10px;border-radius:3px;background:#E5E7EB;display:inline-block;"></span><span style="width:10px;height:10px;border-radius:3px;background:#E5E7EB;display:inline-block;"></span><span style="width:10px;height:10px;border-radius:3px;background:#E5E7EB;display:inline-block;"></span>
                </div>
              </td>
            </tr>
            <tr style="border-bottom:1px solid #F3F4F6;background:#EFF6FF;">
              <td style="padding:14px 20px;font-size:14px;font-weight:700;color:var(--navy);">Tier 4 · Premium <span style="background:#2563EB;color:#fff;font-size:9px;font-weight:800;padding:2px 8px;border-radius:10px;margin-left:6px;">⭐ แนะนำ</span></td>
              <td style="padding:14px 16px;text-align:center;">
                <span style="font-size:22px;font-weight:900;color:#2563EB;">3</span>
                <div style="display:flex;justify-content:center;gap:3px;margin-top:4px;">
                  <span style="width:10px;height:10px;border-radius:3px;background:#2563EB;display:inline-block;"></span><span style="width:10px;height:10px;border-radius:3px;background:#2563EB;display:inline-block;"></span><span style="width:10px;height:10px;border-radius:3px;background:#2563EB;display:inline-block;"></span><span style="width:10px;height:10px;border-radius:3px;background:#E5E7EB;display:inline-block;"></span><span style="width:10px;height:10px;border-radius:3px;background:#E5E7EB;display:inline-block;"></span><span style="width:10px;height:10px;border-radius:3px;background:#E5E7EB;display:inline-block;"></span>
                </div>
              </td>
              <td style="padding:14px 16px;text-align:center;">
                <span style="font-size:22px;font-weight:900;color:#7C3AED;">2</span>
                <div style="display:flex;justify-content:center;gap:3px;margin-top:4px;">
                  <span style="width:10px;height:10px;border-radius:3px;background:#7C3AED;display:inline-block;"></span><span style="width:10px;height:10px;border-radius:3px;background:#7C3AED;display:inline-block;"></span><span style="width:10px;height:10px;border-radius:3px;background:#E5E7EB;display:inline-block;"></span><span style="width:10px;height:10px;border-radius:3px;background:#E5E7EB;display:inline-block;"></span><span style="width:10px;height:10px;border-radius:3px;background:#E5E7EB;display:inline-block;"></span>
                </div>
              </td>
              <td style="padding:14px 16px;text-align:center;">
                <span style="font-size:22px;font-weight:900;color:#F59E0B;">1</span>
                <div style="display:flex;justify-content:center;gap:3px;margin-top:4px;">
                  <span style="width:10px;height:10px;border-radius:3px;background:#F59E0B;display:inline-block;"></span><span style="width:10px;height:10px;border-radius:3px;background:#E5E7EB;display:inline-block;"></span><span style="width:10px;height:10px;border-radius:3px;background:#E5E7EB;display:inline-block;"></span><span style="width:10px;height:10px;border-radius:3px;background:#E5E7EB;display:inline-block;"></span><span style="width:10px;height:10px;border-radius:3px;background:#E5E7EB;display:inline-block;"></span><span style="width:10px;height:10px;border-radius:3px;background:#E5E7EB;display:inline-block;"></span><span style="width:10px;height:10px;border-radius:3px;background:#E5E7EB;display:inline-block;"></span>
                </div>
              </td>
            </tr>
            <tr style="background:#F0F4FF;">
              <td style="padding:14px 20px;font-size:14px;font-weight:700;color:var(--navy);">Enterprise · Unlimited</td>
              <td colspan="3" style="padding:14px 16px;text-align:center;font-size:13.5px;font-weight:700;color:var(--navy);font-style:italic;">⚙️ Fully Customizable — เลือกได้ตามที่ตกลงกับทีมงาน</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <!-- ══ CTA SECTION ══ -->
  <x-txec.cta-block title="พร้อมรับมือภัยคุกคามแล้วหรือยัง?"
    desc="ร่วมเป็นส่วนหนึ่งของเครือข่ายแลกเปลี่ยนข้อมูลภัยคุกคามเพื่อความมั่นคงขององค์กรคุณ" primaryUrl="/register"
    primaryText="สมัครสมาชิกเลย" secondaryUrl="/contact" secondaryText="สอบถามข้อมูลเพิ่มเติม" class="reveal-init" />
@endsection

@section('scripts')
  <script>
    (function () {
      var track = document.getElementById('pkgTrack');
      var cards = track ? track.children : [];
      var prevBtn = document.getElementById('pkgPrev');
      var nextBtn = document.getElementById('pkgNext');

      window.slidePkg = function (dir) {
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

    // --- Reveal Animations ---
    document.addEventListener('DOMContentLoaded', function() {
      const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
      };

      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('reveal-visible');
            
            // Stagger reveal for cards within a section
            const cards = entry.target.querySelectorAll('.raw-pkg-card, .lib-item, .benefit-card');
            cards.forEach((card, index) => {
              setTimeout(() => {
                card.classList.add('revealed');
              }, index * 100);
            });
            
            observer.unobserve(entry.target);
          }
        });
      }, observerOptions);

      document.querySelectorAll('.reveal-init, .packages-section, .service-library-section').forEach(el => {
        observer.observe(el);
      });
    });
  </script>
@endsection