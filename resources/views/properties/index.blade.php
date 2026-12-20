@extends('layouts.app')

@section('title', __('Properties'))

@section('content')
    <div class="page-heading">
        <h1>🏘️ {{ __('My properties') }}</h1>
        <a class="button button-primary" href="{{ route('properties.create') }}">＋ {{ __('Add property') }}</a>
    </div>

    @if ($properties->isEmpty())
        <div class="empty">
            <p class="empty-icon">🏠</p>
            <p>{{ __('You have not added any property yet.') }}</p>
            <a class="button button-primary" href="{{ route('properties.create') }}">＋ {{ __('Add my first property') }}</a>
        </div>
    @else
        <div class="property-grid">
            @foreach ($properties as $property)
                @php($occupied = $property->units->filter(fn ($unit) => $unit->currentTenant)->count())
                <a class="property-card" href="{{ route('properties.show', $property) }}">
                    <div class="property-photo">
                        @if ($property->photos->isNotEmpty())
                            <img src="{{ route('photos.show', $property->photos->first()) }}" alt="" loading="lazy">
                        @else
                            <span class="no-photo">{{ $property->typeInfo()['emoji'] }}</span>
                        @endif
                    </div>
                    <div class="property-body">
                        <h2>{{ $property->name }}</h2>
                        <p class="place-line">📍 {{ $property->location() }}</p>
                        <p class="property-stats">
                            <span>{{ trans_choice(':count unit|:count units', $property->units->count()) }}</span>
                            <span class="badge badge-green">{{ __(':count occupied', ['count' => $occupied]) }}</span>
                            @if ($property->units->count() - $occupied > 0)
                                <span class="badge badge-yellow">{{ __(':count empty', ['count' => $property->units->count() - $occupied]) }}</span>
                            @endif
                        </p>
                        <p class="muted">{{ __('Rent per month when full') }}: <strong>@tsh($property->units->sum('rent_amount'))</strong></p>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
@endsection
