@extends('layouts.app')

@section('title', __('Edit repair'))

@section('content')
    <div class="page-heading">
        <div>
            <a class="back-link" href="{{ route('maintenance.index') }}">← {{ __('Repairs') }}</a>
            <h1>{{ $job->statusInfo()['emoji'] }} {{ $job->title }}</h1>
        </div>
    </div>

    <form class="card form-stack form-card" method="post" action="{{ route('maintenance.update', $job) }}">
        @csrf
        @method('PUT')
        @include('maintenance.fields', ['job' => $job])
        <div class="form-actions">
            <button class="button button-primary" type="submit">{{ __('Save changes') }}</button>
        </div>
    </form>

    <form class="danger-zone" method="post" action="{{ route('maintenance.destroy', $job) }}" data-confirm="{{ __('Delete this repair?') }}">
        @csrf
        @method('DELETE')
        <button class="button button-danger" type="submit">🗑️ {{ __('Delete repair') }}</button>
    </form>
@endsection
