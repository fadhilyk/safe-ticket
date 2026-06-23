@extends('layouts.app')

@section('title', 'My Sales - SafeTicket')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h2>My Sales Transactions</h2>
        <p class="text-muted">Track your ticket sales</p>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Ticket</th>
                                <th>Buyer</th>
                                <th>Price</th>
                                <th>Payment Status</th>
                                <th>Transaction Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $transaction)
                                <tr>
                                    <td>{{ $transaction->ticket->event_name }}</td>
                                    <td>{{ $transaction->buyer->name }}</td>
                                    <td>Rp {{ number_format($transaction->ticket->price, 0, ',', '.') }}</td>
                                    <td>
                                        @if($transaction->payment_status === 'pending')
                                            <span class="badge bg-warning">Pending</span>
                                        @elseif($transaction->payment_status === 'verified')
                                            <span class="badge bg-success">Verified</span>
                                        @else
                                            <span class="badge bg-danger">Rejected</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($transaction->transaction_status === 'waiting_payment')
                                            <span class="badge bg-warning">Waiting Payment</span>
                                        @elseif($transaction->transaction_status === 'waiting_confirmation')
                                            <span class="badge bg-info">Waiting Confirmation</span>
                                        @elseif($transaction->transaction_status === 'completed')
                                            <span class="badge bg-success">Completed</span>
                                        @else
                                            <span class="badge bg-secondary">Cancelled</span>
                                        @endif
                                    </td>
                                    <td>{{ $transaction->created_at->format('d M Y H:i') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">No sales transactions yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">
                    {{ $transactions->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
