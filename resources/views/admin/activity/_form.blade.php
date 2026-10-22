<div class="editor-wrap">

  <!-- ─── LEFT COLUMN ─── -->
  <div style="min-width: 0;">

    <!-- Tabs Nav -->
    <div class="tabs-nav">
      <button type="button" class="tab-nav-btn active" onclick="switchTab('basic',this)">
        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
        ข้อมูลหลัก
      </button>
      <button type="button" class="tab-nav-btn" onclick="switchTab('settings',this)">
        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.07 4.93a10 10 0 010 14.14M4.93 4.93a10 10 0 000 14.14"/></svg>
        ตั้งค่างาน
      </button>
      <button type="button" class="tab-nav-btn" onclick="switchTab('speaker',this)">
        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        วิทยากร
      </button>
      <button type="button" class="tab-nav-btn" onclick="switchTab('files',this)">
        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
        ไฟล์ & รูป
      </button>
      <button type="button" class="tab-nav-btn" onclick="switchTab('agenda',this)">
        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
        กำหนดการ
      </button>
      <button type="button" class="tab-nav-btn" onclick="switchTab('seo',this)">
        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        SEO & การแชร์
      </button>
    </div>

    <!-- TAB: ข้อมูลหลัก -->
    <div id="tab-basic" class="tab-panel active">
      <div class="ec">
        <div class="ec-header">
          <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
          ข้อมูลหลักของกิจกรรม
        </div>
        <div class="ec-body">
          <div class="fg">
            <label class="fl">หัวข้อกิจกรรม <span style="color:#EF4444">*</span></label>
            <input type="text" name="title" class="fi" value="{{ old('title', $blog->title ?? '') }}" required placeholder="ชื่อกิจกรรม">
          </div>
          <div class="fg">
            <label class="fl">สรุปย่อ (Excerpt)</label>
            <textarea name="excerpt" class="fi" rows="3" placeholder="คำอธิบายสั้นๆ ที่แสดงในหน้าหลัก">{{ old('excerpt', $blog->excerpt ?? '') }}</textarea>
          </div>
          <div class="fg">
            <label class="fl">เนื้อหาละเอียด</label>
            <input type="hidden" name="content" id="hiddenContent">
            <div id="editor-container" style="background:#fff; border-radius: 0 0 10px 10px; min-height:300px; font-family: 'Sarabun', sans-serif; font-size:15px; white-space: pre-wrap;">{!! old('content', $blog->content ?? '') !!}</div>
          </div>
          <div class="fg">
            <label class="fl">หมวดหมู่ (Category)</label>
            <select name="category_id" class="fi fi-select">
              <option value="">ไม่ระบุ</option>
              @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ old('category_id', $blog->category_id ?? '') == $cat->id ? 'selected' : '' }}>{{ $cat->name_th }}</option>
              @endforeach
            </select>
          </div>
          <div class="fg">
            <label class="fl">ผู้สร้างกิจกรรม / ผู้เขียน (แสดงผลหน้าเว็บ)</label>
            <select name="cms_author_id" class="fi fi-select">
              <option value="">-- ไม่ระบุ (ใช้ชื่อแอดมินผู้สร้าง) --</option>
              @php
                $currentCmsAuthorId = $blog->cms_author_id ?? null;
              @endphp
              @if(isset($authors))
                @foreach($authors as $author)
                  <option value="{{ $author->id }}" {{ old('cms_author_id', $currentCmsAuthorId) == $author->id ? 'selected' : '' }}>
                    {{ $author->name }}
                  </option>
                @endforeach
              @endif
            </select>
          </div>
          <div class="grid-2">
            <div class="fg">
              <label class="fl">สถานะ</label>
              <select name="status" class="fi fi-select">
                <option value="draft" {{ old('status', $blog->status ?? 'draft')=='draft'?'selected':'' }}>ฉบับร่าง</option>
                <option value="published" {{ old('status', $blog->status ?? '')=='published'?'selected':'' }}>เผยแพร่แล้ว</option>
                <option value="archived" {{ old('status', $blog->status ?? '')=='archived'?'selected':'' }}>เก็บถาวร</option>
              </select>
            </div>
            <div class="fg">
              <label class="fl">การเข้าถึง</label>
              <select name="access_level" class="fi fi-select">
                <option value="public" {{ old('access_level', $blog->access_level ?? 'public')=='public'?'selected':'' }}>สาธารณะ</option>
                <option value="exclusive" {{ old('access_level', $blog->access_level ?? '')=='exclusive'?'selected':'' }}>เฉพาะสมาชิก</option>
              </select>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- TAB: ตั้งค่างาน -->
    <div id="tab-settings" class="tab-panel">
      <div class="ec">
        <div class="ec-header">
          <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.07 4.93a10 10 0 010 14.14M4.93 4.93a10 10 0 000 14.14"/></svg>
          ตั้งค่ากิจกรรม
        </div>
        <div class="ec-body">
          <div class="grid-2">
            <div class="fg">
              <label class="fl">วันที่จัดงาน</label>
              <input type="date" name="event_date" class="fi" value="{{ old('event_date', !empty($blog->event_date) ? $blog->event_date->format('Y-m-d') : '') }}">
            </div>
            <div class="fg" style="display:none;">
              <label class="fl">แท็ก (Tags)</label>
              <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 5px;">
                @php
                  $selectedTags = old('tags', (isset($blog) && $blog->exists && $blog->tags) ? $blog->tags->pluck('id')->toArray() : []);
                @endphp
                @foreach($tags as $tag)
                  <label style="display: flex; align-items: center; gap: 5px; cursor: pointer;">
                    <input type="checkbox" name="tags[]" value="{{ $tag->id }}" {{ in_array($tag->id, $selectedTags) ? 'checked' : '' }}>
                    {{ $tag->name_th }}
                  </label>
                @endforeach
              </div>
            </div>
          </div>
          <div class="fg">
            <label class="fl">สถานที่จัดงาน</label>
            <input type="text" name="event_location" class="fi" value="{{ old('event_location', $blog->event_location ?? '') }}" placeholder="เช่น กรุงเทพฯ + Online">
          </div>
          <div class="fg">
            <label class="fl">YouTube URL</label>
            <div style="position:relative;">
              <svg style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#6B7280;" width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M23.495 6.205a3.007 3.007 0 0 0-2.088-2.088c-1.87-.501-9.396-.501-9.396-.501s-7.507-.01-9.396.501A3.007 3.007 0 0 0 .527 6.205a31.247 31.247 0 0 0-.522 5.805 31.247 31.247 0 0 0 .522 5.783 3.007 3.007 0 0 0 2.088 2.088c1.868.502 9.396.502 9.396.502s7.506 0 9.396-.502a3.007 3.007 0 0 0 2.088-2.088 31.247 31.247 0 0 0 .5-5.783 31.247 31.247 0 0 0-.5-5.805zM9.609 15.601V8.408l6.264 3.602z"/></svg>
              <input type="text" name="youtube_url" class="fi" style="padding-left:38px;" value="{{ old('youtube_url', $blog->youtube_url ?? '') }}" placeholder="https://www.youtube.com/watch?v=...">
            </div>
          </div>
          <div class="fg">
            <label class="fl">ลิงก์สมัครสมาชิก (ภายนอก)</label>
            <div style="position:relative;">
              <svg style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#6B7280;" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M10 13a5 5 0 007.54.54l3-3a5 5 0 00-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 00-7.54-.54l-3 3a5 5 0 007.07 7.07l1.71-1.71"/></svg>
              <input type="text" name="register_link" class="fi" style="padding-left:38px;" value="{{ old('register_link', $blog->register_link ?? '') }}" placeholder="https://forms.gle/...">
            </div>
            <div style="font-size:11px;color:#9CA3AF;margin-top:6px;">หากกรอกลิงก์นี้ จะแสดงปุ่ม "สมัครสมาชิก" ในส่วนกิจกรรมเด่น (เปิดแท็บใหม่)</div>
          </div>
          <div class="fg">
            <label class="fl">จำนวนผู้เข้าร่วม (กำหนดเอง)</label>
            <div style="position:relative;">
              <svg style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#6B7280;" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>
              <input type="number" name="participant_count" class="fi" style="padding-left:38px;" value="{{ old('participant_count', $blog->participant_count ?? '') }}" placeholder="เช่น 1500" min="0">
            </div>
            <div style="font-size:11px;color:#9CA3AF;margin-top:6px;">หากปล่อยว่าง จะนำยอดเข้าชมล่าสุดมาแสดงแทนโดยอัตโนมัติ</div>
          </div>
        </div>
      </div>
    </div>

    <!-- TAB: วิทยากร -->
    <div id="tab-speaker" class="tab-panel">
      <div class="ec">
        <div class="ec-header">
          <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
          ข้อมูลวิทยากร
        </div>
        <div class="ec-body">
          <div class="fg">
            <label class="fl">เลือกวิทยากร (เลือกได้หลายคน)</label>
            <div style="display:flex;flex-direction:column;gap:8px;padding:12px;background:#F9FAFB;border:1px solid #E5E7EB;border-radius:10px;max-height:240px;overflow-y:auto;">
              @php
                $selectedIds = old('cms_author_ids', $blog->cms_author_ids ?? []);
                if (!is_array($selectedIds)) $selectedIds = [];
              @endphp
              @foreach($authors as $author)
              <label style="display:flex;align-items:center;gap:10px;padding:8px 12px;border-radius:8px;cursor:pointer;transition:background .1s;background:#fff;border:1px solid #E5E7EB;">
                <input type="checkbox" name="cms_author_ids[]" value="{{ $author->id }}" 
                  {{ in_array($author->id, $selectedIds) ? 'checked' : '' }}
                  style="width:18px;height:18px;accent-color:#6366f1;">
                <div>
                  <div style="font-size:14px;font-weight:600;color:#1f2937;">{{ $author->name }}</div>
                  @if($author->link)
                  <div style="font-size:11px;color:#9CA3AF;">{{ $author->link }}</div>
                  @endif
                </div>
              </label>
              @endforeach
            </div>
            <div style="font-size:11px;color:#9CA3AF;margin-top:6px;">เลือกได้มากกว่า 1 วิทยากร</div>
          </div>
        </div>
      </div>
    </div>

    <!-- TAB: ไฟล์ & รูป -->
    <div id="tab-files" class="tab-panel">
      <div class="ec">
        <div class="ec-header">
          <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
          อัปโหลดเอกสารประกอบ
        </div>
        <div class="ec-body">
          <div class="file-drop">
            <input type="file" name="resource_files[]" id="resource_files" multiple accept=".pdf,.pptx,.ppt,.doc,.docx,.xlsx,.xls,.zip,.mp4">
            <svg width="32" height="32" fill="none" stroke="#9CA3AF" stroke-width="1.5" viewBox="0 0 24 24" style="margin:0 auto 8px;display:block;"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
            <div style="font-size:14px;font-weight:600;color:#374151;">ลากไฟล์มาวางหรือคลิกเพื่อเลือก</div>
            <div style="font-size:12px;color:#9CA3AF;margin-top:4px;">PDF, PPT, Word, Excel, ZIP, MP4 — สูงสุด 50MB ต่อไฟล์</div>
          </div>
          <div id="resource-preview-container" style="display:flex;gap:8px;flex-wrap:wrap;margin-top:14px;"></div>

          @if(isset($blog) && !empty($blog->resources_json))
          <div style="margin-top:16px;">
            <div style="font-size:12px;font-weight:700;color:#374151;text-transform:uppercase;letter-spacing:.5px;margin-bottom:8px;">ไฟล์ที่มีอยู่</div>
            <div style="display:flex;flex-direction:column;gap:8px;" id="existing-files">
              @foreach($blog->resources_json as $i => $res)
              <div style="display:flex;align-items:center;gap:10px;padding:10px 14px;background:#F9FAFB;border:1px solid #E5E7EB;border-radius:10px;" data-res-index="{{ $i }}">
                <div style="width:36px;height:36px;border-radius:8px;background:#EEF2FF;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                  <span style="font-size:10px;font-weight:800;color:#4F46E5;">{{ strtoupper($res['type'] ?? 'FILE') }}</span>
                </div>
                <div style="flex:1;min-width:0;">
                  <div style="font-size:13px;font-weight:600;color:#1f2937;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $res['name'] ?? '-' }}</div>
                  <div style="font-size:11px;color:#9CA3AF;">{{ $res['access'] ?? 'public' }}</div>
                </div>
                @if(!empty($res['url']))
                <a href="{{ $res['url'] }}" target="_blank" style="font-size:12px;font-weight:600;color:#4F46E5;text-decoration:none;flex-shrink:0;">ดาวน์โหลด</a>
                @endif
                <button type="button" onclick="this.closest('[data-res-index]').style.display='none'; const inp = document.createElement('input'); inp.type='hidden'; inp.name='delete_resources[]'; inp.value='{{ $i }}'; this.parentElement.appendChild(inp);" style="margin-left:8px; padding:4px 8px; font-size:12px; background:#fee2e2; color:#dc2626; border:1px solid #fecaca; border-radius:6px; cursor:pointer;">ลบ</button>
              </div>
              @endforeach
            </div>
          </div>
          @endif
        </div>
      </div>

      <div class="ec" style="margin-top:16px;">
        <div class="ec-header">
          <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
          รูปภาพบรรยากาศงาน (Gallery)
        </div>
        <div class="ec-body">
          @if(isset($blog) && !empty($blog->gallery_images))
          <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px;">
            @foreach($blog->gallery_images as $idx => $img)
            <div style="position:relative; display:inline-block;">
              <img src="{{ Storage::url($img) }}" style="height:70px;width:70px;object-fit:cover;border-radius:8px;border:1px solid #E5E7EB;">
              <button type="button" onclick="this.parentElement.style.display='none'; const inp = document.createElement('input'); inp.type='hidden'; inp.name='delete_gallery[]'; inp.value='{{ $idx }}'; this.parentElement.appendChild(inp);" style="position:absolute; top:-6px; right:-6px; background:#dc2626; color:#fff; border:none; border-radius:50%; width:20px; height:20px; font-size:10px; cursor:pointer; line-height:20px; text-align:center;">✕</button>
            </div>
            @endforeach
          </div>
          @endif
          <div class="file-drop">
            <input type="file" name="gallery_images[]" id="gallery_images" multiple accept="image/*">
            <svg width="28" height="28" fill="none" stroke="#9CA3AF" stroke-width="1.5" viewBox="0 0 24 24" style="margin:0 auto 8px;display:block;"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
            <div id="gallery_images_label" style="font-size:13px;font-weight:600;color:#374151;">เลือกรูปภาพบรรยากาศ</div>
            <div style="font-size:11px;color:#9CA3AF;margin-top:4px;">JPG, PNG — สูงสุด 50MB ต่อไฟล์ • เลือกใหม่เพื่อแทนรูปเดิม</div>
          </div>
          <div id="gallery-preview-container" style="display:flex;gap:8px;flex-wrap:wrap;margin-top:14px;"></div>

        </div>
      </div>
    </div>

    <!-- TAB: กำหนดการ -->
    <div id="tab-agenda" class="tab-panel">
      <div class="ec">
        <div class="ec-header">
          <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
          กำหนดการ (Agenda)
        </div>
        <div class="ec-body">
          <div style="font-size:13px;color:#6B7280;margin-bottom:16px;">กำหนดช่วงเวลากิจกรรม — ระบบจะไฮไลท์อัตโนมัติเมื่อถึงเวลานั้น</div>
          <div id="agenda-container" style="display:flex;flex-direction:column;gap:10px;"></div>
          <button type="button" class="btn-add-agenda" onclick="addAgendaItem()">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            เพิ่มช่วงเวลา
          </button>
        </div>
      </div>
    </div>
    <!-- TAB: SEO & การแชร์ -->
    <div id="tab-seo" class="tab-panel">
      <!-- SEO & PREVIEW CARD -->
      <div class="ec" style="border-color:#e879f9;margin-bottom:24px;">
        <div class="ec-header" style="background:#fdf4ff;color:#a855f7;border-bottom-color:#f5d0fe;display:flex;justify-content:space-between;align-items:center;">
          <div style="display:flex;align-items:center;gap:6px;">
            <svg style="width:16px" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            SEO & พรีวิว
          </div>
          <span style="font-size:11px;background:#ef4444;color:#fff;padding:2px 8px;border-radius:12px;font-weight:600;" id="seoScoreBad">ต้องปรับปรุง</span>
        </div>
        <div class="ec-body seo-grid">
          
          <!-- LEFT: INPUTS -->
          <div style="display:flex;flex-direction:column;gap:16px;">
            <div class="fg" style="margin-bottom:0;">
              <label class="fl" style="font-size:13px;color:#4b5563;">คีย์เวิร์ดหลัก (Focus Keyword)</label>
              <input type="text" name="focus_keyword" id="focusKeyword" class="fi" placeholder="เช่น สัมมนา, กิจกรรม..." value="{{ old('focus_keyword', $blog->focus_keyword ?? '') }}" style="border-color:#e5e7eb;box-shadow:0 1px 2px rgba(0,0,0,0.05);">
            </div>
            
            <div class="seo-lang-grid">
              <!-- THAI -->
              <div style="background:#f8fafc;padding:16px;border-radius:12px;border:1px solid #e2e8f0;">
                <div style="font-size:12px;font-weight:700;color:#334155;margin-bottom:12px;display:flex;align-items:center;gap:6px;">
                  <span style="background:#cbd5e1;color:#fff;font-size:10px;padding:2px 6px;border-radius:4px;">TH</span> ภาษาไทย
                </div>
                <div class="fg" style="margin-bottom:12px;">
                  <label class="fl" style="font-size:12px;">หัวข้อ SEO (Meta Title)</label>
                  <input type="text" name="meta_title" id="metaTitle" class="fi" placeholder="หัวข้อที่จะแสดงใน Google" value="{{ old('meta_title', $blog->meta_title ?? '') }}" oninput="updateGooglePreview()" maxlength="60" style="font-size:13px;padding:8px 12px;">
                  <div style="font-size:11px;color:#9ca3af;text-align:right;margin-top:4px" id="metaTitleCount">0/60</div>
                </div>
                <div class="fg" style="margin-bottom:0;">
                  <label class="fl" style="font-size:12px;">คำอธิบาย SEO (Meta Description)</label>
                  <textarea name="meta_description" id="metaDesc" class="fi" rows="3" placeholder="คำอธิบายสั้นๆ น่าสนใจ..." oninput="updateGooglePreview()" maxlength="160" style="font-size:13px;padding:8px 12px;resize:none;">{{ old('meta_description', $blog->meta_description ?? '') }}</textarea>
                  <div style="font-size:11px;color:#9ca3af;text-align:right;margin-top:4px" id="metaDescCount">0/160</div>
                </div>
              </div>

              <!-- ENGLISH -->
              <div style="background:#f8fafc;padding:16px;border-radius:12px;border:1px solid #e2e8f0;">
                <div style="font-size:12px;font-weight:700;color:#334155;margin-bottom:12px;display:flex;align-items:center;gap:6px;">
                  <span style="background:#cbd5e1;color:#fff;font-size:10px;padding:2px 6px;border-radius:4px;">EN</span> English
                </div>
                <div class="fg" style="margin-bottom:12px;">
                  <label class="fl" style="font-size:12px;">Meta Title</label>
                  <input type="text" name="meta_title_en" id="metaTitleEn" class="fi" placeholder="English Title for Google" value="{{ old('meta_title_en', $blog->meta_title_en ?? '') }}" oninput="updateGooglePreviewEn()" maxlength="60" style="font-size:13px;padding:8px 12px;">
                  <div style="font-size:11px;color:#9ca3af;text-align:right;margin-top:4px" id="metaTitleCountEn">0/60</div>
                </div>
                <div class="fg" style="margin-bottom:0;">
                  <label class="fl" style="font-size:12px;">Meta Description</label>
                  <textarea name="meta_description_en" id="metaDescEn" class="fi" rows="3" placeholder="English Description..." oninput="updateGooglePreviewEn()" maxlength="160" style="font-size:13px;padding:8px 12px;resize:none;">{{ old('meta_description_en', $blog->meta_description_en ?? '') }}</textarea>
                  <div style="font-size:11px;color:#9ca3af;text-align:right;margin-top:4px" id="metaDescCountEn">0/160</div>
                </div>
              </div>
            </div>
          </div>

          <!-- RIGHT: PREVIEW -->
          <div style="position:sticky;top:20px;">
            <div style="font-size:13px;font-weight:600;margin-bottom:12px;display:flex;align-items:center;gap:6px;color:#374151;">
              <svg style="width:16px;color:#1a0dab" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
              ตัวอย่าง Google Search
            </div>
            <div style="border:1px solid #E5E7EB;border-radius:12px;padding:16px;background:#fff;box-shadow:0 4px 6px -1px rgba(0,0,0,0.05),0 2px 4px -1px rgba(0,0,0,0.03);">
              <div style="display:flex;align-items:center;gap:12px;margin-bottom:8px">
                <div style="background:#f1f5f9;border-radius:50%;width:28px;height:28px;display:flex;align-items:center;justify-content:center;border:1px solid #e2e8f0;"><svg style="width:14px;color:#64748b;" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/></svg></div>
                <div>
                  <div style="font-weight:600;line-height:1;font-size:13px;color:#111827;">yoursite.com</div>
                  <div style="font-size:12px;color:#4b5563;margin-top:2px;letter-spacing:0.2px;">https://yoursite.com/activity/<span id="gpSlug">slug</span></div>
                </div>
              </div>
              <div style="color:#1a0dab;font-size:18px;font-weight:600;line-height:1.4;margin-bottom:4px;cursor:pointer;" id="gpTitle" onmouseover="this.style.textDecoration='underline'" onmouseout="this.style.textDecoration='none'">ชื่อกิจกรรมของคุณจะแสดงที่นี่</div>
              <div style="color:#4b5563;font-size:13px;line-height:1.6;" id="gpDesc">คำอธิบายกิจกรรมจะแสดงที่นี่เป็นข้อความตัวอย่างจาก Google Search...</div>
            </div>
          </div>
          
        </div>
      </div>

      <!-- SOCIAL META CARD -->
      <div class="ec">
        <div class="ec-header">
          <svg style="width:16px;color:#a855f7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
          Social Meta (Open Graph)
        </div>
        <div class="ec-body seo-grid">
          
          <!-- LEFT: TOGGLE -->
          <div>
            <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:20px;">
              <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:16px;">
                <div>
                  <div style="font-size:14px;color:#111827;font-weight:700;margin-bottom:4px;">ใช้รูปภาพปกเป็น OG Image</div>
                  <div style="font-size:13px;color:#64748b;line-height:1.5;">ระบบจะดึงรูปภาพปก (Featured Image) ที่คุณตั้งค่าไว้ในแถบด้านขวา มาใช้เป็นรูปภาพประกอบเวลาที่มีคนนำลิงก์กิจกรรมนี้ไปแชร์ลงบน Facebook หรือ LINE โดยอัตโนมัติ</div>
                </div>
                <label style="position:relative;display:inline-block;width:44px;height:24px;flex-shrink:0;">
                  <input type="checkbox" name="use_og_image" value="1" {{ (!isset($blog) || $blog->use_og_image) ? 'checked' : '' }} style="opacity:0;width:0;height:0;" id="ogImageToggle">
                  <span style="position:absolute;cursor:pointer;inset:0;border-radius:24px;transition:0.4s;" class="slider" id="ogSlider"></span>
                </label>
              </div>
            </div>
          </div>

          <!-- RIGHT: PREVIEW -->
          <div>
            <div style="font-size:13px;font-weight:600;margin-bottom:12px;color:#374151;display:flex;align-items:center;gap:6px">
              <svg style="width:16px;color:#0866ff" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
              ตัวอย่าง Facebook / LINE
            </div>
            <div style="border:1px solid #E5E7EB;border-radius:12px;overflow:hidden;background:#fff;box-shadow:0 4px 6px -1px rgba(0,0,0,0.05);">
              <div id="fbPreviewImgContainer" style="width:100%;aspect-ratio:1.91/1;background:#f1f5f9;display:flex;flex-direction:column;align-items:center;justify-content:center;color:#6b7280;position:relative">
                <img id="fbPreviewImg" src="{{ isset($blog) && $blog->featured_image ? asset('storage/'.$blog->featured_image) : 'data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=' }}" style="width:100%;height:100%;object-fit:cover;{{ isset($blog) && $blog->featured_image ? 'display:block;' : 'display:none;' }}position:absolute;inset:0;z-index:2" onerror="this.style.display='none'; document.getElementById('fbPreviewPlaceholder').style.display='flex';">
                <div id="fbPreviewPlaceholder" style="flex-direction:column; align-items:center; position:relative; z-index:1; {{ isset($blog) && $blog->featured_image ? 'display:none;' : 'display:flex;' }}">
                    <svg style="width:32px;height:32px;opacity:0.4;margin-bottom:8px" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span style="font-size:12px;">ไม่มีรูปภาพ OG Image</span>
                </div>
              </div>
              <div style="padding:12px 16px;background:#f8fafc;border-top:1px solid #E5E7EB">
                <div style="font-size:10px;color:#64748b;text-transform:uppercase;margin-bottom:4px;letter-spacing:0.5px;">yoursite.com</div>
                <div style="font-size:15px;font-weight:700;color:#0f172a;margin-bottom:4px" id="fbPreviewTitle">ชื่อกิจกรรม</div>
                <div style="font-size:13px;color:#475569;white-space:nowrap;overflow:hidden;text-overflow:ellipsis" id="fbPreviewDesc">คำอธิบายจะแสดงที่นี่...</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div><!-- /left col -->

  <!-- ─── RIGHT SIDEBAR ─── -->
  <div style="min-width: 0;">

    <!-- SAVE CARD -->
    <div class="sb-card">
      <div class="sb-card-body" style="padding:20px;">
        <button type="submit" class="btn-save-main">
          <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
          บันทึกข้อมูล
        </button>
        <a href="{{ route('custom.admin.blog.index') }}" class="btn-cancel-link">ยกเลิก</a>

        @if(isset($blog) && $blog->slug)
        @php try { $publicUrl = route('txec.blog.detail', ['locale' => app()->getLocale(), 'id' => $blog->slug]); } catch(\Exception $e) { $publicUrl = null; } @endphp
        @if($publicUrl)
        <div style="margin-top:14px;padding:10px 12px;background:#F0FDF4;border:1px solid #BBF7D0;border-radius:8px;">
          <div style="font-size:11px;color:#15803D;font-weight:700;margin-bottom:4px;">🔗 ลิงก์สาธารณะ</div>
          <a href="{{ $publicUrl }}" target="_blank" style="font-size:11px;color:#16A34A;word-break:break-all;">{{ $publicUrl }}</a>
        </div>
        @endif
        @endif
      </div>
    </div>

    <!-- FEATURED IMAGE CARD -->
    <div class="sb-card">
      <div class="sb-card-head">
        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
        รูปภาพปก
      </div>
      <div class="sb-card-body">
        @if(isset($blog) && $blog->featured_image)
        <div style="position:relative; display:inline-block; margin-bottom:12px; width:100%;">
          <img id="img-preview" src="{{ Storage::url($blog->featured_image) }}" class="img-preview" style="width:100%; display:block;">
        </div>
        @else
        <div id="img-preview" style="width:100%;aspect-ratio:3/4;border-radius:10px;background:#F3F4F6;border:1px dashed #D1D5DB;display:flex;align-items:center;justify-content:center;margin-bottom:12px;">
          <svg width="32" height="32" fill="none" stroke="#D1D5DB" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
        </div>
        @endif
        <div class="img-upload-zone">
          <input type="file" name="featured_image" id="featured_image" accept="image/*" onchange="previewImage(this)">
          <svg width="20" height="20" fill="none" stroke="#6366f1" stroke-width="2" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
          <div style="font-size:13px;font-weight:600;color:#4F46E5;margin-top:6px;">คลิกเพื่อเปลี่ยนรูป</div>
          <div style="font-size:11px;color:#9CA3AF;margin-top:2px;">JPG, PNG — รองรับขนาดรูป 3:4 (สูงสุด 50MB)</div>
        </div>

      </div>
    </div>

    <!-- URL & PUBLISH CARD -->
    <div class="sb-card">
      <div class="sb-card-head">
        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M10 13a5 5 0 007.54.54l3-3a5 5 0 00-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 00-7.54-.54l-3 3a5 5 0 007.07 7.07l1.71-1.71"/></svg>
        URL & การเผยแพร่
      </div>
      <div class="sb-card-body">
        <div class="fg">
          <label class="fl">Slug (URL)</label>
          <input type="text" name="slug" class="fi" style="font-size:12px;font-family:monospace;" value="{{ old('slug', $blog->slug ?? '') }}" placeholder="url-slug" id="slugInput">
        </div>
        <div class="fg">
          <label class="fl">วันที่เผยแพร่</label>
          <input type="datetime-local" name="published_at" class="fi" value="{{ old('published_at', !empty($blog->published_at) ? $blog->published_at->format('Y-m-d\TH:i') : '') }}">
        </div>
      </div>
    </div>



  </div><!-- /sidebar -->
