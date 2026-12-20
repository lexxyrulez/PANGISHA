<div class="form-row" data-property-units>
    <label>{{ __('Property') }}
        <select name="property_id" required data-property-select>
            @foreach ($properties as $property)
                <option value="{{ $property->id }}" @selected((int) old('property_id', $selectedProperty) === $property->id)>{{ $property->name }}</option>
            @endforeach
        </select>
    </label>
    <label>{{ __('Unit') }} <small>({{ __('optional') }})</small>
        <select name="unit_id" data-unit-of-property data-selected="{{ old('unit_id', $selectedUnit) }}">
            <option value="">{{ __('Whole property') }}</option>
            @foreach ($properties as $property)
                @foreach ($property->units->sortBy('name', SORT_NATURAL) as $unit)
                    <option value="{{ $unit->id }}" data-property="{{ $property->id }}" @selected((int) old('unit_id', $selectedUnit) === $unit->id)>{{ $unit->name }}</option>
                @endforeach
            @endforeach
        </select>
    </label>
</div>
