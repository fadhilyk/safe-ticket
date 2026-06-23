@extends('layouts.app')

@section('title', 'Manage Transactions - SafeTicket')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h2>Manage Transactions</h2>
        <p class="text-muted">Verify payments and manage transactions</p>
    </div>
</div>

<div class="row mb-3">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.transactions.index') }}" method="GET" class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Payment Status</label>
                        <select name="payment_status" class="form-select">
                            <option value="">All</option>
                            <option value="pending" {{ request('payment_status') === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="verified" {{ request('payment_status') === 'verified' ? 'selected' : '' }}>Verified</option>
                            <option value="rejected" {{ request('payment_status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Transaction Status</label>
                        <select name="transaction_status" class="form-select">
                            <option value="">All</option>
                            <option value="waiting_payment" {{ request('transaction_status') === 'waiting_payment' ? 'selected' : '' }}>Waiting Payment</option>
                            <option value="waiting_confirmation" {{ request('transaction_status') === 'waiting_confirmation' ? 'selected' : '' }}>Waiting Confirmation</option>
                            <option value="completed" {{ request('transaction_status') === 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ request('transaction_status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-filter"></i> Filter
                            </button>
                            <a href="{{ route('admin.transactions.index') }}" class="btn btn-secondary">Reset</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        @forelse($transactions as $transaction)
            <div class="card mb-3">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h5>{{ $transaction->ticket->event_name }}</h5>
                            <p class="mb-1">
                                <strong>Buyer:</strong> {{ $transaction->buyer->name }} ({{ $transaction->buyer->email }})<br>
                                <strong>Seller:</strong> {{ $transaction->ticket->seller->name }}<br>
                                <strong>Price:</strong> Rp {{ number_format($transaction->ticket->price, 0, ',', '.') }}<br>
                                <strong>Date:</strong> {{ $transaction->created_at->format('d M Y H:i') }}
                            </p>
                            <p class="mb-0">
                                <strong>Payment Status:</strong>
                                @if($transaction->payment_status === 'pending')
                                    <span class="badge bg-warning">Pending</span>
                                @elseif($transaction->payment_status === 'verified')
                                    <span class="badge bg-success">Verified</span>
                                @else
                                    <span class="badge bg-danger">Rejected</span>
                                @endif
                                
                                <strong class="ms-3">Transaction Status:</strong>
                                @if($transaction->transaction_status === 'waiting_payment')
                                    <span class="badge bg-warning">Waiting Payment</span>
                                @elseif($transaction->transaction_status === 'waiting_confirmation')
                                    <span class="badge bg-info">Waiting Confirmation</span>
                                @elseif($transaction->transaction_status === 'completed')
                                    <span class="badge bg-success">Completed</span>
                                @else
                                    <span class="badge bg-secondary">Cancelled</span>
                                @endif

                                <strong class="ms-3">Escrow:</strong>
                                @if($transaction->escrow_status === 'hold')
                                    <span class="badge bg-warning">On Hold</span>
                                @else
                                    <span class="badge bg-success">Released</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-4 text-end">
                            @if($transaction->payment_proof)
                                <a href="{{ Storage::url($transaction->payment_proof) }}" target="_blank" class="btn btn-sm btn-outline-secondary mb-2">
                                    <i class="bi bi-file-earmark"></i> View Payment Proof
                                </a>
                            @else
                                <p class="text-muted small">No payment proof uploaded</p>
                            @endif

                            @if($transaction->payment_status === 'pending' && $transaction->payment_proof)
                                <div class="d-flex flex-column gap-2">
                                    <form action="{{ route('admin.transactions.verify', $transaction->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success w-100" onclick="return confirm('Verify this payment?')">
                                            <i class="bi bi-check-circle"></i> Verify Payment
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.transactions.reject', $transaction->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-danger w-100" onclick="return confirm('Reject this payment?')">
                                            <i class="bi bi-x-circle"></i> Reject Payment
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="alert alert-info">
                No transactions found.
            </div>
        @endforelse

        <div class="mt-3">
            {{ $transactions->links() }}
        </div>
    </div>
</div>
@endsection
