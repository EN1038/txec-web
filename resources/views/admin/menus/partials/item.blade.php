<li class="sortable-item" data-title="{{ $item->title }}" data-url="{{ $item->url }}" data-target="{{ $item->target }}" data-hidden="{{ $item->is_hidden ? '1' : '0' }}">
  <div class="sortable-item-header" style="{{ $item->is_hidden ? 'opacity: 0.6;' : '' }}">
    <div>
      <strong>{{ $item->title }}</strong> 
      <span style="color:#94a3b8; font-size:12px; margin-left:8px;">{{ $item->url }}</span>
    </div>
    <div class="item-actions" style="display:flex; align-items:center; gap:12px;">
      <button type="button" onclick="toggleItemVisibility(this)" style="color: {{ $item->is_hidden ? '#94a3b8' : '#3b82f6' }};" title="ซ่อน/แสดง">
        <svg class="eye-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          @if($item->is_hidden)
            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line>
          @else
            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle>
          @endif
        </svg>
      </button>
      <button type="button" onclick="this.closest('.sortable-item').remove()">ลบ</button>
    </div>
  </div>
  <ul class="sortable-list">
    @foreach($item->children as $child)
      @include('admin.menus.partials.item', ['item' => $child])
    @endforeach
  </ul>
</li>
