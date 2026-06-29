@extends('layouts.admin')

@section('title', 'จัดการสมาชิก')
@section('page-title', 'รายชื่อสมาชิกทั้งหมด')
@section('breadcrumb')
  <span>สมาชิก</span> <span>›</span> <span>รายชื่อสมาชิก</span>
@endsection

@section('content')
<div class="card">
  <div class="toolbar" style="justify-content: space-between; align-items: center; display: flex; flex-wrap: wrap; gap: 10px;">
    <div style="flex: 1;"></div>
    <button type="button" onclick="openMemberModal()" class="btn btn-primary" style="white-space: nowrap; display:flex; align-items:center; gap:6px;">
      <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 20px; height: 20px;">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
      </svg>
      เพิ่มสมาชิกใหม่
    </button>
  </div>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>ชื่อ - นามสกุล</th>
          <th>อีเมล</th>
          <th>สิทธิ์การใช้งาน (Role)</th>
          <th>สถานะ</th>
          <th>วันที่สมัคร</th>
          <th style="width: 100px;">การดำเนินการ</th>
        </tr>
      </thead>
      <tbody>
        @forelse($members as $member)
        <tr>
          <td>
            <div class="td-title">{{ $member->name }}</div>
          </td>
          <td>
            <div class="td-sub">{{ $member->email }}</div>
          </td>
          <td>
            @if($member->role === 'admin' || $member->role === 'superadmin')
              <span class="badge" style="background:#3b82f6; color:#fff; padding:4px 8px; border-radius:4px; font-size:12px; display:inline-block;">Admin</span>
            @else
              <span class="badge" style="background:#e5e7eb; color:#374151; padding:4px 8px; border-radius:4px; font-size:12px; display:inline-block;">User</span>
            @endif
          </td>
          <td>
            @if($member->status === 'active')
              <span style="color:#10b981; font-weight:600; font-size:14px;">● Active</span>
            @elseif($member->status === 'pending')
              <span style="color:#f59e0b; font-weight:600; font-size:14px;">● Pending</span>
            @elseif($member->status === 'cancelled')
              <span style="color:#6b7280; font-weight:600; font-size:14px;">● Cancelled</span>
            @else
              <span style="color:#ef4444; font-weight:600; font-size:14px;">● Inactive</span>
            @endif
          </td>
          <td>
            <div class="td-sub">{{ $member->created_at ? $member->created_at->format('d/m/Y H:i') : '-' }}</div>
          </td>
          <td>
            <div class="row-actions">
              <button type="button" onclick="openMemberModal({{ $member->id }}, '{{ addslashes($member->name) }}', '{{ addslashes($member->email) }}', '{{ $member->role }}', '{{ $member->status }}')" class="action-icon-btn edit" title="แก้ไข" style="border:none; background:none; cursor:pointer; padding:0;">
                <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:20px; height:20px;"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" /></svg>
              </button>
              @if(auth()->id() !== $member->id)
              <form action="{{ route('custom.admin.members.destroy', $member->id) }}" method="POST" onsubmit="return confirm('ยืนยันการลบสมาชิกรายนี้?');" style="margin:0;">
                @csrf
                @method('DELETE')
                <button type="submit" class="action-icon-btn delete" title="ลบ">
                  <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" /></svg>
                </button>
              </form>
              @endif
            </div>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="6" style="text-align:center; padding: 40px; color: var(--text-sub);">ไม่พบข้อมูลสมาชิก</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($members->hasPages())
    <div style="padding: 16px 20px; border-top: 1px solid var(--border);">
      {{ $members->links() }}
    </div>
  @endif
</div>

