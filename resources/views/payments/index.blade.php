@extends('layouts.app')

@section('title', __('Rent payments'))

@section('content')
    <div class="page-heading">
        <h1>💵 {{ __('Rent payments') }}</h1>
        @include('partials.year-picker', ['route' => 'payments.index', 'year' => $year, 'extra' => []])
    </div>

    <div class="stat-grid">
        <div class="stat stat-income"><span>{{ __('Collected in :year', ['year' => $year]) }}</span><strong>@tsh($payments->sum('amount'))</strong></div>
        <div class="stat"><span>{{ __('Payments') }}</span><strong>{{ $payments->count() }}</strong></div>
    </div>

    <section class="card">
        <p class="muted">{{ __('To record a payment, open the tenant and use "Record a rent payment".') }} <a class="text-link" href="{{ route('tenants.index') }}">{{ __('Go to tenants') }} →</a></p>
        @forelse ($payments->groupBy(fn ($payment) => $payment->paid_on->format('Y-m')) as $month => $monthPayments)
            <h3 class="month-heading">
                <span>{{ \Carbon\CarbonImmutable::createFromFormat('Y-m', $month)->startOfMonth()->translatedFormat('F Y') }}</span>
                <span>@tsh($monthPayments->sum('amount'))</span>
            </h3>
            @foreach ($monthPayments as $payment)
                <a class="list-row" href="{{ route('payments.receipt', $payment) }}">
                    <span class="row-icon row-icon-green">💵</span>
                    <span class="row-text">
                        <strong>{{ $payment->tenant->name }}</strong>
                        <small>{{ $payment->tenant->unit->property->name }} · {{ $payment->tenant->unit->name }} · {{ $payment->paid_on->format('d/m/Y') }} · {{ trans_choice(':count month|:count months', $payment->months) }}</small>
                    </span>
                    <span class="row-amount up">@tsh($payment->amount)</span>
                </a>
            @endforeach
        @empty
            <div class="empty"><p class="empty-icon">💵</p><p>{{ __('No payments recorded in :year.', ['year' => $year]) }}</p></div>
        @endforelse
    </section>
@endsection
