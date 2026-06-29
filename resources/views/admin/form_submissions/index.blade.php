@extends('layouts.admin')

@section('title', 'ข้อมูลผู้ติดต่อ (Form Submissions)')

@section('page-title', 'ข้อมูลผู้ติดต่อ (Submissions)')
@section('breadcrumb', 'แบบฟอร์ม')

@section('content')
<div class="card" style="margin-bottom:20px;">
  <div class="card-body">
    <form action="{{ route('custom.admin.form_submissions.index') }}" method="GET" style="display:flex; gap:16px; align-items:flex-end;">
      <div class="form-group" style="margin-bottom:0;">
        <label>กรองตามแบบฟอร์ม</label>
        <select name="form_id" class="form-control" style="min-width:200px;">
          <option value="">-- ทั้งหมด --</option>
          @foreach($forms as $form)
            <option value="{{ $form->id }}" {{ request('form_id') == $form->id ? 'selected' : '' }}>{{ $form->name }}</option>
          @endforeach
        </select>
      </div>
      <button type="submit" class="btn btn-primary">กรองข้อมูล</button>
      @if(request()->has('form_id'))
        <a href="{{ route('custom.admin.form_submissions.index') }}" class="btn">ล้างตัวกรอง</a>
      @endif
    </form>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <table class="table" style="width:100%; text-align:left; border-collapse:collapse;">
      <thead>
        <tr style="border-bottom:1px solid var(--border);">
          <th style="padding:12px 8px;">ID</th>
          <th style="padding:12px 8px;">แบบฟอร์ม</th>
          <th style="padding:12px 8px;">หน้าเว็บที่กรอก</th>
          <th style="padding:12px 8px;">ผู้ใช้</th>
          <th style="padding:12px 8px;">วันที่ส่ง</th>
          <th style="padding:12px 8px;">จัดการ</th>
        </tr>
      </thead>
      <tbody>
        @forelse($submissions as $sub)
        <tr style="border-bottom:1px solid var(--border);">
          <td style="padding:12px 8px;">#{{ $sub->id }}</td>
          <td style="padding:12px 8px;">{{ $sub->form->name ?? '-' }}</td>
          <td style="padding:12px 8px;">{{ $sub->page->title ?? 'ไม่มี (ผูกที่อื่น)' }}</td>
          <td style="padding:12px 8px;">{{ $sub->user->name ?? 'บุคคลทั่วไป (Guest)' }}</td>
          <td style="padding:12px 8px;">{{ $sub->created_at->format('d/m/Y H:i') }}</td>
          <td style="padding:12px 8px;">
            <a href="{{ route('custom.admin.form_submissions.show', $sub->id) }}" class="btn btn-sm" style="background:var(--blue); color:white; padding:4px 12px; border-radius:4px; text-decoration:none;">ดูข้อมูล</a>
            <button class="btn btn-sm" style="background:#ef4444; color:white; border:none; padding:4px 12px; border-radius:4px;" onclick="if(confirm('ลบข้อมูลนี้?')) document.getElementById('del-{{$sub->id}}').submit()">ลบ</button>
            <form id="del-{{$sub->id}}" action="{{ route('custom.admin.form_submissions.destroy', $sub->id) }}" method="POST" style="display:none;">
              @csrf @method('DELETE')
            </form>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="6" style="text-align:center; padding:24px;">ไม่พบข้อมูล</td>
        </tr>
        @endforelse
      </tbody>
    </table>
    
    <div style="margin-top:20px;">
      {{ $submissions->withQueryString()->links() }}
    </div>
  </div>
</div>
@endsection
