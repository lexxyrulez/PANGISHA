@extends('layouts.app')

@section('title', __('Repairs'))

@section('content')
    <div class="page-heading">
        <h1>🔧 {{ __('Repairs and maintenance') }}</h1>
    </div>

    @if ($properties->isEmpty())
        <div class="empty card">
            <p>{{ __('Add a property first, then you can track its repairs.') }}</p>
            <a class="button button-primary" href="{{ route('properties.create') }}">＋ {{ __('Add property') }}</a>
        </div>
    @else
        <details class="card add-card" @if ($errors->any() || $jobs->isEmpty()) open @endif>
            <summary>＋ {{ __('Report a repair') }}</summary>
            <form class="form-stack" method="post" action="{{ route('maintenance.store') }}">
                @csrf
                @include('maintenance.fields', ['job' => new \App\Models\MaintenanceJob(['property_id' => $properties->first()->id, 'status' => 'pending'])])
                <button class="button button-primary" type="submit">{{ __('Save') }}</button>
            </form>
        </details>

        <div class="filter-bar">
            <nav class="pills">
                <a class="pill {{ $status ? '' : 'active' }}" href="{{ route('maintenance.index') }}">{{ __('All') }}</a>
                @foreach (\App\Models\MaintenanceJob::STATUSES as $value => $info)
                    <a class="pill {{ $status === $value ? 'active' : '' }}" href="{{ route('maintenance.index', ['status' => $value]) }}">{{ $info['emoji'] }} {{ __($info['label']) }}</a>
                @endforeach
            </nav>
        </div>

        <section class="card">
            @forelse ($jobs as $job)
                <a class="list-row job-{{ $job->status }}" href="{{ route('maintenance.edit', $job) }}">
                    <span class="row-icon">{{ $job->statusInfo()['emoji'] }}</span>
                    <span class="row-text">
                        <strong>{{ $job->title }}</strong>
                        <small>{{ $job->property->name }} · {{ $job->unit?->name ?? __('Whole property') }} · {{ __('reported :date', ['date' => $job->reported_on->format('d/m/Y')]) }}@if ($job->done_on) · {{ __('done :date', ['date' => $job->done_on->format('d/m/Y')]) }}@endif</small>
                    </span>
                    <span class="row-status">
                        <span class="badge {{ ['pending' => 'badge-red', 'in_progress' => 'badge-yellow', 'done' => 'badge-green'][$job->status] ?? '' }}">{{ __($job->statusInfo()['label']) }}</span>
                        @if ($job->cost)<small class="down">@tsh($job->cost)</small>@endif
                    </span>
                </a>
            @empty
                <div class="empty"><p class="empty-icon">🔧</p><p>{{ __('No repairs here.') }}</p></div>
            @endforelse
        </section>
    @endif
@endsection
