<nav class="year-picker" aria-label="{{ __('Year') }}">
    <a class="button button-small button-quiet" href="{{ route($route, [...$extra, 'year' => $year - 1]) }}" aria-label="{{ __('Previous year') }}">‹</a>
    <strong>{{ $year }}</strong>
    @if ($year < now()->year)
        <a class="button button-small button-quiet" href="{{ route($route, [...$extra, 'year' => $year + 1]) }}" aria-label="{{ __('Next year') }}">›</a>
    @endif
</nav>
