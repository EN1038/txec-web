@extends('layouts.txec')

@section('title', 'ลืมรหัสผ่าน — TXEC')

@section('styles')
<style>
  .auth-page {
    min-height: 100vh;
    background: url('{{ asset('images/login_bg.png') }}') center/cover no-repeat;
    display: flex; align-items: center; justify-content: center;
    padding: 100px 20px 40px; position: relative; overflow: hidden;
  }
  .auth-page::before {
    content: ''; position: absolute; inset: 0;
    background: rgba(8,15,62,0.55);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
  }
  .auth-wrap { max-width: 460px; width: 100%; position: relative; z-index: 1; }
  .auth-back { display: inline-flex; align-items: center; gap: 8px; color: rgba(255,255,255,0.7); font-size: 14px; font-weight: 600; text-decoration: none; margin-bottom: 24px; transition: color 0.15s; }
  .auth-back:hover { color: #fff; }
  .auth-card { background: #fff; border-radius: 24px; padding: 44px 40px; box-shadow: 0 24px 80px rgba(0,0,0,0.28); }
  .auth-icon-circle { width: 64px; height: 64px; border-radius: 18px; background: linear-gradient(135deg, #f0f2ff, #e0e5ff); display: flex; align-items: center; justify-content: center; margin-bottom: 24px; }
  .auth-card-eyebrow { font-size: 11px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; color: var(--red); display: flex; align-items: center; gap: 6px; margin-bottom: 10px; }
  .auth-card-eyebrow::before { content: ''; width: 20px; height: 2px; background: var(--red); }
  .auth-card h2 { font-size: 24px; font-weight: 800; color: var(--navy); }
  .auth-card-sub { font-size: 14px; color: var(--text-muted); margin-top: 8px; line-height: 1.7; }
  .auth-form { display: flex; flex-direction: column; gap: 20px; margin-top: 28px; }
  .form-group { display: flex; flex-direction: column; gap: 6px; }
  .form-label { font-size: 13px; font-weight: 600; color: var(--navy); }
  .form-label span { color: var(--red); }
  .form-input-wrap { position: relative; }
  .form-input { width: 100%; padding: 12px 16px 12px 44px !important; border: 1.5px solid #e0e4ef; border-radius: 12px; font-size: 14px; font-family: 'Sarabun', sans-serif; color: var(--navy); background: #f8f9fe; transition: border-color 0.2s, box-shadow 0.2s; box-sizing: border-box; }
  .form-input:focus { outline: none; border-color: var(--blue); background: #fff; box-shadow: 0 0 0 3px rgba(29,102,176,0.1); }
  .form-input.is-invalid { border-color: var(--red); }
  .input-icon { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--text-muted); pointer-events: none; }
  .form-error { font-size: 12px; color: var(--red); }
  .auth-btn { width: 100%; padding: 14px; background: linear-gradient(135deg, var(--navy) 0%, #1a2a8a 100%); color: #fff; border: none; border-radius: 12px; font-size: 15px; font-weight: 700; font-family: 'Sarabun', sans-serif; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; justify-content: center; gap: 8px; }
  .auth-btn:hover { transform: translateY(-1px); box-shadow: 0 8px 24px rgba(8,16,64,0.25); }
  .auth-btn:disabled { opacity: 0.7; cursor: not-allowed; transform: none; }
  .auth-footer-link { text-align: center; font-size: 14px; color: var(--text-muted); }
  .auth-footer-link a { font-weight: 700; color: var(--red); text-decoration: none; }
  .auth-footer-link a:hover { color: var(--navy); }
  .auth-alert-success { background: rgba(5,150,105,0.08); border: 1px solid rgba(5,150,105,0.25); border-radius: 12px; padding: 16px; font-size: 14px; color: #065f46; line-height: 1.7; margin-bottom: 20px; display: flex; align-items: flex-start; gap: 10px; }
  .auth-alert-error { background: rgba(191,19,25,0.07); border: 1px solid rgba(191,19,25,0.2); border-radius: 12px; padding: 16px; font-size: 13px; color: var(--red); margin-bottom: 20px; }
  @media (max-width: 520px) { .auth-card { padding: 32px 24px; border-radius: 20px; } }
</style>
@endsection

@section('content')
<div class="auth-page">
  <div class="auth-wrap">
    <a href="{{ route('login') }}" class="auth-back">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
      กลับไปหน้าเข้าสู่ระบบ
    </a>

    <div class="auth-card">
      <div class="auth-icon-circle">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="var(--navy)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 9.9-1"/><circle cx="12" cy="16" r="1" fill="currentColor"/></svg>
      </div>

      <div class="auth-card-eyebrow">Password Recovery</div>
      <h2>ลืมรหัสผ่าน?</h2>
      <p class="auth-card-sub">กรอกอีเมลที่คุณใช้สมัครสมาชิก เราจะส่งลิงก์สำหรับตั้งรหัสผ่านใหม่ให้คุณ</p>

      @if (session('status'))
        <div class="auth-alert-success" style="margin-top:20px;">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#065f46" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;margin-top:2px;"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
          <div>
            <strong>ส่งอีเมลสำเร็จ!</strong><br>
            ลิงก์รีเซ็ตรหัสผ่านได้ถูกส่งไปยัง <strong>{{ session('email_sent', 'อีเมลของคุณ') }}</strong> แล้ว กรุณาตรวจสอบกล่องจดหมาย (รวมถึง Spam)
          </div>
        </div>
      @endif

      @if ($errors->any())
        <div class="auth-alert-error" style="margin-top:20px;">{{ $errors->first() }}</div>
      @endif

      <form class="auth-form" method="POST" action="{{ route('password.email') }}" id="forgotForm">
        @csrf

        <div class="form-group">
          <label class="form-label" for="email">อีเมล <span>*</span></label>
          <div class="form-input-wrap">
            <span class="input-icon">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            </span>
            <input type="email" id="email" name="email" class="form-input {{ $errors->has('email') ? 'is-invalid' : '' }}"
              placeholder="email@company.com" value="{{ old('email') }}" required>
          </div>
          @error('email')
            <span class="form-error">{{ $message }}</span>
          @enderror
        </div>

        <button type="submit" class="auth-btn" id="submitBtn">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
          ส่งลิงก์รีเซ็ตรหัสผ่าน
        </button>

        <p class="auth-footer-link">
          นึกรหัสผ่านออกแล้ว? <a href="{{ route('login') }}">เข้าสู่ระบบ</a>
        </p>
      </form>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script>
document.getElementById('forgotForm').addEventListener('submit', function() {
  const btn = document.getElementById('submitBtn');
  btn.disabled = true;
  btn.innerHTML = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="animation:spin 1s linear infinite"><path d="M21 12a9 9 0 1 1-6.219-8.56"/></svg> กำลังส่ง...';
});
window.addEventListener('pageshow', function() {
  document.getElementById('forgotForm').reset();
});
</script>
<style>@keyframes spin { to { transform: rotate(360deg); } }</style>
@endsection
