@extends('layouts.admin')

@section('title', 'จัดการแท็ก')
@section('page-title', 'จัดการแท็ก')
@section('breadcrumb')
  <span>บทความ</span> <span>›</span> <span>แท็ก</span>
@endsection

@section('content')
<div class="card">
  <div class="toolbar" style="justify-content: space-between; align-items: center; display: flex; flex-wrap: wrap; gap: 10px;">
    <form action="{{ route('custom.admin.tags.index') }}" method="GET" style="display: flex; gap: 10px; flex: 1; flex-wrap: wrap;">
      <div class="search-box">
        <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
        </svg>
        <input type="text" name="search" placeholder="ค้นหาชื่อแท็ก หรือ slug..." value="{{ request('search') }}">
      </div>
      
      <select name="type" class="form-control" style="width: 150px;" onchange="this.form.submit()">
        <option value="all">ทุกประเภท</option>
        <option value="content" {{ request('type') == 'content' ? 'selected' : '' }}>Content</option>
        <option value="blog" {{ request('type') == 'blog' ? 'selected' : '' }}>Blog</option>
        <option value="article" {{ request('type') == 'article' ? 'selected' : '' }}>Article</option>
      </select>

      <select name="status" class="form-control" style="width: 150px;" onchange="this.form.submit()">
        <option value="all">ทุกสถานะ</option>
        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>เปิดใช้งาน</option>
        <option value="archived" {{ request('status') == 'archived' ? 'selected' : '' }}>ซ่อน/Archived</option>
      </select>
      <button type="submit" style="display:none"></button>
    </form>
    <button class="btn btn-primary" onclick="openTagModal()" style="white-space: nowrap;">
      <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 20px; height: 20px;">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
      </svg>
      สร้างแท็กใหม่
    </button>
  </div>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th style="width: 40px;"></th>
          <th>แท็ก</th>
          <th>ประเภท</th>
          <th>แท็กแม่</th>
          <th>บทความ</th>
          <th>สถานะ</th>
          <th>แก้ไขล่าสุด</th>
          <th style="width: 100px;">จัดการ</th>
        </tr>
      </thead>
      <tbody>
        @forelse($tags as $tag)
        <tr>
          <td>
            <div style="width:20px; height:20px; border-radius:50%; background:{{ $tag->color ?: 'var(--blue-500)' }}; margin: 0 auto; opacity: 0.8;"></div>
          </td>
          <td>
            <div class="td-title">{{ $tag->name_th }} <span style="color:var(--text-sub); font-weight:400;">({{ $tag->name_en }})</span></div>
            <div style="font-size:11px; margin-top:4px; padding:2px 6px; background:var(--g100); border-radius:4px; display:inline-block; color:var(--text-muted);">
              Type: {{ $tag->type }}
            </div>
          </td>
          <td>
            <span class="badge" style="background:var(--blue-100); color:var(--blue-700)">{{ ucfirst($tag->type) }}</span>
          </td>
          <td>{{ $tag->parent ? $tag->parent->name_th : '—' }}</td>
          <td>
            <div style="display:flex; align-items:center; gap:4px; font-size:12px; color:var(--text-sub);">
              <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:14px; height:14px;">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
              </svg>
              0
            </div>
          </td>
          <td>
            @if($tag->status == 'active')
              <span class="badge badge-published">Active</span>
            @else
              <span class="badge badge-archived">Archived</span>
            @endif
          </td>
          <td>
            <div class="td-sub">{{ $tag->updated_at->diffForHumans() }}</div>
          </td>
          <td>
            <div class="row-actions">
              <button type="button" class="action-icon-btn edit" onclick="editTag({{ $tag->toJson() }})" title="แก้ไข">
                <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" /></svg>
              </button>
              <form action="{{ route('custom.admin.tags.destroy', $tag->id) }}" method="POST" onsubmit="return confirm('ยืนยันการลบแท็กนี้?');" style="margin:0;">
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
          <td colspan="8" style="text-align:center; padding: 40px; color: var(--text-sub);">ไม่พบข้อมูลแท็ก</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($tags->hasPages())
    <div style="padding: 16px 20px; border-top: 1px solid var(--border);">
      {{ $tags->links() }}
    </div>
  @endif
</div>

