@props(['title', 'subtitle' => null, 'active' => ''])
@php
    $org = config('drms.org_name');
    $asset = fn ($path) => asset($path) . '?v=' . filemtime(public_path($path));
    $menu = [
        ['dashboard', '/', 'layout-dashboard', 'Dashboard'],
        ['donors', '/donnors', 'hand-coins', 'Donors'],
        ['admissions', '/admission', 'graduation-cap', 'Admissions'],
        ['payments', '/payments', 'credit-card', 'Payments'],
        ['staff', '/staff', 'users', 'Staff'],
        ['expenses', '/expence', 'receipt', 'Expenses'],
    ];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @if (config('drms.demo'))
        <meta name="robots" content="noindex">
    @endif
    <title>{{ $title }} · {{ $org }}</title>
    <link rel="stylesheet" href="{{ $asset('css/style.css') }}">
    <script src="{{ $asset('vendor-assets/jquery.min.js') }}" defer></script>
    <script src="{{ $asset('vendor-assets/dataTables.min.js') }}" defer></script>
    <script src="{{ $asset('js/main.js') }}" defer></script>
</head>
<body>
    <a class="skip" href="#content">Skip to content</a>

    <header class="mobile-bar">
        <button type="button" class="icon-btn" id="menuOpen" aria-label="Open menu" aria-controls="sidebar" aria-expanded="false"><x-icon name="menu" /></button>
        <strong>{{ $org }}</strong>
    </header>

    <aside class="sidebar" id="sidebar">
        <a class="brand" href="/"><span class="brand-mark"><x-icon name="heart-handshake" /></span><span>{{ $org }}</span></a>
        <nav aria-label="Main">
            @foreach ($menu as [$key, $url, $icon, $label])
                <a href="{{ $url }}" @if ($active === $key) aria-current="page" @endif><x-icon :name="$icon" />{{ $label }}</a>
            @endforeach
        </nav>
        <form action="{{ route('logout') }}" method="POST" class="logout">
            @csrf
            <span class="who"><x-avatar :name="session('loginId', 'User')" />{{ session('loginId') }}</span>
            <button type="submit" class="icon-btn" aria-label="Log out" title="Log out"><x-icon name="log-out" /></button>
        </form>
    </aside>
    <div class="scrim" id="scrim" hidden></div>

    <main id="content">
        @if (config('drms.demo'))
            <p class="demo-note"><x-icon name="info" /><span><b>Demo.</b> All people and numbers are invented. Your changes are visible only to you and are deleted later. Please enter no real data.</span></p>
        @endif

        <div class="page-head">
            <div>
                <h1>{{ $title }}</h1>
                @if ($subtitle)<p>{{ $subtitle }}</p>@endif
            </div>
            @isset($actions)<div class="page-actions">{{ $actions }}</div>@endisset
        </div>

        <x-alerts />
        {{ $slot }}
    </main>

    <dialog id="confirmDelete" class="dialog small" aria-labelledby="confirmTitle">
        <form method="POST">
            @csrf
            @method('DELETE')
            <h2 id="confirmTitle">Delete this record?</h2>
            <p><b data-name></b> will be deleted. This cannot be undone.</p>
            <div class="dialog-actions">
                <button type="button" class="btn ghost" data-close>Cancel</button>
                <button type="submit" class="btn danger">Delete</button>
            </div>
        </form>
    </dialog>

    {{-- Icons for table rows that JavaScript builds after a filter --}}
    @foreach (['Payments' => 'wallet', 'Edit' => 'pencil', 'Details' => 'eye', 'Delete' => 'trash-2'] as $label => $icon)
        <template data-icon="{{ $label }}"><x-icon :name="$icon" /></template>
    @endforeach
</body>
</html>
