<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Portal Magang & Alumni')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <nav>
        @auth
            @if (auth()->user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}">Dashboard Admin</a> |
            @elseif (auth()->user()->role === 'perusahaan')
                <a href="{{ route('perusahaan.dashboard') }}">Dashboard Perusahaan</a> |
            @endif
            <a href="{{ route('lowongan.index') }}">Lowongan</a> |
            <span>Masuk sebagai: {{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
            <form method="POST" action="{{ route('logout') }}" style="display:inline">
                @csrf
                <button type="submit">Keluar</button>
            </form>
        @else
            <a href="{{ route('login') }}">Login</a> |
            <a href="{{ route('register') }}">Daftar</a>
        @endauth
    </nav>
    <hr>
    <main>
        @yield('content')
    </main>
</body>
</html>
