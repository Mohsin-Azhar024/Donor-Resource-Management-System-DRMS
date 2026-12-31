@props(['name' => '', 'image' => null])
@php
    $words = preg_split('/\s+/', trim($name)) ?: [''];
    $initials = mb_strtoupper(mb_substr($words[0], 0, 1) . (count($words) > 1 ? mb_substr(end($words), 0, 1) : ''));
@endphp
@if ($image && ! config('drms.demo'))
    <img class="avatar" src="{{ asset('upload/' . $image) }}" alt="" loading="lazy">
@else
    <span class="avatar" aria-hidden="true">{{ $initials ?: '?' }}</span>
@endif
