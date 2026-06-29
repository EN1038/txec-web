@props(['location' => 'header'])
@php
    $menu = \App\Models\Menu::with(['items' => function($q) {
        $q->whereNull('parent_id')->orderBy('order');
    }, 'items.children' => function($q) {
        $q->orderBy('order');
    }])->where('location', $location)->first();
@endphp
@if($menu && !$menu->is_hidden)
    <div class="m-nav-group">
        @foreach($menu->items as $item)
            @if($item->is_hidden) @continue @endif
            @if($item->children->count() > 0)
                <div class="m-nav-group">
                    <a href="#" class="m-nav-link" onclick="this.nextElementSibling.style.display = this.nextElementSibling.style.display === 'none' ? 'flex' : 'none'; return false;">
                        {{ $item->title }}
                        <svg class="chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-left:auto"><polyline points="6 9 12 15 18 9"></polyline></svg>
                    </a>
                    <div class="m-nav-sub" style="display:none;">
                        @foreach($item->children as $child)
                            @if($child->is_hidden) @continue @endif
                            <a href="{{ $child->url }}">{{ $child->title }}</a>
                        @endforeach
                    </div>
                </div>
            @else
                <a href="{{ $item->url }}" class="m-nav-link">{{ $item->title }}</a>
            @endif
        @endforeach
    </div>
@endif
