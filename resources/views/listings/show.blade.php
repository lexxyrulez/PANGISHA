@extends('layouts.public')

@php
    $property = $unit->property;
    $owner = $property->user;
    $gallery = $unit->gallery();
    $message = __('Hello :name, I saw ":place" on Pangisha (:price per month). Is it still available?', [
        'name' => $owner->name,
        'place' => $property->name.' - '.$unit->name,
        'price' => 'TSh '.number_format($unit->rent_amount),
    ]);
@endphp

@section('title', $property->name.' · '.$property->district)
@section('description', __($unit->typeInfo()['label']).' · TSh '.number_format($unit->rent_amount).' · '.$property->location())
@section('main-class', 'page page-wide')

@section('content')
    <a class="back-link" href="{{ url()->previous() !== url()->current() ? url()->previous() : route('home') }}">‹ {{ __('Back to search') }}</a>

    @if ($isOwner)
        <div class="notice notice-info">👀 {{ __('This is how renters see your listing.') }} <a href="{{ route('units.edit', $unit) }}">{{ __('Edit it') }}</a></div>
    @endif

    <div class="listing-layout">
        <div>
            @if ($gallery->isNotEmpty())
                <div class="gallery" data-gallery>
                    <img class="gallery-main" src="{{ route('photos.show', $gallery->first()) }}" alt="{{ $property->name }}" data-gallery-main>
                    @if ($gallery->count() > 1)
                        <div class="gallery-thumbs">
                            @foreach ($gallery as $photo)
                                <button type="button" data-gallery-thumb="{{ route('photos.show', $photo) }}"><img src="{{ route('photos.show', $photo) }}" alt="" loading="lazy"></button>
                            @endforeach
                        </div>
                    @endif
                </div>
            @else
                <div class="gallery gallery-empty"><span>{{ $unit->typeInfo()['emoji'] }}</span><p class="muted">{{ __('No photos yet') }}</p></div>
            @endif

            <section class="card">
                <p class="eyebrow">{{ $unit->typeInfo()['emoji'] }} {{ __($unit->typeInfo()['label']) }}</p>
                <h1>{{ $property->name }} <span class="muted-title">· {{ $unit->name }}</span></h1>
                <p class="place-line">📍 {{ $property->location() }}</p>
                @if ($property->landmark)<p class="muted">🧭 {{ $property->landmark }}</p>@endif

                <div class="fact-row">
                    @if ($unit->bedrooms > 0)<span>🛏️ {{ trans_choice(':count bedroom|:count bedrooms', $unit->bedrooms) }}</span>@endif
                    <span>📅 {{ __(':months months up front', ['months' => $unit->months_upfront]) }}</span>
                    <span>👀 {{ trans_choice(':count view|:count views', $unit->views) }}</span>
                </div>

                @if ($unit->features)
                    <h2>{{ __('What it has') }}</h2>
                    <ul class="feature-list">
                        @foreach ($unit->features as $feature)
                            @isset(\App\Models\Unit::FEATURES[$feature])
                                <li>{{ \App\Models\Unit::FEATURES[$feature]['emoji'] }} {{ __(\App\Models\Unit::FEATURES[$feature]['label']) }}</li>
                            @endisset
                        @endforeach
                    </ul>
                @endif

                @if ($unit->description || $property->description)
                    <h2>{{ __('Description') }}</h2>
                    <p class="prose">{!! nl2br(e($unit->description ?: $property->description)) !!}</p>
                @endif
            </section>
        </div>

        <aside class="contact-card card">
            <p class="price-big">@tsh($unit->rent_amount) <small>/ {{ __('month') }}</small></p>
            <p class="muted">{{ __('Move in with :months months: :amount', ['months' => $unit->months_upfront, 'amount' => 'TSh '.number_format($unit->upfrontAmount())]) }}</p>
            <div class="owner-line">
                <span class="avatar">{{ mb_strtoupper(mb_substr($owner->name, 0, 1)) }}</span>
                <span><small>{{ __('Owner') }}</small><strong>{{ $owner->name }}</strong></span>
            </div>
            <a class="button button-primary button-wide" href="tel:{{ $owner->phone }}">📞 {{ __('Call') }} {{ $owner->phone }}</a>
            <a class="button button-whatsapp button-wide" href="https://wa.me/{{ $owner->whatsappNumber() }}?text={{ rawurlencode($message) }}" target="_blank" rel="noopener">💬 WhatsApp</a>
            <a class="button button-quiet button-wide" href="sms:{{ $owner->phone }}?body={{ rawurlencode($message) }}">✉️ SMS</a>
            <p class="safety">🛡️ {{ __('Visit the place and meet the owner before paying. Never send money to someone you have not met.') }}</p>
        </aside>
    </div>

    @if ($similar->isNotEmpty())
        <h2 class="section-title">{{ __('More places in :district', ['district' => $property->district]) }}</h2>
        <div class="listing-grid">
            @foreach ($similar as $other)
                @include('listings.card', ['unit' => $other])
            @endforeach
        </div>
    @endif
@endsection
