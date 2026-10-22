@props(['form' => null, 'oldValues' => [], 'variant' => 'default'])

@if($form && $form->customFields->count() > 0)
    @if($variant === 'contact')
        @php
            $fields = $form->customFields->sortBy('order')->values();
            $byName = $fields->keyBy('name');
            $placeholderMap = [
                'firstname' => 'ระบุชื่อ',
                'lastname' => 'ระบุนามสกุล',
                'email' => 'email@organization.com',
                'phone' => '08x-xxx-xxxx',
                'company' => 'ชื่อหน่วยงานหรือบริษัท',
                'message' => 'ระบุรายละเอียดที่ท่านต้องการสอบถาม...',
                'topic' => 'เลือกหัวข้อ',
            ];
        @endphp

        @if($byName->has('firstname') || $byName->has('lastname'))
            <div class="form-row">
                @foreach(['firstname', 'lastname'] as $name)
                    @if($byName->has($name))
                        @php
                            $field = $byName->get($name);
                            $value = old('custom_fields.' . $field->name, $oldValues[$field->name] ?? '');
                        @endphp
                        <div class="form-group">
                            <label>
                                {{ $field->label }} @if($field->is_required) <span style="color:var(--red)">*</span> @endif
                            </label>
                            <input
                                id="cf_{{ $field->name }}"
                                name="custom_fields[{{ $field->name }}]"
                                type="{{ $field->type === 'email' ? 'email' : ($field->type === 'tel' ? 'tel' : 'text') }}"
                                value="{{ $value }}"
                                {{ $field->is_required ? 'required' : '' }}
                                placeholder="{{ $placeholderMap[$field->name] ?? '' }}">
                        </div>
                    @endif
                @endforeach
            </div>
        @endif

        @foreach($fields as $field)
            @if(in_array($field->name, ['firstname', 'lastname'], true))
                @continue
            @endif

            @php
                $value = old('custom_fields.' . $field->name, $oldValues[$field->name] ?? '');
                $options = array_values(array_filter(array_map('trim', preg_split('/[\r\n,]+/', $field->options ?? ''))));
                $inputId = 'cf_' . $field->name;
            @endphp

            @if($field->type === 'html_script')
                <div class="script-embed-card">{!! $field->options !!}</div>
                @continue
            @endif

            <div class="form-group">
                <label>
                    {{ $field->label }} @if($field->is_required) <span style="color:var(--red)">*</span> @endif
                </label>

                @if($field->type === 'textarea')
                    <textarea
                        id="{{ $inputId }}"
                        name="custom_fields[{{ $field->name }}]"
                        rows="4"
                        {{ $field->is_required ? 'required' : '' }}
                        placeholder="{{ $placeholderMap[$field->name] ?? '' }}">{{ $value }}</textarea>
                @elseif($field->type === 'select')
                    <select id="{{ $inputId }}" name="custom_fields[{{ $field->name }}]" {{ $field->is_required ? 'required' : '' }}>
                        <option value="">{{ $placeholderMap[$field->name] ?? 'เลือกข้อมูล' }}</option>
                        @foreach($options as $opt)
                            <option value="{{ $opt }}" {{ $value == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                        @endforeach
                    </select>
                @elseif($field->type === 'radio')
                    <div style="display:flex;gap:15px;flex-wrap:wrap;">
                        @foreach($options as $opt)
                            <label style="display:flex;align-items:center;gap:5px;font-weight:normal;">
                                <input type="radio" name="custom_fields[{{ $field->name }}]" value="{{ $opt }}" {{ $value == $opt ? 'checked' : '' }} {{ $field->is_required ? 'required' : '' }}>
                                {{ $opt }}
                            </label>
                        @endforeach
                    </div>
                @elseif($field->type === 'checkbox')
                    @php $valArray = is_array($value) ? $value : []; @endphp
                    <div style="display:flex;gap:15px;flex-wrap:wrap;">
                        @foreach($options as $opt)
                            <label style="display:flex;align-items:center;gap:5px;font-weight:normal;">
                                <input type="checkbox" name="custom_fields[{{ $field->name }}][]" value="{{ $opt }}" {{ in_array($opt, $valArray) ? 'checked' : '' }}>
                                {{ $opt }}
                            </label>
                        @endforeach
                    </div>
                @else
                    <input
                        id="{{ $inputId }}"
                        name="custom_fields[{{ $field->name }}]"
                        type="{{ $field->type === 'email' ? 'email' : ($field->type === 'tel' ? 'tel' : ($field->type === 'date' ? 'date' : 'text')) }}"
                        value="{{ $value }}"
                        {{ $field->is_required ? 'required' : '' }}
                        @if($field->type === 'tel') inputmode="numeric" oninput="this.value=this.value.replace(/[^0-9]/g,'');" @endif
                        placeholder="{{ $placeholderMap[$field->name] ?? '' }}">
                @endif
            </div>
        @endforeach
    @else
        <div class="dynamic-fields-wrapper" style="margin-top: 20px;">
            @foreach($form->customFields as $field)
                
                @if($field->type === 'html_script')
                    <div class="dynamic-field-html-script script-embed-card">
                        {!! $field->options !!}
                    </div>
                @else
                    <div class="form-group" style="margin-bottom: 15px;">
                        <label for="custom_field_{{ $field->name }}" style="display:block; margin-bottom: 5px; font-weight: 500;">
                            {{ $field->label }} @if($field->is_required) <span style="color:red;">*</span> @endif
                        </label>
                        
                        @php
                            $value = old('custom_fields.' . $field->name, $oldValues[$field->name] ?? '');
                        @endphp

                        @if($field->type === 'text')
                            <input type="text" 
                                   name="custom_fields[{{ $field->name }}]" 
                                   id="custom_field_{{ $field->name }}" 
                                   class="form-control" 
                                   value="{{ $value }}"
                                   {{ $field->is_required ? 'required' : '' }}
                                   style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
                        @elseif($field->type === 'email')
                            <input type="email"
                                   name="custom_fields[{{ $field->name }}]"
                                   id="custom_field_{{ $field->name }}"
                                   class="form-control"
                                   value="{{ $value }}"
                                   {{ $field->is_required ? 'required' : '' }}
                                   style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
                        @elseif($field->type === 'tel')
                            <input type="tel"
                                   name="custom_fields[{{ $field->name }}]"
                                   id="custom_field_{{ $field->name }}"
                                   class="form-control"
                                   value="{{ $value }}"
                                   {{ $field->is_required ? 'required' : '' }}
                                   inputmode="numeric" oninput="this.value=this.value.replace(/[^0-9]/g,'');"
                                   style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
                        
                        @elseif($field->type === 'textarea')
                            <textarea name="custom_fields[{{ $field->name }}]" 
                                      id="custom_field_{{ $field->name }}" 
                                      class="form-control" 
                                      {{ $field->is_required ? 'required' : '' }}
                                      style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; min-height: 100px;">{{ $value }}</textarea>
                        
                        @elseif($field->type === 'date')
                            <input type="date" 
                                   name="custom_fields[{{ $field->name }}]" 
                                   id="custom_field_{{ $field->name }}" 
                                   class="form-control" 
                                   value="{{ $value }}"
                                   {{ $field->is_required ? 'required' : '' }}
                                   style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
                        
                        @elseif($field->type === 'select')
                            @php
                                $options = array_map('trim', preg_split('/[\r\n,]+/', $field->options ?? ''));
                            @endphp
                            <select name="custom_fields[{{ $field->name }}]" 
                                    id="custom_field_{{ $field->name }}" 
                                    class="form-control" 
                                    {{ $field->is_required ? 'required' : '' }}
                                    style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
                                <option value="">-- กรุณาเลือก --</option>
                                @foreach($options as $opt)
                                    @if($opt)
                                        <option value="{{ $opt }}" {{ $value == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                    @endif
                                @endforeach
                            </select>
                        
                        @elseif($field->type === 'radio')
                            @php
                                $options = array_map('trim', preg_split('/[\r\n,]+/', $field->options ?? ''));
                            @endphp
                            <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                                @foreach($options as $opt)
                                    @if($opt)
                                        <label style="display: flex; align-items: center; gap: 5px; font-weight: normal;">
                                            <input type="radio" 
                                                   name="custom_fields[{{ $field->name }}]" 
                                                   value="{{ $opt }}"
                                                   {{ $value == $opt ? 'checked' : '' }}
                                                   {{ $field->is_required ? 'required' : '' }}>
                                            {{ $opt }}
                                        </label>
                                    @endif
                                @endforeach
                            </div>
                        
                        @elseif($field->type === 'checkbox')
                            @php
                                $options = array_map('trim', preg_split('/[\r\n,]+/', $field->options ?? ''));
                                $valArray = is_array($value) ? $value : [];
                            @endphp
                            <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                                @foreach($options as $index => $opt)
                                    @if($opt)
                                        <label style="display: flex; align-items: center; gap: 5px; font-weight: normal;">
                                            <input type="checkbox" 
                                                   name="custom_fields[{{ $field->name }}][]" 
                                                   value="{{ $opt }}"
                                                   {{ in_array($opt, $valArray) ? 'checked' : '' }}>
                                            {{ $opt }}
                                        </label>
                                    @endif
                                @endforeach
                            </div>
                        @endif

                    </div>
                @endif
            @endforeach
        </div>
    @endif
@endif