</div>

@section('styles')
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<style>
  /* Slider Toggle */
  .slider { background: #E5E7EB; }
  .slider::before {
    position: absolute; content: ""; height: 16px; width: 16px;
    left: 4px; bottom: 4px; background: white; border-radius: 50%;
    transition: 0.4s;
  }
  input:checked + .slider { background: #a855f7; }
  input:checked + .slider::before { transform: translateX(20px); }

  .ql-container { font-family: 'Sarabun', sans-serif; font-size: 15px; border-radius: 0 0 10px 10px; min-height: 300px; background: #fff; border: 1.5px solid #E5E7EB; border-top: none; }
  .ql-toolbar { border-radius: 10px 10px 0 0; background: #f9fafb; font-family: 'Sarabun', sans-serif; border: 1.5px solid #E5E7EB; }
  .ql-editor { min-height: 300px; }
  .ql-snow .ql-editor pre.ql-syntax {
    background-color: #111111;
    color: #f3f4f6;
    border-radius: 10px;
    padding: 16px 18px;
    margin: 12px 0;
    font-family: Consolas, "Courier New", monospace;
    font-size: 13px;
    line-height: 1.65;
    overflow-x: auto;
    white-space: pre-wrap;
  }
/* ── EDITOR LAYOUT ── */
.editor-wrap {
  display: grid;
  grid-template-columns: 1fr 320px;
  gap: 24px;
  align-items: start;
  width: 100%;
}
.seo-grid { display: grid; grid-template-columns: minmax(0,1fr) 340px; gap: 32px; align-items: start; }
.seo-lang-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

@media(max-width:1024px){
  .seo-grid { grid-template-columns: 1fr; }
  .seo-grid > div:last-child { position: static !important; }
}
@media(max-width:768px){ 
  .editor-wrap { grid-template-columns: 1fr; } 
  .seo-lang-grid { grid-template-columns: 1fr; }
}
/* ── CARDS ── */
.ec { background:#fff; border-radius:14px; border:1px solid #E5E7EB; overflow:hidden; }
.ec-header {
  display:flex; align-items:center; gap:10px;
  padding:16px 20px;
  background: linear-gradient(135deg,#F8FAFF 0%,#F1F4FF 100%);
  border-bottom:1px solid #E5E7EB;
  font-weight:700; font-size:14px; color:#1e3a5f;
}
.ec-header svg { color:#6366f1; flex-shrink:0; }
.ec-body { padding:20px; }

/* ── FORM ELEMENTS ── */
.fl { font-size:12px; font-weight:700; color:#374151; letter-spacing:.4px; text-transform:uppercase; margin-bottom:6px; display:block; }
.fi {
  width:100%; padding:10px 14px;
  border:1.5px solid #E5E7EB; border-radius:10px;
  font-size:14px; color:#1f2937;
  background:#fff; transition:border-color .15s,box-shadow .15s;
  box-sizing:border-box;
}
.fi:focus { outline:none; border-color:#6366f1; box-shadow:0 0 0 3px rgba(99,102,241,.1); }
.fi-select { appearance:none; background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%236B7280' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E"); background-repeat:no-repeat; background-position:right 12px center; padding-right:36px; }
textarea.fi { resize:vertical; min-height:120px; }

.fg { margin-bottom:18px; }
.fg:last-child { margin-bottom:0; }

.grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:16px; }
@media(max-width:600px){ .grid-2{grid-template-columns:1fr;} }

/* ── TABS ── */
.tabs-nav {
  display:flex; gap:4px; padding:6px;
  background:#F3F4F6; border-radius:12px; margin-bottom:20px;
}
.tab-nav-btn {
  flex:1; padding:9px 8px; border:none; border-radius:8px;
  font-size:12px; font-weight:700; cursor:pointer; transition:all .15s;
  background:transparent; color:#6B7280; text-align:center;
  display:flex; align-items:center; justify-content:center; gap:5px;
}
.tab-nav-btn.active { background:#fff; color:#1e3a5f; box-shadow:0 1px 4px rgba(0,0,0,.12); }
.tab-panel { display:none; }
.tab-panel.active { display:block; }

/* ── BADGE STATUS ── */
.badge-pill {
  display:inline-flex; align-items:center; gap:6px;
  padding:4px 12px; border-radius:999px; font-size:11px; font-weight:700;
}
.badge-published { background:#D1FAE5; color:#065F46; }
.badge-draft { background:#FEF3C7; color:#92400E; }

/* ── SIDEBAR CARDS ── */
.sb-card { background:#fff; border-radius:14px; border:1px solid #E5E7EB; margin-bottom:16px; overflow:hidden; }
.sb-card-head { padding:14px 16px; border-bottom:1px solid #F3F4F6; font-size:13px; font-weight:700; color:#374151; display:flex; align-items:center; gap:8px; }
.sb-card-body { padding:16px; }

/* ── IMAGE UPLOAD ── */
.img-upload-zone {
  border:2px dashed #C7D2FE; border-radius:12px; padding:20px;
  text-align:center; background:#F5F7FF; cursor:pointer;
  transition:border-color .15s, background .15s; position:relative;
}
.img-upload-zone:hover { border-color:#6366f1; background:#EEF2FF; }
.img-upload-zone input[type=file] { position:absolute;inset:0;opacity:0;cursor:pointer;width:100%;height:100%; }
.img-preview { width:100%; aspect-ratio:3/4; object-fit:cover; border-radius:10px; border:1px solid #E5E7EB; display:block; }

/* ── FILE DROP ZONE ── */
.file-drop {
  border:2px dashed #D1D5DB; border-radius:12px; padding:20px;
  text-align:center; background:#F9FAFB; position:relative;
  transition:all .15s;
}
.file-drop:hover { border-color:#6366f1; background:#F5F7FF; }
.file-drop input[type=file] { position:absolute;inset:0;opacity:0;cursor:pointer;width:100%;height:100%; }
.file-chip {
  display:inline-flex; align-items:center; gap:8px;
  padding:6px 12px; border-radius:8px; font-size:12px; font-weight:600;
  background:#EEF2FF; color:#4F46E5; border:1px solid #C7D2FE; margin:4px;
}
.file-chip svg { width:14px; height:14px; }

/* ── AGENDA ── */
.agenda-item {
  display:flex; align-items:flex-start; gap:12px;
  padding:14px; background:#F9FAFB; border:1px solid #E5E7EB;
  border-radius:12px; transition:border-color .15s;
}
.agenda-item:hover { border-color:#C7D2FE; }
.agenda-time-input {
  width:110px; padding:8px 10px; border:1.5px solid #E5E7EB; border-radius:8px;
  font-size:14px; font-weight:700; text-align:center; color:#1e3a5f;
  flex-shrink:0; box-sizing:border-box;
}
.agenda-time-input:focus { outline:none; border-color:#6366f1; }
.agenda-title-input, .agenda-desc-input {
  width:100%; padding:8px 10px; border:1.5px solid #E5E7EB; border-radius:8px;
  font-size:13px; box-sizing:border-box;
}
.agenda-title-input:focus, .agenda-desc-input:focus { outline:none; border-color:#6366f1; }
.btn-del-agenda {
  padding:8px 10px; background:#FEE2E2; color:#DC2626; border:none;
  border-radius:8px; cursor:pointer; flex-shrink:0; font-size:14px; font-weight:700;
  transition:background .1s;
}
.btn-del-agenda:hover { background:#FCA5A5; }
.btn-add-agenda {
  display:flex; align-items:center; gap:8px; padding:10px 18px;
  background:linear-gradient(135deg,#EEF2FF,#E0E7FF); color:#4F46E5;
  border:1.5px dashed #C7D2FE; border-radius:10px; cursor:pointer;
  font-size:13px; font-weight:700; transition:all .15s; width:100%;
  justify-content:center; margin-top:8px;
}
.btn-add-agenda:hover { background:linear-gradient(135deg,#E0E7FF,#C7D2FE); border-color:#818CF8; }

/* ── SAVE BUTTON ── */
.btn-save-main {
  width:100%; padding:14px; border:none; border-radius:12px;
  background:linear-gradient(135deg,#1e3a5f 0%,#2d5a8e 100%);
  color:#fff; font-size:16px; font-weight:700; cursor:pointer;
  transition:transform .1s, box-shadow .15s;
  box-shadow:0 4px 15px rgba(30,58,95,.35);
  display:flex; align-items:center; justify-content:center; gap:8px;
}
.btn-save-main:hover { transform:translateY(-1px); box-shadow:0 6px 20px rgba(30,58,95,.45); }
.btn-save-main:active { transform:translateY(0); }

.btn-cancel-link {
  display:block; text-align:center; padding:11px;
  color:#6B7280; text-decoration:none; font-size:14px; font-weight:600;
  border-radius:10px; border:1.5px solid #E5E7EB; transition:all .15s;
  margin-top:10px;
}
.btn-cancel-link:hover { border-color:#9CA3AF; color:#374151; }

/* ── STATUS SELECT ── */
.status-dot { width:8px; height:8px; border-radius:50%; display:inline-block; }
</style>
@endsection

@section('scripts')
<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
<script>
// ─── TAB SWITCH ───
function switchTab(id, btn) {
  document.querySelectorAll('.tab-panel').forEach(el => el.classList.remove('active'));
  document.querySelectorAll('.tab-nav-btn').forEach(el => el.classList.remove('active'));
  document.getElementById('tab-' + id).classList.add('active');
  btn.classList.add('active');
}

// ─── QUILL EDITOR INIT ───
var icons = Quill.import('ui/icons');
icons['spoiler'] = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>';

var quill = new Quill('#editor-container', {
  theme: 'snow',
  placeholder: 'เขียนรายละเอียดกิจกรรมที่นี่ (รองรับการจัดรูปแบบ)...',
  modules: {
    toolbar: {
      container: [
        [{ 'header': [1, 2, 3, 4, false] }],
        [{ 'size': ['small', false, 'large', 'huge'] }],
        ['bold', 'italic', 'underline', 'strike'],
        [{ 'color': [] }, { 'background': [] }],
        [{ 'script': 'sub'}, { 'script': 'super' }],
        [{ 'list': 'ordered'}, { 'list': 'bullet' }, { 'indent': '-1'}, { 'indent': '+1' }],
        [{ 'align': [] }],
        ['link', 'image', 'video', 'blockquote', 'code-block', 'spoiler'],
        ['clean']
      ],
      handlers: {
        'spoiler': function() {
          const range = this.quill.getSelection(true);
          const text = '\n[spoiler title="หัวข้อที่ซ่อน"]\n\nเนื้อหาที่ถูกซ่อนไว้...\n\n[/spoiler]\n';
          this.quill.insertText(range.index, text, 'user');
          this.quill.setSelection(range.index + text.length);
        }
      }
    }
  }
});
quill.on('text-change', function() {
  document.getElementById('hiddenContent').value = quill.root.innerHTML.replace(/  /g, ' &nbsp;');
});
document.addEventListener('DOMContentLoaded', () => {
  document.getElementById('hiddenContent').value = quill.root.innerHTML.replace(/  /g, ' &nbsp;');
});

let originalFeaturedHTML = null;

function previewImage(input) {
  let prev = document.getElementById('img-preview');
  let wrapper = prev.parentElement;
  
  if (!originalFeaturedHTML) {
    if (wrapper.style.position === 'relative') {
      originalFeaturedHTML = wrapper.outerHTML;
    } else {
      originalFeaturedHTML = prev.outerHTML;
    }
  }

  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = function(e) {
      if (wrapper.style.position !== 'relative') {
        wrapper = document.createElement('div');
        wrapper.style.position = 'relative';
        wrapper.style.display = 'inline-block';
        wrapper.style.width = '100%';
        wrapper.style.marginBottom = '12px';
        prev.parentNode.insertBefore(wrapper, prev);
        wrapper.appendChild(prev);
      }

      if (prev.tagName !== 'IMG') {
        const img = document.createElement('img');
        img.id = 'img-preview';
        img.className = 'img-preview';
        img.style.marginBottom = '0';
        img.style.width = '100%';
        img.style.display = 'block';
        prev.replaceWith(img);
        prev = img;
      } else {
        prev.style.marginBottom = '0';
      }
      
      prev.src = e.target.result;
      
      const label = wrapper.querySelector('label');
      if (label) label.style.display = 'none';
      
      let btn = document.getElementById('featured-del-btn');
      if (!btn) {
        btn = document.createElement('button');
        btn.id = 'featured-del-btn';
        btn.type = 'button';
        btn.innerHTML = '✕';
        btn.style.position = 'absolute';
        btn.style.top = '-8px';
        btn.style.right = '-8px';
        btn.style.background = '#dc2626';
        btn.style.color = '#fff';
        btn.style.border = 'none';
        btn.style.borderRadius = '50%';
        btn.style.width = '24px';
        btn.style.height = '24px';
        btn.style.fontSize = '12px';
        btn.style.cursor = 'pointer';
        wrapper.appendChild(btn);
      }
      
      btn.onclick = function() {
        document.getElementById('featured_image').value = '';
        wrapper.outerHTML = originalFeaturedHTML;
        originalFeaturedHTML = null;
      };
    };
    reader.readAsDataURL(input.files[0]);
  }
}

// ─── AGENDA ───
const existingAgenda = {!! json_encode($blog->agenda_json ?? []) !!};

function addAgendaItem(time = '', title = '', desc = '') {
  const container = document.getElementById('agenda-container');
  const div = document.createElement('div');
  div.className = 'agenda-item';
  div.innerHTML = `
    <input type="time" class="agenda-time-input" value="${time}" placeholder="09:00">
    <div style="flex:1;display:flex;flex-direction:column;gap:8px;">
      <input type="text" class="agenda-title-input" placeholder="หัวข้อ เช่น เปิดงาน / ลงทะเบียน" value="${title}">
      <input type="text" class="agenda-desc-input" placeholder="คำอธิบายเพิ่มเติม (ไม่บังคับ)" value="${desc}">
    </div>
    <button type="button" class="btn-del-agenda" onclick="this.closest('.agenda-item').remove()">✕</button>
  `;
  container.appendChild(div);
}

existingAgenda.forEach(function(item) {
  addAgendaItem(item.time || '', item.title || '', item.desc || '');
});

// ─── FORM SUBMIT: collect agenda JSON and Quill content ───
document.getElementById('main-form').addEventListener('submit', function() {
  var agendaData = [];
  document.querySelectorAll('.agenda-item').forEach(function(row) {
    var timeEl  = row.querySelector('.agenda-time-input');
    var titleEl = row.querySelector('.agenda-title-input');
    var descEl  = row.querySelector('.agenda-desc-input');
    agendaData.push({
      time:  timeEl  ? timeEl.value  : '',
      title: titleEl ? titleEl.value : '',
      desc:  descEl  ? descEl.value  : ''
    });
  });
  document.getElementById('agenda_json_input').value = agendaData.length ? JSON.stringify(agendaData) : '';
  document.getElementById('hiddenContent').value = quill.root.innerHTML.replace(/  /g, ' &nbsp;');
});

// ─── FILE DROP ZONE LABEL & PREVIEW ───
document.querySelectorAll('.file-drop input[type=file]').forEach(function(input) {
  input.addEventListener('change', function() {
    const label = this.parentElement.querySelector('div:nth-of-type(1)');
    if (this.files.length > 0 && label) {
      label.textContent = this.files.length + ' ไฟล์ที่เลือก';
    }
    
    if (this.id === 'gallery_images') {
      const container = document.getElementById('gallery-preview-container');
      if (container) {
        container.innerHTML = '';
        Array.from(this.files).forEach((file, index) => {
          if (!file.type.startsWith('image/')) return;
          const reader = new FileReader();
          reader.onload = function(e) {
            const wrapper = document.createElement('div');
            wrapper.style.position = 'relative';
            wrapper.style.display = 'inline-block';
            
            const img = document.createElement('img');
            img.src = e.target.result;
            img.style.height = '70px';
            img.style.width = '70px';
            img.style.objectFit = 'cover';
            img.style.borderRadius = '8px';
            img.style.border = '1px solid #E5E7EB';
            
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.innerHTML = '✕';
            btn.style.position = 'absolute';
            btn.style.top = '-6px';
            btn.style.right = '-6px';
            btn.style.background = '#dc2626';
            btn.style.color = '#fff';
            btn.style.border = 'none';
            btn.style.borderRadius = '50%';
            btn.style.width = '20px';
            btn.style.height = '20px';
            btn.style.fontSize = '10px';
            btn.style.cursor = 'pointer';
            btn.style.lineHeight = '20px';
            btn.style.textAlign = 'center';
            
            btn.onclick = function() {
              wrapper.remove();
              const currentInput = document.getElementById('gallery_images');
              const newDt = new DataTransfer();
              Array.from(currentInput.files).forEach(f => {
                if (f !== file) newDt.items.add(f);
              });
              currentInput.files = newDt.files;
              
              const currentLabel = document.getElementById('gallery_images_label');
              if (currentLabel) {
                currentLabel.textContent = newDt.files.length > 0 ? newDt.files.length + ' ไฟล์ที่เลือก' : 'เลือกรูปภาพบรรยากาศ';
              }
            };

            wrapper.appendChild(img);
            wrapper.appendChild(btn);
            container.appendChild(wrapper);
          };
          reader.readAsDataURL(file);
        });
      }
    }
    if (this.id === 'resource_files') {
      const container = document.getElementById('resource-preview-container');
      if (container) {
        container.innerHTML = '';
        Array.from(this.files).forEach((file) => {
          const wrapper = document.createElement('div');
          wrapper.style.display = 'inline-flex';
          wrapper.style.alignItems = 'center';
          wrapper.style.gap = '6px';
          wrapper.style.padding = '6px 12px';
          wrapper.style.background = '#EEF2FF';
          wrapper.style.border = '1px solid #C7D2FE';
          wrapper.style.borderRadius = '8px';
          wrapper.style.fontSize = '12px';
          wrapper.style.color = '#4F46E5';
          
          const icon = document.createElement('span');
          icon.innerHTML = '<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M13 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V9z"/><polyline points="13 2 13 9 20 9"/></svg>';
          
          const text = document.createElement('span');
          text.textContent = file.name;
          text.style.maxWidth = '150px';
          text.style.overflow = 'hidden';
          text.style.textOverflow = 'ellipsis';
          text.style.whiteSpace = 'nowrap';
          
          const btn = document.createElement('button');
          btn.type = 'button';
          btn.innerHTML = '✕';
          btn.style.background = 'transparent';
          btn.style.border = 'none';
          btn.style.color = '#4F46E5';
          btn.style.cursor = 'pointer';
          btn.style.padding = '0 4px';
          btn.style.fontSize = '12px';
          btn.style.fontWeight = 'bold';
          
          btn.onclick = function() {
            wrapper.remove();
            const currentInput = document.getElementById('resource_files');
            const newDt = new DataTransfer();
            Array.from(currentInput.files).forEach(f => {
              if (f !== file) newDt.items.add(f);
            });
            currentInput.files = newDt.files;
            
            const currentLabel = document.querySelector('.file-drop #resource_files').parentElement.querySelector('div:nth-of-type(1)');
            if (currentLabel) {
              currentLabel.textContent = newDt.files.length > 0 ? newDt.files.length + ' ไฟล์ที่เลือก' : 'ลากไฟล์มาวางหรือคลิกเพื่อเลือก';
            }
          };

          wrapper.appendChild(icon);
          wrapper.appendChild(text);
          wrapper.appendChild(btn);
          container.appendChild(wrapper);
        });
      }
    }
  });

  // Sync Title to Slug and Google Preview
  document.querySelector('input[name="title"]').addEventListener('input', function() {
    const val = this.value;
    const slugInput = document.getElementById('slugInput');
    if (slugInput && !slugInput.dataset.manual) {
      slugInput.value = val.replace(/[^\u0E00-\u0E7Fa-zA-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');
      if (document.getElementById('gpSlug')) {
        document.getElementById('gpSlug').textContent = slugInput.value || 'slug';
      }
    }
    
    if(document.getElementById('metaTitle') && !document.getElementById('metaTitle').value && document.getElementById('gpTitle')) {
      document.getElementById('gpTitle').textContent = val || 'ชื่อกิจกรรมของคุณจะแสดงที่นี่';
    }
  });

  if (document.getElementById('slugInput')) {
    document.getElementById('slugInput').addEventListener('input', function() {
      this.dataset.manual = '1';
    });
  }

  if (document.getElementById('ogImageToggle')) {
    document.getElementById('ogImageToggle').addEventListener('change', function() {
      const fbImg = document.getElementById('fbPreviewImg');
      const fbPlaceholder = document.getElementById('fbPreviewPlaceholder');
      if(this.checked) {
        if (fbImg.src && fbImg.src !== window.location.href) {
          fbImg.style.display = 'block';
          fbPlaceholder.style.display = 'none';
        }
      } else {
        fbImg.style.display = 'none';
        fbPlaceholder.style.display = 'flex';
      }
    });
  }
});

function updateGooglePreview() {
  const mTitle = document.getElementById('metaTitle') ? document.getElementById('metaTitle').value : '';
  const mDesc = document.getElementById('metaDesc') ? document.getElementById('metaDesc').value : '';
  
  if (document.getElementById('metaTitleCount')) {
    document.getElementById('metaTitleCount').textContent = mTitle.length + '/60';
    document.getElementById('metaDescCount').textContent = mDesc.length + '/160';
  }
  
  if (document.getElementById('gpTitle')) {
    document.getElementById('gpTitle').textContent = mTitle || 'ชื่อกิจกรรมของคุณจะแสดงที่นี่';
  }
  if (document.getElementById('gpDesc')) {
    document.getElementById('gpDesc').textContent = mDesc || 'คำอธิบายกิจกรรมจะแสดงที่นี่เป็นข้อความตัวอย่างจาก Google Search...';
  }
}

function updateGooglePreviewEn() {
  const mTitle = document.getElementById('metaTitleEn') ? document.getElementById('metaTitleEn').value : '';
  const mDesc = document.getElementById('metaDescEn') ? document.getElementById('metaDescEn').value : '';
  
  if (document.getElementById('metaTitleCountEn')) {
    document.getElementById('metaTitleCountEn').textContent = mTitle.length + '/60';
    document.getElementById('metaDescCountEn').textContent = mDesc.length + '/160';
  }
}
</script>
@endsection
