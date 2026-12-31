@props(['name', 'label', 'type' => 'text', 'value' => null, 'options' => null, 'hint' => null, 'required' => false, 'wide' => false, 'placeholder' => null])
@php $current = old($name, $value); @endphp
<div @class(['field', 'wide' => $wide])>
    <label for="{{ $name }}">{{ $label }}@if ($required)<span class="req" aria-hidden="true"> *</span>@endif</label>
    @if ($options !== null)
        <select id="{{ $name }}" name="{{ $name }}" @required($required) {{ $attributes }}>
            <option value="">Please choose</option>
            @foreach ($options as $key => $text)
                <option value="{{ $key }}" @selected((string) $current === (string) $key)>{{ $text }}</option>
            @endforeach
        </select>
    @elseif ($type === 'textarea')
        <textarea id="{{ $name }}" name="{{ $name }}" rows="3" @required($required) {{ $attributes }}>{{ $current }}</textarea>
    @elseif ($type === 'file')
        <input type="file" id="{{ $name }}" name="{{ $name }}" accept="image/png,image/jpeg,image/gif" @disabled(config('drms.demo')) {{ $attributes }}>
    @else
        <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}" value="{{ $current }}" @if ($placeholder) placeholder="{{ $placeholder }}" @endif @if ($type === 'number') step="any" min="0" @endif @required($required) {{ $attributes }}>
    @endif
    @if ($type === 'file' && config('drms.demo'))
        <small>Uploads are switched off in the demo.</small>
    @elseif ($hint)
        <small>{{ $hint }}</small>
    @endif
    @error($name)<small class="err">{{ $message }}</small>@enderror
</div>
