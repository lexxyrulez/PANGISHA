@extends('layouts.app')

@section('title', __('Add tenant'))

@section('content')
    <div class="page-heading">
        <div>
            <a class="back-link" href="{{ route('tenants.index') }}">← {{ __('Tenants') }}</a>
            <h1>{{ __('A new tenant moves in') }}</h1>
        </div>
    </div>

    @if ($vacantUnits->isEmpty())
        <div class="empty card">
            <p class="empty-icon">🚪</p>
            <p>{{ __('All your units have tenants. Add a new unit first, or move a tenant out.') }}</p>
            <a class="button button-primary" href="{{ route('properties.index') }}">{{ __('Go to properties') }}</a>
        </div>
    @else
        @php($tenant = new \App\Models\Tenant(['rent_amount' => $chosen?->rent_amount]))
        <form class="card form-stack form-card" method="post" action="{{ route('tenants.store') }}" data-payment-form>
            @csrf
            <label>{{ __('Which unit?') }}
                <select name="unit_id" required data-unit-select>
                    <option value="">{{ __('Choose an empty unit') }}</option>
                    @foreach ($vacantUnits->groupBy(fn ($unit) => $unit->property->name) as $propertyName => $units)
                        <optgroup label="{{ $propertyName }}">
                            @foreach ($units as $unit)
                                <option value="{{ $unit->id }}" data-rent="{{ $unit->rent_amount }}" data-months="{{ $unit->months_upfront }}"
                                    @selected((int) old('unit_id', $chosen?->id) === $unit->id)>{{ $unit->name }} · TSh {{ number_format($unit->rent_amount) }}</option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
            </label>

            @include('tenants.fields', ['tenant' => $tenant])

            <fieldset class="field-group field-money">
                <legend>💵 {{ __('Rent paid on moving in') }} <small>({{ __('leave empty if not paid yet') }})</small></legend>
                <div class="form-row form-row-3">
                    <label>{{ __('Months paid') }}
                        <input type="number" name="first_months" value="{{ old('first_months', $chosen?->months_upfront) }}" min="1" max="36" inputmode="numeric" data-months>
                    </label>
                    <label>{{ __('Amount (TSh)') }}
                        <input type="number" name="first_amount" value="{{ old('first_amount', $chosen?->upfrontAmount()) }}" min="1" inputmode="numeric" data-amount>
                    </label>
                    <label>{{ __('Paid by') }}
                        <select name="first_method">
                            @foreach (\App\Models\Payment::METHODS as $value => $label)
                                <option value="{{ $value }}" @selected(old('first_method', 'cash') === $value)>{{ __($label) }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>
            </fieldset>

            <div class="form-actions">
                <button class="button button-primary" type="submit">✅ {{ __('Save tenant') }}</button>
            </div>
        </form>
    @endif
@endsection
