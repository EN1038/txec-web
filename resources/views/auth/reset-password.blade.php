@extends('layouts.txec')

@section('title', 'ตั้งรหัสผ่านใหม่ — TXEC')

@section('styles')
<style>
  .auth-page { min-height: 100vh; background: linear-gradient(135deg, #080f3e 0%, #0d1a6b 40%, #1a2a8a 100%); display: flex; align-items: center; justify-content: center; padding: 100px 20px 40px; position: relative; overflow: hidden; }
  .auth-page::before { content: ''; position: absolute; inset: 0; background-image: radial-gradient(circle at 20% 50%, rgba(191,19,25,0.12) 0%, transparent 50%), radial-gradient(circle at 80% 20%, rgba(29,102,176,0.18) 0%, transparent 50%); }
  .auth-wrap { max-width: 460px; width: 100%; position: relative; z-index: 1; }
  .auth-card { background: #fff; border-radius: 24px; padding: 44px 40px; box-shadow: 0 24px 80px rgba(0,0,0,0.28); }
  .auth-icon-circle { width: 64px; height: 64px; border-radius: 18px; background: linear-gradient(135deg, #fff0f0, #ffe0e0); display: flex; align-items: center; justify-content: center; margin-bottom: 24px; }
  .auth-card-eyebrow { font-size: 11px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; color: var(--red); display: flex; align-items: center; gap: 6px; margin-bottom: 10px; }
  .auth-card-eyebrow::before { content: ''; width: 20px; height: 2px; background: var(--red); }
  .auth-card h2 { font-size: 24px; font-weight: 800; color: var(--navy); }
  .auth-card-sub { font-size: 14px; color: var(--text-muted); margin-top: 8px; line-height: 1.7; }
  .auth-form { display: flex; flex-direction: column; gap: 20px; margin-top: 28px; }
  .form-group { display: flex; flex-direction: column; gap: 6px; }
  .form-label { font-size: 13px; font-weight: 600; color: var(--navy); }
  .form-label span { color: var(--red); }
  .form-input-wrap { position: relative; }
  .form-input { width: 100%; padding: 12px 44px !important; border: 1.5px solid #e0e4ef; border-radius: 12px; font-size: 14px; font-family: 'Sarabun', sans-serif; color: var(--navy); background: #f8f9fe; transition: border-color 0.2s, box-shadow 0.2s; box-sizing: border-box; }
  .form-input:focus { outline: none; border-color: var(--blue); background: #fff; box-shadow: 0 0 0 3px rgba(29,102,176,0.1); }
  .form-input.is-invalid { border-color: var(--red); }
  .input-icon { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--text-muted); pointer-events: none; }
  .input-icon-right { position: absolute; right: 14px; top: 50%; transform: translateY(-50%); color: var(--text-muted); cursor: pointer; }
  .form-error { font-size: 12px; color: var(--red); }
  .password-strength { height: 4px; background: #e8eaf0; border-radius: 4px; margin-top: 8px; overflow: hidden; }
  .password-strength-bar { height: 100%; width: 0; transition: width 0.3s, background 0.3s; border-radius: 4px; }
  .strength-text { font-size: 11px; margin-top: 5px; color: var(--text-muted); }
  .auth-btn { width: 100%; padding: 14px; background: linear-gradient(135deg, var(--navy) 0%, #1a2a8a 100%); color: #fff; border: none; border-radius: 12px; font-size: 15px; font-weight: 700; font-family: 'Sarabun', sans-serif; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; justify-content: center; gap: 8px; }
  .auth-btn:hover { transform: translateY(-1px); box-shadow: 0 8px 24px rgba(8,16,64,0.25); }
  .auth-btn:disabled { opacity: 0.7; cursor: not-allowed; transform: none; }
  .auth-alert-error { background: rgba(191,19,25,0.07); border: 1px solid rgba(191,19,25,0.2); border-radius: 12px; padding: 14px 16px; font-size: 13px; color: var(--red); margin-bottom: 20px; }
  @media (max-width: 520px) { .auth-card { padding: 32px 24px; border-radius: 20px; } }
</style>
@endsection

@section('content')
<div class="auth-page">
  <div class="auth-wrap">
    <div class="auth-card">
      <div class="auth-icon-circle">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="var(--red)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"/></svg>
      </div>

      <div class="auth-card-eyebrow">Password Reset</div>
      <h2>ตั้งรหัสผ่านใหม่</h2>
      <p class="auth-card-sub">กรอกรหัสผ่านใหม่ของคุณ รหัสผ่านต้องมีความยาวอย่างน้อย 8 ตัวอักษร</p>

      @if ($errors->any())
        <div class="auth-alert-error" style="margin-top:20px;">{{ $errors->first() }}</div>
      @endif

      <form class="auth-form" method="POST" action="{{ route('password.update') }}" id="resetForm">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email (hidden pre-fill) -->
        <div class="form-group">
          <label class="form-label" for="email">อีเมล</label>
          <div class="form-input-wrap">
            <span class="input-icon">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            </span>
            <input type="email" id="email" name="email" class="form-input {{ $errors->has('email') ? 'is-invalid' : '' }}"
              value="{{ old('email', $request->email) }}" required>
          </div>
        </div>

        <!-- New Password -->
        <div class="form-group">
          <label class="form-label" for="password">รหัสผ่านใหม่ <span>*</span></label>
          <div class="form-input-wrap">
            <span class="input-icon">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            </span>
            <input type="password" id="password" name="password" class="form-input {{ $errors->has('password') ? 'is-invalid' : '' }}"
              placeholder="อย่างน้อย 8 ตัวอักษร" oninput="checkStrength(this.value)" required>
            <span class="input-icon-right" onclick="togglePassword('password', this)">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
            </span>
          </div>
          <div class="password-strength"><div class="password-strength-bar" id="strengthBar"></div></div>
          <span class="strength-text" id="strengthText">กรอกรหัสผ่านเพื่อดูระดับความปลอดภัย</span>
          @error('password')
            <span class="form-error">{{ $message }}</span>
          @enderror
        </div>

        <!-- Confirm Password -->
        <div class="form-group">
          <label class="form-label" for="password_confirmation">ยืนยันรหัสผ่าน <span>*</span></label>
          <div class="form-input-wrap">
            <span class="input-icon">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            </span>
            <input type="password" id="password_confirmation" name="password_confirmation" class="form-input"
              placeholder="กรอกรหัสผ่านอีกครั้ง" required>
            <span class="input-icon-right" onclick="togglePassword('password_confirmation', this)">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
            </span>
          </div>
        </div>

        <button type="submit" class="auth-btn" id="submitBtn">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
          บันทึกรหัสผ่านใหม่
        </button>
      </form>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script>
function togglePassword(id, btn) {
  const input = document.getElementById(id);
  input.type = input.type === 'text' ? 'password' : 'text';
}
function checkStrength(val) {
  const bar = document.getElementById('strengthBar');
  const text = document.getElementById('strengthText');
  let score = 0;
  if (val.length >= 8) score++;
  if (/[A-Z]/.test(val)) score++;
  if (/[0-9]/.test(val)) score++;
  if (/[^A-Za-z0-9]/.test(val)) score++;
  const levels = [
    { w: '0%', c: '#e8eaf0', t: 'กรอกรหัสผ่านเพื่อดูระดับความปลอดภัย' },
    { w: '25%', c: '#ef4444', t: '🔴 ต่ำมาก' },
    { w: '50%', c: '#f97316', t: '🟠 พอใช้ได้' },
    { w: '75%', c: '#eab308', t: '🟡 ดี' },
    { w: '100%', c: '#22c55e', t: '🟢 แข็งแกร่งมาก' },
  ];
  const lvl = val.length === 0 ? levels[0] : levels[score];
  bar.style.width = lvl.w; bar.style.background = lvl.c; text.textContent = lvl.t;
}
</script>
@endsection
