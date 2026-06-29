@extends('layouts.admin')

@section('title', 'รายละเอียดข้อมูล (Submission #' . $submission->id . ')')

@section('page-title', 'รายละเอียดข้อมูล')
@section('breadcrumb')
  <a href="{{ route('custom.admin.form_submissions.index') }}" style="color:var(--text-muted);text-decoration:none;">แบบฟอร์ม</a> › รายละเอียด
@endsection

@section('content')
<div class="card" style="max-width:800px; margin:0 auto;">
  <div class="card-header" style="display:flex; justify-content:space-between; align-items:center;">
    <h3 class="card-title">Submission #{{ $submission->id }}</h3>
    <a href="{{ route('custom.admin.form_submissions.index') }}" class="btn">ย้อนกลับ</a>
  </div>
  
  <div class="card-body">
    <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:24px; padding:16px; background:#f8fafc; border-radius:8px;">
      <div>
        <div style="font-size:12px; color:var(--text-muted); margin-bottom:4px;">แบบฟอร์ม:</div>
        <div style="font-weight:bold;">{{ $submission->form->name ?? 'ลบฟอร์มไปแล้ว' }}</div>
      </div>
      <div>
        <div style="font-size:12px; color:var(--text-muted); margin-bottom:4px;">วันที่ส่ง:</div>
        <div style="font-weight:bold;">{{ $submission->created_at->format('d/m/Y H:i:s') }}</div>
      </div>
      <div>
        <div style="font-size:12px; color:var(--text-muted); margin-bottom:4px;">แหล่งที่มา (หน้าเว็บ):</div>
        <div style="font-weight:bold;">{{ $submission->page->title ?? 'ไม่มี (ผูกที่อื่น)' }}</div>
      </div>
      <div>
        <div style="font-size:12px; color:var(--text-muted); margin-bottom:4px;">ผู้ใช้:</div>
        <div style="font-weight:bold;">{{ $submission->user->name ?? 'บุคคลทั่วไป (Guest)' }}</div>
      </div>
      <div>
        <div style="font-size:12px; color:var(--text-muted); margin-bottom:4px;">IP Address:</div>
        <div style="font-weight:bold;">{{ $submission->ip_address ?? '-' }}</div>
      </div>
    </div>

    <h4 style="margin-bottom:16px; border-bottom:2px solid var(--border); padding-bottom:8px;">ข้อมูลที่กรอก</h4>
    
    @if(empty($submission->custom_fields))
      <p style="color:var(--text-muted);">ไม่มีข้อมูล</p>
    @else
      <table class="table" style="width:100%; border-collapse:collapse;">
        <tbody>
          @foreach($submission->custom_fields as $key => $value)
          <tr style="border-bottom:1px solid var(--border);">
            <th style="padding:12px 8px; width:40%; text-transform:capitalize; background:#fafafa;">{{ str_replace('_', ' ', $key) }}</th>
            <td style="padding:12px 8px;">
              @if(is_array($value))
                {{ implode(', ', $value) }}
              @else
                {!! nl2br(e($value)) !!}
              @endif
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    @endif
  </div>
</div>
@endsection
