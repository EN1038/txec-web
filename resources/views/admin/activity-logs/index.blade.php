@extends('layouts.admin')
@php
  $moduleTitles = [
    'website' => 'ประวัติการทำงาน: เว็บไซต์',
    'forms' => 'ประวัติการทำงาน: แบบฟอร์มไดนามิก',
  ];
  $currentTitle = $moduleTitles[$module ?? ''] ?? 'ประวัติการสร้าง';
@endphp

@section('title', $currentTitle)
@section('page-title', $currentTitle)
@section('breadcrumb') {{ $currentTitle }} @endsection

@section('content')
<div class="card">
  <div class="toolbar" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px; padding: 20px;">
    
    <!-- Title -->
    <div style="font-size: 16px; font-weight: 700; color: var(--navy); display: flex; align-items: center; gap: 8px;">
      {{ $currentTitle }}
      <span style="font-size: 12px; font-weight: 500; color: var(--text-sub); background: var(--bg-main); padding: 4px 10px; border-radius: 20px;">{{ $logs->total() }} รายการ</span>
    </div>
  </div>

  <div class="table-wrap">
    <table id="logsTable">
      <thead>
        <tr>
          <th>วันเวลา</th>
          <th>ผู้ใช้งาน (User)</th>
          <th>การกระทำ</th>
          <th>ประเภทข้อมูล</th>
          <th>รายละเอียด</th>
        </tr>
      </thead>
      <tbody>
        @forelse($logs as $log)
          <tr>
            <td>
              <div class="date-text">
                <span>{{ $log->created_at->translatedFormat('d M Y') }}</span>
                <span class="year">{{ $log->created_at->format('H:i') }}</span>
              </div>
            </td>
            <td>
              <div style="font-weight: 500;">{{ $log->causer ? $log->causer->name : 'ระบบ' }}</div>
            </td>
            <td>
              @if($log->event === 'created')
                <span class="status-pill published">สร้างใหม่</span>
              @elseif($log->event === 'updated')
                <span class="status-pill" style="background:#e0f2fe;color:#0284c7;">แก้ไข</span>
              @elseif($log->event === 'deleted')
                <span class="status-pill archived">ลบ</span>
              @else
                <span class="status-pill" style="background:#f1f5f9;color:#64748b;">{{ $log->event ?? $log->description }}</span>
              @endif
            </td>
            <td>
              @php
                $type = class_basename($log->subject_type);
                $typeNames = [
                    'Article' => 'บทความ',
                    'BlogPost' => 'กิจกรรม',
                    'Tag' => 'แท็ก',
                    'Category' => 'หมวดหมู่',
                    'Page' => 'หน้าเว็บ',
                    'Menu' => 'เมนู',
                    'MenuItem' => 'รายการเมนู',
                    'Form' => 'ฟอร์ม',
                    'CustomField' => 'ฟิลด์ฟอร์ม',
                    'FormSubmission' => 'ข้อมูลผู้ติดต่อ',
                ];
                $typeName = $typeNames[$type] ?? $type;
              @endphp
              <span class="type-pill" style="background:#f1f5f9;color:#64748b;border:1px solid #e2e8f0;">{{ $typeName }}</span>
            </td>
            <td>
              @if($log->subject)
                @if(isset($log->subject->title))
                  {{ $log->subject->title }}
                @elseif(isset($log->subject->name_th))
                  {{ $log->subject->name_th }}
                @else
                  ID: {{ $log->subject->id }}
                @endif
              @else
                 - ข้อมูลถูกลบไปแล้ว -
              @endif
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="5" style="text-align:center;padding:60px 20px;color:var(--text-sub)">
              <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width:48px;height:48px;opacity:0.2;margin:0 auto 16px"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
              <br>ยังไม่มีประวัติการกระทำ
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  @if($logs->hasPages())
    <div class="pagination">
      <div class="pagination-info">
        แสดง {{ $logs->firstItem() }}–{{ $logs->lastItem() }} จาก {{ $logs->total() }} รายการ
      </div>
      <div class="pagination-links">
        {{ $logs->links('admin.partials.pagination') }}
      </div>
    </div>
  @endif
</div>
@endsection
