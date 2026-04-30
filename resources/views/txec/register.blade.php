@extends('layouts.txec')

@section('title', 'สมัครสมาชิก TXEC')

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
      <!-- ══ FORM SECTION ══ -->
      <section class="form-section">
        <x-txec.section-header title="กรอกข้อมูลเพื่อสมัครสมาชิก" eyebrow="Online Registration"
          subtitle="ข้อมูลของคุณจะถูกเก็บเป็นความลับและใช้เพื่อการประมวลผลการสมัครสมาชิกเท่านั้น" />

        <form id="regForm">
          <div class="form-grid">
            <div class="form-group">
              <label>ชื่อผู้ติดต่อ (Contact Person) <span class="req">*</span></label>
              <input type="text" id="contact_name" name="contact_name" required placeholder="ชื่อ-นามสกุล">
            </div>
            <div class="form-group">
              <label>ตำแหน่ง (Position) <span class="req">*</span></label>
              <input type="text" id="position" name="position" required placeholder="เช่น IT Manager, CISO">
            </div>
            <div class="form-group">
              <label>อีเมลที่ติดต่อได้ (Work Email) <span class="req">*</span></label>
              <input type="email" id="email" name="email" required placeholder="example@company.com">
            </div>
            <div class="form-group">
              <label>เบอร์โทรศัพท์ (Phone Number) <span class="req">*</span></label>
              <input type="tel" id="phone" name="phone" required placeholder="08x-xxx-xxxx">
            </div>
            <div class="form-group full">
              <label>ชื่อองค์กร (Organization Name) <span class="req">*</span></label>
              <input type="text" id="company_name" name="company_name" required placeholder="ชื่อบริษัท หรือหน่วยงาน">
            </div>
            <div class="form-group">
              <label>ประเภทธุรกิจ (Industry) <span class="req">*</span></label>
              <select id="industry" name="industry" required>
                <option value="" disabled selected>เลือกประเภทธุรกิจ</option>
                <option value="Banking & Finance">การเงินและการธนาคาร</option>
                <option value="Government">หน่วยงานภาครัฐ</option>
                <option value="Manufacturing">อุตสาหกรรมการผลิต</option>
                <option value="Healthcare">การแพทย์และสาธารณสุข</option>
                <option value="Education">การศึกษา</option>
                <option value="Retail & E-commerce">ค้าปลีกและอีคอมเมิร์ซ</option>
                <option value="IT & Technology">เทคโนโลยีและไอที</option>
                <option value="Other">อื่นๆ</option>
              </select>
            </div>
            <div class="form-group">
              <label>แพ็คเกจที่สนใจ (Interested Package) <span class="req">*</span></label>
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
            <div class="interest-title">บริการที่ท่านสนใจเป็นพิเศษ (เลือกได้มากกว่า 1)</div>

            <div class="step-interest-block">
              <div class="step-interest-head s1">
                <span style="font-size:14px;">①</span> Step 1 — Intelligence & Protection
              </div>
              <div class="step-interest-body">
                <label class="cb-item"><input type="checkbox" name="interests[]" value="VA SCAN"> VA SCAN</label>
                <label class="cb-item"><input type="checkbox" name="interests[]" value="Cyber Awareness"> Cybersecurity
                  Awareness</label>
                <label class="cb-item"><input type="checkbox" name="interests[]" value="CIS Benchmark"> CIS
                  Benchmark</label>
                <label class="cb-item"><input type="checkbox" name="interests[]" value="Leak Monitoring"> Credential Leak
                  Monitoring</label>
                <label class="cb-item"><input type="checkbox" name="interests[]" value="Cyberrange"> Cyberrange</label>
                <label class="cb-item"><input type="checkbox" name="interests[]" value="Threat Insights S"> Threat
                  Insights (S)</label>
              </div>
            </div>

            <div class="step-interest-block">
              <div class="step-interest-head s2">
                <span style="font-size:14px;">②</span> Step 2 — Active Defense
              </div>
              <div class="step-interest-body">
                <label class="cb-item"><input type="checkbox" name="interests[]" value="Pentest"> Penetration
                  Testing</label>
                <label class="cb-item"><input type="checkbox" name="interests[]" value="Phishing"> E-Mail Phishing
                  Simulation</label>
                <label class="cb-item"><input type="checkbox" name="interests[]" value="SOC Monitoring"> SOC
                  Monitoring</label>
                <label class="cb-item"><input type="checkbox" name="interests[]" value="Threat Hunting"> Threat
                  Hunting</label>
                <label class="cb-item"><input type="checkbox" name="interests[]" value="Threat Insights M"> Threat
                  Insights (M)</label>
              </div>
            </div>

            <div class="step-interest-block">
              <div class="step-interest-head s3">
                <span style="font-size:14px;">③</span> Step 3 — Full Response
              </div>
              <div class="step-interest-body">
                <label class="cb-item"><input type="checkbox" name="interests[]" value="Cyber Drill"> Cyber Drill
                  (Tabletop)</label>
                <label class="cb-item"><input type="checkbox" name="interests[]" value="iPentest"> iPentest
                  (Automated)</label>
                <label class="cb-item"><input type="checkbox" name="interests[]" value="SOC + IR"> SOC + Incident
                  Response</label>
                <label class="cb-item"><input type="checkbox" name="interests[]" value="ASV SCAN"> ASV SCAN</label>
                <label class="cb-item"><input type="checkbox" name="interests[]" value="Threat Insights L"> Threat
                  Insights (L)</label>
              </div>
            </div>
          </div>

          <div class="form-group full" style="margin-bottom:24px;">
            <label>ข้อความเพิ่มเติม หรือความต้องการพิเศษ</label>
            <textarea name="message" placeholder="ระบุรายละเอียดเพิ่มเติมที่ท่านต้องการให้เราทราบ..."></textarea>
          </div>

          <div class="pdpa-box">
            <p>TXEC ให้ความสำคัญกับข้อมูลส่วนบุคคลของท่าน โปรดศึกษารายละเอียด <a href="#">นโยบายความเป็นส่วนตัว</a> ของเรา
            </p>
            <div class="pdpa-consent">
              <input type="checkbox" id="consent" name="consent" required>
              <label for="consent">ข้าพเจ้ายินยอมให้ TXEC
                เก็บรักษาและใช้ข้อมูลที่ระบุในแบบฟอร์มนี้เพื่อวัตถุประสงค์ในการสมัครสมาชิกและการติดต่อสื่อสาร</label>
            </div>
          </div>

          <div class="submit-row">
            <button type="submit" class="btn-submit" id="submitBtn">ส่งข้อมูลสมัครสมาชิก <span
                style="margin-left:4px;">→</span></button>
            <p class="submit-note">เจ้าหน้าที่จะติดต่อกลับหาท่านภายใน 1-2 วันทำการ</p>
          </div>
        </form>

        <div id="successMsg" class="success-msg">
          <div style="font-size:54px;margin-bottom:20px;">✅</div>
          <h3>ส่งข้อมูลเรียบร้อยแล้ว!</h3>
          <p>ขอบคุณที่สนใจร่วมเป็นสมาชิก TXEC ทีมงานได้รับข้อมูลของท่านแล้ว
            และจะรีบดำเนินการตรวจสอบพร้อมติดต่อกลับหาท่านโดยเร็วที่สุด</p>
          <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
            <a href="{{ url('/') }}" class="svc-cta-btn primary" style="padding:12px 32px;">กลับหน้าแรก</a>
            <button onclick="location.reload()" class="svc-cta-btn outline"
              style="padding:10px 32px;cursor:pointer;">สมัครเพิ่มอีกรายการ</button>
          </div>
        </div>
      </section>
    </div>
  </div>
