@extends('layouts.app')

@section('title', $property->exists ? __('Edit property') : __('New property'))

@section('content')
    <div class="page-heading">
        <div>
            <a class="back-link" href="{{ $property->exists ? route('properties.show', $property) : route('properties.index') }}">← {{ __('Back') }}</a>
            <h1>{{ $property->exists ? __('Edit :name', ['name' => $property->name]) : __('Add a property') }}</h1>
        </div>
    </div>

    <form class="card form-stack form-card" method="post" enctype="multipart/form-data"
          action="{{ $property->exists ? route('properties.update', $property) : route('properties.store') }}">
        @csrf
        @if ($property->exists)
            @method('PUT')
        @endif

        <label>{{ __('Name of the property') }} <small>{{ __('Something you will recognise, e.g. "Sinza house" or "Mama Neema apartments"') }}</small>
            <input type="text" name="name" value="{{ old('name', $property->name) }}" required maxlength="120" autofocus>
        </label>

        <div class="choice-grid">
            @foreach (\App\Models\Property::TYPES as $value => $type)
                <label class="choice">
                    <input type="radio" name="type" value="{{ $value }}" @checked(old('type', $property->type) === $value)>
                    <span><b>{{ $type['emoji'] }}</b>{{ __($type['label']) }}</span>
                </label>
            @endforeach
        </div>

        @include('partials.location', ['property' => $property])

        <label>{{ __('Description') }} <small>({{ __('optional') }})</small>
            <textarea name="description" rows="3" maxlength="3000" placeholder="{{ __('e.g. Quiet compound, 5 minutes walk to the main road, water every day.') }}">{{ old('description', $property->description) }}</textarea>
        </label>

        @include('partials.photo-picker', [
            'photos' => $property->exists ? $property->photos->whereNull('unit_id') : collect(),
            'hint' => __('Outside of the building, compound, gate. These show on every unit in it.'),
        ])

        <div class="form-actions">
            <button class="button button-primary" type="submit">{{ $property->exists ? __('Save changes') : __('Save and add units') }} →</button>
        </div>
    </form>

    @if ($property->exists)
        @include('partials.photo-delete-forms', ['photos' => $property->photos->whereNull('unit_id')])

        <form class="danger-zone" method="post" action="{{ route('properties.destroy', $property) }}"
              data-confirm="{{ __('Delete :name with all its units, tenants, payments and expenses? This cannot be undone.', ['name' => $property->name]) }}">
            @csrf
            @method('DELETE')
            <button class="button button-danger" type="submit">🗑️ {{ __('Delete this property') }}</button>
        </form>
    @endif
@endsection
