@extends('layouts.app')

@section('title', __('Edit expense'))

@section('content')
    <div class="page-heading">
        <div>
            <a class="back-link" href="{{ route('expenses.index') }}">← {{ __('Expenses') }}</a>
            <h1>{{ __('Edit expense') }}</h1>
        </div>
    </div>

    <form class="card form-stack form-card" method="post" action="{{ route('expenses.update', $expense) }}">
        @csrf
        @method('PUT')
        @include('expenses.fields', ['expense' => $expense])
        <div class="form-actions">
            <button class="button button-primary" type="submit">{{ __('Save changes') }}</button>
        </div>
    </form>

    <form class="danger-zone" method="post" action="{{ route('expenses.destroy', $expense) }}" data-confirm="{{ __('Delete this expense?') }}">
        @csrf
        @method('DELETE')
        <button class="button button-danger" type="submit">🗑️ {{ __('Delete expense') }}</button>
    </form>
@endsection
