@extends('layouts.txec')

@section('title', 'เกี่ยวกับเรา — TXEC')

@section('content')
<!-- PAGE HERO -->
<section class="page-hero" id="what">
  <div class="container">
    <span class="eyebrow">เกี่ยวกับเรา — About Us</span>
    <h1>เราเชื่อว่า <span class="accent">ความรู้ที่แบ่งปัน</span><br>คือเกราะที่แข็งแกร่งขึ้น</h1>
    <p>TXEC ถูกสร้างขึ้นจากความเชื่อว่าไม่มีองค์กรใดควรเผชิญภัยคุกคามไซเบอร์เพียงลำพัง</p>
  </div>
</section>

<!-- MISSION -->
<section class="section" id="mission">
  <div class="container">
    <div class="about-grid">
      <div class="about-text">
        <x-txec.section-header title="ยกระดับ Cybersecurity ของทุกองค์กรไทย" eyebrow="พันธกิจของเรา" accent="ของทุกองค์กรไทย" />
        <p>ในโลกที่ภัยคุกคามไซเบอร์ปรับตัวได้เร็วกว่าทีมรักษาความมั่นคงปลอดภัยส่วนใหญ่ TXEC เดินหน้าด้วยโมเดลที่แตกต่าง: ทำให้ข่าวกรองภัยคุกคามที่ดีที่สุดเข้าถึงได้สำหรับทุกองค์กร ไม่ว่าจะมีงบประมาณเท่าใด</p>
        <p>เราเชื่อใน Network Effect ของชุมชน เมื่อทุกองค์กรในไทยแบ่งปันข้อมูลภัยคุกคามที่พบ ทุกคนในชุมชนจะแข็งแกร่งขึ้นพร้อมกัน นั่นคือหัวใจของ TXEC</p>
      </div>
      <div class="stat-cards">
        <x-txec.stat-card num="50+" label="องค์กรสมาชิก" />
        <x-txec.stat-card num="200+" label="IOC ที่แบ่งปัน" />
        <x-txec.stat-card full>
          <div class="card-title">ดำเนินการโดย SOSECURE</div>
          <div class="card-desc">TXEC ดำเนินการโดย SOSECURE บริษัท Cybersecurity ของไทยที่มีประสบการณ์ให้บริการองค์กรภาครัฐและเอกชนทั่วประเทศ มาอย่างยาวนาน</div>
          <a href="https://sosecure.co.th" target="_blank" class="sosecure-link">เยี่ยมชม SOSECURE.co.th ↗</a>
        </x-txec.stat-card>
      </div>
    </div>
  </div>
</section>

<!-- VALUES -->
<section class="section alt">
  <div class="container">
    <x-txec.section-header title="หลักการที่ ขับเคลื่อน TXEC" eyebrow="ค่านิยมของเรา" center accent=" ขับเคลื่อน TXEC" />
    <div class="values-grid">
      <x-txec.value-card icon="🤝" title="ชุมชนก่อน" color="blue" desc="ทุกการตัดสินใจของเราเริ่มจากคำถามว่า 'สิ่งนี้ดีสำหรับชุมชน TXEC ไหม?' ความแข็งแกร่งของทุกสมาชิกคือความแข็งแกร่งของเราทั้งหมด" />
      <x-txec.value-card icon="🛡️" title="ข้อมูลบริบทไทย" color="green" desc="ข่าวกรองที่มาจากบริบทไทยจริง มีคุณค่ากว่า Global Feed ที่แปลมาแล้วทุกครั้ง เราเน้นภัยคุกคามที่เกิดขึ้นจริงในไทยและภูมิภาค ASEAN" />
      <x-txec.value-card icon="💡" title="ราคาที่เป็นธรรม" color="orange" desc="Cybersecurity ที่ดีไม่ควรเป็นสิทธิพิเศษเฉพาะองค์กรขนาดใหญ่ TXEC ออกแบบมาให้ทุกองค์กรไทยเข้าถึงได้" />
    </div>
  </div>
</section>

