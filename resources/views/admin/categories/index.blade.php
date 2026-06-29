@extends('layouts.admin')

@section('title', 'จัดการหมวดหมู่')
@section('page-title', 'หมวดหมู่บทความ')
@section('breadcrumb')
  <span>บทความ</span> <span>›</span> <span>หมวดหมู่</span>
@endsection

@section('content')
<div class="card">
  <div class="toolbar" style="justify-content: space-between; align-items: center; display: flex; flex-wrap: wrap; gap: 10px;">
    <form action="{{ route('custom.admin.categories.index') }}" method="GET" style="display: flex; gap: 10px; flex: 1;">
      <div class="search-box">
        <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
        </svg>
        <input type="text" name="search" placeholder="ค้นหาหมวดหมู่ หรือ slug..." value="{{ request('search') }}">
      </div>
      <button type="submit" style="display:none"></button>
    </form>
    <button class="btn btn-primary" onclick="openCategoryModal()" style="white-space: nowrap;">
      <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 20px; height: 20px;">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
      </svg>
      เพิ่มหมวดหมู่ใหม่
    </button>
  </div>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>ชื่อหมวดหมู่</th>
          <th>SLUG</th>
          <th>จำนวนบทความ</th>
          <th>อัปเดตล่าสุด</th>
          <th style="width: 100px;">การดำเนินการ</th>
        </tr>
      </thead>
      <tbody>
        @forelse($categories as $category)
        <tr>
          <td>
            <div class="td-title">{{ $category->name_th }} <span style="color:var(--text-sub); font-weight:400;">({{ $category->name_en }})</span></div>
            <div class="td-sub">{{ Str::limit($category->description_th, 60) }}</div>
            <div style="font-size:11px; margin-top:4px; padding:2px 6px; background:{{ $category->bg_color ?? 'var(--g100)' }}; border-radius:4px; display:inline-block; color:{{ $category->text_color ?? 'var(--text-muted)' }};">
              Type: {{ $category->type }}
            </div>
          </td>
          <td>
            <code>{{ $category->slug }}</code>
          </td>
          <td>
            <div style="display:flex; align-items:center; gap:4px; font-size:12px; color:var(--text-sub);">
              <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:14px; height:14px;">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
              </svg>
              0 บทความ
            </div>
          </td>
          <td>
            <div class="td-sub">{{ $category->updated_at->format('d M Y H:i') }}</div>
          </td>
          <td>
            <div class="row-actions">
              <button type="button" class="action-icon-btn edit" onclick="editCategory({{ $category->toJson() }})" title="แก้ไข">
                <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" /></svg>
              </button>
              <form action="{{ route('custom.admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('ยืนยันการลบหมวดหมู่นี้?');" style="margin:0;">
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
          <td colspan="5" style="text-align:center; padding: 40px; color: var(--text-sub);">ไม่พบข้อมูลหมวดหมู่</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($categories->hasPages())
    <div style="padding: 16px 20px; border-top: 1px solid var(--border);">
      {{ $categories->links() }}
    </div>
  @endif
</div>

