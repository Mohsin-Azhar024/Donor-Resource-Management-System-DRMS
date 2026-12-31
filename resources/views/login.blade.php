<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign in · {{ config('drms.org_name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}">
</head>
<body class="login">
    <section class="login-side" aria-hidden="true">
        <span class="brand-mark"><x-icon name="heart-handshake" /></span>
        <p>Donors, students, staff and expenses.<br><em>One clear record.</em></p>
    </section>
    <main class="login-main">
        <form method="POST" action="{{ route('users.login') }}">
            @csrf
            <p class="org">{{ config('drms.org_name') }}</p>
            <h1>Sign in</h1>
            @if (config('drms.demo'))
                <p class="demo-note"><x-icon name="info" /><span>Public demo with invented data.<br>Username <b>demo</b>, password <b>demo1234</b></span></p>
            @endif
            @error('username')<p class="alert bad" role="alert"><x-icon name="circle-alert" />{{ $message }}</p>@enderror
            <div class="field"><label for="username">Username</label><input type="text" id="username" name="username" value="{{ old('username', config('drms.demo') ? 'demo' : '') }}" autocomplete="username" required autofocus></div>
            <div class="field"><label for="password">Password</label><input type="password" id="password" name="password" autocomplete="current-password" required></div>
            @error('password')<small class="err">{{ $message }}</small>@enderror
            <button type="submit" class="btn">Sign in</button>
        </form>
    </main>
</body>
</html>
