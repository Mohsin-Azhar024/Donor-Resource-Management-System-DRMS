@props(['label', 'back'])
<div class="form-actions">
    <a class="btn ghost" href="{{ $back }}">Back</a>
    <button type="submit" class="btn">{{ $label }}</button>
</div>
