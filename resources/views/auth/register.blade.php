@extends('layouts.public')

@section('title', __('Register'))
@section('main-class', 'page page-narrow')

@section('content')
    <div class="card auth-card">
        <h1>{{ __('Manage your rentals easily') }} 🏠</h1>
        <ul class="perks">
            <li>✅ {{ __('Know who has paid, how much, and when the next rent is due') }}</li>
            <li>✅ {{ __('Record expenses and repairs, and see your real profit') }}</li>
            <li>✅ {{ __('Advertise empty rooms and houses for free, with photos') }}</li>
        </ul>
        <form method="post" action="{{ route('register') }}" class="form-stack">
            @csrf
            <label>{{ __('Your full name') }}
                <input type="text" name="name" value="{{ old('name') }}" required autofocus maxlength="100" autocomplete="name">
            </label>
            <label>{{ __('Phone number') }} <small>{{ __('You will sign in with this. Renters will call this number.') }}</small>
                <input type="tel" name="phone" value="{{ old('phone') }}" required inputmode="tel" autocomplete="tel" placeholder="0712 345 678">
            </label>
            <label>{{ __('WhatsApp number') }} <small>{{ __('If different from the phone number') }}</small>
                <input type="tel" name="whatsapp" value="{{ old('whatsapp') }}" inputmode="tel" placeholder="0754 321 000">
            </label>
            <label>{{ __('Email') }} <small>({{ __('optional') }})</small>
                <input type="email" name="email" value="{{ old('email') }}" autocomplete="email">
            </label>
            <label>{{ __('Password') }} <small>{{ __('At least 6 characters') }}</small>
                <input type="password" name="password" required minlength="6" autocomplete="new-password">
            </label>
            <label>{{ __('Confirm password') }}
                <input type="password" name="password_confirmation" required minlength="6" autocomplete="new-password">
            </label>
            <button class="button button-primary button-wide" type="submit">{{ __('Create my account') }}</button>
        </form>
        <p class="auth-switch">{{ __('Already registered?') }} <a href="{{ route('login') }}">{{ __('Sign in') }}</a></p>
    </div>
@endsection
