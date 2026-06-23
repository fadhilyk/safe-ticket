@extends('layouts.app')

@section('title', 'Marketplace - SafeTicket')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h2>Marketplace</h2>
        <p class="text-muted">Browse available tickets</p>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-12">
        <form action="{{ route('marketplace.index') }}" method="GET" class="row g-3">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control" placeholder="Search by event name or location..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="sort" class="form-select">
                    <option value="latest" {{ request('sort') === 'latest' ? 'selected' : '' }}>Latest</option>
                    <option value="cheapest" {{ request('sort') === 'cheapest' ? 'selected' : '' }}>Cheapest</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search"></i> Search
                </button>
            </div>
            <div class="col-md-2">
                <a href="{{ route('marketplace.index') }}" class="btn btn-secondary w-100">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="row">
    @forelse($tickets as $ticket)
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">{{ $ticket->event_name }}</h5>
                    <p class="card-text">
                        <i class="bi bi-calendar-event"></i> {{ $ticket->event_date->format('d M Y') }}<br>
                        <i class="bi bi-geo-alt"></i> {{ $ticket->location }}<br>
                        <i class="bi bi-person"></i> {{ $ticket->seller->name }}
                    </p>
                    <h4 class="text-primary">Rp {{ number_format($ticket->price, 0, ',', '.') }}</h4>
                    <a href="{{ route('tickets.show', $ticket->id) }}" class="btn btn-primary">View Detail</a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-md-12">
            <div class="alert alert-info">
                No tickets available at the moment.
            </div>
        </div>
    @endforelse
</div>

<div class="row">
    <div class="col-md-12">
        {{ $tickets->links() }}
    </div>
</div>
@endsection
