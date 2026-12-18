<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Portfolio') | Ramos Rambalangi</title>
    <meta name="description" content="Portfolio Ramos Rambalangi — Software Engineering student at Universitas Gadjah Mada.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/portfolio.css') }}">
    @auth
        <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    @endauth
    @vite(['resources/js/app.js'])
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light site-navbar sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">Ramos</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#portfolioNavbar" aria-controls="portfolioNavbar" aria-expanded="false" aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="portfolioNavbar">
                <ul class="navbar-nav mx-auto my-3 my-lg-0 gap-lg-2">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('portfolio.*') ? 'active' : '' }}" href="{{ route('portfolio.projects') }}">Portfolio</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('education') ? 'active' : '' }}" href="{{ route('education') }}">Education</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('experience') ? 'active' : '' }}" href="{{ route('experience') }}">Experience</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a></li>
                </ul>
                <div class="d-flex flex-wrap align-items-center gap-2 pb-3 pb-lg-0">
                    @auth
                        <a class="btn {{ request()->routeIs('dashboard', 'post.dashboard') ? 'btn-coral' : 'btn-outline-slate' }} btn-sm px-3" href="{{ route('dashboard') }}">Dashboard</a>
                        <a class="btn {{ request()->routeIs('projects.*') ? 'btn-coral' : 'btn-outline-slate' }} btn-sm px-3" href="{{ route('projects.index') }}">Projects</a>
                        <a class="btn {{ request()->routeIs('post.contacts.*', 'contacts.*') ? 'btn-coral' : 'btn-outline-slate' }} btn-sm px-3" href="{{ route('post.contacts.index') }}">Messages</a>
                        <a class="btn {{ request()->routeIs('profile.*') ? 'btn-coral' : 'btn-outline-slate' }} btn-sm px-3" href="{{ route('profile.edit') }}">Profile</a>
                        <form method="POST" action="{{ route('logout') }}" class="m-0">@csrf<button class="btn btn-navy btn-sm px-3" type="submit">Logout</button></form>
                    @else
                        <a class="btn btn-outline-slate btn-sm px-3" href="{{ route('login') }}">Login</a>
                        <a class="btn btn-coral btn-sm px-3" href="{{ route('register') }}">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    @if (session('success'))
        <div class="container pt-3"><div class="alert alert-success mb-0">{{ session('success') }}</div></div>
    @endif

    <main class="site-main">
        {{-- Support @section('content') dan Breeze $slot --}}
        @isset($header)
            <div class="admin-header-wrap">
                <div class="page-heading mb-0">
                    <div>{{ $header }}</div>
                </div>
            </div>
        @endisset

        @hasSection('content')
            @yield('content')
        @else
            {{ $slot ?? '' }}
        @endif
    </main>

    <footer class="site-footer mt-auto">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
            <span>© {{ date('Y') }} Ramos Rambalangi</span>
            <span>Designed &amp; built with Laravel <span class="text-primary">♥</span></span>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
