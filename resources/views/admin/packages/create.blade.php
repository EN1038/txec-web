@extends('layouts.admin')
@section('title', 'เพิ่มแพ็คเกจ')
@section('page-title', 'เพิ่มแพ็คเกจใหม่')
@section('breadcrumb')
  <span><a href="{{ route('custom.admin.packages.index') }}">แพ็คเกจ</a></span>
  <span>›</span>
  <span>เพิ่มใหม่</span>
@endsection

@section('content')
<div class="card" style="max-width:800px; padding:24px;">
  <form action="{{ route('custom.admin.packages.store') }}" method="POST">
    @csrf
    
    <div style="margin-bottom:16px;">
      <label style="display:block;margin-bottom:6px;font-weight:600;">ชื่อแพ็คเกจ *</label>
      <input type="text" name="name" required style="width:100%;padding:10px;border:1px solid #ddd;border-radius:6px;" value="{{ old('name') }}">
    </div>

    <div style="display:flex;gap:16px;margin-bottom:16px;">
      <div style="flex:1;">
        <label style="display:block;margin-bottom:6px;font-weight:600;">Badge Text (เช่น Free, Tier 1)</label>
        <input type="text" name="badge_text" style="width:100%;padding:10px;border:1px solid #ddd;border-radius:6px;" value="{{ old('badge_text') }}">
      </div>
      <div style="flex:1;">
        <label style="display:block;margin-bottom:6px;font-weight:600;">Badge Text Color</label>
        <input type="text" name="badge_color" required style="width:100%;padding:10px;border:1px solid #ddd;border-radius:6px;" value="{{ old('badge_color', '#000000') }}">
      </div>
      <div style="flex:1;">
        <label style="display:block;margin-bottom:6px;font-weight:600;">Badge Background</label>
        <input type="text" name="badge_bg" required style="width:100%;padding:10px;border:1px solid #ddd;border-radius:6px;" value="{{ old('badge_bg', '#ffffff') }}">
      </div>
    </div>

    <div style="margin-bottom:16px;">
      <label style="display:block;margin-bottom:6px;font-weight:600;">Card Background (CSS color / gradient)</label>
      <input type="text" name="card_bg" required style="width:100%;padding:10px;border:1px solid #ddd;border-radius:6px;" value="{{ old('card_bg', '#ffffff') }}">
    </div>

    <div style="margin-bottom:16px;">
      <label style="display:block;margin-bottom:6px;font-weight:600;">คำอธิบาย</label>
      <input type="text" name="description" style="width:100%;padding:10px;border:1px solid #ddd;border-radius:6px;" value="{{ old('description') }}">
    </div>

    <div style="margin-bottom:16px;">
      <label style="display:block;margin-bottom:6px;font-weight:600;">รายละเอียดเพิ่มเติม (ใช้ , หรือขึ้นบรรทัดใหม่คั่นเพื่อแสดงเป็นลิสต์)</label>
      <textarea name="details" style="width:100%;padding:10px;border:1px solid #ddd;border-radius:6px;min-height:100px;">{{ old('details') }}</textarea>
    </div>

    <div style="display:flex;gap:16px;margin-bottom:16px;">
      <div style="flex:1;">
        <label style="display:block;margin-bottom:6px;font-weight:600;">Tier Level (ใช้จัดเรียง)</label>
        <input type="number" name="tier_level" required style="width:100%;padding:10px;border:1px solid #ddd;border-radius:6px;" value="{{ old('tier_level', 0) }}">
      </div>
      <div style="flex:1;">
        <label style="display:block;margin-bottom:6px;font-weight:600;">Step 1 Quota</label>
        <input type="number" name="step1_quota" required style="width:100%;padding:10px;border:1px solid #ddd;border-radius:6px;" value="{{ old('step1_quota', 0) }}">
      </div>
      <div style="flex:1;">
        <label style="display:block;margin-bottom:6px;font-weight:600;">Step 2 Quota</label>
        <input type="number" name="step2_quota" required style="width:100%;padding:10px;border:1px solid #ddd;border-radius:6px;" value="{{ old('step2_quota', 0) }}">
      </div>
      <div style="flex:1;">
        <label style="display:block;margin-bottom:6px;font-weight:600;">Step 3 Quota</label>
        <input type="number" name="step3_quota" required style="width:100%;padding:10px;border:1px solid #ddd;border-radius:6px;" value="{{ old('step3_quota', 0) }}">
      </div>
    </div>

    <div style="margin-bottom:16px;">
      <label style="display:flex;align-items:center;gap:8px;font-weight:600;cursor:pointer;">
        <input type="checkbox" name="is_enterprise" value="1" {{ old('is_enterprise') ? 'checked' : '' }}>
        เป็นแพ็คเกจระดับ Enterprise
      </label>
    </div>

    <div style="margin-bottom:24px;">
      <label style="display:flex;align-items:center;gap:8px;font-weight:600;cursor:pointer;">
        <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
        เปิดใช้งาน
      </label>
    </div>

    <div style="text-align:right;">
      <button type="submit" style="padding:10px 20px;background:var(--blue);color:#fff;border:none;border-radius:6px;cursor:pointer;font-weight:600;">บันทึกแพ็คเกจ</button>
    </div>
  </form>
</div>
@endsection
