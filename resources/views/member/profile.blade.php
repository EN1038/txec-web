@extends('layouts.txec')

@section('title', 'โปรไฟล์สมาชิก — TXEC')

@section('styles')
<style>
/* ── Profile Page ── */
.profile-page {
  min-height: 100vh;
  background: #f4f6fb;
  padding: 90px 0 60px;
}
.profile-container {
  max-width: 1100px;
  margin: 0 auto;
  padding: 0 24px;
  display: grid;
  grid-template-columns: 280px 1fr;
  gap: 28px;
  align-items: start;
}

/* ── Sidebar ── */
.profile-sidebar { display: flex; flex-direction: column; gap: 16px; }
.profile-id-card {
  background: linear-gradient(135deg, #080f3e 0%, #1a2a8a 100%);
  border-radius: 20px; padding: 28px 24px; color: #fff; text-align: center;
  position: relative; overflow: hidden;
}
.profile-id-card::before {
  content: ''; position: absolute; top: -30px; right: -30px;
  width: 120px; height: 120px; border-radius: 50%;
  background: rgba(255,255,255,0.05);
}
.profile-avatar {
  width: 72px; height: 72px; border-radius: 50%;
  background: linear-gradient(135deg, var(--red), #e85d04);
  display: flex; align-items: center; justify-content: center;
  font-size: 28px; font-weight: 800; color: #fff;
  margin: 0 auto 14px; position: relative; z-index: 1;
  border: 3px solid rgba(255,255,255,0.2);
}
.profile-name { font-size: 16px; font-weight: 800; margin-bottom: 4px; }
.profile-email { font-size: 12px; color: rgba(255,255,255,0.6); margin-bottom: 16px; word-break: break-all; }
.profile-badge {
  display: inline-flex; align-items: center; gap: 5px;
  background: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.2);
  border-radius: 20px; padding: 4px 14px; font-size: 11px; font-weight: 700;
  letter-spacing: 0.5px; color: rgba(255,255,255,0.9);
}
.profile-badge.free { background: rgba(5,150,105,0.2); border-color: rgba(5,150,105,0.4); }
.profile-badge.enterprise { background: rgba(191,19,25,0.25); border-color: rgba(191,19,25,0.4); }

.profile-nav { background: #fff; border-radius: 16px; padding: 8px; box-shadow: 0 2px 12px rgba(25,44,132,0.06); }
.profile-nav-item {
  display: flex; align-items: center; gap: 12px;
  padding: 12px 16px; border-radius: 10px; cursor: pointer;
  font-size: 14px; font-weight: 600; color: #555;
  transition: all 0.15s; text-decoration: none;
  border: none; background: none; width: 100%; text-align: left;
}
.profile-nav-item:hover { background: #f4f6fb; color: var(--navy); }
.profile-nav-item.active { background: linear-gradient(135deg, #f0f2ff, #e4e8ff); color: var(--navy); }
.profile-nav-item svg { flex-shrink: 0; opacity: 0.7; }
.profile-nav-item.active svg { opacity: 1; color: var(--blue); }
.profile-nav-divider { height: 1px; background: #f0f2f8; margin: 4px 8px; }
.profile-nav-item.danger:hover { background: rgba(191,19,25,0.06); color: var(--red); }

/* ── Main Content ── */
.profile-main { display: flex; flex-direction: column; gap: 20px; min-width: 0; }
.profile-section { background: #fff; border-radius: 20px; padding: 28px 32px; box-shadow: 0 2px 12px rgba(25,44,132,0.06); display: none; min-width: 0; }
.profile-section.active { display: block; }
.profile-section-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; padding-bottom: 18px; border-bottom: 1px solid #f0f2f8; }
.profile-section-title { font-size: 18px; font-weight: 800; color: var(--navy); }
.profile-section-sub { font-size: 13px; color: var(--text-muted); margin-top: 3px; }

/* ── Form grid ── */
.form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px 20px; }
.form-grid .full { grid-column: 1 / -1; }
.form-group { display: flex; flex-direction: column; gap: 6px; }
.form-label { font-size: 13px; font-weight: 600; color: var(--navy); }
.form-label span { color: var(--red); }
.form-input-wrap { position: relative; }
.form-input { width: 100%; padding: 11px 14px 11px 42px !important; border: 1.5px solid #e0e4ef; border-radius: 11px; font-size: 14px; font-family: 'Sarabun', sans-serif; color: var(--navy); background: #f8f9fe; transition: border-color 0.2s, box-shadow 0.2s; box-sizing: border-box; }
.form-input:focus { outline: none; border-color: var(--blue); background: #fff; box-shadow: 0 0 0 3px rgba(29,102,176,0.1); }
.form-input.is-invalid { border-color: var(--red); }
.form-input-bare { padding-left: 14px; }
.input-icon { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); color: var(--text-muted); pointer-events: none; }
.input-icon-right { position: absolute; right: 13px; top: 50%; transform: translateY(-50%); color: var(--text-muted); cursor: pointer; }
.form-error { font-size: 12px; color: var(--red); }
.form-hint { font-size: 12px; color: var(--text-muted); }
.form-select { width: 100%; padding: 11px 14px; border: 1.5px solid #e0e4ef; border-radius: 11px; font-size: 14px; font-family: 'Sarabun', sans-serif; color: var(--navy); background: #f8f9fe; transition: border-color 0.2s; box-sizing: border-box; appearance: none; cursor: pointer; }
.form-select:focus { outline: none; border-color: var(--blue); background: #fff; }

/* ── Buttons ── */
.btn-primary { display: inline-flex; align-items: center; gap: 8px; padding: 11px 24px; background: linear-gradient(135deg, var(--navy), #1a2a8a); color: #fff; border: none; border-radius: 11px; font-size: 14px; font-weight: 700; font-family: 'Sarabun', sans-serif; cursor: pointer; transition: all 0.2s; }
.btn-primary:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(8,16,64,0.2); }
.btn-danger { background: linear-gradient(135deg, var(--red), #c41b20); }
.btn-danger:hover { box-shadow: 0 6px 20px rgba(191,19,25,0.25); }

/* ── Alert ── */
.alert-success { background: rgba(5,150,105,0.08); border: 1px solid rgba(5,150,105,0.25); border-radius: 12px; padding: 12px 16px; font-size: 14px; color: #065f46; display: flex; align-items: center; gap: 10px; margin-bottom: 20px; }
.alert-error { background: rgba(191,19,25,0.07); border: 1px solid rgba(191,19,25,0.2); border-radius: 12px; padding: 12px 16px; font-size: 13px; color: var(--red); margin-bottom: 20px; }

/* ── Package card ── */
.package-current {
  background: linear-gradient(135deg, #080f3e 0%, #1a2a8a 100%);
  border-radius: 16px; padding: 24px 28px; color: #fff;
  display: flex; align-items: center; justify-content: space-between; gap: 16px; margin-bottom: 20px;
}
.package-info-label { font-size: 11px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; color: rgba(255,255,255,0.6); margin-bottom: 6px; }
.package-info-name { font-size: 22px; font-weight: 800; }
.package-upgrade-btn { display: inline-flex; align-items: center; gap: 6px; background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.25); color: #fff; border-radius: 10px; padding: 10px 18px; font-size: 13px; font-weight: 700; text-decoration: none; transition: all 0.15s; white-space: nowrap; }
.package-upgrade-btn:hover { background: rgba(255,255,255,0.25); }

/* ── Benefits list ── */
.benefit-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-top: 16px; }
.benefit-item { display: flex; align-items: center; gap: 10px; padding: 12px 16px; background: #f8f9fe; border-radius: 12px; font-size: 13px; color: var(--navy); font-weight: 600; }
.benefit-icon { color: #059669; flex-shrink: 0; }

/* ── Login history table ── */
.history-table-wrap { overflow-x: auto; -webkit-overflow-scrolling: touch; border-radius: 10px; margin-top: 10px; }
.history-table { width: 100%; border-collapse: collapse; font-size: 13px; min-width: 520px; }
.history-table th { padding: 10px 14px; background: #f8f9fe; color: var(--navy); font-weight: 700; text-align: left; border-bottom: 2px solid #e8eaf0; white-space: nowrap; }
.history-table td { padding: 12px 14px; border-bottom: 1px solid #f3f4f6; color: #444; vertical-align: middle; }
.history-table tr:last-child td { border-bottom: none; }
.history-table tr:hover td { background: #f8f9fe; }
.history-badge { display: inline-flex; align-items: center; gap: 5px; padding: 3px 10px; border-radius: 8px; font-size: 11px; font-weight: 700; }
.history-badge.success { background: rgba(5,150,105,0.1); color: #065f46; }

/* ── Responsive ── */
@media (max-width: 900px) {
  .profile-container { grid-template-columns: 1fr; gap: 20px; }
  .profile-sidebar { flex-direction: column; }
  .profile-id-card { flex: none; width: 100%; }
  .profile-nav { 
    flex: none; width: 100%; 
    display: flex; flex-direction: row; flex-wrap: nowrap;
    overflow-x: auto; gap: 6px; padding: 10px; 
    -webkit-overflow-scrolling: touch;
    -ms-overflow-style: none; scrollbar-width: none;
    position: sticky; top: 64px; z-index: 50;
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 2px 12px rgba(25,44,132,0.08);
  }
  .profile-nav::-webkit-scrollbar { display: none; }
  .profile-nav-item { 
    flex: 0 0 auto; 
    width: auto; 
    min-width: unset;
    justify-content: center; 
    padding: 10px 14px;
    border-radius: 10px;
    white-space: nowrap;
    font-size: 13px;
  }
  .profile-nav-item .nav-label { display: inline; }
  .profile-nav-divider { display: none; }
}
@media (max-width: 640px) {
  .profile-page { padding-top: 80px; }
  .profile-container { padding: 0 14px; }
  .form-grid { grid-template-columns: 1fr; }
  .form-grid .full { grid-column: 1; }
  .profile-section { padding: 18px 16px; border-radius: 16px; }
  .profile-section-header { flex-direction: column; align-items: flex-start; gap: 12px; }
  .benefit-grid { grid-template-columns: 1fr; }
  .package-current { flex-direction: column; align-items: flex-start; gap: 14px; }
  .package-upgrade-btn { width: 100%; justify-content: center; }
  .history-table th, .history-table td { padding: 8px 10px; font-size: 12px; }
  .profile-id-card { padding: 22px 18px; border-radius: 16px; }
  .profile-avatar { width: 60px; height: 60px; font-size: 22px; }
  .profile-name { font-size: 15px; }
  .btn-primary { width: 100%; justify-content: center; }
  form[style*="max-width:480px"] { max-width: 100% !important; }
  .profile-nav-item { padding: 8px 12px; font-size: 12px; }
  .profile-nav-item svg { width: 14px; height: 14px; }
  .profile-nav-item .nav-label { display: none; }
}
@media (max-width: 380px) {
  .profile-nav-item .nav-label { display: none; }
  .profile-nav-item { padding: 10px; }
}</style>
@endsection

@section('content')
@php
  $profileUser = auth()->user();
  $profileName = trim(($profileUser->firstname ?? '') . ' ' . ($profileUser->lastname ?? ''));
  if ($profileName === '') {
      $profileName = $profileUser->name ?? 'สมาชิก';
  }
  
  $packageMap = [
      'Free' => 'Starter',
      'Tier 1' => 'Essential',
      'Tier 2' => 'Professional',
      'Tier 3' => 'Advanced',
      'Tier 4' => 'Premium',
      'Enterprise' => 'Unlimited'
  ];
  $rawPackage = $profileUser->package ?? 'Free';
  $displayPackageName = $packageMap[$rawPackage] ?? $rawPackage;
  
  $profilePackage = strtolower((string) $rawPackage);
@endphp
<div class="profile-page">
  <div class="profile-container">

    <!-- ── Sidebar ── -->
    <aside class="profile-sidebar">
      <!-- ID Card -->
      <div class="profile-id-card">
        <div class="profile-avatar">
          <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        </div>
        <div class="profile-name">{{ $profileName }}</div>
        <div class="profile-email">{{ $profileUser->email }}</div>
        <span class="profile-badge {{ $profilePackage === 'free' ? 'free' : ($profilePackage === 'enterprise' ? 'enterprise' : '') }}">
          <svg width="10" height="10" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 14.5v-9l6 4.5-6 4.5z"/></svg>
          {{ $displayPackageName }}
        </span>
      </div>

      <!-- Nav -->
      <nav class="profile-nav">
        <button class="profile-nav-item active" onclick="switchTab('info', this)" id="tab-info">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
          <span class="nav-label">ข้อมูลส่วนตัว</span>
        </button>
        <button class="profile-nav-item" onclick="switchTab('org', this)" id="tab-org">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
          <span class="nav-label">ข้อมูลองค์กร</span>
        </button>
        <button class="profile-nav-item" onclick="switchTab('package', this)" id="tab-package">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
          <span class="nav-label">แพ็คเกจ</span>
        </button>
        <button class="profile-nav-item" onclick="switchTab('history', this)" id="tab-history">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
          <span class="nav-label">ประวัติ Login</span>
        </button>
        <div class="profile-nav-divider"></div>
        <button class="profile-nav-item" onclick="switchTab('password', this)" id="tab-password">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
          <span class="nav-label">เปลี่ยนรหัสผ่าน</span>
        </button>
        <div class="profile-nav-divider"></div>
        <form method="POST" action="{{ route('logout') }}" style="display:contents;">
          @csrf
          <button type="submit" class="profile-nav-item danger">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
            <span class="nav-label">ออกจากระบบ</span>
          </button>
        </form>
      </nav>
    </aside>

    <!-- ── Main Content ── -->
    <div class="profile-main">

      {{-- ── แท็บ 1: ข้อมูลส่วนตัว ── --}}
      <div class="profile-section active" id="section-info">
        <div class="profile-section-header">
          <div>
            <div class="profile-section-title">ข้อมูลส่วนตัว</div>
            <div class="profile-section-sub">จัดการข้อมูลส่วนตัวของคุณ</div>
          </div>
        </div>

        @if(session('success'))
          <div class="alert-success">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            {{ session('success') }}
          </div>
        @endif

        @if($errors->has('firstname') || $errors->has('lastname') || $errors->has('phone'))
          <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('profile.update') }}">
          @csrf @method('PUT')
          <div class="form-grid">
            <div class="form-group">
              <label class="form-label">ชื่อ <span>*</span></label>
              <div class="form-input-wrap">
                <span class="input-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></span>
                <input type="text" name="firstname" class="form-input {{ $errors->has('firstname') ? 'is-invalid' : '' }}" value="{{ old('firstname', auth()->user()->firstname) }}" required>
              </div>
            </div>
            <div class="form-group">
              <label class="form-label">นามสกุล <span>*</span></label>
              <div class="form-input-wrap">
                <span class="input-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></span>
                <input type="text" name="lastname" class="form-input {{ $errors->has('lastname') ? 'is-invalid' : '' }}" value="{{ old('lastname', auth()->user()->lastname) }}" required>
              </div>
            </div>
            <div class="form-group full">
              <label class="form-label">อีเมล</label>
              <div class="form-input-wrap">
                <span class="input-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg></span>
                <input type="email" class="form-input" value="{{ auth()->user()->email }}" disabled style="opacity:0.7;cursor:not-allowed;">
              </div>
              <span class="form-hint">ไม่สามารถเปลี่ยนอีเมลได้ <a href="{{ url((app()->getLocale() ?? 'th') . '/about') }}#contact" style="color: var(--blue); text-decoration: underline;">กรุณาติดต่อผู้ดูแลระบบ</a></span>
            </div>
            <div class="form-group">
              <label class="form-label">เบอร์โทรศัพท์</label>
              <div class="form-input-wrap">
                <span class="input-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.99 12a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.9 1.21h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9a16 16 0 0 0 6.91 6.91l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg></span>
                <input type="text" name="phone" class="form-input" value="{{ old('phone', auth()->user()->phone) }}" placeholder="0812345678" inputmode="numeric" maxlength="10" oninput="this.value=this.value.replace(/[^0-9]/g,'')">
              </div>
            </div>
            <div class="form-group">
              <label class="form-label">ตำแหน่งงาน</label>
              <div class="form-input-wrap">
                <span class="input-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg></span>
                <input type="text" name="position" class="form-input" value="{{ old('position', auth()->user()->position) }}" placeholder="IT Manager">
              </div>
            </div>
          </div>
          <div style="margin-top: 24px; display:flex; justify-content:flex-end;">
            <button type="submit" class="btn-primary">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
              บันทึกการเปลี่ยนแปลง
            </button>
          </div>
        </form>
      </div>

      {{-- ── แท็บ 2: ข้อมูลองค์กร ── --}}
      <div class="profile-section" id="section-org">
        <div class="profile-section-header">
          <div>
            <div class="profile-section-title">ข้อมูลองค์กร</div>
            <div class="profile-section-sub">ข้อมูลบริษัทหรือองค์กรของคุณ</div>
          </div>
        </div>
        <form method="POST" action="{{ route('profile.update') }}">
          @csrf @method('PUT')
          <input type="hidden" name="firstname" value="{{ auth()->user()->firstname }}">
          <input type="hidden" name="lastname" value="{{ auth()->user()->lastname }}">
          <div class="form-grid">
            <div class="form-group full">
              <label class="form-label">ชื่อองค์กร / บริษัท</label>
              <div class="form-input-wrap">
                <span class="input-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg></span>
                <input type="text" name="org_name" class="form-input" value="{{ old('org_name', auth()->user()->org_name) }}" placeholder="SOSECURE Co., Ltd.">
              </div>
            </div>
            <div class="form-group">
              <label class="form-label">อุตสาหกรรม</label>
              <select name="industry" class="form-select">
                @foreach(['Finance / Banking', 'Healthcare', 'Government', 'Manufacturing', 'Retail', 'Technology / IT', 'Energy / Utilities', 'Education', 'Logistics', 'อื่นๆ'] as $ind)
                  <option value="{{ $ind }}" {{ old('industry', auth()->user()->industry) === $ind ? 'selected' : '' }}>{{ $ind }}</option>
                @endforeach
              </select>
            </div>
            <div class="form-group">
              <label class="form-label">ขนาดองค์กร</label>
              <select name="org_size" class="form-select">
                @foreach(['1-10', '11-50', '51-200', '201-500', '500+'] as $size)
                  <option value="{{ $size }}" {{ old('org_size', auth()->user()->org_size) === $size ? 'selected' : '' }}>{{ $size }} คน</option>
                @endforeach
              </select>
            </div>
          </div>
          <div style="margin-top: 24px; display:flex; justify-content:flex-end;">
            <button type="submit" class="btn-primary">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
              บันทึกข้อมูลองค์กร
            </button>
          </div>
        </form>
      </div>

      {{-- ── แท็บ 3: แพ็คเกจ ── --}}
      <div class="profile-section" id="section-package">
        <div class="profile-section-header">
          <div>
            <div class="profile-section-title">แพ็คเกจสมาชิก</div>
            <div class="profile-section-sub">แพ็คเกจปัจจุบันและสิทธิ์ที่ได้รับ</div>
          </div>
        </div>

        <div class="package-current">
          <div>
            <div class="package-info-label">แพ็คเกจปัจจุบัน</div>
            <div class="package-info-name">{{ $displayPackageName }}</div>
          </div>
          <a href="{{ route('txec.packages') }}" class="package-upgrade-btn">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>
            อัปเกรดแพ็คเกจ
          </a>
        </div>

        <div class="benefit-grid">
          @foreach(['เข้าถึงบทความ Exclusive', 'รับ Threat Alert ทาง Email', 'ดาวน์โหลด IOC Feeds', 'เข้าร่วม Webinar', 'TXEC Hunting Packs', 'Support จากทีมผู้เชี่ยวชาญ'] as $benefit)
          <div class="benefit-item">
            <svg class="benefit-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            {{ $benefit }}
          </div>
          @endforeach
        </div>
      </div>

      {{-- ── แท็บ 4: ประวัติ Login ── --}}
      <div class="profile-section" id="section-history">
        <div class="profile-section-header">
          <div>
            <div class="profile-section-title">ประวัติการเข้าสู่ระบบ</div>
            <div class="profile-section-sub">10 ครั้งล่าสุด</div>
          </div>
        </div>
        @if($loginHistories->isEmpty())
          <div style="text-align:center;padding:40px;color:var(--text-muted);">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="opacity:0.3;display:block;margin:0 auto 12px;" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            ยังไม่มีประวัติการเข้าสู่ระบบ
          </div>
        @else
          <div class="history-table-wrap">
            <table class="history-table">
              <thead>
                <tr>
                  <th>วันเวลา</th>
                  <th>IP Address</th>
                  <th>อุปกรณ์</th>
                  <th>สถานะ</th>
                </tr>
              </thead>
              <tbody>
                @foreach($loginHistories as $h)
                <tr>
                  <td>{{ \Carbon\Carbon::parse($h->login_at)->format('d/m/Y H:i') }}</td>
                  <td><code style="background:#f0f2f8;padding:2px 8px;border-radius:6px;font-size:12px;">{{ $h->ip_address }}</code></td>
                  <td style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" title="{{ $h->user_agent }}">
                    {{ \Str::limit($h->user_agent, 40) }}
                  </td>
                  <td><span class="history-badge success">✓ เข้าสู่ระบบ</span></td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @endif
      </div>

      {{-- ── แท็บ 5: เปลี่ยนรหัสผ่าน ── --}}
      <div class="profile-section" id="section-password">
        <div class="profile-section-header">
          <div>
            <div class="profile-section-title">เปลี่ยนรหัสผ่าน</div>
            <div class="profile-section-sub">ตั้งรหัสผ่านใหม่เพื่อความปลอดภัย</div>
          </div>
        </div>

        @if(session('password_success'))
          <div class="alert-success">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            {{ session('password_success') }}
          </div>
        @endif
        @if($errors->has('current_password') || $errors->has('password'))
          <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('profile.password') }}" style="width: 100%;">
          @csrf @method('PUT')
          <div class="form-grid">
            <div class="form-group full">
              <label class="form-label">รหัสผ่านปัจจุบัน <span>*</span></label>
              <div class="form-input-wrap">
                <span class="input-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></span>
                <input type="password" name="current_password" class="form-input {{ $errors->has('current_password') ? 'is-invalid' : '' }}" placeholder="รหัสผ่านเดิม" required>
                <span class="input-icon-right" onclick="togglePwd('current_password', this)"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg></span>
              </div>
            </div>
            <div class="form-group full">
              <label class="form-label">รหัสผ่านใหม่ <span>*</span></label>
              <div class="form-input-wrap">
                <span class="input-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></span>
                <input type="password" name="password" id="newPwd" class="form-input {{ $errors->has('password') ? 'is-invalid' : '' }}" placeholder="อย่างน้อย 8 ตัวอักษร" oninput="checkStr(this.value)" required>
                <span class="input-icon-right" onclick="togglePwd('newPwd', this)"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg></span>
              </div>
              <div class="password-strength" style="height:4px;background:#e8eaf0;border-radius:4px;margin-top:8px;overflow:hidden;"><div id="strBar" style="height:100%;width:0;transition:width 0.3s,background 0.3s;border-radius:4px;"></div></div>
              <span class="form-hint" id="strText">กรอกรหัสผ่านเพื่อดูระดับความปลอดภัย</span>
            </div>
            <div class="form-group full">
              <label class="form-label">ยืนยันรหัสผ่านใหม่ <span>*</span></label>
              <div class="form-input-wrap">
                <span class="input-icon"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></span>
                <input type="password" name="password_confirmation" class="form-input" placeholder="กรอกซ้ำอีกครั้ง" required>
              </div>
            </div>
            <div class="form-group full" style="text-align: right; margin-top: 6px;">
              <button type="submit" class="btn-primary btn-danger">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                บันทึกรหัสผ่านใหม่
              </button>
            </div>
          </div>
        </form>
      </div>

    </div><!-- /.profile-main -->
  </div><!-- /.profile-container -->
</div>
@endsection

@section('scripts')
<script>
// Tab switching
function switchTab(tab, btn) {
  document.querySelectorAll('.profile-section').forEach(s => s.classList.remove('active'));
  document.querySelectorAll('.profile-nav-item').forEach(b => b.classList.remove('active'));
  document.getElementById('section-' + tab).classList.add('active');
  btn.classList.add('active');
}

// Auto-open tab based on session
@if(session('password_success') || $errors->has('current_password') || $errors->has('password'))
  document.addEventListener('DOMContentLoaded', () => {
    const btn = document.getElementById('tab-password');
    if(btn) switchTab('password', btn);
  });
@elseif(session('success') || $errors->has('firstname') || $errors->has('lastname'))
  // stays on info
@endif

// Password visibility toggle
function togglePwd(id, btn) {
  const el = document.getElementById(id) || btn.parentElement.querySelector('input');
  el.type = el.type === 'text' ? 'password' : 'text';
}

// Password strength
function checkStr(val) {
  const bar = document.getElementById('strBar');
  const text = document.getElementById('strText');
  if (!bar) return;
  let score = 0;
  if (val.length >= 8) score++;
  if (/[A-Z]/.test(val)) score++;
  if (/[0-9]/.test(val)) score++;
  if (/[^A-Za-z0-9]/.test(val)) score++;
  const lvls = [
    { w:'0%', c:'#e8eaf0', t:'กรอกรหัสผ่านเพื่อดูระดับความปลอดภัย' },
    { w:'25%', c:'#ef4444', t:'🔴 ต่ำมาก — ควรเพิ่มตัวพิมพ์ใหญ่/ตัวเลข' },
    { w:'50%', c:'#f97316', t:'🟠 พอใช้ได้' },
    { w:'75%', c:'#eab308', t:'🟡 ดี' },
    { w:'100%', c:'#22c55e', t:'🟢 แข็งแกร่งมาก' },
  ];
  const lvl = val.length === 0 ? lvls[0] : lvls[score];
  bar.style.width = lvl.w; bar.style.background = lvl.c; text.textContent = lvl.t;
}
</script>
@endsection
