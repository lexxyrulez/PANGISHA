@php($cover = $unit->photos->first() ?? $unit->property->photos->first())
<a class="listing-card" href="{{ route('listings.show', $unit) }}">
    <span class="listing-photo">
        @if ($cover)
            <img src="{{ route('photos.show', $cover) }}" alt="" loading="lazy">
        @else
            <span class="no-photo">{{ $unit->typeInfo()['emoji'] }}</span>
        @endif
        <span class="listing-type">{{ $unit->typeInfo()['emoji'] }} {{ __($unit->typeInfo()['label']) }}</span>
    </span>
    <span class="listing-body">
        <strong class="listing-price">@tsh($unit->rent_amount) <small>/ {{ __('month') }}</small></strong>
        <span class="listing-title">{{ $unit->property->name }} · {{ $unit->name }}</span>
        <span class="listing-place">📍 {{ collect([$unit->property->street, $unit->property->ward, $unit->property->district])->filter()->implode(', ') }}</span>
        <span class="listing-meta">
            @if ($unit->bedrooms > 0)<span>🛏️ {{ trans_choice(':count bedroom|:count bedrooms', $unit->bedrooms) }}</span>@endif
            <span>📅 {{ __(':months months up front', ['months' => $unit->months_upfront]) }}</span>
        </span>
    </span>
</a>
