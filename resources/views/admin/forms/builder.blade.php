@extends('layouts.admin')

@section('title', 'จัดการฟิลด์: ' . $form->name)
@section('page-title', 'ฟิลด์ในฟอร์ม: ' . $form->name)
@section('breadcrumb')
  <span>ตั้งค่าระบบ</span> <span>›</span> <a href="{{ route('custom.admin.forms.index') }}">แบบฟอร์มไดนามิก</a> <span>›</span> <span>จัดการฟิลด์</span>
@endsection

@section('content')
<div class="card">
  <div class="toolbar" style="justify-content: space-between; align-items: center; display: flex; flex-wrap: wrap; gap: 10px;">
    <div>
      <a href="{{ route('custom.admin.forms.index') }}" class="btn btn-secondary">
        <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 20px; height: 20px;"><path stroke-linecap="round" stroke-linejoin="round" d="M9 15L3 9m0 0l6-6M3 9h12a6 6 0 010 12h-3" /></svg>
        กลับ
      </a>
    </div>
    <button class="btn btn-primary" onclick="openFieldModal()" style="white-space: nowrap;">
      <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 20px; height: 20px;">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
      </svg>
      เพิ่มฟิลด์ใหม่
    </button>
  </div>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th style="width: 60px; text-align:center;">ลำดับ</th>
          <th>ป้ายกำกับ (Label)</th>
          <th>ชื่อตัวแปร (Name)</th>
          <th>ประเภท (Type)</th>
          <th>จำเป็น</th>
          <th style="width: 150px;">การดำเนินการ</th>
        </tr>
      </thead>
      <tbody>
        @forelse($form->customFields as $field)
        <tr>
          <td style="text-align:center;">{{ $field->order }}</td>
          <td><div class="td-title">{{ $field->label }}</div></td>
          <td><code>{{ $field->name }}</code></td>
          <td>
            <span style="display:inline-block; padding: 2px 8px; border-radius: 4px; font-size: 12px; background: rgba(var(--primary-rgb), 0.1); color: var(--primary);">
              {{ strtoupper($field->type) }}
            </span>
          </td>
          <td>
            @if($field->is_required)
              <span style="color:var(--success);">ใช่</span>
            @else
              <span style="color:var(--text-sub);">ไม่</span>
            @endif
          </td>
          <td>
            <div class="row-actions">
              <button type="button" class="action-icon-btn edit" onclick="editField({{ $field->toJson() }})" title="แก้ไข">
                <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" /></svg>
              </button>
              <form action="{{ route('custom.admin.forms.custom-fields.destroy', [$form->id, $field->id]) }}" method="POST" onsubmit="return confirm('ยืนยันการลบฟิลด์นี้?');" style="margin:0;">
                @csrf
                @method('DELETE')
                <button type="submit" class="action-icon-btn delete" title="ลบ">
                  <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" /></svg>
                </button>
              </form>
            </div>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="6" style="text-align:center; padding: 40px; color: var(--text-sub);">ยังไม่มีฟิลด์ในฟอร์มนี้</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

{{-- MODAL --}}
<div id="fieldModalOverlay" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:998;" onclick="closeFieldModal()"></div>
<div id="fieldModal" class="card fade-in" style="display:none; position:fixed; inset:0; margin:auto; height:fit-content; width:100%; max-width:800px; z-index:999; max-height:90vh; overflow-y:auto;">
  <div class="card-header">
    <div class="card-title" id="modalTitle">เพิ่มฟิลด์ใหม่</div>
    <button onclick="closeFieldModal()" style="color:var(--text-sub);"><svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:20px; height:20px;"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg></button>
  </div>
  <form id="fieldForm" method="POST" action="{{ route('custom.admin.forms.custom-fields.store', $form->id) }}">
    @csrf
    <input type="hidden" name="_method" id="formMethod" value="POST">
    <div class="card-body">
      <div class="form-grid">
        <div class="form-group">
          <label>ป้ายกำกับ (Label) *</label>
          <input type="text" name="label" id="label" class="form-control" required placeholder="เช่น อายุ, รูปแบบการติดต่อ">
        </div>
        <div class="form-group">
          <label>ชื่อตัวแปร (Name) *</label>
          <input type="text" name="name" id="name" class="form-control" required placeholder="เช่น age, contact_type">
        </div>
        <div class="form-group">
          <label>ประเภท (Type) *</label>
          <select name="type" id="type" class="form-control" required onchange="handleTypeChange()">
            <option value="text">ข้อความสั้น (Text)</option>
            <option value="email">อีเมล (Email)</option>
            <option value="tel">เบอร์โทรศัพท์ (Tel)</option>
            <option value="textarea">ข้อความยาว (Textarea)</option>
            <option value="select">ตัวเลือก (Select / Dropdown)</option>
            <option value="checkbox">ตัวเลือกหลายอัน (Checkbox)</option>
            <option value="radio">ตัวเลือกอันเดียว (Radio)</option>
            <option value="date">วันที่ (Date)</option>
            <option value="html_script">โค้ด HTML / Script</option>
          </select>
        </div>
        <div class="form-group">
          <label>ลำดับ (Order)</label>
          <input type="number" name="order" id="order" class="form-control" value="0">
        </div>
        
        <div class="form-group full" id="optionsGroup" style="display:none;">
          <label id="optionsLabel">ตัวเลือก (Options)</label>
          <div style="font-size: 12px; color: var(--text-sub); margin-bottom: 8px;" id="optionsHelper">ใส่ตัวเลือกคั่นด้วยเครื่องหมายจุลภาค (,) เช่น: ตัวเลือกที่ 1,ตัวเลือกที่ 2</div>
          <textarea name="options" id="options" class="form-control" style="min-height:100px; font-family: monospace;"></textarea>
        </div>

        <div class="form-group full" id="previewGroup" style="display:none; margin-top: 10px;">
          <label>แสดงตัวอย่าง (Preview)</label>
          <div id="htmlPreview" style="border: 1px solid var(--border); padding: 15px; border-radius: 6px; background: #fff; min-height: 50px;">
            <!-- Live Preview -->
          </div>
        </div>

        <div class="form-group full" style="display: flex; align-items: center; gap: 8px;">
          <input type="checkbox" name="is_required" id="is_required" value="1">
          <label for="is_required" style="margin: 0;">จำเป็นต้องกรอก (Required)</label>
        </div>
      </div>
      <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:24px;">
        <button type="button" class="btn btn-secondary" onclick="closeFieldModal()">ยกเลิก</button>
        <button type="submit" class="btn btn-primary" id="btnSubmit">บันทึก</button>
      </div>
    </div>
  </form>
