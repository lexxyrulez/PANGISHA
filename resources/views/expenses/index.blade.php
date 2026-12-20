@extends('layouts.app')

@section('title', __('Expenses'))

@section('content')
    <div class="page-heading">
        <h1>🧾 {{ __('Expenses') }}</h1>
        @include('partials.year-picker', ['route' => 'expenses.index', 'year' => $year, 'extra' => array_filter(['property' => $propertyId])])
    </div>

    @if ($properties->isEmpty())
        <div class="empty card">
            <p>{{ __('Add a property first, then you can record what you spend on it.') }}</p>
            <a class="button button-primary" href="{{ route('properties.create') }}">＋ {{ __('Add property') }}</a>
        </div>
    @else
        <details class="card add-card" @if ($errors->any() || $expenses->isEmpty()) open @endif>
            <summary>＋ {{ __('Record an expense') }}</summary>
            <form class="form-stack" method="post" action="{{ route('expenses.store') }}">
                @csrf
                @include('expenses.fields', ['expense' => new \App\Models\Expense(['property_id' => $propertyId ?? $properties->first()->id, 'category' => 'repairs'])])
                <button class="button button-primary" type="submit">{{ __('Save expense') }}</button>
            </form>
        </details>

        <div class="filter-bar">
            <nav class="pills">
                <a class="pill {{ $propertyId ? '' : 'active' }}" href="{{ route('expenses.index', ['year' => $year]) }}">{{ __('All properties') }}</a>
                @foreach ($properties as $property)
                    <a class="pill {{ $propertyId === $property->id ? 'active' : '' }}" href="{{ route('expenses.index', ['year' => $year, 'property' => $property->id]) }}">{{ $property->name }}</a>
                @endforeach
            </nav>
        </div>

        <div class="two-col two-col-wide-left">
            <section class="card">
                <div class="card-heading">
                    <h2>{{ __('Spent in :year', ['year' => $year]) }}</h2>
                    <strong class="down">@tsh($expenses->sum('amount'))</strong>
                </div>
                @forelse ($expenses as $expense)
                    <div class="list-row">
                        <span class="row-icon">{{ \App\Models\Expense::CATEGORIES[$expense->category]['emoji'] ?? '📦' }}</span>
                        <span class="row-text">
                            <strong>{{ $expense->title }}</strong>
                            <small>{{ $expense->spent_on->format('d/m/Y') }} · {{ $expense->property->name }}{{ $expense->unit ? ' · '.$expense->unit->name : '' }}</small>
                        </span>
                        <span class="row-amount down">@tsh($expense->amount)</span>
                        <a class="icon-button" href="{{ route('expenses.edit', $expense) }}" title="{{ __('Edit') }}" aria-label="{{ __('Edit') }}">✏️</a>
                    </div>
                @empty
                    <p class="muted">{{ __('No expenses recorded for this year.') }}</p>
                @endforelse
            </section>

            <section class="card">
                <h2>{{ __('By type') }}</h2>
                @forelse ($byCategory as $category => $total)
                    <div class="bar-row">
                        <span>{{ \App\Models\Expense::CATEGORIES[$category]['emoji'] ?? '📦' }} {{ __(\App\Models\Expense::CATEGORIES[$category]['label'] ?? $category) }}</span>
                        <strong>@tsh($total)</strong>
                        <span class="meter"><span style="width: {{ round($total / max(1, $byCategory->max()) * 100) }}%"></span></span>
                    </div>
                @empty
                    <p class="muted">—</p>
                @endforelse
            </section>
        </div>
    @endif
@endsection
