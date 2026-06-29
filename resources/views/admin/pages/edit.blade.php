@extends('layouts.admin')

@section('title', 'แก้ไขหน้าเว็บ: ' . $page->slug)

@section('page-title', 'แก้ไขหน้าเว็บ')
@section('breadcrumb')
  <a href="{{ route('custom.admin.pages.index') }}" style="color:var(--text-muted);text-decoration:none;">หน้าเว็บ</a> › แก้ไข
@endsection



@section('content')
<div class="card" style="max-width:900px; margin:0 auto;">
  <form action="{{ route('custom.admin.pages.update', $page->id) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')
    
    <div class="card-body">
      <div class="form-group" style="margin-bottom:20px;">
        <label>URL Slug (ชื่ออ้างอิงหน้าเว็บ) <span class="text-danger">*</span></label>
        <input type="text" name="slug" class="form-control" value="{{ $page->slug }}" required>
        <div style="font-size:12px; color:var(--text-muted); margin-top:4px;">
          ใช้สำหรับระบุ URL และเป็นชื่อเรียกของหน้าเว็บนี้ (ภาษาอังกฤษ ตัวเลข หรือขีดกลางเท่านั้น)
        </div>
      </div>

      <div class="form-group" style="margin-bottom:20px; padding:20px; background:#f0f9ff; border:1px solid #bae6fd; border-radius:8px;">
        <label>อัปโหลดไฟล์ HTML</label>
        
        @if($page->html_file_path)
          <div style="margin-bottom:12px; padding:10px; background:#e0f2fe; border-radius:6px; display:inline-block;">
            <span style="color:#0369a1; font-weight:600;">มีการอัปโหลดไฟล์ HTML ไว้แล้ว</span>
          </div>
        @endif
        
        <input type="file" name="html_file" class="form-control" accept=".html,.htm">
        <div style="font-size:12px; color:#0284c7; margin-top:4px;">
          * หากคุณอัปโหลดไฟล์ HTML ใหม่ ระบบจะใช้ไฟล์นี้ <strong>แทนไฟล์เดิม</strong>
        </div>
      </div>

      <div style="display:flex; gap:20px; margin-bottom:20px; padding:20px; background:#f8fafc; border-radius:8px;">
        <div class="form-group" style="flex:1; margin-bottom:0;">
          <label>แนบแบบฟอร์มไดนามิก (Optional)</label>
          <select name="form_id" class="form-control">
            <option value="">-- ไม่ใช้ฟอร์ม --</option>
            @foreach($forms as $form)
              <option value="{{ $form->id }}" {{ $page->form_id == $form->id ? 'selected' : '' }}>{{ $form->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group" style="margin-bottom:0; display:flex; align-items:center;">
          <label style="display:flex; align-items:center; cursor:pointer;">
            <input type="checkbox" name="is_active" value="1" {{ $page->is_active ? 'checked' : '' }} style="width:20px; height:20px; margin-right:8px;">
            <strong>เปิดใช้งานหน้านี้</strong>
          </label>
        </div>
      </div>

      <hr style="border-top:1px solid var(--border); margin:20px 0;">
      
      <h4 style="margin-bottom:16px;">SEO Settings</h4>
      <div class="form-group" style="margin-bottom:16px;">
        <label>Meta Title</label>
        <input type="text" name="meta_title" class="form-control" value="{{ $page->meta_title }}">
      </div>
      <div class="form-group">
        <label>Meta Description</label>
        <textarea name="meta_description" class="form-control" rows="3">{{ $page->meta_description }}</textarea>
      </div>
    </div>
    
    <div class="card-footer" style="text-align:right;">
      <a href="{{ route('custom.admin.pages.index') }}" class="btn" style="margin-right:8px;">ยกเลิก</a>
      <button type="submit" class="btn btn-primary">อัปเดตข้อมูล</button>
    </div>
  </form>
</div>
@endsection


