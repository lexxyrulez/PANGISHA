@extends('layouts.app')

@section('title', __('My account'))

@section('content')
    @php($user = auth()->user())
    <div class="page-heading">
        <h1>👤 {{ __('My account') }}</h1>
    </div>

    <div class="two-col">
        <form class="card form-stack" method="post" action="{{ route('account.update') }}">
            @csrf
            @method('PUT')
            <h2>{{ __('My details') }}</h2>
            <p class="muted">{{ __('Renters see your name and phone number on your advertised units.') }}</p>
            <label>{{ __('Full name') }}
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required maxlength="100">
            </label>
            <label>{{ __('Phone number') }} <small>{{ __('You sign in with this') }}</small>
                <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}" required inputmode="tel">
            </label>
            <label>{{ __('WhatsApp number') }} <small>{{ __('If different from the phone number') }}</small>
                <input type="tel" name="whatsapp" value="{{ old('whatsapp', $user->whatsapp) }}" inputmode="tel">
            </label>
            <label>{{ __('Email') }} <small>({{ __('optional') }})</small>
                <input type="email" name="email" value="{{ old('email', $user->email) }}">
            </label>
            <button class="button button-primary" type="submit">{{ __('Save changes') }}</button>
        </form>

        <div>
            <form class="card form-stack" method="post" action="{{ route('account.password') }}">
                @csrf
                @method('PUT')
                <h2>🔑 {{ __('Change password') }}</h2>
                <label>{{ __('Current password') }}
                    <input type="password" name="current_password" required autocomplete="current-password">
                </label>
                <label>{{ __('New password') }}
                    <input type="password" name="password" required minlength="6" autocomplete="new-password">
                </label>
                <label>{{ __('Confirm new password') }}
                    <input type="password" name="password_confirmation" required minlength="6" autocomplete="new-password">
                </label>
                <button class="button button-quiet" type="submit">{{ __('Change password') }}</button>
            </form>

            <div class="card">
                <h2>🌐 {{ __('Language') }}</h2>
                <p class="pills">
                    <a class="pill {{ app()->getLocale() === 'sw' ? 'active' : '' }}" href="{{ route('locale', 'sw') }}">🇹🇿 Kiswahili</a>
                    <a class="pill {{ app()->getLocale() === 'en' ? 'active' : '' }}" href="{{ route('locale', 'en') }}">🇬🇧 English</a>
                </p>
            </div>

            <form class="card" method="post" action="{{ route('logout') }}">
                @csrf
                <button class="button button-quiet button-wide" type="submit">🚪 {{ __('Sign out') }}</button>
            </form>
        </div>
    </div>

    <details class="danger-zone">
        <summary>{{ __('Delete my account') }}</summary>
        <form class="form-inline" method="post" action="{{ route('account.destroy') }}"
              data-confirm="{{ __('Delete your account, all properties, tenants, payments and photos forever?') }}">
            @csrf
            @method('DELETE')
            <label>{{ __('Type your password to confirm') }}
                <input type="password" name="delete_password" required autocomplete="current-password">
            </label>
            <button class="button button-danger" type="submit">{{ __('Delete everything') }}</button>
        </form>
    </details>
@endsection
