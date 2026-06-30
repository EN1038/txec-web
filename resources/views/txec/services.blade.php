@extends('layouts.txec')

@section('title', 'บริการของเรา — TXEC')

@section('content')
  <style>
    /* ลด padding บนล่างของแต่ละ section ตามที่ผู้ใช้ต้องการ (50px) เฉพาะในหน้านี้ */
    .page-hero { padding-top: 50px !important; padding-bottom: 50px !important; }
    .base-section { padding-top: 50px !important; padding-bottom: 50px !important; }
    .step-section { padding-top: 50px !important; padding-bottom: 50px !important; }
    .tx-cta-section { padding-top: 50px !important; padding-bottom: 50px !important; }
  </style>

  <!-- ══ PAGE HERO ══ -->
  <section class="page-hero centered">
    <div class="container">
      <h1>เลือกบริการที่ตรงกับ<br>ความเสี่ยงขององค์กร</h1>
      <p>ทุกสมาชิกได้รับบริการพื้นฐานทันที และสามารถเลือกเพิ่มจาก Step 1–3 ตามความต้องการของแต่ละองค์กร</p>
    </div>
  </section>

  <!-- ══ BASE SERVICES ══ -->
  <section class="base-section reveal-init" id="base">
    <div class="container">
      <div class="section-header-flex">
        <x-txec.step-chip step="base" title="บริการพื้นฐาน — ทุกสมาชิกได้รับฟรีทันที">
          <x-slot name="icon">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 12 20 22 4 22 4 12"></polyline><rect x="2" y="7" width="20" height="5"></rect><line x1="12" y1="22" x2="12" y2="7"></line><path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"></path><path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"></path></svg>
          </x-slot>
        </x-txec.step-chip>
        <x-txec.section-header title="Base Services"
          subtitle="สมาชิกทุกระดับได้รับบริการพื้นฐานเหล่านี้โดยไม่มีค่าใช้จ่ายเพิ่มเติม" />
      </div>

      <div class="base-grid">
        <x-txec.base-card title="Shared IOCs" desc="ฐานข้อมูลตัวบ่งชี้การบุกรุกรวมศูนย์ เพื่อการตรวจจับภัยคุกคามที่แม่นยำ">
          <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><path d="M12 8v4"></path><path d="M12 16h.01"></path></svg>
        </x-txec.base-card>

        <x-txec.base-card title="Threat Insights" desc="รายงานวิเคราะห์แนวโน้มภัยคุกคามรายสัปดาห์ พร้อมบริบทเชิงลึกภาษาไทย">
          <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
        </x-txec.base-card>

        <x-txec.base-card title="Monthly Summary" desc="รายงานสรุปภาพรวมภัยคุกคามประจำเดือน พร้อมแนวทางการป้องกัน">
          <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
        </x-txec.base-card>

        <x-txec.base-card title="Cyber Workshop" desc="กิจกรรมเวิร์กชอปพิเศษเสริมทักษะด้านความปลอดภัย ปีละ 4 ครั้ง">
          <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
        </x-txec.base-card>

        <x-txec.base-card title="Free Training" desc="คอร์สอบรมพื้นฐานความปลอดภัยไซเบอร์สำหรับทีมงานในองค์กร">
          <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c3 3 9 3 12 0v-5"></path></svg>
        </x-txec.base-card>
      </div>
    </div>
  </section>

  <!-- ══ STEP 1 ══ -->
  <section class="step-section reveal-init" id="s1">
    <div class="container">
      <div class="section-header-flex">
        <x-txec.step-chip step="1" title="Step 1 — Intelligence & Protection" class="chip-s1">
          <x-slot name="icon">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="22" y1="12" x2="18" y2="12"></line><line x1="6" y1="12" x2="2" y2="12"></line><line x1="12" y1="6" x2="12" y2="2"></line><line x1="12" y1="22" x2="12" y2="18"></line></svg>
          </x-slot>
        </x-txec.step-chip>
        <x-txec.section-header title="Intelligence & Protection"
          subtitle="บริการด้านการประเมินช่องโหว่ การตรวจสอบมาตรฐาน และการเฝ้าระวังภัยคุกคามระดับเริ่มต้นที่ครอบคลุมสำหรับองค์กร" />
      </div>
      <div class="svc-grid svc-grid-3">
        <x-txec.service-card step="1" title="VA SCAN"
          desc="สแกนหาช่องโหว่ระบบเครือข่ายและอุปกรณ์ ครอบคลุม 10 IP ต่อปี พร้อมรายงานผลและคำแนะนำการแก้ไข"
          tag="10 IP / Year">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
        </x-txec.service-card>

        <x-txec.service-card step="1" title="Cyber Awareness"
          desc="อบรมสร้างความตระหนักด้านไซเบอร์ซีเคียวริตี้สำหรับบุคลากรองค์กร 1 Session ออนไลน์ต่อปี"
          tag="1 Online Session / Year">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c3 3 9 3 12 0v-5"></path></svg>
        </x-txec.service-card>

        <x-txec.service-card step="1" title="CIS Benchmark"
          desc="ตรวจสอบความสอดคล้องของการกำหนดค่าระบบตามมาตรฐาน CIS Benchmark ครอบคลุม 10 IP ต่อปี" tag="10 IP / Year">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
        </x-txec.service-card>

        <x-txec.service-card step="1" title="Credential Leak Monitoring"
          desc="ตรวจจับการรั่วไหลของข้อมูลสำคัญขององค์กรบน Dark Web และแหล่งต่างๆ ครอบคลุม 1 Domain"
          tag="1 Domain">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
        </x-txec.service-card>

        <x-txec.service-card step="1" title="Cyberrange"
          desc="แพลตฟอร์มฝึกทักษะไซเบอร์ซีเคียวริตี้แบบ Hands-on ในสภาพแวดล้อมจำลอง สำหรับ 3 User ต่อปี" tag="3 User">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect><line x1="8" y1="21" x2="16" y2="21"></line><line x1="12" y1="17" x2="12" y2="21"></line></svg>
        </x-txec.service-card>

        <x-txec.service-card step="1" title="Threat Insights"
          desc="รายงานข่าวกรองภัยคุกคามเชิงลึกระดับ S สรุปภัยคุกคามที่เกี่ยวข้องกับอุตสาหกรรมและบริบทประเทศไทย"
          tag="ระดับ S">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
        </x-txec.service-card>
      </div>
    </div>
  </section>

  <!-- ══ STEP 2 ══ -->
  <section class="step-section alt reveal-init" id="s2">
    <div class="container">
      <div class="section-header-flex">
        <x-txec.step-chip step="2" title="Step 2 — Active Defense" class="chip-s2">
          <x-slot name="icon">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><path d="m9 12 2 2 4-4"></path></svg>
          </x-slot>
        </x-txec.step-chip>
        <x-txec.section-header title="Active Defense"
          subtitle="บริการป้องกันเชิงรุกระดับกลาง ทั้งการทดสอบเจาะระบบ การจำลองฟิชชิง การตรวจจับภัยคุกคามแบบ Real-time และการตามล่าภัยคุกคาม" />
      </div>

      <div class="svc-grid svc-grid-2">
        <x-txec.service-card step="2" title="Penetration Testing"
          desc="ทดสอบเจาะระบบโดยผู้เชี่ยวชาญ เพื่อค้นหาช่องโหว่และจุดอ่อนก่อนผู้โจมตีจริง พร้อมรายงานและแนวทางแก้ไข"
          tag="15 Mandays">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
        </x-txec.service-card>

        <x-txec.service-card step="2" title="Phishing Simulation"
          desc="จำลองการโจมตี Phishing ทางอีเมลเพื่อทดสอบความตระหนักของบุคลากร พร้อมรายงานและแนะนำการพัฒนา"
          tag="100 Users">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
        </x-txec.service-card>

        <x-txec.service-card step="2" title="SOC Monitoring"
          desc="เฝ้าระวังภัยคุกคามแบบ 24/7 โดยทีม SOC ผู้เชี่ยวชาญ วิเคราะห์ Log และแจ้งเตือนภัยคุกคามแบบ Real-time"
          tag="10 GB Log / Month">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"></path><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"></path><path d="M18 12a2 2 0 0 0 0 4h4v-4Z"></path></svg>
        </x-txec.service-card>

        <x-txec.service-card step="2" title="Threat Hunting"
          desc="ค้นหาภัยคุกคามที่ซ่อนอยู่ในระบบอย่างเชิงรุก โดยนักวิเคราะห์ผู้เชี่ยวชาญ ด้วย Hypothesis-driven approach"
          tag="1 Time / Year">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
        </x-txec.service-card>
      </div>
    </div>
  </section>

  <!-- ══ STEP 3 ══ -->
  <section class="step-section reveal-init" id="s3">
    <div class="container">
      <div class="section-header-flex">
        <x-txec.step-chip step="3" title="Step 3 — Full Response" class="chip-s3">
          <x-slot name="icon">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><path d="m4.93 4.93 14.14 14.14"></path><path d="m14.14 4.93-9.21 9.21"></path><path d="M4.93 19.07 19.07 4.93"></path></svg>
          </x-slot>
        </x-txec.step-chip>
        <x-txec.section-header title="Full Response"
          subtitle="บริการเฝ้าระวังภัยคุกคามระดับสูงสุด พร้อมทีมตอบสนองเหตุการณ์และวิเคราะห์หลักฐานดิจิทัลตลอด 24 ชั่วโมง" />
      </div>

      <div class="svc-grid svc-grid-2">
        <x-txec.service-card step="3" title="Incident Response"
          desc="บริการตอบสนองเหตุการณ์ภัยคุกคามแบบเร่งด่วน โดยทีมผู้เชี่ยวชาญพร้อมระงับเหตุและกู้คืนระบบตลอด 24 ชั่วโมง"
          tag="24/7 On-call">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
        </x-txec.service-card>

        <x-txec.service-card step="3" title="Forensic Analysis"
          desc="บริการวิเคราะห์หลักฐานดิจิทัลหาสาเหตุและร่องรอยการบุกรุกโดยละเอียด พร้อมสรุปผลและข้อเสนอแนะ" tag="Expert Analysis">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"></path><polyline points="14 2 14 8 20 8"></polyline><path d="M12 18v-4"></path><path d="M8 18v-2"></path><path d="M16 18v-6"></path></svg>
        </x-txec.service-card>
      </div>
    </div>
  </section>

  <x-txec.cta-block title="พร้อมรับมือภัยคุกคามแล้วหรือยัง?"
    desc="ร่วมเป็นส่วนหนึ่งของเครือข่ายแลกเปลี่ยนข้อมูลภัยคุกคามเพื่อความมั่นคงขององค์กรคุณ" primaryUrl="/register"
    primaryText="สมัครสมาชิกเลย" secondaryUrl="/about#contact" secondaryText="สอบถามข้อมูลเพิ่มเติม" class="reveal-init" />

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
      };

      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('reveal-visible');
            
            // If it's a section, also reveal its cards with stagger
            const cards = entry.target.querySelectorAll('.svc-card, .base-card');
            cards.forEach((card, index) => {
              setTimeout(() => {
                card.classList.add('revealed');
              }, index * 150);
            });
            
            observer.unobserve(entry.target);
          }
        });
      }, observerOptions);

      document.querySelectorAll('.reveal-init').forEach(el => {
        observer.observe(el);
      });
    });
  </script>
@endsection