<section class="section" id="vision">
  <div class="container">
    <x-txec.section-header 
        title="เป้าหมายระยะยาวของ TXEC" 
        eyebrow="วิสัยทัศน์" 
        center 
        accent="TXEC" 
        subtitle="เป็นศูนย์กลางการแลกเปลี่ยนข้อมูลภัยคุกคามทางไซเบอร์แห่งประเทศไทย สำหรับทุกองค์กร"
    />
    <div class="steps-list">
      <div class="step-item">
        <div class="step-num-circle" style="background:var(--red);">1</div>
        <div class="step-body">
          <h4>ระยะสั้น (ปี 2026) — สร้างชุมชน</h4>
          <p>รวบรวมองค์กรสมาชิก 50 ราย สร้างฐานข้อมูล IOC ของไทย และทำให้ระบบแจ้งเตือนภัยคุกคามแบบ Real-time ทำงานได้อย่างสมบูรณ์</p>
        </div>
      </div>
      <div class="step-item">
        <div class="step-num-circle" style="background:#059669;">2</div>
        <div class="step-body">
          <h4>ระยะกลาง (ปี 2027–2028) — ขยายผลกระทบ</h4>
          <p>ขยายสมาชิกสู่ 200+ องค์กร ครอบคลุมทุกอุตสาหกรรมสำคัญ พร้อมเชื่อมต่อกับ ISAC ระดับภูมิภาค ASEAN-CERT และหน่วยงานภาครัฐ</p>
        </div>
      </div>
      <div class="step-item">
        <div class="step-num-circle" style="background:var(--navy);">3</div>
        <div class="step-body">
          <h4>ระยะยาว (ปี 2029+) — มาตรฐานประเทศ</h4>
          <p>เป็นมาตรฐานการแลกเปลี่ยน Cyber Threat Intelligence ของประเทศไทย ผลักดันนโยบายความปลอดภัยไซเบอร์ระดับชาติ</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CONTACT -->
<section class="section alt" id="contact">
  <div class="container">
    <div class="contact-grid">
      <div>
        <x-txec.section-header title="พูดคุยกับ ทีมงาน TXEC" eyebrow="ติดต่อเรา" accent=" ทีมงาน TXEC" />
        <p style="font-size:16px;color:var(--text-muted);line-height:1.75;margin-top:12px;">ไม่ว่าจะเป็นคำถามเกี่ยวกับบริการ การสมัครสมาชิก หรือต้องการข้อเสนอ Enterprise ทีมงานของเราพร้อมช่วยเหลือ</p>
        <div class="contact-info-items">
          <div class="contact-info-item">
            <div class="contact-icon">📞</div>
            <div>
              <div class="info-label">โทรศัพท์</div>
              <a href="tel:025112422">02-511-2422</a>
            </div>
          </div>
          <div class="contact-info-item">
            <div class="contact-icon">📧</div>
            <div>
              <div class="info-label">Email</div>
              <a href="mailto:txec@sosecure.co.th">txec@sosecure.co.th</a>
            </div>
          </div>
          <div class="contact-info-item">
            <div class="contact-icon">📘</div>
            <div>
              <div class="info-label">Facebook</div>
              <a href="https://www.facebook.com/TXECThailand" target="_blank">fb.com/TXECThailand</a>
            </div>
          </div>
          <div class="contact-info-item">
            <div class="contact-icon">🌐</div>
            <div>
              <div class="info-label">Website</div>
              <a href="https://txec.sosecure.co.th">txec.sosecure.co.th</a>
            </div>
          </div>
          <div class="contact-info-item">
            <div class="contact-icon">📍</div>
            <div>
              <div class="info-label">ที่อยู่</div>
              <span style="font-size:14px;color:var(--text-muted);">เลขที่ 410/34 ซ.รัชดาภิเษก 24 เขตห้วยขวาง กรุงเทพฯ 10310</span>
            </div>
          </div>
        </div>
      </div>
      <div class="contact-form-card">
        <h3>ส่งข้อความหาเรา</h3>
        <p>กรอกแบบฟอร์มด้านล่าง ทีมงานจะติดต่อกลับโดยเร็ว</p>
        <form id="contactForm" onsubmit="submitForm(event)" novalidate>
          <div class="form-row">
            <div class="form-group"><label>ชื่อ <span style="color:var(--red)">*</span></label><input id="cf_firstname" type="text" required placeholder="ชื่อ"></div>
            <div class="form-group"><label>นามสกุล <span style="color:var(--red)">*</span></label><input id="cf_lastname" type="text" required placeholder="นามสกุล"></div>
          </div>
          <div class="form-group"><label>Email <span style="color:var(--red)">*</span></label><input id="cf_email" type="email" required placeholder="email@organization.com"></div>
          <div class="form-group"><label>เบอร์โทรศัพท์</label><input id="cf_phone" type="tel" placeholder="0812345678"></div>
          <div class="form-group"><label>องค์กร</label><input id="cf_company" type="text" placeholder="ชื่อองค์กร"></div>
          <div class="form-group">
            <label>หัวข้อที่ต้องการสอบถาม</label>
            <select id="cf_topic">
              <option value="">-- เลือกหัวข้อ --</option>
              <option>Membership / Package</option>
              <option>Enterprise Inquiry</option>
              <option>สอบถามบริการ</option>
              <option>อื่นๆ</option>
            </select>
          </div>
          <div class="form-group"><label>ข้อความ</label><textarea id="cf_message" rows="4" placeholder="ข้อความของคุณ..."></textarea></div>
          <div id="cf_error" style="display:none;background:#FEF2F2;border:1px solid #FECACA;border-radius:8px;padding:10px 14px;font-size:13px;color:#991B1B;margin-bottom:12px;"></div>
          <button type="submit" class="btn-submit" id="cf_btn">ส่งข้อความ →</button>
        </form>
        <div class="form-success" id="formSuccess">
          <div class="check">✅</div>
          <p>ส่งข้อความเรียบร้อยแล้ว<br>ทีมงานจะติดต่อกลับโดยเร็ว</p>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection

