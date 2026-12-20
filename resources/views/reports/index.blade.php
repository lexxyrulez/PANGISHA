@extends('layouts.app')

@section('title', __('Reports'))

@section('content')
    @php($peak = max(1, collect($months)->max(fn ($row) => max($row['income'], $row['spending']))))
    <div class="page-heading">
        <h1>📈 {{ __('Income and profit') }}</h1>
        <div class="heading-actions">
            @include('partials.year-picker', ['route' => 'reports.index', 'year' => $year, 'extra' => array_filter(['property' => $propertyId])])
            <button class="button button-small button-quiet no-print" type="button" onclick="window.print()">🖨️ {{ __('Print') }}</button>
        </div>
    </div>

    @if ($properties->count() > 1)
        <div class="filter-bar">
            <nav class="pills">
                <a class="pill {{ $propertyId ? '' : 'active' }}" href="{{ route('reports.index', ['year' => $year]) }}">{{ __('All properties') }}</a>
                @foreach ($properties as $property)
                    <a class="pill {{ $propertyId === $property->id ? 'active' : '' }}" href="{{ route('reports.index', ['year' => $year, 'property' => $property->id]) }}">{{ $property->name }}</a>
                @endforeach
            </nav>
        </div>
    @endif

    <div class="stat-grid">
        <div class="stat stat-income"><span>{{ __('Rent collected') }}</span><strong>@tsh($income)</strong></div>
        <div class="stat stat-spend"><span>{{ __('Expenses') }}</span><strong>@tsh($expenses)</strong></div>
        <div class="stat stat-spend"><span>{{ __('Repairs') }}</span><strong>@tsh($repairs)</strong></div>
        <div class="stat stat-profit {{ $profit < 0 ? 'is-loss' : '' }}"><span>{{ $profit < 0 ? __('Loss') : __('Profit') }}</span><strong>@tsh($profit)</strong></div>
    </div>

    <section class="card">
        <div class="card-heading">
            <h2>{{ __('Month by month, :year', ['year' => $year]) }}</h2>
            <p class="legend"><span class="key key-income"></span>{{ __('Income') }} <span class="key key-spend"></span>{{ __('Spending') }}</p>
        </div>
        <div class="month-chart" role="img" aria-label="{{ __('Income and spending for each month of :year', ['year' => $year]) }}">
            @foreach ($months as $row)
                <div class="month-col" title="{{ $row['month']->translatedFormat('F') }}: +TSh {{ number_format($row['income']) }} / −TSh {{ number_format($row['spending']) }}">
                    <div class="bars">
                        <span class="bar bar-income" style="height: {{ round($row['income'] / $peak * 100) }}%"></span>
                        <span class="bar bar-spend" style="height: {{ round($row['spending'] / $peak * 100) }}%"></span>
                    </div>
                    <span class="month-label">{{ $row['month']->translatedFormat('M') }}</span>
                </div>
            @endforeach
        </div>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr><th>{{ __('Month') }}</th><th class="num">{{ __('Income') }}</th><th class="num">{{ __('Spending') }}</th><th class="num">{{ __('Profit') }}</th></tr>
                </thead>
                <tbody>
                    @foreach ($months as $row)
                        <tr>
                            <td>{{ $row['month']->translatedFormat('F') }}</td>
                            <td class="num up">{{ number_format($row['income']) }}</td>
                            <td class="num down">{{ number_format($row['spending']) }}</td>
                            <td class="num {{ $row['profit'] < 0 ? 'down' : '' }}"><strong>{{ number_format($row['profit']) }}</strong></td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr><th>{{ __('Total') }}</th><th class="num">{{ number_format($income) }}</th><th class="num">{{ number_format($expenses + $repairs) }}</th><th class="num">{{ number_format($profit) }}</th></tr>
                </tfoot>
            </table>
        </div>
    </section>

    @if (! $propertyId && $perProperty->count() > 1)
        <section class="card">
            <h2>🏘️ {{ __('Each property, :year', ['year' => $year]) }}</h2>
            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th>{{ __('Property') }}</th><th class="num">{{ __('Income') }}</th><th class="num">{{ __('Spending') }}</th><th class="num">{{ __('Profit') }}</th></tr></thead>
                    <tbody>
                        @foreach ($perProperty as $row)
                            <tr>
                                <td><a href="{{ route('reports.index', ['year' => $year, 'property' => $row['property']->id]) }}">{{ $row['property']->name }}</a></td>
                                <td class="num up">{{ number_format($row['income']) }}</td>
                                <td class="num down">{{ number_format($row['spending']) }}</td>
                                <td class="num {{ $row['profit'] < 0 ? 'down' : '' }}"><strong>{{ number_format($row['profit']) }}</strong></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif
@endsection
