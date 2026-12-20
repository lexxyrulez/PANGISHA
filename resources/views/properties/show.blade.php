@extends('layouts.app')

@section('title', $property->name)

@section('content')
    <div class="page-heading">
        <div>
            <a class="back-link" href="{{ route('properties.index') }}">← {{ __('Properties') }}</a>
            <h1>{{ $property->typeInfo()['emoji'] }} {{ $property->name }}</h1>
            <p class="place-line">📍 {{ $property->location() }}@if ($property->landmark) · {{ $property->landmark }}@endif</p>
        </div>
        <div class="heading-actions">
            <a class="button button-primary" href="{{ route('units.create', $property) }}">＋ {{ __('Add unit') }}</a>
            <a class="button button-quiet" href="{{ route('properties.edit', $property) }}">✏️ {{ __('Edit') }}</a>
        </div>
    </div>

    <div class="stat-grid">
        <div class="stat stat-income"><span>{{ __('Rent collected this year') }}</span><strong>@tsh($incomeThisYear)</strong></div>
        <div class="stat stat-spend"><span>{{ __('Spent this year') }}</span><strong>@tsh($spendingThisYear)</strong></div>
        <div class="stat stat-profit"><span>{{ __('Profit this year') }}</span><strong>@tsh($incomeThisYear - $spendingThisYear)</strong></div>
    </div>

    <section class="card">
        <div class="card-heading">
            <h2>🚪 {{ __('Units') }} ({{ $property->units->count() }})</h2>
        </div>
        @forelse ($property->units->sortBy('name', SORT_NATURAL) as $unit)
            <div class="unit-row">
                <span class="row-icon">{{ $unit->typeInfo()['emoji'] }}</span>
                <div class="row-text">
                    <strong>{{ $unit->name }}</strong>
                    <small>{{ __($unit->typeInfo()['label']) }} · @tsh($unit->rent_amount) / {{ __('month') }}</small>
                </div>
                <div class="unit-state">
                    @if ($unit->currentTenant)
                        @php($tenant = $unit->currentTenant)
                        <a href="{{ route('tenants.show', $tenant) }}" class="tenant-chip status-{{ $tenant->rentStatus() }}">👤 {{ $tenant->name }}</a>
                        <small class="muted">{{ __('Paid until :date', ['date' => $tenant->paidUntil()->format('d/m/Y')]) }}</small>
                    @else
                        <span class="badge badge-yellow">{{ __('Empty') }}</span>
                        @if ($unit->is_listed)
                            <a class="text-link" href="{{ route('listings.show', $unit) }}">🌍 {{ __('Advertised') }} · 👁 {{ $unit->views }}</a>
                        @else
                            <small class="muted">{{ __('Not advertised') }}</small>
                        @endif
                    @endif
                </div>
                <div class="unit-actions">
                    @unless ($unit->currentTenant)
                        <a class="button button-small button-primary" href="{{ route('tenants.create', ['unit' => $unit->id]) }}">＋ {{ __('Tenant') }}</a>
                    @endunless
                    <a class="button button-small button-quiet" href="{{ route('units.edit', $unit) }}">✏️</a>
                </div>
            </div>
        @empty
            <div class="empty">
                <p>{{ __('No units yet. Add each room, house or shop that you rent out.') }}</p>
                <a class="button button-primary" href="{{ route('units.create', $property) }}">＋ {{ __('Add unit') }}</a>
            </div>
        @endforelse
    </section>

    <div class="two-col">
        <section class="card">
            <div class="card-heading">
                <h2>🧾 {{ __('Latest expenses') }}</h2>
                <a class="text-link" href="{{ route('expenses.index', ['property' => $property->id]) }}">{{ __('See all') }}</a>
            </div>
            @forelse ($expenses as $expense)
                <div class="list-row">
                    <span class="row-icon">{{ \App\Models\Expense::CATEGORIES[$expense->category]['emoji'] ?? '📦' }}</span>
                    <span class="row-text"><strong>{{ $expense->title }}</strong><small>{{ $expense->spent_on->format('d/m/Y') }}</small></span>
                    <span class="row-amount down">@tsh($expense->amount)</span>
                </div>
            @empty
                <p class="muted">{{ __('No expenses recorded.') }}</p>
            @endforelse
        </section>
        <section class="card">
            <div class="card-heading">
                <h2>🔧 {{ __('Repairs') }}</h2>
                <a class="text-link" href="{{ route('maintenance.index') }}">{{ __('See all') }}</a>
            </div>
            @forelse ($jobs as $job)
                <a class="list-row" href="{{ route('maintenance.edit', $job) }}">
                    <span class="row-icon">{{ $job->statusInfo()['emoji'] }}</span>
                    <span class="row-text"><strong>{{ $job->title }}</strong><small>{{ $job->unit?->name ?? __('Whole property') }} · {{ $job->reported_on->format('d/m/Y') }}</small></span>
                    @if ($job->cost)<span class="row-amount down">@tsh($job->cost)</span>@endif
                </a>
            @empty
                <p class="muted">{{ __('No repairs recorded.') }}</p>
            @endforelse
        </section>
    </div>

    @if ($property->description)
        <section class="card"><h2>{{ __('Description') }}</h2><p class="pre-line">{{ $property->description }}</p></section>
    @endif
@endsection
