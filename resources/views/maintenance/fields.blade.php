@include('partials.property-unit-select', ['properties' => $properties, 'selectedProperty' => $job->property_id, 'selectedUnit' => $job->unit_id])
<label>{{ __('What needs fixing?') }}
    <input type="text" name="title" value="{{ old('title', $job->title) }}" required maxlength="120" placeholder="{{ __('e.g. Toilet is leaking') }}">
</label>
<label>{{ __('Details') }} <small>({{ __('optional') }})</small>
    <textarea name="details" rows="2" maxlength="2000" placeholder="{{ __('e.g. Who reported it, which fundi is fixing it') }}">{{ old('details', $job->details) }}</textarea>
</label>
<div class="form-row">
    <label>{{ __('Status') }}
        <select name="status">
            @foreach (\App\Models\MaintenanceJob::STATUSES as $value => $info)
                <option value="{{ $value }}" @selected(old('status', $job->status) === $value)>{{ $info['emoji'] }} {{ __($info['label']) }}</option>
            @endforeach
        </select>
    </label>
    <label>{{ __('Cost (TSh)') }} <small>{{ __('counts as an expense') }}</small>
        <input type="number" name="cost" value="{{ old('cost', $job->cost) }}" min="0" inputmode="numeric">
    </label>
</div>
<div class="form-row">
    <label>{{ __('Reported on') }}
        <input type="date" name="reported_on" value="{{ old('reported_on', $job->reported_on?->toDateString() ?? today()->toDateString()) }}" required>
    </label>
    <label>{{ __('Finished on') }} <small>({{ __('optional') }})</small>
        <input type="date" name="done_on" value="{{ old('done_on', $job->done_on?->toDateString()) }}">
    </label>
</div>
