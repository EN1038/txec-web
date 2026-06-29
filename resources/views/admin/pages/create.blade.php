@extends('layouts.admin')

@section('title', 'สร้างหน้าเว็บใหม่')

@section('page-title', 'สร้างหน้าเว็บใหม่')
@section('breadcrumb')
  <a href="{{ route('custom.admin.pages.index') }}" style="color:var(--text-muted);text-decoration:none;">หน้าเว็บ</a> › สร้าง
@endsection



@section('content')
<div class="card" style="max-width:900px; margin:0 auto;">
  <form action="{{ route('custom.admin.pages.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    
    <div class="card-body">
      <div class="form-group" style="margin-bottom:20px;">
        <label>URL Slug (ชื่ออ้างอิงหน้าเว็บ) <span class="text-danger">*</span></label>
        <input type="text" name="slug" class="form-control" placeholder="เช่น home, about-us, promotion" required>
        <div style="font-size:12px; color:var(--text-muted); margin-top:4px;">
          ใช้สำหรับระบุ URL และเป็นชื่อเรียกของหน้าเว็บนี้ (ภาษาอังกฤษ ตัวเลข หรือขีดกลางเท่านั้น)
        </div>
      </div>

      <div class="form-group" style="margin-bottom:20px; padding:20px; background:#f0f9ff; border:1px solid #bae6fd; border-radius:8px;">
        <label>อัปโหลดไฟล์ HTML</label>
        <input type="file" name="html_file" class="form-control" accept=".html,.htm">
        <div style="font-size:12px; color:#0284c7; margin-top:4px;">
          * ไฟล์ HTML นี้จะถูกนำไปแสดงเป็นเนื้อหาหลักของหน้าเว็บ
        </div>
      </div>

      <div style="display:flex; gap:20px; margin-bottom:20px; padding:20px; background:#f8fafc; border-radius:8px;">
        <div class="form-group" style="flex:1; margin-bottom:0;">
          <label>แนบแบบฟอร์มไดนามิก (Optional)</label>
          <select name="form_id" class="form-control">
            <option value="">-- ไม่ใช้ฟอร์ม --</option>
            @foreach($forms as $form)
              <option value="{{ $form->id }}">{{ $form->name }}</option>
            @endforeach
          </select>
          <div style="font-size:12px; color:var(--text-muted); margin-top:4px;">
            เมื่อเลือกฟอร์ม ระบบจะนำฟอร์มไปแสดงที่ด้านล่างของเนื้อหาโดยอัตโนมัติ
          </div>
        </div>
        <div class="form-group" style="margin-bottom:0; display:flex; align-items:center;">
          <label style="display:flex; align-items:center; cursor:pointer;">
            <input type="checkbox" name="is_active" value="1" checked style="width:20px; height:20px; margin-right:8px;">
            <strong>เปิดใช้งานหน้านี้ทันที</strong>
          </label>
        </div>
      </div>

      <hr style="border-top:1px solid var(--border); margin:20px 0;">
      
      <h4 style="margin-bottom:16px;">SEO Settings</h4>
      <div class="form-group" style="margin-bottom:16px;">
        <label>Meta Title</label>
        <input type="text" name="meta_title" class="form-control" placeholder="ถ้าเว้นว่างจะใช้ Title หลัก">
      </div>
      <div class="form-group">
        <label>Meta Description</label>
        <textarea name="meta_description" class="form-control" rows="3"></textarea>
      </div>
    </div>
    
    <div class="card-footer" style="text-align:right;">
      <a href="{{ route('custom.admin.pages.index') }}" class="btn" style="margin-right:8px;">ยกเลิก</a>
      <button type="submit" class="btn btn-primary">บันทึก</button>
    </div>
  </form>
</div>
@endsection
