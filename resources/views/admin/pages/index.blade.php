@extends('layouts.admin')

@section('title', 'จัดการหน้าเว็บ (Pages)')

@section('page-title', 'จัดการหน้าเว็บ')
@section('breadcrumb', 'หน้าเว็บ')

@section('content')
<div class="card">
  <div class="card-header" style="display:flex; justify-content:space-between; align-items:center;">
    <h3 class="card-title">รายการหน้าเว็บ</h3>
    <a href="{{ route('custom.admin.pages.create') }}" class="btn btn-primary">สร้างหน้าเว็บใหม่</a>
  </div>
  
  <div class="card-body">
    <table class="table" style="width:100%; text-align:left; border-collapse:collapse;">
      <thead>
        <tr style="border-bottom:1px solid var(--border);">
          <th style="padding:12px 8px;">Slug (URL)</th>
          <th style="padding:12px 8px;">สถานะ</th>
          <th style="padding:12px 8px;">วันที่สร้าง</th>
          <th style="padding:12px 8px;">จัดการ</th>
        </tr>
      </thead>
      <tbody>
        @forelse($pages as $page)
        <tr style="border-bottom:1px solid var(--border);">
          <td style="padding:12px 8px;">
            <strong>/{{ $page->slug }}</strong>
            @if($page->form_id)
              <div style="font-size:12px; color:var(--blue); margin-top:4px;">+ ผูกแบบฟอร์ม</div>
            @endif
            @if($page->html_file_path)
              <div style="font-size:12px; color:var(--emerald); margin-top:4px;">+ ไฟล์ HTML</div>
            @endif
          </td>
          <td style="padding:12px 8px;">
            @if($page->is_active)
              <span style="background:#10b981; color:white; padding:4px 8px; border-radius:12px; font-size:12px;">ใช้งาน</span>
            @else
              <span style="background:#ef4444; color:white; padding:4px 8px; border-radius:12px; font-size:12px;">ปิดใช้งาน</span>
            @endif
          </td>
          <td style="padding:12px 8px;">{{ $page->created_at->format('Y-m-d') }}</td>
          <td style="padding:12px 8px;">
            <a href="{{ url('/th/' . ltrim($page->slug, '/')) }}" target="_blank" class="btn btn-sm" style="background:#3b82f6; color:white; padding:4px 12px; border-radius:4px; text-decoration:none; margin-right:4px;">ดูหน้าเว็บ</a>
            <a href="{{ route('custom.admin.pages.edit', $page->id) }}" class="btn btn-sm" style="background:#eab308; color:white; padding:4px 12px; border-radius:4px; text-decoration:none;">แก้ไข</a>
            <button class="btn btn-sm" style="background:#ef4444; color:white; border:none; padding:4px 12px; border-radius:4px;" onclick="if(confirm('ลบหน้านี้?')) document.getElementById('del-{{$page->id}}').submit()">ลบ</button>
            <form id="del-{{$page->id}}" action="{{ route('custom.admin.pages.destroy', $page->id) }}" method="POST" style="display:none;">
              @csrf @method('DELETE')
            </form>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="5" style="text-align:center; padding:24px;">ยังไม่มีข้อมูล</td>
        </tr>
        @endforelse
      </tbody>
    </table>
    
    <div style="margin-top:20px;">
      {{ $pages->links() }}
    </div>
  </div>
</div>
@endsection
