<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    @include('layouts.head')
    <title>@yield('title', __('Dashboard')) · Pangisha</title>
</head>
<body class="landlord">
    <header class="topbar">
        <a class="brand" href="{{ route('dashboard') }}"><span class="brand-mark">🏠</span><span>Pangisha</span></a>
        <nav class="main-nav" aria-label="{{ __('Main menu') }}">
            <a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
            <a class="{{ request()->routeIs('properties.*', 'units.*') ? 'active' : '' }}" href="{{ route('properties.index') }}">{{ __('Properties') }}</a>
            <a class="{{ request()->routeIs('tenants.*') ? 'active' : '' }}" href="{{ route('tenants.index') }}">{{ __('Tenants') }}</a>
            <a class="{{ request()->routeIs('payments.*') ? 'active' : '' }}" href="{{ route('payments.index') }}">{{ __('Rent payments') }}</a>
            <a class="{{ request()->routeIs('expenses.*') ? 'active' : '' }}" href="{{ route('expenses.index') }}">{{ __('Expenses') }}</a>
            <a class="{{ request()->routeIs('maintenance.*') ? 'active' : '' }}" href="{{ route('maintenance.index') }}">{{ __('Repairs') }}</a>
            <a class="{{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}">{{ __('Reports') }}</a>
        </nav>
        <div class="top-actions">
            <a class="top-link" href="{{ route('home') }}" title="{{ __('See the public listings') }}">🔎</a>
            @include('partials.language')
            <a class="avatar" href="{{ route('account.edit') }}" title="{{ __('My account') }}">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</a>
        </div>
    </header>

    @if (session('status'))
        <div class="toast" role="status">{{ session('status') }}</div>
    @endif

    <main class="page">
        @if ($errors->any())
            <div class="notice notice-error" role="alert">
                <strong>{{ __('Please check:') }}</strong>
                <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif
        @yield('content')
    </main>

    <nav class="tabbar" aria-label="{{ __('Quick menu') }}">
        <a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><span>📊</span>{{ __('Home') }}</a>
        <a class="{{ request()->routeIs('properties.*', 'units.*') ? 'active' : '' }}" href="{{ route('properties.index') }}"><span>🏘️</span>{{ __('Properties') }}</a>
        <a class="{{ request()->routeIs('tenants.*') ? 'active' : '' }}" href="{{ route('tenants.index') }}"><span>👥</span>{{ __('Tenants') }}</a>
        <a class="{{ request()->routeIs('payments.*') ? 'active' : '' }}" href="{{ route('payments.index') }}"><span>💵</span>{{ __('Rent') }}</a>
        <details class="tab-more">
            <summary><span>☰</span>{{ __('More') }}</summary>
            <div class="tab-menu">
                <a href="{{ route('expenses.index') }}">🧾 {{ __('Expenses') }}</a>
                <a href="{{ route('maintenance.index') }}">🔧 {{ __('Repairs') }}</a>
                <a href="{{ route('reports.index') }}">📈 {{ __('Reports') }}</a>
                <a href="{{ route('home') }}">🔎 {{ __('Public listings') }}</a>
                <a href="{{ route('account.edit') }}">👤 {{ __('My account') }}</a>
            </div>
        </details>
    </nav>
</body>
</html>
