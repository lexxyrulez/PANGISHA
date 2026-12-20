@include('partials.property-unit-select', ['properties' => $properties, 'selectedProperty' => $expense->property_id, 'selectedUnit' => $expense->unit_id])
<div class="form-row">
    <label>{{ __('Type of expense') }}
        <select name="category" required>
            @foreach (\App\Models\Expense::CATEGORIES as $value => $category)
                <option value="{{ $value }}" @selected(old('category', $expense->category) === $value)>{{ $category['emoji'] }} {{ __($category['label']) }}</option>
            @endforeach
        </select>
    </label>
    <label>{{ __('What was it?') }}
        <input type="text" name="title" value="{{ old('title', $expense->title) }}" required maxlength="120" placeholder="{{ __('e.g. New water pump') }}">
    </label>
</div>
<div class="form-row">
    <label>{{ __('Amount (TSh)') }}
        <input type="number" name="amount" value="{{ old('amount', $expense->amount) }}" required min="1" inputmode="numeric">
    </label>
    <label>{{ __('Date') }}
        <input type="date" name="spent_on" value="{{ old('spent_on', $expense->spent_on?->toDateString() ?? today()->toDateString()) }}" required>
    </label>
</div>
<label>{{ __('Notes') }} <small>({{ __('optional') }})</small>
    <input type="text" name="notes" value="{{ old('notes', $expense->notes) }}" maxlength="255">
</label>
