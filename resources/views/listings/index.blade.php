@extends('layouts.public')

@section('main-class', 'page page-wide')

@section('content')
    @php($regions = \App\Models\Property::regions())

    <section class="hero">
        <h1>{{ __('Find a house or room to rent, anywhere in Tanzania') }}</h1>
        <p>{{ __('See photos and prices, then call or WhatsApp the owner directly. No agent needed.') }}</p>

        <form class="search-box" method="get" action="{{ route('home') }}" data-location-form>
            <label>{{ __('Region') }}
                <select name="region" data-region>
                    <option value="">{{ __('All regions') }}</option>
                    @foreach ($regions as $region => $districts)
                        <option value="{{ $region }}" @selected(($filters['region'] ?? '') === $region)>{{ $region }}</option>
                    @endforeach
                </select>
            </label>
            <label>{{ __('District') }}
                <select name="district" data-district data-selected="{{ $filters['district'] ?? '' }}">
                    <option value="">{{ __('All districts') }}</option>
                </select>
            </label>
            <label>{{ __('Type') }}
                <select name="type">
                    <option value="">{{ __('Any') }}</option>
                    @foreach (\App\Models\Unit::TYPES as $value => $type)
                        <option value="{{ $value }}" @selected(($filters['type'] ?? '') === $value)>{{ $type['emoji'] }} {{ __($type['label']) }}</option>
                    @endforeach
                </select>
            </label>
            <label>{{ __('Highest rent per month') }}
                <select name="max">
                    <option value="">{{ __('Any price') }}</option>
                    @foreach ([50000, 100000, 150000, 200000, 300000, 500000, 800000, 1500000] as $price)
                        <option value="{{ $price }}" @selected((int) ($filters['max'] ?? 0) === $price)>@tsh($price)</option>
                    @endforeach
                </select>
            </label>
            <label class="search-wide">{{ __('Ward, street or landmark') }}
                <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="{{ __('e.g. Sinza, Mbezi Beach, near the market') }}">
            </label>
            <button class="button button-primary" type="submit">🔎 {{ __('Search') }}</button>
        </form>
        <script type="application/json" id="regions-data">@json($regions)</script>
    </section>

    <div class="results-head">
        <h2>{{ trans_choice(':count place available|:count places available', $units->total()) }}</h2>
        <form method="get" class="sort-form">
            @foreach (collect($filters)->except('sort') as $key => $value)<input type="hidden" name="{{ $key }}" value="{{ $value }}">@endforeach
            <select name="sort" onchange="this.form.submit()" aria-label="{{ __('Sort') }}">
                <option value="new" @selected(($filters['sort'] ?? 'new') === 'new')>{{ __('Newest first') }}</option>
                <option value="cheap" @selected(($filters['sort'] ?? '') === 'cheap')>{{ __('Cheapest first') }}</option>
                <option value="dear" @selected(($filters['sort'] ?? '') === 'dear')>{{ __('Most expensive first') }}</option>
            </select>
        </form>
    </div>

    @if ($units->isEmpty())
        <div class="empty card">
            <span>🏚️</span>
            <p>{{ __('Nothing matches your search yet. Try another district or a higher price.') }}</p>
            <a class="button button-quiet" href="{{ route('home') }}">{{ __('Clear search') }}</a>
        </div>
    @else
        <div class="listing-grid">
            @foreach ($units as $unit)
                @include('listings.card', ['unit' => $unit])
            @endforeach
        </div>
        {{ $units->links() }}
    @endif

    <section class="owner-cta card">
        <div>
            <h2>{{ __('Do you own houses or rooms for rent?') }}</h2>
            <p class="muted">{{ __('Advertise them here for free, and keep all your tenants, rent and expenses in one place.') }}</p>
        </div>
        <a class="button button-primary" href="{{ auth()->check() ? route('properties.create') : route('register') }}">{{ __('List your property') }}</a>
    </section>
@endsection
