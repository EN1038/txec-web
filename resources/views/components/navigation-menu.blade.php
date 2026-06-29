@props(['location' => 'header', 'class' => 'nav-links'])
@php
    $menu = \App\Models\Menu::with(['items' => function($q) {
        $q->whereNull('parent_id')->orderBy('order');
    }, 'items.children' => function($q) {
        $q->orderBy('order');
    }])->where('location', $location)->first();
@endphp
<ul class="{{ $class }}">
    @if($menu && !$menu->is_hidden)
        @foreach($menu->items as $item)
            @if($item->is_hidden) @continue @endif
            @if($item->children->count() > 0)
                <li class="has-dropdown">
                    <a href="{{ $item->url }}">{{ $item->title }}</a>
                    <div class="dropdown-menu">
                        <div class="dropdown-inner">
                            @foreach($item->children as $child)
                                @if($child->is_hidden) @continue @endif
                                <a href="{{ $child->url }}">{{ $child->title }}</a>
                            @endforeach
                        </div>
                    </div>
                </li>
            @else
                <li><a href="{{ $item->url }}">{{ $item->title }}</a></li>
            @endif
        @endforeach
    @endif
</ul>
