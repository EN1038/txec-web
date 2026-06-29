@extends('layouts.admin')

@section('title', 'ประวัติการใช้งาน')
@section('page-title', 'ประวัติการใช้งานของสมาชิก')
@section('breadcrumb')
  <span>สมาชิก</span> <span>›</span> <span>ประวัติการใช้งาน</span>
@endsection

@section('content')
<div class="card">
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>ผู้ใช้งาน</th>
          <th>IP Address</th>
          <th>User Agent / Browser</th>
          <th>เวลาเข้าสู่ระบบ (Login)</th>
          <th>เวลาออกจากระบบ (Logout)</th>
        </tr>
      </thead>
      <tbody>
        @forelse($histories as $history)
        <tr>
          <td>
            <div class="td-title">{{ $history->user->name ?? 'ไม่ทราบชื่อ' }}</div>
            <div class="td-sub">{{ $history->user->email ?? '-' }}</div>
          </td>
          <td>
            <code>{{ $history->ip_address }}</code>
          </td>
          <td>
            <div class="td-sub" style="word-break: break-all; max-width: 300px;" title="{{ $history->user_agent }}">
              {{ Str::limit($history->user_agent, 50) }}
            </div>
          </td>
          <td>
            <div class="td-title">{{ $history->login_at ? $history->login_at->format('d/m/Y') : '-' }}</div>
            <div class="td-sub">{{ $history->login_at ? $history->login_at->format('H:i:s') : '' }}</div>
          </td>
          <td>
            @if($history->logout_at)
              <div class="td-title">{{ $history->logout_at->format('d/m/Y') }}</div>
              <div class="td-sub">{{ $history->logout_at->format('H:i:s') }}</div>
            @else
              <span style="color:var(--text-sub);">-</span>
            @endif
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="5" style="text-align:center; padding: 40px; color: var(--text-sub);">ไม่พบข้อมูลประวัติการใช้งาน</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($histories->hasPages())
    <div style="padding: 16px 20px; border-top: 1px solid var(--border);">
      {{ $histories->links() }}
    </div>
  @endif
</div>
@endsection
