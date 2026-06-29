@extends('layouts.admin')
@section('title', 'จัดการแพ็คเกจ')
@section('page-title', 'จัดการแพ็คเกจ')
@section('breadcrumb')
  <span>แพ็คเกจ</span>
@endsection

@section('topbar-actions')
  <a href="{{ route('custom.admin.packages.create') }}" class="btn btn-primary" style="white-space: nowrap;">
    <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 20px; height: 20px;">
      <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
    </svg>
    เพิ่มแพ็คเกจใหม่
  </a>
@endsection

@section('content')
<div class="card">
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th width="50">ID</th>
          <th>ชื่อแพ็คเกจ</th>
          <th>Tier Level</th>
          <th>สถานะ</th>
          <th style="width: 150px;">การดำเนินการ</th>
        </tr>
      </thead>
      <tbody>
      @forelse($packages as $pkg)
      <tr>
        <td>{{ $pkg->id }}</td>
        <td>
          <div style="font-weight:600;">{{ $pkg->name }}</div>
          @if($pkg->badge_text)
            <span style="font-size:11px;padding:2px 6px;border-radius:4px;background:{{ $pkg->is_enterprise ? '#DBEAFE' : $pkg->badge_bg }};color:{{ $pkg->is_enterprise ? '#1E3A8A' : $pkg->badge_color }};">
              {{ $pkg->badge_text }}
            </span>
          @endif
        </td>
        <td>{{ $pkg->tier_level }}</td>
        <td>
          @if($pkg->is_active)
            <span style="color:#10B981;background:#D1FAE5;padding:4px 8px;border-radius:4px;font-size:12px;">เปิดใช้งาน</span>
          @else
            <span style="color:#EF4444;background:#FEE2E2;padding:4px 8px;border-radius:4px;font-size:12px;">ปิดใช้งาน</span>
          @endif
        </td>
          <td>
            <div class="row-actions">
              <a href="{{ route('custom.admin.packages.edit', $pkg->id) }}" class="action-icon-btn edit" title="แก้ไข">
                <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" /></svg>
              </a>
              <form action="{{ route('custom.admin.packages.destroy', $pkg->id) }}" method="POST" onsubmit="return confirm('ยืนยันการลบแพ็คเกจนี้?');" style="margin:0;">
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
        <td colspan="5" style="text-align:center; padding: 40px; color: var(--text-sub);">ไม่มีข้อมูลแพ็คเกจ</td>
      </tr>
      @endforelse
    </tbody>
    </table>
  </div>
</div>
@endsection
