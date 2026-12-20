@extends('layouts.app')

@section('title', __('Tenants'))

@section('content')
    <div class="page-heading">
        <h1>👥 {{ __('Tenants') }}</h1>
        <a class="button button-primary" href="{{ route('tenants.create') }}">＋ {{ __('Add tenant') }}</a>
    </div>

    <div class="filter-bar">
        <nav class="pills">
            @foreach (['active' => __('Living now'), 'overdue' => __('Owe rent'), 'ended' => __('Moved out'), 'all' => __('All')] as $key => $label)
                <a class="pill {{ $filter === $key ? 'active' : '' }}" href="{{ route('tenants.index', ['show' => $key, 'q' => $search ?: null]) }}">{{ $label }}</a>
            @endforeach
        </nav>
        <form method="get" class="search-inline">
            <input type="hidden" name="show" value="{{ $filter }}">
            <input type="search" name="q" value="{{ $search }}" placeholder="{{ __('Search name or phone') }}">
        </form>
    </div>

    <section class="card">
        @forelse ($tenants as $tenant)
            @include('tenants.row', ['tenant' => $tenant])
        @empty
            <div class="empty">
                <p class="empty-icon">👥</p>
                <p>{{ $search !== '' ? __('No tenant matches your search.') : __('No tenants here.') }}</p>
            </div>
        @endforelse
    </section>
@endsection
