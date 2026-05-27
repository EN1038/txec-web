@extends('layouts.admin')
@section('title', 'บล็อกทั้งหมด')
@section('page-title', 'บล็อก')
@section('breadcrumb') บล็อกทั้งหมด @endsection

@section('content')
<div class="card">
  <div class="toolbar" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px; padding: 20px;">
    
    <!-- Title -->
    <div style="font-size: 16px; font-weight: 700; color: var(--navy); display: flex; align-items: center; gap: 8px;">
      บล็อก
      <span style="font-size: 12px; font-weight: 500; color: var(--text-sub); background: var(--bg-main); padding: 4px 10px; border-radius: 20px;">{{ $blogs->total() }} รายการ</span>
    </div>

    <!-- Filters & Actions -->
    <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
      
      <div class="search-box" style="width: 220px; background-color: #fff; border: 1px solid #e5e7eb; border-radius: 8px;">
        <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="color:#9ca3af"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
        <input type="text" placeholder="ค้นหาบล็อก..." id="searchInput" oninput="filterTable(this.value)" style="border:none; outline:none; background:transparent; width:100%; padding: 8px 0;">
      </div>
      
      <select class="form-control" style="width:auto; min-width: 120px; background-color: #fff;" onchange="filterStatus(this.value)">
        <option value="">ทุกสถานะ</option>
        <option value="published">เผยแพร่</option>
        <option value="draft">ฉบับร่าง</option>
        <option value="archived">เก็บถาวร</option>
      </select>
      
      <select class="form-control" style="width:auto; min-width: 120px; background-color: #fff;">
        <option value="">ทุกประเภท</option>
        <option value="article">บทความ</option>
        <option value="news">ข่าวสาร</option>
      </select>
      
      <select class="form-control" style="width:auto; min-width: 130px; background-color: #fff;">
        <option value="">ทุกหมวดหมู่</option>
        @foreach(\App\Models\Category::all() as $cat)
          <option value="{{ $cat->id }}">{{ $cat->name_th }}</option>
        @endforeach
      </select>
      
      <select class="form-control" style="width:auto; min-width: 120px; background-color: #fff;">
        <option value="">ผู้เขียนทั้งหมด</option>
        <option value="1">Super Admin</option>
      </select>

      <a href="{{ route('custom.admin.blog.create') }}" class="btn btn-primary" style="white-space: nowrap; background: #6366f1; border-color: #6366f1; margin-left: 4px;">
        <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 16px; height: 16px; margin-right: 6px;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
        เพิ่มบล็อก
      </a>
    </div>
  </div>

  <div class="table-wrap">
    <table id="blogTable">
      <thead>
        <tr>
          <th style="width: 40px; text-align: center;"><input type="checkbox" class="modern-checkbox" title="เลือกทั้งหมด"></th>
          <th>หัวข้อ</th>
          <th>หมวดหมู่</th>
          <th>ประเภท</th>
          <th>สถานะ</th>
          <th>VIEWS</th>
          <th>วันที่</th>
          <th style="text-align:right">การดำเนินการ</th>
        </tr>
      </thead>
      <tbody>
        @forelse($blogs as $i => $blog)
          <tr data-status="{{ $blog->status }}" data-title="{{ strtolower($blog->title) }}">
            <td style="text-align: center;"><input type="checkbox" class="modern-checkbox"></td>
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
            <td><span class="type-pill"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width:12px;height:12px"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg> บล็อก</span></td>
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
            <td style="font-size: 13px;">{{ number_format($blog->view_count) }}</td>
            <td>
              <div class="date-text">
                <span>{{ $blog->created_at->translatedFormat('d M') }}</span>
                <span class="year">{{ $blog->created_at->format('Y') }}</span>
              </div>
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
      <div>{{ $blogs->links() }}</div>
    </div>
  @endif
</div>
@endsection

@section('scripts')
<script>
function filterBlog(q) {
  q = q.toLowerCase();
  document.querySelectorAll('#blogTable tbody tr').forEach(r => {
    r.style.display = (r.dataset.title||'').includes(q) ? '' : 'none';
  });
}
function filterBlogStatus(s) {
  document.querySelectorAll('#blogTable tbody tr').forEach(r => {
    r.style.display = (!s || r.dataset.status === s) ? '' : 'none';
  });
}
</script>
@endsection
