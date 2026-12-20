@extends('layouts.app')

@section('title', __('Edit tenant'))

@section('content')
    <div class="page-heading">
        <div>
            <a class="back-link" href="{{ route('tenants.show', $tenant) }}">← {{ $tenant->name }}</a>
            <h1>{{ __('Edit :name', ['name' => $tenant->name]) }}</h1>
            <p class="muted">{{ $tenant->unit->property->name }} · {{ $tenant->unit->name }}</p>
        </div>
    </div>

    <form class="card form-stack form-card" method="post" action="{{ route('tenants.update', $tenant) }}">
        @csrf
        @method('PUT')
        @include('tenants.fields', ['tenant' => $tenant])
        <div class="form-actions">
            <button class="button button-primary" type="submit">{{ __('Save changes') }}</button>
        </div>
    </form>

    <form class="danger-zone" method="post" action="{{ route('tenants.destroy', $tenant) }}"
          data-confirm="{{ __('Delete :name and all their payment records? To keep the records, use "Moved out" instead.', ['name' => $tenant->name]) }}">
        @csrf
        @method('DELETE')
        <button class="button button-danger" type="submit">🗑️ {{ __('Delete tenant and payments') }}</button>
    </form>
@endsection
