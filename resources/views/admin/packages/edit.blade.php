@extends('layouts.admin')
@section('title', 'แก้ไขแพ็คเกจ')
@section('page-title', 'แก้ไขแพ็คเกจ: ' . $package->name)
@section('breadcrumb')
  <span><a href="{{ route('custom.admin.packages.index') }}">แพ็คเกจ</a></span>
  <span>›</span>
  <span>แก้ไข</span>
@endsection

@section('content')
<div class="card" style="max-width:800px; padding:24px;">
  <form action="{{ route('custom.admin.packages.update', $package->id) }}" method="POST">
    @csrf
    @method('PUT')
    
    <div style="margin-bottom:16px;">
      <label style="display:block;margin-bottom:6px;font-weight:600;">ชื่อแพ็คเกจ *</label>
      <input type="text" name="name" required style="width:100%;padding:10px;border:1px solid #ddd;border-radius:6px;" value="{{ old('name', $package->name) }}">
    </div>

    <div style="display:flex;gap:16px;margin-bottom:16px;">
      <div style="flex:1;">
        <label style="display:block;margin-bottom:6px;font-weight:600;">Badge Text</label>
        <input type="text" name="badge_text" style="width:100%;padding:10px;border:1px solid #ddd;border-radius:6px;" value="{{ old('badge_text', $package->badge_text) }}">
      </div>
      <div style="flex:1;">
        <label style="display:block;margin-bottom:6px;font-weight:600;">Badge Text Color</label>
        <input type="text" name="badge_color" required style="width:100%;padding:10px;border:1px solid #ddd;border-radius:6px;" value="{{ old('badge_color', $package->badge_color) }}">
      </div>
      <div style="flex:1;">
        <label style="display:block;margin-bottom:6px;font-weight:600;">Badge Background</label>
        <input type="text" name="badge_bg" required style="width:100%;padding:10px;border:1px solid #ddd;border-radius:6px;" value="{{ old('badge_bg', $package->badge_bg) }}">
      </div>
    </div>

    <div style="margin-bottom:16px;">
      <label style="display:block;margin-bottom:6px;font-weight:600;">Card Background</label>
      <input type="text" name="card_bg" required style="width:100%;padding:10px;border:1px solid #ddd;border-radius:6px;" value="{{ old('card_bg', $package->card_bg) }}">
    </div>

    <div style="margin-bottom:16px;">
      <label style="display:block;margin-bottom:6px;font-weight:600;">คำอธิบาย</label>
      <input type="text" name="description" style="width:100%;padding:10px;border:1px solid #ddd;border-radius:6px;" value="{{ old('description', $package->description) }}">
    </div>

    <div style="margin-bottom:16px;">
      <label style="display:block;margin-bottom:6px;font-weight:600;">รายละเอียดเพิ่มเติม (ใช้ , หรือขึ้นบรรทัดใหม่คั่นเพื่อแสดงเป็นลิสต์)</label>
      <textarea name="details" style="width:100%;padding:10px;border:1px solid #ddd;border-radius:6px;min-height:100px;">{{ old('details', $package->details) }}</textarea>
    </div>

    <div style="display:flex;gap:16px;margin-bottom:16px;">
      <div style="flex:1;">
        <label style="display:block;margin-bottom:6px;font-weight:600;">Tier Level</label>
        <input type="number" name="tier_level" required style="width:100%;padding:10px;border:1px solid #ddd;border-radius:6px;" value="{{ old('tier_level', $package->tier_level) }}">
      </div>
      <div style="flex:1;">
        <label style="display:block;margin-bottom:6px;font-weight:600;">Step 1 Quota</label>
        <input type="number" name="step1_quota" required style="width:100%;padding:10px;border:1px solid #ddd;border-radius:6px;" value="{{ old('step1_quota', $package->step1_quota) }}">
      </div>
      <div style="flex:1;">
        <label style="display:block;margin-bottom:6px;font-weight:600;">Step 2 Quota</label>
        <input type="number" name="step2_quota" required style="width:100%;padding:10px;border:1px solid #ddd;border-radius:6px;" value="{{ old('step2_quota', $package->step2_quota) }}">
      </div>
      <div style="flex:1;">
        <label style="display:block;margin-bottom:6px;font-weight:600;">Step 3 Quota</label>
        <input type="number" name="step3_quota" required style="width:100%;padding:10px;border:1px solid #ddd;border-radius:6px;" value="{{ old('step3_quota', $package->step3_quota) }}">
      </div>
    </div>

    <div style="margin-bottom:16px;">
      <label style="display:flex;align-items:center;gap:8px;font-weight:600;cursor:pointer;">
        <input type="checkbox" name="is_enterprise" value="1" {{ old('is_enterprise', $package->is_enterprise) ? 'checked' : '' }}>
        เป็นแพ็คเกจระดับ Enterprise
      </label>
    </div>

    <div style="margin-bottom:24px;">
      <label style="display:flex;align-items:center;gap:8px;font-weight:600;cursor:pointer;">
        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $package->is_active) ? 'checked' : '' }}>
        เปิดใช้งาน
      </label>
    </div>

    <div style="text-align:right;">
      <button type="submit" style="padding:10px 20px;background:var(--blue);color:#fff;border:none;border-radius:6px;cursor:pointer;font-weight:600;">บันทึกแพ็คเกจ</button>
    </div>
  </form>
</div>
@endsection
