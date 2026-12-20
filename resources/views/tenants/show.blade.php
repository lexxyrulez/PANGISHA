@extends('layouts.app')

@section('title', $tenant->name)

@section('content')
    @php($status = $tenant->rentStatus())
    @php($reminder = $status === 'overdue'
        ? __('Hello :name, this is a reminder from your landlord :landlord. Your rent for :unit was due on :date. You owe :amount. Please pay as soon as possible. Thank you.', ['name' => $tenant->name, 'landlord' => auth()->user()->name, 'unit' => $tenant->unit->name, 'date' => $tenant->nextDueOn()->format('d/m/Y'), 'amount' => 'TSh '.number_format($tenant->amountOwed())])
        : __('Hello :name, this is a reminder from your landlord :landlord. Your next rent for :unit is due on :date (TSh :rent per month). Thank you.', ['name' => $tenant->name, 'landlord' => auth()->user()->name, 'unit' => $tenant->unit->name, 'date' => $tenant->nextDueOn()->format('d/m/Y'), 'rent' => number_format($tenant->rent_amount)]))

    <div class="page-heading">
        <div>
            <a class="back-link" href="{{ route('tenants.index') }}">← {{ __('Tenants') }}</a>
            <h1>👤 {{ $tenant->name }}</h1>
            <p class="muted"><a href="{{ route('properties.show', $tenant->unit->property) }}">{{ $tenant->unit->property->name }}</a> · {{ $tenant->unit->name }} · {{ __('since :date', ['date' => $tenant->starts_on->format('d/m/Y')]) }}</p>
        </div>
        <div class="heading-actions">
            <a class="button button-quiet" href="{{ route('tenants.edit', $tenant) }}">✏️ {{ __('Edit') }}</a>
        </div>
    </div>

    <section class="rent-status rent-status-{{ $status }}">
        @switch($status)
            @case('overdue')
                <p class="rent-status-title">🔴 {{ __('Owes rent') }}</p>
                <p class="rent-status-amount">@tsh($tenant->amountOwed())</p>
                <p>{{ trans_choice(':count month not paid, since :date|:count months not paid, since :date', $tenant->monthsOwed(), ['date' => $tenant->nextDueOn()->format('d/m/Y')]) }}</p>
                @break
            @case('due_soon')
                <p class="rent-status-title">🟡 {{ __('Rent due soon') }}</p>
                <p class="rent-status-amount">{{ $tenant->nextDueOn()->format('d/m/Y') }}</p>
                <p>{{ trans_choice('in :count day|in :count days', max(0, $tenant->daysUntilDue())) }}</p>
                @break
            @case('paid')
                <p class="rent-status-title">🟢 {{ __('Rent is paid') }}</p>
                <p class="rent-status-amount">{{ __('until :date', ['date' => $tenant->paidUntil()->format('d/m/Y')]) }}</p>
                <p>{{ __('Next rent due on :date', ['date' => $tenant->nextDueOn()->format('d/m/Y')]) }}</p>
                @break
            @default
                <p class="rent-status-title">📦 {{ __('Moved out on :date', ['date' => $tenant->ended_on->format('d/m/Y')]) }}</p>
                <p>{{ __('Paid until :date', ['date' => $tenant->paidUntil()->format('d/m/Y')]) }}</p>
        @endswitch
        <div class="fact-row">
            <span>{{ __('Rent') }}<strong>@tsh($tenant->rent_amount) / {{ __('month') }}</strong></span>
            <span>{{ __('Total paid') }}<strong>@tsh($tenant->payments->sum('amount'))</strong></span>
            <span>{{ __('Deposit') }}<strong>@tsh($tenant->deposit)</strong></span>
        </div>
    </section>

    <div class="contact-actions">
        <a class="button button-quiet" href="tel:{{ $tenant->phone }}">📞 {{ __('Call') }}</a>
        <a class="button button-whatsapp" href="https://wa.me/{{ $tenant->internationalPhone() }}?text={{ rawurlencode($reminder) }}" target="_blank" rel="noopener">💬 {{ __('WhatsApp reminder') }}</a>
        <a class="button button-quiet" href="sms:{{ $tenant->phone }}?body={{ rawurlencode($reminder) }}">✉️ {{ __('SMS reminder') }}</a>
    </div>

    <div class="two-col">
        @if ($tenant->isActive())
            <section class="card">
                <h2>💵 {{ __('Record a rent payment') }}</h2>
                <form class="form-stack" method="post" action="{{ route('payments.store', $tenant) }}" data-payment-form>
                    @csrf
                    <input type="hidden" value="{{ $tenant->rent_amount }}" data-rent>
                    <div class="form-row">
                        <label>{{ __('Months') }}
                            <input type="number" name="months" value="{{ old('months', 1) }}" required min="1" max="36" inputmode="numeric" data-months>
                        </label>
                        <label>{{ __('Amount (TSh)') }}
                            <input type="number" name="amount" value="{{ old('amount', $tenant->rent_amount) }}" required min="1" inputmode="numeric" data-amount>
                        </label>
                    </div>
                    <div class="form-row">
                        <label>{{ __('Paid on') }}
                            <input type="date" name="paid_on" value="{{ old('paid_on', today()->toDateString()) }}" max="{{ today()->toDateString() }}" required>
                        </label>
                        <label>{{ __('Paid by') }}
                            <select name="method">
                                @foreach (\App\Models\Payment::METHODS as $value => $label)
                                    <option value="{{ $value }}" @selected(old('method', 'cash') === $value)>{{ __($label) }}</option>
                                @endforeach
                            </select>
                        </label>
                    </div>
                    <label>{{ __('Transaction ID') }} <small>({{ __('optional') }})</small>
                        <input type="text" name="reference" value="{{ old('reference') }}" maxlength="60" placeholder="{{ __('e.g. M-Pesa code') }}">
                    </label>
                    <button class="button button-primary" type="submit">✅ {{ __('Save payment') }}</button>
                </form>
            </section>
        @endif

        <section class="card">
            <h2>📜 {{ __('Payment history') }}</h2>
            @forelse ($tenant->payments->sortByDesc(fn ($payment) => [$payment->paid_on->timestamp, $payment->id]) as $payment)
                <div class="list-row">
                    <span class="row-icon row-icon-green">💵</span>
                    <span class="row-text">
                        <strong>@tsh($payment->amount)</strong>
                        <small>{{ $payment->paid_on->format('d/m/Y') }} · {{ trans_choice(':count month|:count months', $payment->months) }} · {{ __(\App\Models\Payment::METHODS[$payment->method] ?? $payment->method) }}</small>
                    </span>
                    <a class="button button-small button-quiet" href="{{ route('payments.receipt', $payment) }}">🧾 {{ __('Receipt') }}</a>
                    <form method="post" action="{{ route('payments.destroy', $payment) }}" data-confirm="{{ __('Delete this payment?') }}">
                        @csrf
                        @method('DELETE')
                        <button class="icon-button" type="submit" title="{{ __('Delete') }}" aria-label="{{ __('Delete') }}">🗑️</button>
                    </form>
                </div>
            @empty
                <p class="muted">{{ __('No payments yet.') }}</p>
            @endforelse
        </section>
    </div>

    <section class="card details-card">
        <h2>ℹ️ {{ __('Details') }}</h2>
        <dl class="details-list">
            <dt>{{ __('Phone') }}</dt><dd><a href="tel:{{ $tenant->phone }}">{{ $tenant->phone }}</a></dd>
            @if ($tenant->id_number)<dt>{{ __('ID number') }}</dt><dd>{{ $tenant->id_number }}</dd>@endif
            @if ($tenant->occupation)<dt>{{ __('Work / business') }}</dt><dd>{{ $tenant->occupation }}</dd>@endif
            <dt>{{ __('Moved in') }}</dt><dd>{{ $tenant->starts_on->format('d/m/Y') }}</dd>
            @if ($tenant->notes)<dt>{{ __('Notes') }}</dt><dd class="pre-line">{{ $tenant->notes }}</dd>@endif
        </dl>
    </section>

    @if ($tenant->isActive())
        <details class="card move-out">
            <summary>📦 {{ __('Tenant is moving out') }}</summary>
            <form class="form-inline" method="post" action="{{ route('tenants.move-out', $tenant) }}"
                  data-confirm="{{ __('Mark :name as moved out? The unit becomes empty and is advertised again if you chose that.', ['name' => $tenant->name]) }}">
                @csrf
                @method('PATCH')
                <label>{{ __('Moved out on') }}
                    <input type="date" name="ended_on" value="{{ today()->toDateString() }}" min="{{ $tenant->starts_on->toDateString() }}" required>
                </label>
                <button class="button button-danger" type="submit">{{ __('Mark as moved out') }}</button>
            </form>
        </details>
    @endif
@endsection
