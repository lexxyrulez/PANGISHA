@extends('layouts.app')

@section('title', __('Dashboard'))

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">{{ now()->translatedFormat('l, j F Y') }}</p>
            <h1>{{ __('Hello, :name', ['name' => auth()->user()->name]) }} 👋</h1>
        </div>
        <div class="heading-actions">
            <a class="button button-primary" href="{{ route('tenants.index', ['show' => 'active']) }}">💵 {{ __('Record rent') }}</a>
            <a class="button button-quiet" href="{{ route('properties.create') }}">＋ {{ __('Property') }}</a>
        </div>
    </div>

    @if ($propertyCount === 0)
        <div class="card welcome">
            <h2>{{ __('Let\'s get started') }} 🚀</h2>
            <ol class="steps">
                <li><strong>{{ __('Add a property') }}</strong>: {{ __('a house, apartment block or rooms, with its location.') }}</li>
                <li><strong>{{ __('Add its units') }}</strong>: {{ __('each room, house or shop you rent out, with the rent.') }}</li>
                <li><strong>{{ __('Add tenants and record rent') }}</strong>: {{ __('the app tells you who has paid and when the next rent is due.') }}</li>
            </ol>
            <a class="button button-primary" href="{{ route('properties.create') }}">＋ {{ __('Add my first property') }}</a>
        </div>
    @endif

    <div class="stat-grid">
        <div class="stat stat-income"><span>{{ __('Rent collected this month') }}</span><strong>@tsh($incomeThisMonth)</strong></div>
        <div class="stat stat-spend"><span>{{ __('Spent this month') }}</span><strong>@tsh($spendingThisMonth)</strong></div>
        <div class="stat stat-profit"><span>{{ __('Profit this year') }}</span><strong>@tsh($profitThisYear)</strong></div>
        <div class="stat">
            <span>{{ __('Occupied units') }}</span>
            <strong>{{ $occupied }} / {{ $unitCount }}</strong>
            @if ($unitCount > 0)<span class="meter"><span style="width: {{ round($occupied / $unitCount * 100) }}%"></span></span>@endif
        </div>
    </div>

    <div class="two-col">
        <section class="card">
            <div class="card-heading">
                <h2>🔴 {{ __('Rent overdue') }}</h2>
                <a class="text-link" href="{{ route('tenants.index', ['show' => 'overdue']) }}">{{ __('See all') }}</a>
            </div>
            @forelse ($overdue as $tenant)
                @include('tenants.row', ['tenant' => $tenant])
            @empty
                <p class="good-news">🎉 {{ __('Nobody owes you rent right now.') }}</p>
            @endforelse
        </section>

        <section class="card">
            <h2>🟡 {{ __('Rent due in the next 2 weeks') }}</h2>
            @forelse ($dueSoon as $tenant)
                @include('tenants.row', ['tenant' => $tenant])
            @empty
                <p class="muted">{{ __('No rent is due in the next 2 weeks.') }}</p>
            @endforelse
        </section>

        <section class="card">
            <div class="card-heading">
                <h2>💵 {{ __('Latest payments') }}</h2>
                <a class="text-link" href="{{ route('payments.index') }}">{{ __('See all') }}</a>
            </div>
            @forelse ($recentPayments as $payment)
                <a class="list-row" href="{{ route('payments.receipt', $payment) }}">
                    <span class="row-icon row-icon-green">💵</span>
                    <span class="row-text"><strong>{{ $payment->tenant->name }}</strong><small>{{ $payment->tenant->unit->property->name }} · {{ $payment->tenant->unit->name }} · {{ $payment->paid_on->format('d/m/Y') }}</small></span>
                    <span class="row-amount up">@tsh($payment->amount)</span>
                </a>
            @empty
                <p class="muted">{{ __('No payments recorded yet.') }}</p>
            @endforelse
        </section>

        <section class="card">
            <div class="card-heading">
                <h2>🔧 {{ __('Repairs not finished') }}</h2>
                <a class="text-link" href="{{ route('maintenance.index') }}">{{ __('See all') }}</a>
            </div>
            @forelse ($openJobs as $job)
                <a class="list-row" href="{{ route('maintenance.edit', $job) }}">
                    <span class="row-icon">{{ $job->statusInfo()['emoji'] }}</span>
                    <span class="row-text"><strong>{{ $job->title }}</strong><small>{{ $job->property->name }}{{ $job->unit ? ' · '.$job->unit->name : '' }} · {{ __($job->statusInfo()['label']) }}</small></span>
                </a>
            @empty
                <p class="muted">{{ __('No repairs waiting.') }}</p>
            @endforelse
        </section>
    </div>

    @include('partials.install')
@endsection
