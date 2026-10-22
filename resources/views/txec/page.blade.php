@extends('layouts.txec')

@section('title', $page->meta_title ?? $page->slug . ' — TXEC')

@section('seo')
    @if($page->meta_description)
        <meta name="description" content="{{ $page->meta_description }}">
    @endif
@endsection

@section('content')
<div class="page-container" style="padding-top:120px; padding-bottom:60px; min-height:60vh;">
    <div class="container">
        
        <div class="page-content" style="line-height: 1.8; font-size: 16px;">
            @if(isset($htmlContent) && $htmlContent)
                {!! $htmlContent !!}
            @endif
        </div>

        @if($page->form_id && isset($form))
            <hr style="margin: 60px 0; border: none; border-top: 1px solid var(--border);">
            <div class="page-form-container" style="background: #fff; padding: 40px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); max-width: 800px; margin: 0 auto;">
                <h3 style="margin-top:0; margin-bottom:24px;">{{ $form->name }}</h3>
                <form action="{{ route('txec.page.submit', $page->slug) }}" method="POST">
                    @csrf
                    <input type="hidden" name="form_id" value="{{ $form->id }}">
                    <input type="hidden" name="page_id" value="{{ $page->id }}">
                    
                    @foreach($form->customFields as $field)
                        <div class="form-group" style="margin-bottom: 20px;">
                            <label style="display:block; margin-bottom:8px; font-weight:600;">
                                {{ $field->label }} 
                                @if($field->is_required) <span style="color:#ef4444;">*</span> @endif
                            </label>
                            
                            @if($field->type === 'text')
                                <input type="text" name="custom_fields[{{ $field->name }}]" class="form-control" style="width:100%; padding:10px 14px; border:1px solid #cbd5e1; border-radius:6px;" {{ $field->is_required ? 'required' : '' }}>
                            @elseif($field->type === 'email')
                                <input type="email" name="custom_fields[{{ $field->name }}]" class="form-control" style="width:100%; padding:10px 14px; border:1px solid #cbd5e1; border-radius:6px;" {{ $field->is_required ? 'required' : '' }}>
                            @elseif($field->type === 'textarea')
                                <textarea name="custom_fields[{{ $field->name }}]" class="form-control" rows="4" style="width:100%; padding:10px 14px; border:1px solid #cbd5e1; border-radius:6px;" {{ $field->is_required ? 'required' : '' }}></textarea>
                            @elseif($field->type === 'select')
                                <select name="custom_fields[{{ $field->name }}]" class="form-control" style="width:100%; padding:10px 14px; border:1px solid #cbd5e1; border-radius:6px;" {{ $field->is_required ? 'required' : '' }}>
                                    <option value="">-- เลือก --</option>
                                    @php $options = json_decode($field->options, true) ?? []; @endphp
                                    @foreach($options as $option)
                                        <option value="{{ $option }}">{{ $option }}</option>
                                    @endforeach
                                </select>
                            @elseif($field->type === 'html_script')
                                <div class="script-embed-card">{!! $field->options !!}</div>
                            @endif
                        </div>
                    @endforeach
                    
                    <button type="submit" class="btn-primary" style="background:var(--blue); color:#fff; border:none; padding:12px 24px; border-radius:8px; font-weight:600; cursor:pointer;">
                        ส่งข้อมูล
                    </button>
                </form>
            </div>
        @endif
    </div>
</div>
@endsection
