@php($regions = \App\Models\Property::regions())
<fieldset class="field-group" data-location-form>
    <legend>📍 {{ __('Where is it?') }}</legend>
    <div class="form-row">
        <label>{{ __('Region') }}
            <select name="region" data-region required>
                <option value="">{{ __('Choose a region') }}</option>
                @foreach ($regions as $region => $districts)
                    <option value="{{ $region }}" @selected(old('region', $property->region) === $region)>{{ $region }}</option>
                @endforeach
            </select>
        </label>
        <label>{{ __('District') }}
            <select name="district" data-district data-selected="{{ old('district', $property->district) }}" required>
                <option value="">{{ __('Choose a district') }}</option>
            </select>
        </label>
    </div>
    <div class="form-row">
        <label>{{ __('Ward') }} <small>({{ __('optional') }})</small>
            <input type="text" name="ward" value="{{ old('ward', $property->ward) }}" maxlength="80" list="ward-list" data-place="ward" placeholder="{{ __('e.g. Sinza') }}" autocomplete="off">
            <datalist id="ward-list"></datalist>
        </label>
        <label>{{ __('Street / area') }} <small>({{ __('optional') }})</small>
            <input type="text" name="street" value="{{ old('street', $property->street) }}" maxlength="120" list="street-list" data-place="street" placeholder="{{ __('e.g. Mtaa wa Kumekucha') }}" autocomplete="off">
            <datalist id="street-list"></datalist>
        </label>
    </div>
    <label>{{ __('Nearby landmark') }} <small>({{ __('helps renters find it') }})</small>
        <input type="text" name="landmark" value="{{ old('landmark', $property->landmark) }}" maxlength="160" placeholder="{{ __('e.g. Near Sinza Kumekucha bus stop') }}">
    </label>
    <script type="application/json" id="regions-data">@json($regions)</script>
</fieldset>