@endsection

@section('scripts')
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const form = document.getElementById('regForm');
      const successMsg = document.getElementById('successMsg');
      const submitBtn = document.getElementById('submitBtn');

      // Pre-fill package, industry and region from URL
      const urlParams = new URLSearchParams(window.location.search);
      const pkgParam = urlParams.get('pkg');
      const indParam = urlParams.get('industry');
      const regParam = urlParams.get('region');

      if (pkgParam) {
        const pkgSelect = document.getElementById('package');
        for (let i = 0; i < pkgSelect.options.length; i++) {
          if (pkgSelect.options[i].value.toLowerCase().includes(pkgParam.toLowerCase())) {
            pkgSelect.selectedIndex = i;
            break;
          }
        }
      }

      if (indParam) {
        const indSelect = document.getElementById('industry');
        const indMap = {
          'การเงิน': 'Banking',
          'ธนาคาร': 'Banking',
          'รัฐ': 'Government',
          'เทคโนโลยี': 'IT',
          'โทรคมนาคม': 'IT',
          'การศึกษา': 'Education',
          'ค้าปลีก': 'Retail',
          'สาธารณสุข': 'Healthcare',
          'โรงพยาบาล': 'Healthcare'
        };

        let matched = false;
        for (let i = 0; i < indSelect.options.length; i++) {
          const optText = indSelect.options[i].text.toLowerCase();
          const optVal = indSelect.options[i].value.toLowerCase();

          if (optText.includes(indParam.toLowerCase()) || optVal.includes(indParam.toLowerCase())) {
            indSelect.selectedIndex = i;
            matched = true;
            break;
          }
        }

        if (!matched) {
          // Try mapping keywords
          for (const [key, val] of Object.entries(indMap)) {
            if (indParam.includes(key)) {
              for (let i = 0; i < indSelect.options.length; i++) {
                if (indSelect.options[i].value.includes(val)) {
                  indSelect.selectedIndex = i;
                  matched = true;
                  break;
                }
              }
            }
            if (matched) break;
          }
        }
      }

      if (regParam) {
        const msgArea = document.querySelector('textarea[name="message"]');
        if (msgArea) {
          msgArea.value = 'ภูมิภาคที่สนใจ: ' + regParam + '\n' + msgArea.value;
        }
      }

      if (form) {
        form.addEventListener('submit', function (e) {
          e.preventDefault();

          submitBtn.disabled = true;
          submitBtn.innerHTML = '⏳ กำลังส่งข้อมูล...';

          // 🚩 CONNECTED TO THE SAME GOOGLE SHEET AS CONTACT FORM
          const scriptURL = 'https://script.google.com/macros/s/AKfycbwtlNwXPC5jdnVcbtyAeiHv5xZZy2EbRvweirNQUk9jXonFHuXQRbLYJdSllRZ8fciw3w/exec';

          const formData = new FormData(form);
          const data = {};
          const interests = [];

          formData.forEach((value, key) => {
            if (key === 'interests[]') {
              interests.push(value);
            } else {
              data[key] = value;
            }
          });

          // Map data to match EACH COLUMN in your Google Sheet (A-M)
          const finalData = {
            org_name: data.company_name || '-',  // Col B
            industry: data.industry || '-',      // Col C
            org_size: '-',                       // Col D (If you add this later)
            contact_name: data.contact_name || '-',  // Col E
            position: data.position || '-',      // Col F
            email: data.email || '-',         // Col G
            phone: data.phone || '-',         // Col H
            services: interests.join(', ') || '-',// Col I
            timeline: 'ทันที',                    // Col J
            source: 'register_form',           // Col K
            notes: 'Package: ' + (data.package || '-') + ' | ' + (data.message || '-'), // Col L
            pdpa: 'yes'                      // Col M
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
          }).catch(function (error) {
            console.error('Error:', error);
            submitBtn.disabled = false;
            submitBtn.innerHTML = 'ส่งข้อมูลสมัครสมาชิก <span style="margin-left:4px;">→</span>';
            Swal.fire({
              icon: 'error',
              title: 'เกิดข้อผิดพลาด',
              text: 'เกิดข้อผิดพลาดในการส่งข้อมูล กรุณาลองใหม่อีกครั้ง',
              confirmButtonColor: '#002C6A',
              confirmButtonText: 'ตกลง'
            });
          });
        });
      }
    });
  </script>
@endsection