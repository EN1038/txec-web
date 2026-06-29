@extends('layouts.admin')

@section('title', 'จัดการแบบฟอร์มไดนามิก')
@section('page-title', 'แบบฟอร์มไดนามิก')
@section('breadcrumb')
  <span>ตั้งค่าระบบ</span> <span>›</span> <span>แบบฟอร์มไดนามิก</span>
@endsection

@section('content')
<div class="card">
  <div class="toolbar" style="justify-content: space-between; align-items: center; display: flex; flex-wrap: wrap; gap: 10px;">
    <form action="{{ route('custom.admin.forms.index') }}" method="GET" style="display: flex; gap: 10px; flex: 1;">
      <div class="search-box">
        <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
        </svg>
        <input type="text" name="search" placeholder="ค้นหาชื่อฟอร์ม..." value="{{ request('search') }}">
      </div>
      <button type="submit" style="display:none"></button>
    </form>
    <button class="btn btn-primary" onclick="openFormModal()" style="white-space: nowrap;">
      <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 20px; height: 20px;">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
      </svg>
      สร้างฟอร์มใหม่
    </button>
  </div>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>ชื่อฟอร์ม</th>
          <th>คำอธิบาย</th>
          <th>อัปเดตล่าสุด</th>
          <th style="width: 150px;">การดำเนินการ</th>
        </tr>
      </thead>
      <tbody>
        @forelse($forms as $form)
        <tr>
          <td>
            <div class="td-title">{{ $form->name }}</div>
          </td>
          <td>
            <div class="td-sub">{{ Str::limit($form->description, 60) }}</div>
          </td>
          <td>
            <div class="td-sub">{{ $form->updated_at->format('d M Y H:i') }}</div>
          </td>
          <td>
            <div class="row-actions">
              <a href="{{ route('custom.admin.forms.builder', $form->id) }}" class="action-icon-btn" title="จัดการฟิลด์ (Builder)" style="color:var(--primary); background:rgba(var(--primary-rgb),0.1);">
                <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 011.875 1.875v11.25a1.875 1.875 0 01-1.875 1.875H5.625a1.875 1.875 0 01-1.875-1.875V6.375a1.875 1.875 0 011.875-1.875z" /></svg>
              </a>
              <button type="button" class="action-icon-btn edit" onclick="editForm({{ $form->toJson() }})" title="แก้ไข">
                <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" /></svg>
              </button>
              <form action="{{ route('custom.admin.forms.destroy', $form->id) }}" method="POST" onsubmit="return confirm('ยืนยันการลบฟอร์มนี้? (ข้อมูลฟิลด์ที่เกี่ยวข้องจะถูกลบทั้งหมด)');" style="margin:0;">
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
          <td colspan="4" style="text-align:center; padding: 40px; color: var(--text-sub);">ไม่พบข้อมูลฟอร์ม</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($forms->hasPages())
    <div style="padding: 16px 20px; border-top: 1px solid var(--border);">
      {{ $forms->links() }}
    </div>
  @endif
</div>

{{-- MODAL --}}
<div id="formModalOverlay" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:998;" onclick="closeFormModal()"></div>
<div id="formModal" class="card fade-in" style="display:none; position:fixed; inset:0; margin:auto; height:fit-content; width:100%; max-width:600px; z-index:999; max-height:90vh; overflow-y:auto;">
  <div class="card-header">
    <div class="card-title" id="modalTitle">สร้างฟอร์มใหม่</div>
    <button onclick="closeFormModal()" style="color:var(--text-sub);"><svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:20px; height:20px;"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg></button>
  </div>
  <form id="formAdminForm" method="POST" action="{{ route('custom.admin.forms.store') }}">
    @csrf
    <input type="hidden" name="_method" id="formMethod" value="POST">
    <div class="card-body">
      <div class="form-grid">
        <div class="form-group full">
          <label>ชื่อฟอร์ม *</label>
          <input type="text" name="name" id="name" class="form-control" required placeholder="เช่น ฟอร์มสมัครสมาชิกเริ่มต้น">
        </div>
        <div class="form-group full">
          <label>คำอธิบาย</label>
          <textarea name="description" id="description" class="form-control" style="min-height:80px;" placeholder="อธิบายการใช้งานของฟอร์มนี้..."></textarea>
        </div>
      </div>
      <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:24px;">
        <button type="button" class="btn btn-secondary" onclick="closeFormModal()">ยกเลิก</button>
        <button type="submit" class="btn btn-primary" id="btnSubmit">บันทึก</button>
      </div>
    </div>
  </form>
</div>
@endsection

@section('scripts')
<script>
function openFormModal() {
  document.getElementById('formModalOverlay').style.display = 'block';
  document.getElementById('formModal').style.display = 'block';
  document.getElementById('formAdminForm').reset();
  document.getElementById('formMethod').value = 'POST';
  document.getElementById('formAdminForm').action = '{{ route("custom.admin.forms.store") }}';
  document.getElementById('modalTitle').innerText = 'สร้างฟอร์มใหม่';
  document.getElementById('btnSubmit').innerText = 'บันทึก';
}

function closeFormModal() {
  document.getElementById('formModalOverlay').style.display = 'none';
  document.getElementById('formModal').style.display = 'none';
}

function editForm(form) {
  openFormModal();
  document.getElementById('formMethod').value = 'PUT';
  document.getElementById('formAdminForm').action = '/myadmin/forms/' + form.id;
  document.getElementById('modalTitle').innerText = 'แก้ไขฟอร์ม';
  document.getElementById('name').value = form.name || '';
  document.getElementById('description').value = form.description || '';
}
</script>
@endsection