</div>
@endsection

@section('scripts')
<script>
function handleTypeChange() {
  const type = document.getElementById('type').value;
  const optionsGroup = document.getElementById('optionsGroup');
  const previewGroup = document.getElementById('previewGroup');
  const optionsLabel = document.getElementById('optionsLabel');
  const optionsHelper = document.getElementById('optionsHelper');
  
  if (type === 'select' || type === 'checkbox' || type === 'radio') {
    optionsGroup.style.display = 'block';
    previewGroup.style.display = 'none';
    optionsLabel.innerText = 'ตัวเลือก (Options)';
    optionsHelper.innerText = 'ใส่ตัวเลือกคั่นด้วยเครื่องหมายจุลภาค (,) เช่น: ชาย,หญิง,ไม่ระบุ';
  } else if (type === 'html_script') {
    optionsGroup.style.display = 'block';
    previewGroup.style.display = 'block';
    optionsLabel.innerText = 'โค้ด HTML / Script';
    optionsHelper.innerText = 'ใส่โค้ด HTML, CSS, JS ได้เลยที่นี่';
    updatePreview();
  } else {
    optionsGroup.style.display = 'none';
    previewGroup.style.display = 'none';
  }
}

document.getElementById('options').addEventListener('input', function() {
  if (document.getElementById('type').value === 'html_script') {
    updatePreview();
  }
});

function updatePreview() {
  const code = document.getElementById('options').value;
  // Use shadow DOM or iframe for safe preview if needed, but for simplicity we inject it directly
  // Note: Scripts might not execute instantly if injected via innerHTML, but HTML/CSS works fine.
  const preview = document.getElementById('htmlPreview');
  preview.innerHTML = code;
  
  // To execute scripts dynamically
  Array.from(preview.querySelectorAll("script")).forEach(oldScript => {
    const newScript = document.createElement("script");
    Array.from(oldScript.attributes).forEach(attr => newScript.setAttribute(attr.name, attr.value));
    newScript.appendChild(document.createTextNode(oldScript.innerHTML));
    oldScript.parentNode.replaceChild(newScript, oldScript);
  });
}

function openFieldModal() {
  document.getElementById('fieldModalOverlay').style.display = 'block';
  document.getElementById('fieldModal').style.display = 'block';
  document.getElementById('fieldForm').reset();
  document.getElementById('formMethod').value = 'POST';
  document.getElementById('fieldForm').action = '{{ route("custom.admin.forms.custom-fields.store", $form->id) }}';
  document.getElementById('modalTitle').innerText = 'เพิ่มฟิลด์ใหม่';
  document.getElementById('btnSubmit').innerText = 'บันทึก';
  handleTypeChange();
}

function closeFieldModal() {
  document.getElementById('fieldModalOverlay').style.display = 'none';
  document.getElementById('fieldModal').style.display = 'none';
}

function editField(field) {
  openFieldModal();
  document.getElementById('formMethod').value = 'PUT';
  document.getElementById('fieldForm').action = '/myadmin/forms/{{ $form->id }}/custom-fields/' + field.id;
  document.getElementById('modalTitle').innerText = 'แก้ไขฟิลด์';
  
  document.getElementById('label').value = field.label || '';
  document.getElementById('name').value = field.name || '';
  document.getElementById('type').value = field.type || 'text';
  document.getElementById('options').value = field.options || '';
  document.getElementById('order').value = field.order || 0;
  document.getElementById('is_required').checked = field.is_required ? true : false;
  
  handleTypeChange();
}
</script>
@endsection
