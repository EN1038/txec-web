@extends('layouts.txec')

@section('title', 'บริการของเรา — TXEC')

@section('content')
<!-- ══ PAGE HERO ══ -->
<section class="page-hero centered">
  <div class="container">
    <div class="page-hero-eyebrow">🛡️ Services</div>
    <h1>เลือกบริการที่ตรงกับ<br>ความเสี่ยงขององค์กร</h1>
    <p>ทุกสมาชิกได้รับบริการพื้นฐานทันที และสามารถเลือกเพิ่มจาก Step 1–3 ตามความต้องการของแต่ละองค์กร</p>
    <div class="hero-nav-pills">
      <a class="hero-pill" href="#base">🎁 บริการพื้นฐาน</a>
      <a class="hero-pill" href="#s1">① Intelligence & Protection</a>
      <a class="hero-pill" href="#s2">② Active Defense</a>
      <a class="hero-pill" href="#s3">③ Full Response</a>
    </div>
  </div>
</section>

<!-- ══ BASE SERVICES ══ -->
<section class="base-section" id="base">
  <div class="container">
    <x-txec.step-chip step="base" icon="🎁" title="บริการพื้นฐาน — ทุกสมาชิกได้รับฟรีทันที" />
    <x-txec.section-header title="Base Services" subtitle="สมาชิกทุกระดับได้รับบริการพื้นฐานเหล่านี้โดยไม่มีค่าใช้จ่ายเพิ่มเติม" />

    <div class="base-grid">
      <x-txec.base-card title="Common IOC / MISP" desc="ข้อมูล Indicator of Compromise รวมศูนย์ผ่านแพลตฟอร์ม MISP สำหรับสมาชิก">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="white"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-1 6h2v2h-2V7zm0 4h2v6h-2v-6z"/></svg>
      </x-txec.base-card>

      <x-txec.base-card title="ข่าวสาร Global Threat" desc="คัดสรรข่าวสารภัยคุกคามจากทั่วโลก อัปเดตรายสัปดาห์ พร้อมบริบทภาษาไทย">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="white"><path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm-8 2.75c1.24 0 2.25 1.01 2.25 2.25S13.24 11.25 12 11.25 9.75 10.24 9.75 9 10.76 6.75 12 6.75zM17 17H7v-.75c0-1.67 3.33-2.5 5-2.5s5 .83 5 2.5V17z"/></svg>
      </x-txec.base-card>

      <x-txec.base-card title="Monthly Summary Report" desc="รายงานสรุปภัยคุกคามประจำเดือน พร้อมวิเคราะห์แนวโน้มและคำแนะนำ">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="white"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z"/></svg>
      </x-txec.base-card>

      <x-txec.base-card title="Exclusive Workshop" desc="Workshop พิเศษสำหรับสมาชิก จัดโดยผู้เชี่ยวชาญ SOSECURE ปีละ 4 ครั้ง">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="white"><path d="M20 17.17V4c0-1.1-.9-2-2-2H4c-1.1 0-2 .9-2 2v13c0 1.1.9 2 2 2h14.17l3.54 3.54 1.41-1.41-3.12-3.13zM4 4h14v11.17L16.17 13H4V4zm0 9h10l2 2H4v-2zm6-6H4V5h6v2zm8 0h-6V5h6v2z"/></svg>
      </x-txec.base-card>

      <x-txec.base-card title="Free Training" desc="อบรม Cyber Awareness และ Basic Threat Intelligence สำหรับทีมของสมาชิก">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="white"><path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"/></svg>
      </x-txec.base-card>
    </div>
  </div>
</section>

