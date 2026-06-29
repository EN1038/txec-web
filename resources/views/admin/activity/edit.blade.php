@extends('layouts.admin')
@section('title', 'แก้ไขกิจกรรม')
@section('page-title', 'กิจกรรม')
@section('breadcrumb')
<a href="{{ route('custom.admin.blog.index') }}" style="color:var(--text-sub);text-decoration:none;">กิจกรรมทั้งหมด</a> / แก้ไขกิจกรรม
@endsection


@section('content')
<form id="main-form" action="{{ route('custom.admin.blog.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
  @csrf
  @method('PUT')
  <input type="hidden" name="content_type" value="{{ $blog->content_type ?? 'activity' }}">
  <input type="hidden" name="agenda_json" id="agenda_json_input">

  @if($errors->any())
    <div style="background:#FEF2F2;border:1px solid #FECACA;border-radius:10px;padding:14px 18px;margin-bottom:20px;color:#DC2626;font-size:13px;">
      <strong>พบข้อผิดพลาด:</strong>
      <ul style="margin:6px 0 0 16px;padding:0;">
        @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
      </ul>
    </div>
  @endif

  @include('admin.activity._form')
</form>
@endsection

