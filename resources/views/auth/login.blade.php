@extends('layouts.txec')

@section('title', 'เข้าสู่ระบบ — TXEC')

@section('styles')
<style>
  /* ── Auth Layout ── */
  .auth-page {
    min-height: 100vh;
    background: url('{{ asset('images/login_bg.png') }}') center/cover no-repeat;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 80px 20px 40px;
    position: relative;
    overflow: hidden;
  }
  .auth-page::before {
    content: '';
    position: absolute;
    inset: 0;
    background: rgba(8,15,62,0.55); /* Dark overlay */
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
  }
  .auth-grid {
    display: grid;
    grid-template-columns: 1fr 480px;
    gap: 60px;
    max-width: 1000px;
    width: 100%;
    align-items: center;
    position: relative;
    z-index: 1;
  }
  /* Left panel */
  .auth-brand { color: #fff; }
  .auth-brand-logo { width: 400px; margin-bottom: 32px; }
  .auth-brand h1 { font-size: 30px; font-weight: 800; line-height: 1.3; margin-bottom: 16px; }
  .auth-brand p { font-size: 15px; color: rgba(255,255,255,0.65); line-height: 1.8; margin-bottom: 32px; }
  .auth-features { display: flex; flex-direction: column; gap: 14px; }
  .auth-feature { display: flex; align-items: center; gap: 12px; font-size: 14px; color: rgba(255,255,255,0.8); }
  .auth-feature-icon {
    width: 36px; height: 36px; border-radius: 10px;
    background: rgba(255,255,255,0.1); display: flex; align-items: center;
    justify-content: center; flex-shrink: 0;
  }
  /* Right panel (card) */
  .auth-card {
    background: #fff;
    border-radius: 24px;
    padding: 44px 40px;
    box-shadow: 0 24px 80px rgba(0,0,0,0.28);
  }
  .auth-card-header { margin-bottom: 32px; }
  .auth-card-eyebrow {
    font-size: 11px; font-weight: 700; letter-spacing: 1.5px;
    text-transform: uppercase; color: var(--red);
    display: flex; align-items: center; gap: 6px; margin-bottom: 10px;
  }
  .auth-card-eyebrow::before { content: ''; width: 20px; height: 2px; background: var(--red); }
  .auth-card h2 { font-size: 24px; font-weight: 800; color: var(--navy); }
  .auth-card-sub { font-size: 14px; color: var(--text-muted); margin-top: 6px; }
  /* Form */
  .auth-form { display: flex; flex-direction: column; gap: 20px; }
  .form-group { display: flex; flex-direction: column; gap: 6px; }
  .form-label { font-size: 13px; font-weight: 600; color: var(--navy); }
  .form-label span { color: var(--red); }
  .form-input-wrap { position: relative; }
  .form-input {
    width: 100%; padding: 12px 16px 12px 44px !important;
    border: 1.5px solid #e0e4ef; border-radius: 12px;
    font-size: 14px; font-family: 'Sarabun', sans-serif;
    color: var(--navy); background: #f8f9fe;
    transition: border-color 0.2s, box-shadow 0.2s;
    box-sizing: border-box;
  }
  .form-input:focus { outline: none; border-color: var(--blue); background: #fff; box-shadow: 0 0 0 3px rgba(29,102,176,0.1); }
  .form-input.is-invalid { border-color: var(--red); background: rgba(191,19,25,0.03); }
  .input-icon {
    position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
    color: var(--text-muted); pointer-events: none;
  }
  .input-icon-right {
    position: absolute; right: 14px; top: 50%; transform: translateY(-50%);
    color: var(--text-muted); cursor: pointer;
  }
  .form-error { font-size: 12px; color: var(--red); display: flex; align-items: center; gap: 4px; }
  /* Remember + Forgot */
  .auth-options { display: flex; align-items: center; justify-content: space-between; }
  .auth-checkbox { display: flex; align-items: center; gap: 8px; font-size: 13px; color: #555; cursor: pointer; }
  .auth-checkbox input { accent-color: var(--navy); width: 15px; height: 15px; }
  .auth-forgot { font-size: 13px; font-weight: 600; color: var(--blue); text-decoration: none; }
  .auth-forgot:hover { color: var(--navy); }
  /* Submit button */
  .auth-btn {
    width: 100%; padding: 14px;
    background: linear-gradient(135deg, var(--navy) 0%, #1a2a8a 100%);
    color: #fff; border: none; border-radius: 12px;
    font-size: 15px; font-weight: 700; font-family: 'Sarabun', sans-serif;
    cursor: pointer; transition: all 0.2s;
    display: flex; align-items: center; justify-content: center; gap: 8px;
  }
  .auth-btn:hover { background: linear-gradient(135deg, #0f1f5e 0%, var(--navy) 100%); transform: translateY(-1px); box-shadow: 0 8px 24px rgba(8,16,64,0.25); }
  .auth-btn:active { transform: translateY(0); }
  .auth-btn:disabled { opacity: 0.7; cursor: not-allowed; transform: none; }
  /* Divider */
  .auth-divider { display: flex; align-items: center; gap: 12px; color: #c5cae0; font-size: 12px; }
  .auth-divider::before, .auth-divider::after { content: ''; flex: 1; height: 1px; background: #e8eaf0; }
  /* Footer link */
  .auth-footer-link { text-align: center; font-size: 14px; color: var(--text-muted); }
  .auth-footer-link a { font-weight: 700; color: var(--red); text-decoration: none; }
  .auth-footer-link a:hover { color: var(--navy); }
  /* Error alert */
  .auth-alert {
    background: rgba(191,19,25,0.07); border: 1px solid rgba(191,19,25,0.2);
    border-radius: 12px; padding: 14px 16px;
    font-size: 13px; color: var(--red); line-height: 1.6;
  }

  /* ── Responsive ── */
  @media (max-width: 860px) {
    .auth-grid { grid-template-columns: 1fr; max-width: 480px; }
    .auth-brand { display: none; }
    .auth-page { align-items: flex-start; padding-top: 100px; }
  }
  @media (max-width: 520px) {
    .auth-card { padding: 32px 24px; border-radius: 20px; }
    .auth-card h2 { font-size: 20px; }
  }
</style>
@endsection

@section('content')
<div class="auth-page">
  <div class="auth-grid">

    <!-- Left: Brand -->
    <div class="auth-brand">
      <img src="{{ asset('images/artwork/Logo TXEC-03.png') }}" alt="TXEC" class="auth-brand-logo">
      <h1>ยินดีต้อนรับกลับสู่<br>เครือข่าย SOSECURE</h1>
      <p>เข้าสู่ระบบเพื่อเข้าถึง Threat Intelligence รายงานวิเคราะห์เชิงลึก และชุมชนผู้เชี่ยวชาญด้านความปลอดภัยไซเบอร์ระดับประเทศ</p>
      <div class="auth-features">
        <div class="auth-feature">
          <div class="auth-feature-icon">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,0.9)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
          </div>
          Threat Intelligence Exclusive Reports
        </div>
        <div class="auth-feature">
          <div class="auth-feature-icon">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,0.9)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
          </div>
          แจ้งเตือนภัยคุกคาม Real-time
        </div>
        <div class="auth-feature">
          <div class="auth-feature-icon">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,0.9)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          </div>
          เครือข่ายผู้เชี่ยวชาญ 500+ องค์กร
        </div>
      </div>
    </div>

    <!-- Right: Login Card -->
    <div class="auth-card">
      <div class="auth-card-header">
        <div class="auth-card-eyebrow">Member Portal</div>
        <h2>เข้าสู่ระบบ</h2>
        <p class="auth-card-sub">กรอกอีเมลและรหัสผ่านของคุณเพื่อดำเนินการต่อ</p>
      </div>

      {{-- Session Error --}}
      @if (session('status'))
        <div class="auth-alert" style="background:rgba(5,150,105,0.08);border-color:rgba(5,150,105,0.2);color:#065f46;margin-bottom:20px;">
          {{ session('status') }}
        </div>
      @endif

      @if ($errors->any())
        <div class="auth-alert" style="margin-bottom:20px;">
          <strong>เข้าสู่ระบบไม่สำเร็จ:</strong><br>
          {{ $errors->first() }}
        </div>
      @endif

      <form class="auth-form" method="POST" action="{{ route('login') }}" id="loginForm">
        @csrf

        <!-- Email -->
        <div class="form-group">
          <label class="form-label" for="email">อีเมล <span>*</span></label>
          <div class="form-input-wrap">
            <span class="input-icon">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            </span>
            <input type="email" id="email" name="email" class="form-input {{ $errors->has('email') ? 'is-invalid' : '' }}"
              placeholder="email@company.com" value="{{ old('email') }}" autocomplete="email" required>
          </div>
          @error('email')
            <span class="form-error">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
              {{ $message }}
            </span>
          @enderror
        </div>

        <!-- Password -->
        <div class="form-group">
          <label class="form-label" for="password">รหัสผ่าน <span>*</span></label>
          <div class="form-input-wrap">
            <span class="input-icon">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            </span>
            <input type="password" id="password" name="password" class="form-input {{ $errors->has('password') ? 'is-invalid' : '' }}"
              placeholder="รหัสผ่าน" autocomplete="current-password" required>
            <span class="input-icon-right" onclick="togglePassword('password', this)">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
            </span>
          </div>
          @error('password')
            <span class="form-error">{{ $message }}</span>
          @enderror
        </div>

        <!-- Remember + Forgot -->
        <div class="auth-options">
          <label class="auth-checkbox">
            <input type="checkbox" name="remember"> จดจำฉัน
          </label>
          <a href="{{ route('password.request') }}" class="auth-forgot">ลืมรหัสผ่าน?</a>
        </div>

        <!-- Submit -->
        <button type="submit" class="auth-btn" id="submitBtn">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
          เข้าสู่ระบบ
        </button>

        <div class="auth-divider">หรือ</div>

        <p class="auth-footer-link">
          ยังไม่มีบัญชี? <a href="{{ route('txec.register') }}">สมัครสมาชิกฟรี</a>
        </p>
      </form>
    </div>

  </div>
</div>
@endsection

@section('scripts')
<script>
function togglePassword(inputId, btn) {
  const input = document.getElementById(inputId);
  const isText = input.type === 'text';
  input.type = isText ? 'password' : 'text';
  btn.innerHTML = isText
    ? '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>'
    : '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';
}

document.getElementById('loginForm').addEventListener('submit', function() {
  const btn = document.getElementById('submitBtn');
  btn.disabled = true;
  btn.innerHTML = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="animation:spin 1s linear infinite"><path d="M21 12a9 9 0 1 1-6.219-8.56"/></svg> กำลังเข้าสู่ระบบ...';
});
</script>
<style>@keyframes spin { to { transform: rotate(360deg); } }</style>
@endsection
