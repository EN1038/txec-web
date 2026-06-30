@extends('layouts.admin')

@section('title', 'ตั้งค่าเว็บไซต์')
@section('page-title', 'ตั้งค่าเว็บไซต์')
@section('breadcrumb') ตั้งค่าเว็บไซต์ @endsection

@section('content')
<div class="card" style="padding: 24px;">
    @if(session('success'))
        <div style="margin-bottom: 24px; padding: 16px; border-radius: 8px; background-color: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0;">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('custom.admin.settings.update') }}" method="POST">
        @csrf
        
        <h3 style="font-size: 18px; font-weight: 700; color: var(--navy); margin-bottom: 16px; border-bottom: 1px solid #e5e7eb; padding-bottom: 8px;">ข้อมูลส่วน Footer</h3>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px; margin-bottom: 32px;">
            <div class="form-group">
                <label class="form-label" style="font-weight: 600;">เบอร์โทรศัพท์</label>
                <input type="text" name="footer_phone" value="{{ $settings['footer_phone'] ?? '02-511-2422' }}" class="form-control" oninput="this.value = this.value.replace(/[^0-9-]/g, '')" placeholder="เช่น 02-511-2422">
            </div>
            
            <div class="form-group">
                <label class="form-label" style="font-weight: 600;">ชื่อ Facebook Page (ใช้แสดงผล)</label>
                <input type="text" name="footer_facebook_name" value="{{ $settings['footer_facebook_name'] ?? 'TXECThailand' }}" class="form-control">
            </div>

            <div class="form-group">
                <label class="form-label" style="font-weight: 600;">ลิงก์ Facebook Page (URL)</label>
                <input type="text" name="footer_facebook_url" value="{{ $settings['footer_facebook_url'] ?? 'https://www.facebook.com/SOSECURE.CO.TH/' }}" class="form-control">
            </div>
            
            <div class="form-group">
                <label class="form-label" style="font-weight: 600;">เว็บไซต์หลัก (URL หรือข้อความ)</label>
                <input type="text" name="footer_website" value="{{ $settings['footer_website'] ?? 'txec.sosecure.co.th' }}" class="form-control">
            </div>
            
            <div class="form-group" style="grid-column: 1 / -1;">
                <label class="form-label" style="font-weight: 600;">ที่อยู่บริษัท</label>
                <textarea name="footer_address" rows="3" class="form-control" style="min-height: 80px;">{{ $settings['footer_address'] ?? "บริษัท โซ ซีเคียว จำกัด\nเลขที่ 410/34 ชอย รัชดาภิเษก 24 ถนน รัชดาภิเษก\nแขวงสามเสนนอก เขตห้วยขวาง กรุงเทพฯ 10310" }}</textarea>
            </div>
        </div>

        <h3 style="font-size: 18px; font-weight: 700; color: var(--navy); margin-bottom: 8px; border-bottom: 1px solid #e5e7eb; padding-bottom: 8px;">ปุ่มแชร์ (Share Buttons) ในหน้าบทความ</h3>
        <p style="font-size: 14px; color: var(--text-sub); margin-bottom: 16px;">เลือกแพลตฟอร์มที่ต้องการให้มีปุ่มแชร์ในหน้ารายละเอียดบทความและข่าวสาร</p>
        
        <div style="display: flex; gap: 24px; margin-bottom: 32px; flex-wrap: wrap;">
            <label style="display: flex; items-center; gap: 8px; cursor: pointer; align-items: center;">
                <input type="checkbox" name="share_facebook" value="1" {{ (!isset($settings['share_facebook']) || $settings['share_facebook'] == '1') ? 'checked' : '' }} style="width: 18px; height: 18px; cursor: pointer;">
                <span style="font-weight: 500; color: var(--text-main);">Facebook</span>
            </label>
            
            <label style="display: flex; items-center; gap: 8px; cursor: pointer; align-items: center;">
                <input type="checkbox" name="share_twitter" value="1" {{ (!isset($settings['share_twitter']) || $settings['share_twitter'] == '1') ? 'checked' : '' }} style="width: 18px; height: 18px; cursor: pointer;">
                <span style="font-weight: 500; color: var(--text-main);">Twitter (X)</span>
            </label>
            
            <label style="display: flex; items-center; gap: 8px; cursor: pointer; align-items: center;">
                <input type="checkbox" name="share_linkedin" value="1" {{ (!isset($settings['share_linkedin']) || $settings['share_linkedin'] == '1') ? 'checked' : '' }} style="width: 18px; height: 18px; cursor: pointer;">
                <span style="font-weight: 500; color: var(--text-main);">LinkedIn</span>
            </label>
            
            <label style="display: flex; items-center; gap: 8px; cursor: pointer; align-items: center;">
                <input type="checkbox" name="share_line" value="1" {{ (!isset($settings['share_line']) || $settings['share_line'] == '1') ? 'checked' : '' }} style="width: 18px; height: 18px; cursor: pointer;">
                <span style="font-weight: 500; color: var(--text-main);">Line</span>
            </label>
        </div>

        <div style="display: flex; justify-content: flex-end; padding-top: 16px; border-top: 1px solid #e5e7eb;">
            <button type="submit" class="btn btn-primary" style="padding: 10px 24px;">
                <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 18px; height: 18px; margin-right: 6px;"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 3.75V16.5L12 14.25 7.5 16.5V3.75m9 0H18A2.25 2.25 0 0120.25 6v12A2.25 2.25 0 0118 20.25H6A2.25 2.25 0 013.75 18V6A2.25 2.25 0 016 3.75h1.5m9 0h-9"/></svg>
                บันทึกการตั้งค่า
            </button>
        </div>
    </form>
</div>
@endsection
