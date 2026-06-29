@extends('layouts.admin')

@section('title', 'จัดการเมนูนำทางเว็บไซต์')

@section('page-title', 'จัดการเมนูนำทางเว็บไซต์')
@section('breadcrumb')
  <span>เมนูนำทาง</span>
@endsection

@section('styles')
<style>
  .menu-builder-container {
    display: flex;
    gap: 24px;
    align-items: flex-start;
  }
  .add-item-box {
    width: 320px;
    background: var(--white);
    padding: 20px;
    border-radius: 8px;
    border: 1px solid var(--border);
  }
  .structure-box {
    flex: 1;
    background: var(--white);
    padding: 20px;
    border-radius: 8px;
    border: 1px solid var(--border);
  }
  
  .sortable-list {
    list-style: none;
    padding: 0;
    margin: 0;
    min-height: 50px;
  }
  .sortable-list .sortable-list {
    padding-left: 24px;
    margin-top: 8px;
  }
  .sortable-item {
    background: #f8fafc;
    border: 1px solid #cbd5e1;
    margin-bottom: 8px;
    border-radius: 4px;
  }
  .sortable-item-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 16px;
    cursor: grab;
  }
  .sortable-item-header:active {
    cursor: grabbing;
  }
  .item-actions button {
    background: none;
    border: none;
    color: #ef4444;
    cursor: pointer;
    font-size: 12px;
  }
</style>
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
@endsection

@section('content')
<div class="menu-builder-container">
  
  <div class="add-item-box">
    <h4 style="margin-top:0;">เพิ่มลิงก์ใหม่</h4>
    <div class="form-group" style="margin-bottom:12px;">
      <label>ข้อความลิงก์ (Title)</label>
      <input type="text" id="addTitle" class="form-control" style="width:100%;">
    </div>
    <div class="form-group" style="margin-bottom:12px;">
      <label>URL</label>
      <input type="text" id="addUrl" class="form-control" style="width:100%;" placeholder="https:// หรือ /path">
    </div>
    <div class="form-group" style="margin-bottom:16px;">
      <label>การเปิดลิงก์ (Target)</label>
      <select id="addTarget" class="form-control" style="width:100%;">
        <option value="_self">หน้าเดิม (_self)</option>
        <option value="_blank">แท็บใหม่ (_blank)</option>
      </select>
    </div>
    <button type="button" class="btn btn-primary" style="width:100%;" onclick="addMenuItem()">เพิ่มลงในโครงสร้าง</button>
  </div>

  <div class="structure-box">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
      <h4 style="margin:0;">โครงสร้างเมนู</h4>
      <div style="display:flex; align-items:center; gap:16px;">
        <form action="{{ route('custom.admin.menus.update', $menu->id) }}" method="POST" style="margin:0;">
          @csrf
          @method('PUT')
          <input type="hidden" name="name" value="{{ $menu->name }}">
          <input type="hidden" name="location" value="{{ $menu->location }}">
          <label class="toggle-switch" style="display:flex; align-items:center; gap:8px; cursor:pointer; margin:0;">
            <input type="checkbox" name="is_hidden" value="1" {{ $menu->is_hidden ? 'checked' : '' }} onchange="this.form.submit()" style="accent-color: var(--primary);">
            <span style="font-size:14px; color:var(--text);">ซ่อนเมนูนำทาง</span>
          </label>
        </form>
        <form action="{{ route('custom.admin.menus.update_items', $menu->id) }}" method="POST" id="saveForm" style="margin:0;">
          @csrf
          <input type="hidden" name="menu_data" id="menuDataInput">
          <button type="button" class="btn btn-primary" onclick="saveMenu()">บันทึกโครงสร้าง</button>
        </form>
      </div>
    </div>

    <ul id="menuList" class="sortable-list">
      @foreach($menu->items as $item)
        @include('admin.menus.partials.item', ['item' => $item])
      @endforeach
    </ul>
    
    <div style="font-size:13px; color:var(--text-muted); margin-top:16px;">
      * สามารถลากและวาง (Drag & Drop) เพื่อจัดเรียงลำดับ หรือลากซ้อนกันเพื่อทำเป็นเมนูย่อย (Dropdown) ได้
    </div>
  </div>

</div>

<script>
let sortables = [];

function initSortable(el) {
  sortables.push(new Sortable(el, {
    group: 'nested',
    animation: 150,
    fallbackOnBody: true,
    swapThreshold: 0.65,
    onEnd: function() {
      // Refresh sortables for any empty nested lists
      document.querySelectorAll('.sortable-list').forEach(list => {
        if (!list.hasAttribute('data-sortable-initialized')) {
          list.setAttribute('data-sortable-initialized', 'true');
          initSortable(list);
        }
      });
    }
  }));
}

document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.sortable-list').forEach(el => {
    el.setAttribute('data-sortable-initialized', 'true');
    initSortable(el);
  });
});

function addMenuItem() {
  const title = document.getElementById('addTitle').value;
  const url = document.getElementById('addUrl').value;
  const target = document.getElementById('addTarget').value;
  
  if(!title) { alert('กรุณากรอกข้อความลิงก์'); return; }

  const id = 'new_' + Date.now();
  const li = document.createElement('li');
  li.className = 'sortable-item';
  li.dataset.title = title;
  li.dataset.url = url;
  li.dataset.target = target;
  
  li.dataset.hidden = '0';
  
  li.innerHTML = `
    <div class="sortable-item-header">
      <div><strong>${title}</strong> <span style="color:#94a3b8; font-size:12px; margin-left:8px;">${url}</span></div>
      <div class="item-actions" style="display:flex; align-items:center; gap:12px;">
        <button type="button" onclick="toggleItemVisibility(this)" style="color: #3b82f6;" title="ซ่อน/แสดง">
          <svg class="eye-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle>
          </svg>
        </button>
        <button type="button" onclick="this.closest('.sortable-item').remove()">ลบ</button>
      </div>
    </div>
    <ul class="sortable-list" data-sortable-initialized="true"></ul>
  `;

  document.getElementById('menuList').appendChild(li);
  initSortable(li.querySelector('ul'));

  // clear
  document.getElementById('addTitle').value = '';
  document.getElementById('addUrl').value = '';
}

function getHierarchy(root) {
  const data = [];
  root.querySelectorAll(':scope > .sortable-item').forEach(li => {
    const childrenUl = li.querySelector(':scope > .sortable-list');
    data.push({
      title: li.dataset.title,
      url: li.dataset.url,
      target: li.dataset.target,
      is_hidden: li.dataset.hidden === '1' ? 1 : 0,
      children: childrenUl ? getHierarchy(childrenUl) : []
    });
  });
  return data;
}

function saveMenu() {
  const data = getHierarchy(document.getElementById('menuList'));
  document.getElementById('menuDataInput').value = JSON.stringify(data);
  document.getElementById('saveForm').submit();
}

function toggleItemVisibility(btn) {
  const li = btn.closest('.sortable-item');
  const header = li.querySelector('.sortable-item-header');
  const isHidden = li.dataset.hidden === '1';
  const newHidden = !isHidden;
  
  li.dataset.hidden = newHidden ? '1' : '0';
  header.style.opacity = newHidden ? '0.6' : '1';
  btn.style.color = newHidden ? '#94a3b8' : '#3b82f6';
  
  const icon = btn.querySelector('.eye-icon');
  if (newHidden) {
    icon.innerHTML = '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line>';
  } else {
    icon.innerHTML = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle>';
  }
}
</script>
@endsection
