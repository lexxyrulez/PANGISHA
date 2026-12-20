<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    @include('layouts.head')
    <title>@yield('title', __('Houses and rooms for rent in Tanzania')) · Pangisha</title>
    <meta name="description" content="@yield('description', __('Find houses, rooms, shops and offices for rent anywhere in Tanzania and contact the owner directly.'))">
</head>
<body class="public">
    <header class="topbar">
        <a class="brand" href="{{ route('home') }}"><span class="brand-mark">🏠</span><span>Pangisha</span></a>
        <nav class="top-links">
            <a href="{{ route('home') }}">{{ __('Find a place') }}</a>
            @auth
                <a class="button button-primary button-small" href="{{ route('dashboard') }}">{{ __('My properties') }}</a>
            @else
                <a href="{{ route('login') }}">{{ __('Sign in') }}</a>
                <a class="button button-primary button-small" href="{{ route('register') }}">{{ __('List your property') }}</a>
            @endauth
            @include('partials.language')
        </nav>
    </header>

    @if (session('status'))
        <div class="toast" role="status">{{ session('status') }}</div>
    @endif

    <main class="@yield('main-class', 'page')">
        @if ($errors->any())
            <div class="notice notice-error" role="alert"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
        @yield('content')
    </main>

    <footer class="footer">
        <p>🏠 Pangisha · {{ __('Houses and rooms for rent in all regions of Tanzania') }}</p>
        <p class="muted small">{{ __('Always visit a place and meet the owner before paying any money.') }}</p>
    </footer>
</body>
</html>
