<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $profil['nama'] }} | @yield('title')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&family=Libre+Baskerville:wght@400;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>

<body>

    <header id="header">
        <div class="profile">
            <img class="avatar" src="{{ asset($profil['foto']) }}" alt="Foto profil {{ $profil['nama'] }}">
            <p class="site-name">{{ $profil['nama'] }}</p>
            <div class="social-links">
                <a href="{{ $profil['github_url'] }}" target="_blank" rel="noopener" aria-label="GitHub">gh</a>
                <a href="{{ $profil['linkedin_url'] }}" target="_blank" rel="noopener" aria-label="LinkedIn">in</a>
            </div>
        </div>

        <nav class="nav-menu" aria-label="Navigasi utama">
            <ul class="nav justify-content-center flex-lg-column">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('portfolio') ? 'active' : '' }}" href="{{ route('portfolio') }}" @if(request()->routeIs('portfolio')) aria-current="page" @endif>Proyek</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}" @if(request()->routeIs('contact')) aria-current="page" @endif>Kontak</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('api.explorer') ? 'active' : '' }}" href="{{ route('api.explorer') }}" @if(request()->routeIs('api.explorer')) aria-current="page" @endif>API Explorer</a>
                </li>
            </ul>
        </nav>
    </header>

    <main id="main">
        <div class="content">
            @yield('content')
        </div>
    </main>

    <footer class="site-footer">
        <p class="mb-0">&copy; {{ date('Y') }} {{ $profil['nama'] }}. All rights reserved.</p>
    </footer>

    @yield('scripts')
</body>

</html>