<!-- Modal -->
<div id="memberModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:9999; align-items:center; justify-content:center;">
  <div class="card" style="width: 100%; max-width: 500px; margin: 20px; animation: modalFadeIn 0.2s ease-out; max-height: 90vh; overflow-y: auto;">
    <div class="card-body">
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <h2 id="modalTitle" style="font-size:18px; font-weight:600; margin:0;">เพิ่มสมาชิกใหม่</h2>
        <button type="button" onclick="closeMemberModal()" style="background:none; border:none; cursor:pointer; color:#6b7280;">
          <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
      </div>

      @if ($errors->any())
        <div class="alert alert-danger" style="color: #ef4444; background: #fef2f2; border: 1px solid #f87171; padding: 10px; border-radius: 6px; margin-bottom: 20px;">
          <ul style="margin: 0; padding-left: 20px;">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif
      
      <form id="memberForm" action="{{ route('custom.admin.members.store') }}" method="POST">
        @csrf
        <div id="methodPut"></div>
        <input type="hidden" name="member_id" id="memberId" value="{{ old('member_id') }}">

        <div class="form-group full" style="margin-bottom:15px;">
          <label>ชื่อ - นามสกุล *</label>
          <input type="text" name="name" id="memberName" class="form-control" value="{{ old('name') }}" required>
        </div>
        
        <div class="form-group full" style="margin-bottom:15px;">
          <label>อีเมล *</label>
          <input type="email" name="email" id="memberEmail" class="form-control" value="{{ old('email') }}" required>
        </div>

        <div class="form-group full" style="margin-bottom:15px;">
          <label id="passwordLabel">รหัสผ่าน *</label>
          <input type="password" name="password" id="memberPassword" class="form-control" minlength="8">
          <small id="passwordHelp" style="color:var(--text-sub)">รหัสผ่านอย่างน้อย 8 ตัวอักษร</small>
        </div>

        <div class="form-group full" style="margin-bottom:15px;">
          <label id="passwordConfirmLabel">ยืนยันรหัสผ่าน *</label>
          <input type="password" name="password_confirmation" id="memberPasswordConfirm" class="form-control" minlength="8">
        </div>

        <div class="form-group full" style="margin-bottom:15px;">
          <label>สิทธิ์การใช้งาน (Role) *</label>
          <select name="role" id="memberRole" class="form-control" required>
            <option value="member" {{ old('role') == 'member' ? 'selected' : '' }}>User (ผู้ใช้งานทั่วไป)</option>
            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin (ผู้ดูแลระบบ)</option>
          </select>
        </div>

        <div class="form-group full" style="margin-bottom:15px;">
          <label>สถานะ *</label>
          <select name="status" id="memberStatus" class="form-control" required>
            <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active (เปิดใช้งาน)</option>
            <option value="suspended" {{ old('status') == 'suspended' ? 'selected' : '' }}>Inactive (ระงับการใช้งาน)</option>
          </select>
        </div>

        <div style="margin-top: 30px; display: flex; gap: 10px;">
          <button type="button" onclick="closeMemberModal()" class="btn btn-secondary">ยกเลิก</button>
          <button type="submit" class="btn btn-primary">บันทึกข้อมูล</button>
        </div>
      </form>
    </div>
  </div>
</div>

<style>
  @keyframes modalFadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
  }
</style>

<script>
  function openMemberModal(id = null, name = '', email = '', role = 'member', status = 'active', fromError = false) {
    const modal = document.getElementById('memberModal');
    const form = document.getElementById('memberForm');
    const methodPut = document.getElementById('methodPut');
    const title = document.getElementById('modalTitle');
    const passwordInput = document.getElementById('memberPassword');
    const passwordConfirmInput = document.getElementById('memberPasswordConfirm');
    const passwordLabel = document.getElementById('passwordLabel');
    const passwordConfirmLabel = document.getElementById('passwordConfirmLabel');
    const passwordHelp = document.getElementById('passwordHelp');
    
    document.getElementById('memberId').value = id || '';
    
    if (id) {
      title.textContent = 'แก้ไขสมาชิก';
      form.action = `/myadmin/members/${id}`;
      methodPut.innerHTML = '@method("PUT")';
      passwordInput.removeAttribute('required');
      passwordConfirmInput.removeAttribute('required');
      passwordLabel.textContent = 'รหัสผ่าน (ปล่อยว่างไว้หากไม่ต้องการเปลี่ยน)';
      passwordConfirmLabel.textContent = 'ยืนยันรหัสผ่าน';
      passwordHelp.style.display = 'none';
    } else {
      title.textContent = 'เพิ่มสมาชิกใหม่';
      form.action = '{{ route("custom.admin.members.store") }}';
      methodPut.innerHTML = '';
      passwordInput.setAttribute('required', 'required');
      passwordConfirmInput.setAttribute('required', 'required');
      passwordLabel.textContent = 'รหัสผ่าน *';
      passwordConfirmLabel.textContent = 'ยืนยันรหัสผ่าน *';
      passwordHelp.style.display = 'block';
    }
    
    if (!fromError) {
      document.getElementById('memberName').value = name;
      document.getElementById('memberEmail').value = email;
      document.getElementById('memberRole').value = role;
      document.getElementById('memberStatus').value = status;
    }
    
    modal.style.display = 'flex';
  }
  
  function closeMemberModal() {
    document.getElementById('memberModal').style.display = 'none';
  }

  // Close modal when clicking outside
  document.getElementById('memberModal').addEventListener('click', function(e) {
    if (e.target === this) {
      closeMemberModal();
    }
  });

  @if($errors->any())
    document.addEventListener("DOMContentLoaded", function() {
      const oldId = '{{ old("member_id") }}';
      openMemberModal(oldId || null, '', '', '', '', true);
    });
  @endif
</script>
@endsection
