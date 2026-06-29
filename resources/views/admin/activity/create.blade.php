@extends('layouts.admin')
@section('title', 'เพิ่มกิจกรรมใหม่')
@section('page-title', 'กิจกรรม')
@section('breadcrumb')
<a href="{{ route('custom.admin.blog.index') }}" style="color:var(--text-sub);text-decoration:none;">กิจกรรมทั้งหมด</a> / เพิ่มกิจกรรมใหม่
@endsection

@section('content')
<form id="main-form" action="{{ route('custom.admin.blog.store') }}" method="POST" enctype="multipart/form-data">
  @csrf
  <input type="hidden" name="content_type" value="activity">
  <input type="hidden" name="agenda_json" id="agenda_json_input">

  @if($errors->any())
    <div style="background:#FEF2F2;border:1px solid #FECACA;border-radius:10px;padding:14px 18px;margin-bottom:20px;color:#DC2626;font-size:13px;">
      <strong style="display:block;margin-bottom:6px;">กรุณาแก้ไขข้อผิดพลาดต่อไปนี้:</strong>
      <ul style="margin-left:20px;list-style-type:disc;">
        @foreach($errors->all() as $err)
          <li>{{ $err }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  @include('admin.activity._form', ['blog' => new \App\Models\Article()])
</form>
@endsection