@section('scripts')
<script>
/* ── Contact Form → Google Sheets + HubSpot (same backend as registration form) ── */
var APPS_SCRIPT_URL = 'https://script.google.com/macros/s/AKfycbwtlNwXPC5jdnVcbtyAeiHv5xZZy2EbRvweirNQUk9jXonFHuXQRbLYJdSllRZ8fciw3w/exec';
var HS_PORTAL_ID  = '243396439';
var HS_FORM_GUID  = '3681501f-2bf0-45af-a976-b36edf3a8d18';
var HS_API_URL    = 'https://api.hsforms.com/submissions/v3/integration/submit/' + HS_PORTAL_ID + '/' + HS_FORM_GUID;

var APPS_SCRIPT_URL = 'https://script.google.com/macros/s/AKfycbwtlNwXPC5jdnVcbtyAeiHv5xZZy2EbRvweirNQUk9jXonFHuXQRbLYJdSllRZ8fciw3w/exec';

function submitForm(e) {
  e.preventDefault();
  var firstname = document.getElementById('cf_firstname').value.trim();
  var lastname  = document.getElementById('cf_lastname').value.trim();
  var email     = document.getElementById('cf_email').value.trim();
  var phone     = document.getElementById('cf_phone').value.trim();
  var company   = document.getElementById('cf_company').value.trim();
  var topic     = document.getElementById('cf_topic').value;
  var message   = document.getElementById('cf_message').value.trim();
  var errEl     = document.getElementById('cf_error');
  var btn       = document.getElementById('cf_btn');

  // Validation
  if (!firstname || !lastname || !email) {
    errEl.textContent = '⚠️  กรุณากรอกชื่อ นามสกุล และ Email ให้ครบ';
    errEl.style.display = 'block';
    return;
  }
  errEl.style.display = 'none';

  // Loading state
  btn.disabled = true;
  btn.textContent = '⏳  กำลังส่ง...';

  var data = {
    source:       'contact_form',
    contact_name: firstname + ' ' + lastname,
    email:        email,
    phone:        phone || '-',
    org_name:     company || '-',
    topic:        topic,
    notes:        message
  };

  // Send to Google Sheets immediately
  fetch(APPS_SCRIPT_URL, {
    method: 'POST',
    mode: 'no-cors',
    cache: 'no-cache',
    body: JSON.stringify(data)
  }).then(() => {
    document.getElementById('contactForm').style.display = 'none';
    var s = document.getElementById('formSuccess');
    s.style.display = 'block';
    s.scrollIntoView({ behavior: 'smooth', block: 'center' });
  }).catch(function(error) {
    console.error('Error:', error);
    btn.disabled = false;
    btn.textContent = 'ส่งข้อความ →';
    errEl.textContent = '⚠️  เกิดข้อผิดพลาด กรุณาลองใหม่อีกครั้ง';
    errEl.style.display = 'block';
  });
}
</script>
@endsection
