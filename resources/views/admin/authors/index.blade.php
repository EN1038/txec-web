@extends('layouts.admin')

@section('title', 'ผู้เขียน')

@section('breadcrumb')
  <span>ผู้เขียน</span>
@endsection

@section('content')
<div class="card fade-in">
  <div class="card-body">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 20px;">
      <h2 style="font-size:18px; font-weight:600; color:var(--text-main); margin:0;">
        รายชื่อผู้เขียนทั้งหมด
      </h2>
      <div style="display:flex; gap:12px; align-items:center;">
        <form method="GET" action="{{ route('custom.admin.authors.index') }}" style="display:flex; gap:8px; margin:0;">
          <input type="text" name="search" class="form-control" placeholder="ค้นหาชื่อ..." value="{{ request('search') }}">
          <button type="submit" class="btn btn-outline">ค้นหา</button>
        </form>
        <button type="button" onclick="openAuthorModal()" class="btn btn-primary" style="display:flex;align-items:center;gap:6px;">
          <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
          </svg>
          <span>เพิ่มผู้เขียนใหม่</span>
        </button>
      </div>
    </div>

    <div class="table-responsive">
      <table class="table">
        <thead>
          <tr>
            <th>ID</th>
            <th>ชื่อผู้เขียน</th>
            <th>ลิงก์ (URL)</th>
            <th>สถานะ</th>
            <th width="120">จัดการ</th>
          </tr>
        </thead>
        <tbody>
          @forelse($authors as $author)
            <tr>
              <td>{{ $author->id }}</td>
              <td><strong>{{ $author->name }}</strong></td>
              <td>
                @if($author->link)
                  <a href="{{ $author->link }}" target="_blank" style="color:var(--primary); text-decoration:underline;">{{ $author->link }}</a>
                @else
                  <span style="color:#9ca3af;">- ไม่มีลิงก์ -</span>
                @endif
              </td>
              <td>
                @if($author->is_active)
                  <span class="badge badge-success">เปิดใช้งาน</span>
                @else
                  <span class="badge badge-danger">ปิดใช้งาน</span>
                @endif
              </td>
              <td>
                <div style="display:flex;gap:8px;">
                  <button type="button" class="btn btn-sm btn-outline" title="แก้ไข" onclick="openAuthorModal({{ $author->id }}, '{{ addslashes($author->name) }}', '{{ addslashes($author->link ?? '') }}', {{ $author->is_active ? 'true' : 'false' }})">
                    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                  </button>
                  <form action="{{ route('custom.admin.authors.destroy', $author->id) }}" method="POST" onsubmit="return confirm('ยืนยันการลบผู้เขียนนี้?');" style="margin:0;">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-sm" style="background:#fee2e2;color:#ef4444;border:none;" title="ลบ">
                      <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                      </svg>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" style="text-align:center; padding: 40px; color: #6b7280;">ไม่พบข้อมูลผู้เขียน</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if($authors->hasPages())
      <div style="margin-top:20px;">
        {{ $authors->links() }}
      </div>
    @endif
  </div>
</div>

<!-- Modal -->
<div id="authorModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:9999; align-items:center; justify-content:center;">
  <div class="card" style="width: 100%; max-width: 500px; margin: 20px; animation: modalFadeIn 0.2s ease-out;">
    <div class="card-body">
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <h2 id="modalTitle" style="font-size:18px; font-weight:600; margin:0;">เพิ่มผู้เขียนใหม่</h2>
        <button type="button" onclick="closeAuthorModal()" style="background:none; border:none; cursor:pointer; color:#6b7280;">
          <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
      </div>
      
      <form id="authorForm" action="{{ route('custom.admin.authors.store') }}" method="POST">
        @csrf
        <div id="methodPut"></div>

        <div class="form-group" style="margin-bottom:16px;">
          <label class="form-label">ชื่อผู้เขียน <span style="color:red">*</span></label>
          <input type="text" id="authorName" name="name" class="form-control" required>
        </div>

        <div class="form-group" style="margin-bottom:16px;">
          <label class="form-label">ลิงก์ URL (ถ้ามี)</label>
          <input type="url" id="authorLink" name="link" class="form-control" placeholder="https://example.com/profile">
        </div>

        <div class="form-group" style="margin-bottom:24px;">
          <label class="form-label" style="display:flex; align-items:center; gap:8px; cursor:pointer;">
            <input type="checkbox" id="authorActive" name="is_active" value="1" checked style="width:18px; height:18px;">
            <span>เปิดใช้งาน (Active)</span>
          </label>
        </div>

        <div style="display:flex; justify-content:flex-end; gap:12px;">
          <button type="button" onclick="closeAuthorModal()" class="btn btn-outline">ยกเลิก</button>
          <button type="submit" class="btn btn-primary">บันทึกข้อมูล</button>
        </div>
      </form>
    </div>
  </div>
</div>

<style>
  @keyframes modalFadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
  }
</style>

<script>
  function openAuthorModal(id = null, name = '', link = '', isActive = true) {
    const modal = document.getElementById('authorModal');
    const form = document.getElementById('authorForm');
    const methodPut = document.getElementById('methodPut');
    const title = document.getElementById('modalTitle');
    
    if (id) {
      title.textContent = 'แก้ไขผู้เขียน';
      form.action = `/myadmin/authors/${id}`; // Using standard path
      methodPut.innerHTML = '@method("PUT")';
    } else {
      title.textContent = 'เพิ่มผู้เขียนใหม่';
      form.action = '{{ route("custom.admin.authors.store") }}';
      methodPut.innerHTML = '';
    }
    
    document.getElementById('authorName').value = name;
    document.getElementById('authorLink').value = link;
    document.getElementById('authorActive').checked = isActive;
    
    modal.style.display = 'flex';
  }
  
  function closeAuthorModal() {
    document.getElementById('authorModal').style.display = 'none';
  }

  // Close modal when clicking outside
  document.getElementById('authorModal').addEventListener('click', function(e) {
    if (e.target === this) {
      closeAuthorModal();
    }
  });
</script>
@endsection
