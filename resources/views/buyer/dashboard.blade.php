@extends('layouts.app')

@section('title', 'Buyer Dashboard - SafeTicket')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h2>Buyer Dashboard</h2>
        <p class="text-muted">Welcome back, {{ auth()->user()->name }}</p>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">Purchased Tickets</h5>
                <h2>{{ $purchasedTickets }}</h2>
                <p class="mb-0">Total tickets purchased</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title">Pending Transactions</h5>
                <h2>{{ $pendingTransactions }}</h2>
                <p class="mb-0">Awaiting payment or confirmation</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">Completed</h5>
                <h2>{{ $completedTransactions }}</h2>
                <p class="mb-0">Successfully completed</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Quick Actions</h5>
                <a href="{{ route('marketplace.index') }}" class="btn btn-primary">
                    <i class="bi bi-shop"></i> Browse Marketplace
                </a>
                <a href="{{ route('buyer.transactions.index') }}" class="btn btn-outline-primary">
                    <i class="bi bi-receipt"></i> View My Purchases
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