<!-- ══ STEP 1 ══ -->
<section class="step-section" id="s1">
  <div class="container">
    <x-txec.step-chip step="1" title="Step 1 — Intelligence & Protection" />
    <x-txec.section-header title="Intelligence & Protection" subtitle="บริการด้านการประเมินช่องโหว่ การตรวจสอบมาตรฐาน และการเฝ้าระวังภัยคุกคามระดับเริ่มต้นที่ครอบคลุมสำหรับองค์กร" />

    <div class="svc-grid svc-grid-3">
      <x-txec.service-card step="1" title="VA SCAN" desc="สแกนหาช่องโหว่ระบบเครือข่ายและอุปกรณ์ ครอบคลุม 10 IP ต่อปี พร้อมรายงานผลและคำแนะนำการแก้ไข" tag="10 IP / Year">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="#1D66B0"><path d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg>
      </x-txec.service-card>

      <x-txec.service-card step="1" title="Cybersecurity Awareness" desc="อบรมสร้างความตระหนักด้านไซเบอร์ซีเคียวริตี้สำหรับบุคลากรองค์กร 1 Session ออนไลน์ต่อปี" tag="1 Online Session / Year">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="#1D66B0"><path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"/></svg>
      </x-txec.service-card>

      <x-txec.service-card step="1" title="CIS Benchmark" desc="ตรวจสอบความสอดคล้องของการกำหนดค่าระบบตามมาตรฐาน CIS Benchmark ครอบคลุม 10 IP ต่อปี" tag="10 IP / Year">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="#1D66B0"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
      </x-txec.service-card>

      <x-txec.service-card step="1" title="Credential Leak Monitoring" desc="ตรวจจับการรั่วไหลของ Credential และข้อมูลสำคัญขององค์กรบน Dark Web และแหล่งต่างๆ ครอบคลุม 1 Domain" tag="1 Domain">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="#1D66B0"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 10.99h7c-.53 4.12-3.28 7.79-7 8.94V12H5V6.3l7-3.11v8.8z"/></svg>
      </x-txec.service-card>

      <x-txec.service-card step="1" title="Cyberrange" desc="แพลตฟอร์มฝึกทักษะไซเบอร์ซีเคียวริตี้แบบ Hands-on ในสภาพแวดล้อมจำลอง สำหรับ 3 User ต่อปี" tag="3 User">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="#1D66B0"><path d="M21 3H3c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h5v2h8v-2h5c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 14H3V5h18v12z"/></svg>
      </x-txec.service-card>

      <x-txec.service-card step="1" title="Threat Insights" desc="รายงานข่าวกรองภัยคุกคามเชิงลึกระดับ S สรุปภัยคุกคามที่เกี่ยวข้องกับอุตสาหกรรมและบริบทประเทศไทย" tag="ระดับ S">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="#1D66B0"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z"/></svg>
      </x-txec.service-card>
    </div>
  </div>
</section>

<!-- ══ STEP 2 ══ -->
<section class="step-section alt" id="s2">
  <div class="container">
    <x-txec.step-chip step="2" title="Step 2 — Active Defense" />
    <x-txec.section-header title="Active Defense" subtitle="บริการป้องกันเชิงรุกระดับกลาง ทั้งการทดสอบเจาะระบบ การจำลองฟิชชิง การตรวจจับภัยคุกคามแบบ Real-time และการตามล่าภัยคุกคาม" />

    <div class="svc-grid svc-grid-2">
      <x-txec.service-card step="2" title="Penetration Testing" desc="ทดสอบเจาะระบบโดยผู้เชี่ยวชาญ เพื่อค้นหาช่องโหว่และจุดอ่อนก่อนผู้โจมตีจริง พร้อมรายงานและแนวทางแก้ไข" tag="15 Mandays">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="#7C3AED"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 4l6 2.67v4.5c0 3.5-2.5 6.68-6 7.83-3.5-1.15-6-4.33-6-7.83v-4.5L12 5z"/></svg>
      </x-txec.service-card>

      <x-txec.service-card step="2" title="E-Mail Phishing Simulation" desc="จำลองการโจมตี Phishing ทางอีเมลเพื่อทดสอบความตระหนักของบุคลากร พร้อมรายงานและแนะนำการพัฒนา" tag="100 Users">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="#7C3AED"><path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm-8 2.75c1.24 0 2.25 1.01 2.25 2.25S13.24 11.25 12 11.25 9.75 10.24 9.75 9 10.76 6.75 12 6.75zM17 17H7v-.75c0-1.67 3.33-2.5 5-2.5s5 .83 5 2.5V17z"/></svg>
      </x-txec.service-card>

      <x-txec.service-card step="2" title="SOC Monitoring" desc="เฝ้าระวังภัยคุกคามแบบ 24/7 โดยทีม SOC ผู้เชี่ยวชาญ วิเคราะห์ Log และแจ้งเตือนภัยคุกคามแบบ Real-time" tag="10 GB Log / Month">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="#7C3AED"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z"/></svg>
      </x-txec.service-card>

      <x-txec.service-card step="2" title="Threat Hunting" desc="ค้นหาภัยคุกคามที่ซ่อนอยู่ในระบบอย่างเชิงรุก โดยนักวิเคราะห์ผู้เชี่ยวชาญ ด้วย Hypothesis-driven approach" tag="1 Time / Year">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="#7C3AED"><path d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg>
      </x-txec.service-card>

      <x-txec.service-card step="2" title="Threat Insights" desc="รายงานข่าวกรองภัยคุกคามระดับ M เจาะลึกภัยคุกคามที่มุ่งเป้าอุตสาหกรรมและบริบทประเทศไทย พร้อมข้อมูลเชิงกลยุทธ์" tag="ระดับ M">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="#7C3AED"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z"/></svg>
      </x-txec.service-card>
    </div>
  </div>
