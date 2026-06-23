@extends('layouts.app')

@section('title', $ticket->event_name . ' - SafeTicket')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h2>{{ $ticket->event_name }}</h2>
                <hr>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p><strong><i class="bi bi-calendar-event"></i> Event Date:</strong><br>{{ $ticket->event_date->format('d F Y') }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong><i class="bi bi-geo-alt"></i> Location:</strong><br>{{ $ticket->location }}</p>
                    </div>
                </div>
                <div class="mb-3">
                    <p><strong>Description:</strong></p>
                    <p>{{ $ticket->description }}</p>
                </div>
                <div class="mb-3">
                    <p><strong>Ticket File:</strong></p>
                    <a href="{{ Storage::url($ticket->ticket_file) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-file-earmark"></i> View Ticket File
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h4 class="text-primary mb-3">Rp {{ number_format($ticket->price, 0, ',', '.') }}</h4>
                <p><strong>Seller Information:</strong></p>
                <p>
                    <i class="bi bi-person"></i> {{ $ticket->seller->name }}<br>
                    <i class="bi bi-envelope"></i> {{ $ticket->seller->email }}<br>
                    @if($ticket->seller->phone)
                        <i class="bi bi-phone"></i> {{ $ticket->seller->phone }}
                    @endif
                </p>
                <hr>
                @auth
                    @if(auth()->user()->role === 'buyer')
                        @if($ticket->status === 'available')
                            @if($ticket->seller_id !== auth()->id())
                                <form action="{{ route('tickets.buy', $ticket->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-primary w-100" onclick="return confirm('Are you sure you want to buy this ticket?')">
                                        <i class="bi bi-cart-check"></i> Buy Ticket
                                    </button>
                                </form>
                            @else
                                <div class="alert alert-warning">This is your own ticket</div>
                            @endif
                        @else
                            <div class="alert alert-secondary">Ticket Sold</div>
                        @endif
                    @else
                        <div class="alert alert-info">Only buyers can purchase tickets</div>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary w-100">Login to Buy</a>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection
