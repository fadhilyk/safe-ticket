@extends('layouts.app')

@section('title', 'Seller Dashboard - SafeTicket')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h2>Seller Dashboard</h2>
        <p class="text-muted">Welcome back, {{ auth()->user()->name }}</p>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">Active Listings</h5>
                <h2>{{ $activeListings }}</h2>
                <p class="mb-0">Tickets available for sale</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">Sold Tickets</h5>
                <h2>{{ $soldTickets }}</h2>
                <p class="mb-0">Total tickets sold</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h5 class="card-title">Revenue</h5>
                <h2>Rp {{ number_format($revenue, 0, ',', '.') }}</h2>
                <p class="mb-0">Total earnings</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Quick Actions</h5>
                <a href="{{ route('seller.tickets.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Create New Ticket
                </a>
                <a href="{{ route('seller.tickets.index') }}" class="btn btn-outline-primary">
                    <i class="bi bi-ticket-perforated"></i> Manage Tickets
                </a>
                <a href="{{ route('seller.transactions.index') }}" class="btn btn-outline-primary">
                    <i class="bi bi-receipt"></i> View Sales
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
