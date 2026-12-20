@extends('layouts.public')

@section('title', __('Sign in'))
@section('main-class', 'page page-narrow')

@section('content')
    <div class="card auth-card">
        <h1>{{ __('Welcome back') }} 👋</h1>
        <p class="muted">{{ __('Sign in to manage your properties, tenants and rent.') }}</p>
        <form method="post" action="{{ route('login') }}" class="form-stack">
            @csrf
            <label>{{ __('Phone number') }}
                <input type="tel" name="phone" value="{{ old('phone') }}" required autofocus inputmode="tel" autocomplete="tel" placeholder="0712 345 678">
            </label>
            <label>{{ __('Password') }}
                <input type="password" name="password" required autocomplete="current-password">
            </label>
            <button class="button button-primary button-wide" type="submit">{{ __('Sign in') }}</button>
        </form>
        <p class="auth-switch">{{ __('No account yet?') }} <a href="{{ route('register') }}">{{ __('Register for free') }}</a></p>
    </div>
    @include('partials.install')
@endsection