{{-- MODAL --}}
<div id="tagModalOverlay" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:998;" onclick="closeTagModal()"></div>
<div id="tagModal" class="card fade-in" style="display:none; position:fixed; inset:0; margin:auto; height:fit-content; width:100%; max-width:600px; z-index:999; max-height:90vh; overflow-y:auto;">
  <div class="card-header">
    <div class="card-title" id="modalTitle">สร้างแท็กใหม่</div>
    <button onclick="closeTagModal()" style="color:var(--text-sub);"><svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:20px; height:20px;"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg></button>
  </div>
  <form id="tagForm" method="POST" action="{{ route('custom.admin.tags.store') }}">
    @csrf
    <input type="hidden" name="_method" id="formMethod" value="POST">
    <div class="card-body">
      <div class="form-grid">
        <div class="form-group">
          <label>ชื่อแท็ก (TH) *</label>
          <input type="text" name="name_th" id="name_th" class="form-control" required onkeyup="generateSlug()">
        </div>
        <div class="form-group">
          <label>ชื่อแท็ก (EN)</label>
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
          <div class="form-hint">ระบบจะสร้าง Slug อัตโนมัติหากปล่อยว่าง</div>
        </div>
        <div class="form-group full">
          <label>สี (รูปแบบการแสดงผล)</label>
          <input type="color" name="color" id="color" class="form-control" style="height:40px; padding:2px;">
        </div>
        <div class="form-group">
          <label>สถานะ</label>
          <select name="status" id="status" class="form-control">
            <option value="active">Active</option>
            <option value="archived">Archived</option>
          </select>
        </div>
        <div class="form-group full">
          <label>แท็กแม่ (Parent Tag)</label>
          <select name="parent_id" id="parent_id" class="form-control">
            <option value="">ไม่มี (Top-level)</option>
            @foreach($parentTags as $pt)
              <option value="{{ $pt->id }}">{{ $pt->name_th }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group full">
          <hr style="border:0; border-top:1px dashed var(--border); margin:10px 0;">
          <label>ตั้งค่าเพิ่มเติม (เช่น SEO)</label>
          <div style="display:flex; flex-direction:column; gap:12px; margin-top:8px;">
            <input type="text" name="seo_title" id="seo_title" class="form-control" placeholder="SEO Title">
            <textarea name="seo_description" id="seo_description" class="form-control" placeholder="SEO Description" style="min-height:60px;"></textarea>
            <input type="text" name="seo_keywords" id="seo_keywords" class="form-control" placeholder="SEO Keywords (comma separated)">
          </div>
        </div>
      </div>
      <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:24px;">
        <button type="button" class="btn btn-secondary" onclick="closeTagModal()">ยกเลิก</button>
        <button type="submit" class="btn btn-primary" id="btnSubmit">สร้างแท็ก</button>
      </div>
    </div>
  </form>
</div>
@endsection

@section('scripts')
<script>
function openTagModal() {
  document.getElementById('tagModalOverlay').style.display = 'block';
  document.getElementById('tagModal').style.display = 'block';
  document.getElementById('tagForm').reset();
  document.getElementById('formMethod').value = 'POST';
  document.getElementById('tagForm').action = '{{ route("custom.admin.tags.store") }}';
  document.getElementById('modalTitle').innerText = 'สร้างแท็กใหม่';
  document.getElementById('btnSubmit').innerText = 'สร้างแท็ก';
}

function closeTagModal() {
  document.getElementById('tagModalOverlay').style.display = 'none';
  document.getElementById('tagModal').style.display = 'none';
}

function editTag(tag) {
  openTagModal();
  document.getElementById('formMethod').value = 'PUT';
  document.getElementById('tagForm').action = '/myadmin/tags/' + tag.id;
  document.getElementById('modalTitle').innerText = 'แก้ไขแท็ก';
  document.getElementById('btnSubmit').innerText = 'บันทึกการแก้ไข';
  
  document.getElementById('name_th').value = tag.name_th || '';
  document.getElementById('name_en').value = tag.name_en || '';
  document.getElementById('slug').value = tag.slug || '';
  document.getElementById('color').value = tag.color || '#3b82f6';
  document.getElementById('type').value = tag.type || 'content';
  document.getElementById('status').value = tag.status || 'active';
  document.getElementById('parent_id').value = tag.parent_id || '';
  document.getElementById('seo_title').value = tag.seo_title || '';
  document.getElementById('seo_description').value = tag.seo_description || '';
  document.getElementById('seo_keywords').value = tag.seo_keywords || '';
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