{{-- MODAL --}}
<div id="categoryModalOverlay" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:998;" onclick="closeCategoryModal()"></div>
<div id="categoryModal" class="card fade-in" style="display:none; position:fixed; inset:0; margin:auto; height:fit-content; width:100%; max-width:600px; z-index:999; max-height:90vh; overflow-y:auto;">
  <div class="card-header">
    <div class="card-title" id="modalTitle">สร้างหมวดหมู่ใหม่</div>
    <button onclick="closeCategoryModal()" style="color:var(--text-sub);"><svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:20px; height:20px;"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg></button>
  </div>
  <form id="categoryForm" method="POST" action="{{ route('custom.admin.categories.store') }}">
    @csrf
    <input type="hidden" name="_method" id="formMethod" value="POST">
    <div class="card-body">
      <div class="form-grid">
        <div class="form-group">
          <label>ชื่อ (TH) *</label>
          <input type="text" name="name_th" id="name_th" class="form-control" required onkeyup="generateSlug()">
        </div>
        <div class="form-group">
          <label>ชื่อ (EN)</label>
          <input type="text" name="name_en" id="name_en" class="form-control" onkeyup="generateSlug()">
        </div>
        <div class="form-group full">
          <label>Slug *</label>
          <input type="text" name="slug" id="slug" class="form-control" placeholder="auto-generated-slug" required>
        </div>
        <div class="form-group full">
          <label>ประเภท (Type) *</label>
          <select name="type" id="type" class="form-control" required>
            <option value="article">บทความ (Article)</option>
            <option value="activity">กิจกรรม</option>
            <option value="news">ข่าวสาร (News)</option>
            <option value="content">เนื้อหาทั่วไป (Content)</option>
          </select>
        </div>
        <div class="form-group">
          <label>คำอธิบาย (TH)</label>
          <textarea name="description_th" id="description_th" class="form-control" style="min-height:80px;"></textarea>
        </div>
        <div class="form-group">
          <label>Description (EN)</label>
          <textarea name="description_en" id="description_en" class="form-control" style="min-height:80px;"></textarea>
        </div>
        <div class="form-group">
          <label>สีพื้นหลัง (Background Color)</label>
          <input type="color" name="bg_color" id="bg_color" class="form-control" style="height: 40px; padding: 2px;" value="#E5E7EB">
        </div>
        <div class="form-group">
          <label>สีตัวอักษร (Text Color)</label>
          <input type="color" name="text_color" id="text_color" class="form-control" style="height: 40px; padding: 2px;" value="#4B5563">
        </div>
      </div>
      <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:24px;">
        <button type="button" class="btn btn-secondary" onclick="closeCategoryModal()">ยกเลิก</button>
        <button type="submit" class="btn btn-primary" id="btnSubmit">สร้าง</button>
      </div>
    </div>
  </form>
</div>
@endsection

@section('scripts')
<script>
function openCategoryModal() {
  document.getElementById('categoryModalOverlay').style.display = 'block';
  document.getElementById('categoryModal').style.display = 'block';
  document.getElementById('categoryForm').reset();
  document.getElementById('formMethod').value = 'POST';
  document.getElementById('categoryForm').action = '{{ route("custom.admin.categories.store") }}';
  document.getElementById('modalTitle').innerText = 'สร้างหมวดหมู่ใหม่';
  document.getElementById('btnSubmit').innerText = 'สร้าง';
}

function closeCategoryModal() {
  document.getElementById('categoryModalOverlay').style.display = 'none';
  document.getElementById('categoryModal').style.display = 'none';
}

function editCategory(category) {
  openCategoryModal();
  document.getElementById('formMethod').value = 'PUT';
  document.getElementById('categoryForm').action = '/myadmin/categories/' + category.id;
  document.getElementById('modalTitle').innerText = 'แก้ไขหมวดหมู่';
  document.getElementById('btnSubmit').innerText = 'บันทึกการแก้ไข';
  
  document.getElementById('name_th').value = category.name_th || '';
  document.getElementById('name_en').value = category.name_en || '';
  document.getElementById('slug').value = category.slug || '';
  document.getElementById('type').value = category.type || 'content';
  document.getElementById('description_th').value = category.description_th || '';
  document.getElementById('description_en').value = category.description_en || '';
  document.getElementById('bg_color').value = category.bg_color || '#E5E7EB';
  document.getElementById('text_color').value = category.text_color || '#4B5563';
}

function generateSlug() {
  if (document.getElementById('formMethod').value === 'PUT') return; // Do not auto-gen on edit unless empty
  let text = document.getElementById('name_th').value;
  let en = document.getElementById('name_en').value;
  if (en) text += '-' + en;
  
  let slug = text.toLowerCase()
    .replace(/[^\w\u0E00-\u0E7F\s-]/g, '')
    .replace(/[\s_-]+/g, '-')
    .replace(/^-+|-+$/g, '');
  document.getElementById('slug').value = slug;
}
</script>
@endsection
