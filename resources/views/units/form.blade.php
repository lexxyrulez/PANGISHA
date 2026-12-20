@extends('layouts.app')

@section('title', $unit->exists ? __('Edit unit') : __('New unit'))

@section('content')
    <div class="page-heading">
        <div>
            <a class="back-link" href="{{ route('properties.show', $property) }}">← {{ $property->name }}</a>
            <h1>{{ $unit->exists ? __('Edit :name', ['name' => $unit->name]) : __('Add a unit to :property', ['property' => $property->name]) }}</h1>
            <p class="muted">{{ __('A unit is one thing you rent to one tenant: a room, a house, a shop or an office.') }}</p>
        </div>
    </div>

    <form class="card form-stack form-card" method="post" enctype="multipart/form-data"
          action="{{ $unit->exists ? route('units.update', $unit) : route('units.store', $property) }}">
        @csrf
        @if ($unit->exists)
            @method('PUT')
        @endif

        <div class="form-row">
            <label>{{ __('Name or number') }}
                <input type="text" name="name" value="{{ old('name', $unit->name) }}" required maxlength="80" autofocus placeholder="{{ __('e.g. Room 1, House A, Shop 3') }}">
            </label>
            <label>{{ __('Type') }}
                <select name="type">
                    @foreach (\App\Models\Unit::TYPES as $value => $type)
                        <option value="{{ $value }}" @selected(old('type', $unit->type) === $value)>{{ $type['emoji'] }} {{ __($type['label']) }}</option>
                    @endforeach
                </select>
            </label>
        </div>

        <div class="form-row form-row-3">
            <label>{{ __('Rent per month (TSh)') }}
                <input type="number" name="rent_amount" value="{{ old('rent_amount', $unit->rent_amount) }}" required min="1000" step="1000" inputmode="numeric" placeholder="150000">
            </label>
            <label>{{ __('Months paid up front') }} <small>{{ __('e.g. 3, 6 or 12') }}</small>
                <input type="number" name="months_upfront" value="{{ old('months_upfront', $unit->months_upfront) }}" required min="1" max="24" inputmode="numeric">
            </label>
            <label>{{ __('Bedrooms') }}
                <input type="number" name="bedrooms" value="{{ old('bedrooms', $unit->bedrooms) }}" required min="0" max="20" inputmode="numeric">
            </label>
        </div>

        <fieldset class="field-group">
            <legend>✨ {{ __('What does it have?') }}</legend>
            <div class="check-grid">
                @foreach (\App\Models\Unit::FEATURES as $value => $feature)
                    <label class="check">
                        <input type="checkbox" name="features[]" value="{{ $value }}" @checked(in_array($value, old('features', $unit->features ?? []), true))>
                        <span>{{ $feature['emoji'] }} {{ __($feature['label']) }}</span>
                    </label>
                @endforeach
            </div>
        </fieldset>

        <label>{{ __('Description for renters') }} <small>({{ __('optional') }})</small>
            <textarea name="description" rows="3" maxlength="3000" placeholder="{{ __('e.g. Big self-contained room with a balcony, own toilet and shower.') }}">{{ old('description', $unit->description) }}</textarea>
        </label>

        @include('partials.photo-picker', [
            'photos' => $unit->exists ? $unit->photos : collect(),
            'hint' => __('Inside the room or house: bedroom, sitting room, toilet, kitchen.'),
        ])

        <label class="switch-row">
            <input type="hidden" name="is_listed" value="0">
            <input type="checkbox" name="is_listed" value="1" @checked(old('is_listed', $unit->is_listed))>
            <span><strong>🌍 {{ __('Advertise it to renters when it is empty') }}</strong><br><small>{{ __('It shows on the public Pangisha listings with your phone number, only while nobody lives in it.') }}</small></span>
        </label>

        <div class="form-actions">
            <button class="button button-primary" type="submit">{{ __('Save') }}</button>
            @unless ($unit->exists)
                <button class="button button-quiet" type="submit" name="after" value="another">{{ __('Save and add another') }}</button>
            @endunless
        </div>
    </form>

    @if ($unit->exists)
        @include('partials.photo-delete-forms', ['photos' => $unit->photos])

        <form class="danger-zone" method="post" action="{{ route('units.destroy', $unit) }}"
              data-confirm="{{ __('Delete :name with its tenants and their payments? This cannot be undone.', ['name' => $unit->name]) }}">
            @csrf
            @method('DELETE')
            <button class="button button-danger" type="submit">🗑️ {{ __('Delete this unit') }}</button>
        </form>
    @endif
@endsection
