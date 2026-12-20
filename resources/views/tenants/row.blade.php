@php($status = $tenant->rentStatus())
<a class="list-row" href="{{ route('tenants.show', $tenant) }}">
    <span class="row-icon status-{{ $status }}">{{ mb_strtoupper(mb_substr($tenant->name, 0, 1)) }}</span>
    <span class="row-text">
        <strong>{{ $tenant->name }}</strong>
        <small>{{ $tenant->unit->property->name }} · {{ $tenant->unit->name }}</small>
    </span>
    <span class="row-status">
        @switch($status)
            @case('overdue')
                <span class="badge badge-red">{{ __('Owes :amount', ['amount' => 'TSh '.number_format($tenant->amountOwed())]) }}</span>
                <small>{{ __('since :date', ['date' => $tenant->nextDueOn()->format('d/m/Y')]) }}</small>
                @break
            @case('due_soon')
                <span class="badge badge-yellow">{{ __('Due :date', ['date' => $tenant->nextDueOn()->format('d/m/Y')]) }}</span>
                <small>{{ trans_choice('in :count day|in :count days', max(0, $tenant->daysUntilDue())) }}</small>
                @break
            @case('paid')
                <span class="badge badge-green">{{ __('Paid until :date', ['date' => $tenant->paidUntil()->format('d/m/Y')]) }}</span>
                @break
            @default
                <span class="badge">{{ __('Moved out') }}</span>
        @endswitch
    </span>
</a>
