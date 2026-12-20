@extends('layouts.app')

@section('title', __('Receipt').' '.$payment->receiptNumber())

@section('content')
    @php($landlord = auth()->user())
    @php($receiptText = __('RENT RECEIPT :number', ['number' => $payment->receiptNumber()])."\n"
        .__('Received from: :name', ['name' => $payment->tenant->name])."\n"
        .__('Amount: :amount', ['amount' => 'TSh '.number_format($payment->amount)])."\n"
        .__('For: :unit, :property', ['unit' => $payment->tenant->unit->name, 'property' => $payment->tenant->unit->property->name])."\n"
        .__('Period: :from to :to', ['from' => $period[0]->format('d/m/Y'), 'to' => $period[1]->format('d/m/Y')])."\n"
        .__('Paid on: :date', ['date' => $payment->paid_on->format('d/m/Y')])."\n"
        .__('Landlord: :name, :phone', ['name' => $landlord->name, 'phone' => $landlord->phone]))

    <div class="page-heading no-print">
        <a class="back-link" href="{{ route('tenants.show', $payment->tenant) }}">← {{ $payment->tenant->name }}</a>
        <div class="heading-actions">
            <button class="button button-primary" type="button" onclick="window.print()">🖨️ {{ __('Print') }}</button>
            <a class="button button-whatsapp" href="https://wa.me/{{ $payment->tenant->internationalPhone() }}?text={{ rawurlencode($receiptText) }}" target="_blank" rel="noopener">💬 {{ __('Send on WhatsApp') }}</a>
        </div>
    </div>

    <article class="receipt">
        <header class="receipt-head">
            <div>
                <p class="receipt-brand">🏠 Pangisha</p>
                <h1>{{ __('Rent receipt') }}</h1>
            </div>
            <div class="receipt-number">
                <span>{{ __('No.') }}</span>
                <strong>{{ $payment->receiptNumber() }}</strong>
                <span>{{ $payment->paid_on->format('d/m/Y') }}</span>
            </div>
        </header>

        <p class="receipt-amount">@tsh($payment->amount)</p>
        <p class="receipt-words">{{ __('Paid by') }} {{ __(\App\Models\Payment::METHODS[$payment->method] ?? $payment->method) }}@if ($payment->reference) · {{ $payment->reference }}@endif</p>

        <dl class="receipt-lines">
            <dt>{{ __('Received from') }}</dt><dd>{{ $payment->tenant->name }} · {{ $payment->tenant->phone }}</dd>
            <dt>{{ __('For') }}</dt><dd>{{ $payment->tenant->unit->name }}, {{ $payment->tenant->unit->property->name }}<br><small>{{ $payment->tenant->unit->property->location() }}</small></dd>
            <dt>{{ __('Rent for') }}</dt><dd>{{ trans_choice(':count month|:count months', $payment->months) }}: {{ $period[0]->format('d/m/Y') }} – {{ $period[1]->format('d/m/Y') }}</dd>
            <dt>{{ __('Monthly rent') }}</dt><dd>@tsh($payment->tenant->rent_amount)</dd>
            @if ($payment->notes)<dt>{{ __('Notes') }}</dt><dd>{{ $payment->notes }}</dd>@endif
        </dl>

        <footer class="receipt-foot">
            <div>
                <span>{{ __('Landlord') }}</span>
                <strong>{{ $landlord->name }}</strong>
                <span>{{ $landlord->phone }}</span>
            </div>
            <div class="signature">{{ __('Signature') }}</div>
        </footer>
    </article>
@endsection
