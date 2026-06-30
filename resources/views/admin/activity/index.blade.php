@extends('layouts.admin')
@section('title', 'กิจกรรมทั้งหมด')
@section('page-title', 'กิจกรรม')
@section('breadcrumb') กิจกรรมทั้งหมด @endsection

@section('content')
<div class="card">
  <div class="toolbar" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px; padding: 20px;">
    
    <!-- Title -->
    <div style="font-size: 16px; font-weight: 700; color: var(--blue-900); display: flex; align-items: center; gap: 8px;">
      กิจกรรม
      <span style="font-size: 12px; font-weight: 500; color: var(--text-sub); background: var(--bg-main); padding: 4px 10px; border-radius: 20px;">{{ $blogs->total() }} รายการ</span>
    </div>

    <!-- Filters & Actions -->
    <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
      
      <div class="search-box">
        <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="color:#9ca3af"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
        <input type="text" placeholder="ค้นหากิจกรรม..." id="searchInput" oninput="applyFilters('blogTable')">
      </div>
      
      <select id="statusFilter" class="form-control" style="width:auto; min-width: 120px; background-color: #fff;" onchange="applyFilters('blogTable')">
        <option value="">ทุกสถานะ</option>
        <option value="published">เผยแพร่</option>
        <option value="draft">ฉบับร่าง</option>
        <option value="archived">เก็บถาวร</option>
      </select>
      
      <select id="categoryFilter" class="form-control" style="width:auto; min-width: 130px; background-color: #fff;" onchange="applyFilters('blogTable')">
        <option value="">ทุกหมวดหมู่</option>
        @foreach(\App\Models\Category::all() as $cat)
          <option value="{{ $cat->id }}">{{ $cat->name_th }}</option>
        @endforeach
      </select>
      
      <select id="authorFilter" class="form-control" style="width:auto; min-width: 120px; background-color: #fff;" onchange="applyFilters('blogTable')">
        <option value="">ผู้เขียนทั้งหมด</option>
        @php
          $authors = \App\Models\Author::where('is_active', true)->orderBy('name')->get();
        @endphp
        @foreach($authors as $author)
          <option value="{{ $author->id }}">{{ $author->name }}</option>
        @endforeach
      </select>

      <a href="{{ route('custom.admin.blog.create') }}" class="btn btn-primary" style="white-space: nowrap; background: #6366f1; border-color: #6366f1; margin-left: 4px;">
        <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 6px;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
        เพิ่มกิจกรรม
      </a>
    </div>
  </div>

  <div class="table-wrap">
    <table id="blogTable">
      <thead>
        <tr>
          <th>หัวข้อ</th>
          <th>หมวดหมู่</th>
          <!-- <th>ประเภท</th> -->
          <th>สถานะ</th>
          <th>การเข้าถึง</th>
          <th>VIEWS</th>
          <th>วันที่</th>
          <th>กิจกรรมเด่น</th>
          <th style="text-align:right">การดำเนินการ</th>
        </tr>
      </thead>
      <tbody>
        @forelse($blogs as $i => $blog)
          <tr data-status="{{ $blog->status }}" data-category="{{ $blog->category_id }}" data-author="{{ is_array($blog->cms_author_ids) ? implode(',', $blog->cms_author_ids) : ($blog->cms_author_id ?? '') }}" data-title="{{ strtolower($blog->title) }}">
            <td>
              <div class="title-cell">
                @if($blog->featured_image)
                  <div class="title-thumb" style="background-image: url('{{ Storage::url($blog->featured_image) }}');"></div>
                @else
                  <div class="title-thumb">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width:20px;height:20px"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                  </div>
                @endif
                <div class="title-info">
                  <a href="{{ route('custom.admin.blog.edit', $blog->id) }}" class="title-text">{{ $blog->title }}</a>
                  <div class="title-slug">/{{ $blog->slug }}</div>
                </div>
              </div>
            </td>
            <td style="color: var(--text-sub); font-size: 13px;">
              {{ $blog->category ? $blog->category->name_th : '-' }}
            </td>
            <!-- <td style="display:none">
              @if($blog->tags && $blog->tags->count() > 0)
                <div style="display: flex; flex-wrap: wrap; gap: 4px;">
                  @foreach($blog->tags as $tag)
                    <span class="type-pill" style="background-color: {{ $tag->color ?? '#F3F4F6' }}; color: {{ $tag->color ? '#ffffff' : '#4B5563' }}; padding: 4px 8px; border-radius: 6px; font-size: 11px; font-weight: 600;">
                      {{ $tag->name_th }}
                    </span>
                  @endforeach
                </div>
              @else
                <span class="type-pill" style="color: var(--text-muted);">-</span>
              @endif
            </td> -->
            <td>
              @if($blog->status === 'published')
                <span class="status-pill published">
                  <svg fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                  เผยแพร่
                </span>
              @elseif($blog->status === 'draft')
                <span class="status-pill draft">
                  <svg fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path></svg>
                  ฉบับร่าง
                </span>
              @else
                <span class="status-pill archived">
                  <svg fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 4v3H4a2 2 0 00-2 2v3a2 2 0 002 2h1v2a2 2 0 002 2h6a2 2 0 002-2v-2h1a2 2 0 002-2V9a2 2 0 00-2-2h-1V4a2 2 0 00-2-2H7a2 2 0 00-2 2zm8 0H7v3h6V4zm0 8H7v4h6v-4z" clip-rule="evenodd"></path></svg>
                  เก็บถาวร
                </span>
              @endif
            </td>
            <td>
              @if($blog->access_level === 'exclusive')
                <span class="type-pill" style="background:#fef3c7;color:#d97706;border:1px solid #fde68a;">
                  <svg fill="currentColor" viewBox="0 0 20 20" style="width:12px;height:12px;display:inline-block;vertical-align:text-top"><path fill-rule="evenodd" d="M10 2a5 5 0 00-5 5v2a2 2 0 00-2 2v5a2 2 0 002 2h10a2 2 0 002-2v-5a2 2 0 00-2-2H7V7a3 3 0 015.905-.75 1 1 0 001.937-.5A5.002 5.002 0 0010 2z" clip-rule="evenodd"></path></svg> สมาชิก
                </span>
              @else
                <span class="type-pill" style="background:#f1f5f9;color:#64748b;border:1px solid #e2e8f0;">
                  <svg fill="currentColor" viewBox="0 0 20 20" style="width:12px;height:12px;display:inline-block;vertical-align:text-top"><path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path><path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"></path></svg> สาธารณะ
                </span>
              @endif
            </td>
            <td style="font-size: 13px;">{{ number_format($blog->view_count) }}</td>
            <td>
              <div class="date-text">
                <span>{{ $blog->created_at->translatedFormat('d M') }}</span>
                <span class="year">{{ $blog->created_at->format('Y') }}</span>
              </div>
            </td>
            <td>
              <label class="switch" style="display:inline-block; position:relative; width:40px; height:20px; cursor:pointer;">
                <input type="checkbox" onchange="toggleFeatured({{ $blog->id }}, this)" {{ $blog->is_featured ? 'checked' : '' }} style="opacity:0; width:0; height:0; position:absolute;">
                <span class="slider" style="position:absolute; top:0; left:0; right:0; bottom:0; background-color: #ccc; transition: .4s; border-radius: 20px;"></span>
                <span class="slider-dot" style="position:absolute; height: 16px; width: 16px; left: 2px; bottom: 2px; background-color: white; transition: .4s; border-radius: 50%; transform: {{ $blog->is_featured ? 'translateX(20px)' : 'translateX(0)' }}"></span>
              </label>
            </td>
            <td>
              <div class="row-actions" style="justify-content: flex-end;">
                <a href="{{ route('custom.admin.blog.edit', $blog->id) }}" class="action-icon-btn edit" title="แก้ไข">
                  <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" /></svg>
                </a>
                <form method="POST" action="{{ route('custom.admin.blog.destroy', $blog->id) }}" onsubmit="return confirm('ยืนยันการลบ?')" style="margin:0;">
                  @csrf @method('DELETE')
                  <button type="submit" class="action-icon-btn delete" title="ลบ">
                    <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                  </button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="8" style="text-align:center;padding:60px 20px;color:var(--text-sub)">
              <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width:48px;height:48px;opacity:0.2;margin:0 auto 16px"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
              <br>ยังไม่มีข้อมูล
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  @if($blogs->hasPages())
    <div class="pagination">
      <div class="pagination-info">แสดง {{ $blogs->firstItem() }}–{{ $blogs->lastItem() }} จาก {{ $blogs->total() }} รายการ</div>
      <div>{{ $blogs->links('admin.partials.pagination') }}</div>
    </div>
  @endif
