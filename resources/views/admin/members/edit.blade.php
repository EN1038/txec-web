@extends('layouts.admin')

@section('title', 'แก้ไขสมาชิก')
@section('page-title', 'แก้ไขสมาชิก')
@section('breadcrumb')
  <span>สมาชิก</span> <span>›</span> <a href="{{ route('custom.admin.members.index') }}">รายชื่อสมาชิก</a> <span>›</span> <span>แก้ไข</span>
@endsection

@section('content')
<div class="card" style="max-width: 600px; margin: 0 auto;">
  <div class="card-header">
    <div class="card-title">ฟอร์มแก้ไขสมาชิก: {{ $member->name }}</div>
  </div>
  <form method="POST" action="{{ route('custom.admin.members.update', $member->id) }}">
    @csrf
    @method('PUT')
    <div class="card-body">
      @if ($errors->any())
        <div class="alert alert-danger" style="color: #ef4444; background: #fef2f2; border: 1px solid #f87171; padding: 10px; border-radius: 6px; margin-bottom: 20px;">
          <ul style="margin: 0; padding-left: 20px;">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <div class="form-group full">
        <label>ชื่อ - นามสกุล *</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $member->name) }}" required>
      </div>
      
      <div class="form-group full" style="margin-top: 15px;">
        <label>อีเมล *</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $member->email) }}" required>
      </div>

      <div class="form-group full" style="margin-top: 15px;">
        <label>รหัสผ่าน (ปล่อยว่างไว้หากไม่ต้องการเปลี่ยน)</label>
        <input type="password" name="password" class="form-control" minlength="8">
      </div>

      <div class="form-group full" style="margin-top: 15px;">
        <label>ยืนยันรหัสผ่าน</label>
        <input type="password" name="password_confirmation" class="form-control" minlength="8">
      </div>

      <div class="form-group full" style="margin-top: 15px;">
        <label>สิทธิ์การใช้งาน (Role) *</label>
        <select name="role" class="form-control" required>
          <option value="member" {{ old('role', $member->role) == 'member' ? 'selected' : '' }}>User (ผู้ใช้งานทั่วไป)</option>
          <option value="admin" {{ old('role', $member->role) == 'admin' ? 'selected' : '' }}>Admin (ผู้ดูแลระบบ)</option>
        </select>
      </div>

      <div class="form-group full" style="margin-top: 15px;">
        <label>สถานะ *</label>
        <select name="status" class="form-control" required>
          <option value="active" {{ old('status', $member->status) == 'active' ? 'selected' : '' }}>Active (เปิดใช้งาน)</option>
          <option value="suspended" {{ old('status', $member->status) == 'suspended' ? 'selected' : '' }}>Inactive (ระงับการใช้งาน)</option>
        </select>
      </div>

      <div style="margin-top: 30px; display: flex; gap: 10px;">
        <button type="submit" class="btn btn-primary">บันทึกการแก้ไข</button>
        <a href="{{ route('custom.admin.members.index') }}" class="btn btn-secondary">ยกเลิก</a>
      </div>
    </div>
  </form>
</div>
@endsection
