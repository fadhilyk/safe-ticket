@extends('layouts.app')

@section('title', 'Admin Dashboard - SafeTicket')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h2>Admin Dashboard</h2>
        <p class="text-muted">System Overview</p>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">Total Users</h5>
                <h2>{{ $totalUsers }}</h2>
                <p class="mb-0">Registered users</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">Total Tickets</h5>
                <h2>{{ $totalTickets }}</h2>
                <p class="mb-0">Listed tickets</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h5 class="card-title">Total Transactions</h5>
                <h2>{{ $totalTransactions }}</h2>
                <p class="mb-0">All transactions</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title">Pending Verifications</h5>
                <h2>{{ $pendingVerifications }}</h2>
                <p class="mb-0">Awaiting verification</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Quick Actions</h5>
                <a href="{{ route('admin.users.index') }}" class="btn btn-primary">
                    <i class="bi bi-people"></i> Manage Users
                </a>
                <a href="{{ route('admin.tickets.index') }}" class="btn btn-outline-primary">
                    <i class="bi bi-ticket-perforated"></i> View Tickets
                </a>
                <a href="{{ route('admin.transactions.index') }}" class="btn btn-outline-primary">
                    <i class="bi bi-receipt"></i> Manage Transactions
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