</section>

<!-- ══ STEP 3 ══ -->
<section class="step-section" id="s3">
  <div class="container">
    <x-txec.step-chip step="3" title="Step 3 — Full Response" />
    <x-txec.section-header title="Full Response" subtitle="บริการครอบคลุมสูงสุดสำหรับองค์กรที่ต้องการความพร้อมรับมือเต็มรูปแบบ ตั้งแต่การซ้อมแผน การตรวจสอบ ไปจนถึงการรับมือเหตุการณ์จริง" />

    <div class="svc-grid svc-grid-3">
      <x-txec.service-card step="3" title="Cyber Drill — Table Top" desc="ซ้อมแผนรับมือเหตุการณ์ไซเบอร์จำลองแบบ Tabletop ทดสอบกระบวนการตัดสินใจและความพร้อมของผู้บริหารและทีมงาน" tag="1 Scenario">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="#EA580C"><path d="M17 12h-5v5h5v-5zM16 1v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2h-1V1h-2zm3 18H5V8h14v11z"/></svg>
      </x-txec.service-card>

      <x-txec.service-card step="3" title="iPentest" desc="การทดสอบเจาะระบบอัจฉริยะแบบต่อเนื่องด้วยแพลตฟอร์ม Automated + Manual Pentest ให้ผลลัพธ์แบบ Real-time" tag="1 Scenario">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="#EA580C"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 4l6 2.67v4.5c0 3.5-2.5 6.68-6 7.83-3.5-1.15-6-4.33-6-7.83v-4.5L12 5z"/></svg>
      </x-txec.service-card>

      <x-txec.service-card step="3" title="SOC + Incident Response" desc="บริการ SOC เฝ้าระวัง 24/7 พร้อมทีม Incident Response ที่พร้อมตอบสนองและควบคุมเหตุการณ์ได้ทันที" tag="25 GB Log / Month">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="#EA580C"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z"/></svg>
      </x-txec.service-card>

      <x-txec.service-card step="3" title="ASV SCAN" desc="การสแกนช่องโหว่ตามมาตรฐาน ASV (Approved Scanning Vendor) สำหรับองค์กรที่ต้องปฏิบัติตามมาตรฐาน PCI DSS" tag="30 IP">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="#EA580C"><path d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg>
      </x-txec.service-card>

      <x-txec.service-card step="3" title="Threat Insights" desc="รายงานข่าวกรองภัยคุกคามระดับ L เชิงลึกสูงสุด ครอบคลุมภัยคุกคาม APT รายกลุ่ม พร้อม Attribution และ TTP Analysis" tag="ระดับ L">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="#EA580C"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z"/></svg>
      </x-txec.service-card>

      <x-txec.service-card step="3" title="Penetration Testing" desc="การทดสอบเจาะระบบขนาดใหญ่โดยผู้เชี่ยวชาญ ครอบคลุม Internal, External, Web Application และ Social Engineering" tag="60 Mandays">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="#EA580C"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 10.99h7c-.53 4.12-3.28 7.79-7 8.94V12H5V6.3l7-3.11v8.8z"/></svg>
      </x-txec.service-card>

      <x-txec.service-card step="3" title="Table Top + Attack Simulation" desc="การซ้อมแผนรับมือขั้นสูงผสมผสาน Tabletop Exercise กับ Attack Simulation จริง ทดสอบความพร้อมทั้งระดับผู้บริหารและทีมเทคนิค" tag="1 Scenario">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="#EA580C"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
      </x-txec.service-card>
    </div>
  </div>
</section>

<!-- ══ CTA ══ -->
<x-txec.cta-block 
    title="พร้อมเริ่มต้นแล้วหรือยัง?" 
    desc="เลือกแพ็คเกจที่เหมาะกับองค์กรของคุณ หรือสมัครสมาชิกฟรีเพื่อเริ่มต้นทันที"
    primaryUrl="/packages"
    primaryText="ดูแพ็คเกจทั้งหมด →"
    secondaryUrl="/register"
    secondaryText="สมัครสมาชิก ฟรี"
/>
@endsection
