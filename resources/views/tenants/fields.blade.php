<div class="form-row">
    <label>{{ __('Full name') }}
        <input type="text" name="name" value="{{ old('name', $tenant->name) }}" required maxlength="120" autocomplete="off">
    </label>
    <label>{{ __('Phone number') }}
        <input type="tel" name="phone" value="{{ old('phone', $tenant->phone) }}" required inputmode="tel" placeholder="0712 345 678">
    </label>
</div>
<div class="form-row">
    <label>{{ __('ID number (NIDA, voter or licence)') }} <small>({{ __('optional') }})</small>
        <input type="text" name="id_number" value="{{ old('id_number', $tenant->id_number) }}" maxlength="40">
    </label>
    <label>{{ __('Work / business') }} <small>({{ __('optional') }})</small>
        <input type="text" name="occupation" value="{{ old('occupation', $tenant->occupation) }}" maxlength="80">
    </label>
</div>
<div class="form-row form-row-3">
    <label>{{ __('Moved in on') }}
        <input type="date" name="starts_on" value="{{ old('starts_on', $tenant->starts_on?->toDateString() ?? today()->toDateString()) }}" required>
    </label>
    <label>{{ __('Rent per month (TSh)') }}
        <input type="number" name="rent_amount" value="{{ old('rent_amount', $tenant->rent_amount) }}" required min="1000" step="1000" inputmode="numeric" data-rent>
    </label>
    <label>{{ __('Deposit (TSh)') }} <small>({{ __('optional') }})</small>
        <input type="number" name="deposit" value="{{ old('deposit', $tenant->deposit ?: null) }}" min="0" step="1000" inputmode="numeric">
    </label>
</div>
<label>{{ __('Notes') }} <small>({{ __('optional') }})</small>
    <textarea name="notes" rows="2" maxlength="2000" placeholder="{{ __('e.g. Next of kin, agreement details') }}">{{ old('notes', $tenant->notes) }}</textarea>
</label>