</div>
@endsection

@section('scripts')
<script>
function toggleFeatured(id, checkbox) {
  const isFeatured = checkbox.checked;
  // Visual update first
  const dot = checkbox.parentElement.querySelector('.slider-dot');
  dot.style.transform = isFeatured ? 'translateX(20px)' : 'translateX(0)';
  checkbox.parentElement.querySelector('.slider').style.backgroundColor = isFeatured ? '#10b981' : '#ccc';
  
  if(isFeatured) {
    // Uncheck others visually
    document.querySelectorAll('input[type="checkbox"][onchange^="toggleFeatured"]').forEach(cb => {
      if(cb !== checkbox && cb.checked) {
        cb.checked = false;
        cb.parentElement.querySelector('.slider-dot').style.transform = 'translateX(0)';
        cb.parentElement.querySelector('.slider').style.backgroundColor = '#ccc';
      }
    });
  }

  fetch(`/myadmin/activity/${id}/toggle-featured`, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
    },
    body: JSON.stringify({ is_featured: isFeatured })
  }).then(async res => {
    if (!res.ok) {
      // If server returns error, try to parse JSON message, else get text
      let errMsg = 'เกิดข้อผิดพลาด (HTTP ' + res.status + ')';
      try {
        const errData = await res.json();
        errMsg = errData.message || errMsg;
      } catch(e) {
        // Not JSON
      }
      throw new Error(errMsg);
    }
    return res.json();
  }).then(data => {
    if(!data.success) {
      Swal.fire('ผิดพลาด', data.message || 'ไม่สามารถอัปเดตได้', 'error');
      // Revert visual change
      checkbox.checked = !isFeatured;
      const dot = checkbox.parentElement.querySelector('.slider-dot');
      if (dot) dot.style.transform = checkbox.checked ? 'translateX(18px)' : 'translateX(0)';
      const slider = checkbox.parentElement.querySelector('.slider');
      if (slider) slider.style.backgroundColor = checkbox.checked ? '#10B981' : '#ccc';
    } else {
      // Success toast
      Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'success',
        title: 'อัปเดตกิจกรรมเด่นเรียบร้อยแล้ว',
        showConfirmButton: false,
        timer: 2000
      });
    }
  }).catch(err => {
    console.error(err);
    Swal.fire('เกิดข้อผิดพลาด', err.message, 'error');
    // Revert visual change
    checkbox.checked = !isFeatured;
    const dot = checkbox.parentElement.querySelector('.slider-dot');
    if (dot) dot.style.transform = checkbox.checked ? 'translateX(18px)' : 'translateX(0)';
    const slider = checkbox.parentElement.querySelector('.slider');
    if (slider) slider.style.backgroundColor = checkbox.checked ? '#10B981' : '#ccc';
  });
}

document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('input[type="checkbox"][onchange^="toggleFeatured"]').forEach(cb => {
        cb.parentElement.querySelector('.slider').style.backgroundColor = cb.checked ? '#10b981' : '#ccc';
    });
});
</script>
@endsection
