@props(['url', 'name'])
<button type="button" class="act danger" data-delete="{{ $url }}" data-name="{{ $name }}" title="Delete" aria-label="Delete {{ $name }}"><x-icon name="trash-2" /></button>
