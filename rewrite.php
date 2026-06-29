<?php
$content = file_get_contents("c:\\Web\\web_taxi\\resources\\views\\txec\\article-detail.blade.php");

$topPart = substr($content, 0, strpos($content, "@section('content')"));
$endPartPos = strpos($content, "  @if(\$article->allow_comments && \$article->comment_placement === 'popup')");
if ($endPartPos === false) {
    $endPartPos = strpos($content, "@endsection");
}
$endPart = substr($content, $endPartPos);

$newHtml = <<<'EOT'
@section('content')
<div style="background: var(--light-bg); border-bottom: 1px solid #e5e7eb; padding: 40px 20px 60px;">
  <div style="max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: 1fr 340px; gap: 60px; align-items: start;">
    
    <!-- Left Column: Main Content -->
    <main>
      <!-- Breadcrumb -->
      <div style="margin-bottom: 24px; font-size: 14px; color: var(--text-muted); font-weight: 500;">
        <a href="/" style="color: var(--text-muted); text-decoration: none;">????????</a> / 
        <a href="{{ route('txec.articles') }}" style="color: var(--text-muted); text-decoration: none;">??????</a> / 
        <span style="color: var(--navy); font-weight: 600;">{{ $article->category ? $article->category->name_th : '??????' }}</span>
      </div>

      <!-- Tags -->
      <div style="display: flex; gap: 8px; margin-bottom: 24px; flex-wrap: wrap;">
        @if($article->category)
          <span style="background: rgba(37, 99, 235, 0.1); color: var(--blue); padding: 4px 14px; border-radius: 100px; font-size: 13px; font-weight: 700;">{{ $article->category->name_th }}</span>
        @endif
        @if($article->tags_input)
          @foreach(explode(',', $article->tags_input) as $tag)
            <span style="background: rgba(37, 99, 235, 0.1); color: var(--blue); padding: 4px 14px; border-radius: 100px; font-size: 13px; font-weight: 700;">{{ trim($tag) }}</span>
          @endforeach
        @endif
      </div>

      <!-- Title -->
      <h1 class="article-title" style="font-size: 40px; font-weight: 800; color: var(--navy); line-height: 1.3; margin-bottom: 20px; letter-spacing: -0.5px;">
        {{ app()->getLocale() === 'en' && !empty($article->title_en) ? $article->title_en : $article->title }}
      </h1>

      <!-- Meta (Date & Reading Time) -->
      <div style="color: var(--text-muted); font-size: 15px; margin-bottom: 40px; display: flex; align-items: center; gap: 12px; font-weight: 500;">
        <span>{{ $article->published_at ? $article->published_at->translatedFormat('d M Y') : 'N/A' }}</span>
        <span style="color: #d1d5db;">•</span>
        <span>???? {{ $article->reading_time ?? 3 }} ????</span>
      </div>

      <!-- Featured Image -->
      @if($article->featured_image)
      <div style="margin-bottom: 40px; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.05);">
        <img src="{{ Storage::url($article->featured_image) }}" alt="{{ $article->title }}" style="width: 100%; height: auto; display: block;" />
      </div>
      @endif

      <!-- Content -->
      <div class="article-content" style="font-size: 17px; line-height: 1.8; color: var(--text); background: #fff; padding: 40px; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); border: 1px solid #e5e7eb;">
        {!! app()->getLocale() === 'en' && !empty($article->content_en) ? $article->content_en : $article->content !!}
      </div>

      <!-- COMMENTS -->
      @if($article->allow_comments)
      <div style="margin-top: 60px;">
        <h3 style="font-size: 24px; font-weight: 800; color: var(--navy); margin-bottom: 24px;">{{ isset($commentForm) ? '????????' : '???????????' }}</h3>
        
        @if(session('success'))
          <div style="padding: 12px; background: #ecfdf5; color: #065f46; border-radius: 8px; margin-bottom: 24px;">
            {{ session('success') }}
          </div>
        @endif
        
        <div style="background: #fff; padding: 24px; border-radius: 16px; border: 1px solid #e5e7eb; box-shadow: 0 4px 20px rgba(0,0,0,0.03); margin-bottom: 40px;">
          @php
            $hasScript = false;
            if(isset($commentForm) && $commentForm->customFields) {
               $hasScript = stripos(json_encode($commentForm->customFields), '<script') !== false;
            }
          @endphp
          @if(isset($commentForm))
            <form action="{{ route('txec.comment.submit', ['type' => 'article', 'id' => $article->id]) }}" method="POST">
              @csrf
              <x-dynamic-fields :form="$commentForm" :oldValues="old('custom_fields', [])" />
              @if(!$hasScript)
              <div style="text-align: right; margin-top: 16px;">
                <button type="submit" class="btn-submit" style="padding: 10px 24px; font-size: 14px; background: var(--blue); color: white; border: none; border-radius: 8px; cursor: pointer; font-weight:bold;">??????????????</button>
              </div>
              @endif
            </form>
          @else
            <form action="{{ route('txec.comment.submit', ['type' => 'article', 'id' => $article->id]) }}" method="POST">
              @csrf
              <div class="form-group" style="margin-bottom:16px;">
                <textarea name="custom_fields[comment]" rows="4" class="form-control" style="width: 100%; border-radius: 8px; border: 1px solid #d1d5db; padding: 12px; font-family: inherit;" placeholder="???????????????????????????..." required></textarea>
              </div>
              <div style="text-align: right;">
                <button type="submit" class="btn-submit" style="padding: 10px 24px; font-size: 14px; background: var(--blue); color: white; border: none; border-radius: 8px; cursor: pointer; font-weight:bold;">??????????????</button>
              </div>
            </form>
          @endif
        </div>

        <div class="comments-list">
          @foreach($article->comments()->latest()->get() as $comment)
            <div style="padding: 20px; border: 1px solid #e5e7eb; border-radius: 12px; background: #fff; margin-bottom: 16px;">
              <div style="display: flex; gap: 16px;">
                <div style="width: 40px; height: 40px; border-radius: 50%; background: var(--navy); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">
                  {{ substr($comment->user->name ?? 'A', 0, 1) }}
                </div>
                <div style="flex: 1;">
                  <div style="font-weight: 700; color: var(--navy); margin-bottom: 4px;">{{ $comment->user->name ?? 'Anonymous' }} <span style="font-size: 12px; color: var(--text-muted); font-weight: normal; margin-left: 8px;">{{ $comment->created_at->diffForHumans() }}</span></div>
                  <div style="font-size: 15px; color: var(--text); line-height: 1.6; margin-top: 8px;">
                    @if(is_array($comment->custom_fields))
                      @foreach($comment->custom_fields as $key => $val)
                          @if(!is_array($val))
                             <div style="margin-bottom: 4px;">{!! nl2br(e($val)) !!}</div>
                          @endif
                      @endforeach
                    @endif
                  </div>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
      @endif

    </main>

    <!-- Right Column: Sidebar -->
    <aside style="position: sticky; top: 100px;">
      
      <!-- Social Share -->
      <div style="margin-bottom: 40px; padding: 24px; background: #fff; border-radius: 16px; border: 1px solid #e5e7eb; box-shadow: 0 4px 20px rgba(0,0,0,0.03);">
        <h3 style="font-size: 16px; font-weight: 800; color: var(--navy); margin-bottom: 16px;">?????????????</h3>
        <div style="display: flex; gap: 12px;">
          <!-- FB -->
          <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" style="width: 40px; height: 40px; border-radius: 50%; background: #f3f4f6; display: flex; align-items: center; justify-content: center; color: var(--navy); text-decoration: none; transition: all 0.2s;" onmouseover="this.style.background='#1877F2'; this.style.color='#fff';" onmouseout="this.style.background='#f3f4f6'; this.style.color='var(--navy)';">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg>
          </a>
          <!-- X/Twitter -->
          <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($article->title) }}" target="_blank" style="width: 40px; height: 40px; border-radius: 50%; background: #f3f4f6; display: flex; align-items: center; justify-content: center; color: var(--navy); text-decoration: none; transition: all 0.2s;" onmouseover="this.style.background='#1DA1F2'; this.style.color='#fff';" onmouseout="this.style.background='#f3f4f6'; this.style.color='var(--navy)';">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4l11.733 16h4.267l-11.733 -16z"></path><path d="M4 20l6.768 -6.768m2.46 -2.46l6.772 -6.772"></path></svg>
          </a>
          <!-- LinkedIn -->
          <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(url()->current()) }}" target="_blank" style="width: 40px; height: 40px; border-radius: 50%; background: #f3f4f6; display: flex; align-items: center; justify-content: center; color: var(--navy); text-decoration: none; transition: all 0.2s;" onmouseover="this.style.background='#0A66C2'; this.style.color='#fff';" onmouseout="this.style.background='#f3f4f6'; this.style.color='var(--navy)';">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path><rect x="2" y="9" width="4" height="12"></rect><circle cx="4" cy="4" r="2"></circle></svg>
          </a>
          <!-- Copy -->
          <button onclick="navigator.clipboard.writeText('{{ url()->current() }}'); alert('???????????????');" style="width: 40px; height: 40px; border-radius: 50%; background: #f3f4f6; display: flex; align-items: center; justify-content: center; color: var(--navy); text-decoration: none; transition: all 0.2s; border: none; cursor: pointer;" onmouseover="this.style.background='var(--blue)'; this.style.color='#fff';" onmouseout="this.style.background='#f3f4f6'; this.style.color='var(--navy)';">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path></svg>
          </button>
        </div>
      </div>

      <!-- Related -->
      <div style="background: #fff; padding: 24px; border-radius: 16px; border: 1px solid #e5e7eb; box-shadow: 0 4px 20px rgba(0,0,0,0.03);">
        <h3 style="font-size: 16px; font-weight: 800; color: var(--navy); margin-bottom: 20px; padding-bottom: 12px; border-bottom: 1px solid #f3f4f6;">???????????????????</h3>
        <div style="display: flex; flex-direction: column; gap: 20px;">
          @foreach($relatedArticles as $related)
          <a href="{{ route('txec.article.detail', $related->frontend_slug) }}" style="display: flex; gap: 16px; text-decoration: none; align-items: center;" class="related-sidebar-item">
             <div style="width: 100px; height: 70px; border-radius: 8px; overflow: hidden; flex-shrink: 0; background: #f3f4f6;">
                <img src="{{ Storage::url($related->featured_image) }}" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.style.display='none'" />
             </div>
             <div>
                <h4 style="font-size: 14px; font-weight: 700; color: var(--navy); line-height: 1.4; margin-bottom: 6px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; transition: color 0.2s;">{{ $related->title }}</h4>
                <span style="font-size: 12px; color: var(--text-muted); font-weight: 500;">{{ $related->published_at ? $related->published_at->translatedFormat('d M Y') : 'N/A' }}</span>
             </div>
          </a>
          @endforeach
        </div>
      </div>

    </aside>
  </div>
</div>

<style>
.related-sidebar-item:hover h4 { color: var(--blue) !important; }
@media (max-width: 900px) {
  div[style*="grid-template-columns: 1fr 340px;"] {
    grid-template-columns: 1fr !important;
  }
  aside[style*="position: sticky;"] {
    position: static !important;
  }
}
</style>

EOT;

file_put_contents("c:\\Web\\web_taxi\\resources\\views\\txec\\article-detail.blade.php", $topPart . $newHtml . $endPart);
?>
