@extends('layouts.app')

@section('title', 'My Purchases - SafeTicket')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h2>My Purchases</h2>
        <p class="text-muted">Manage your ticket purchases</p>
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
                                <i class="bi bi-calendar-event"></i> {{ $transaction->ticket->event_date->format('d F Y') }}<br>
                                <i class="bi bi-geo-alt"></i> {{ $transaction->ticket->location }}<br>
                                <i class="bi bi-person"></i> Seller: {{ $transaction->ticket->seller->name }}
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
                            <h4 class="text-primary">Rp {{ number_format($transaction->ticket->price, 0, ',', '.') }}</h4>
                            <small class="text-muted">{{ $transaction->created_at->format('d M Y H:i') }}</small>
                            
                            <div class="mt-3">
                                @if($transaction->transaction_status === 'waiting_payment')
                                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#uploadModal{{ $transaction->id }}">
                                        <i class="bi bi-upload"></i> Upload Payment Proof
                                    </button>
                                @endif

                                @if($transaction->payment_status === 'verified' && $transaction->transaction_status === 'waiting_confirmation')
                                    <form action="{{ route('transactions.confirm', $transaction->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Confirm that you have received the ticket?')">
                                            <i class="bi bi-check-circle"></i> Confirm Receipt
                                        </button>
                                    </form>
                                @endif

                                @if($transaction->payment_proof)
                                    <a href="{{ Storage::url($transaction->payment_proof) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-file-earmark"></i> View Proof
                                    </a>
                                @endif

                                @if($transaction->transaction_status === 'completed')
                                    <a href="{{ Storage::url($transaction->ticket->ticket_file) }}" target="_blank" class="btn btn-sm btn-success">
                                        <i class="bi bi-ticket-perforated"></i> Download Ticket
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="uploadModal{{ $transaction->id }}" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form action="{{ route('transactions.upload-proof', $transaction->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title">Upload Payment Proof</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="payment_proof{{ $transaction->id }}" class="form-label">Payment Proof (JPG/PNG/PDF, Max 5MB)</label>
                                    <input type="file" class="form-control" id="payment_proof{{ $transaction->id }}" name="payment_proof" accept=".jpg,.jpeg,.png,.pdf" required>
                                </div>
                                <div class="alert alert-info">
                                    <small>Please upload your payment proof. Admin will verify your payment.</small>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary">Upload</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="alert alert-info">
                No purchases yet. <a href="{{ route('marketplace.index') }}">Browse marketplace</a> to buy tickets.
            </div>
        @endforelse

        <div class="mt-3">
            {{ $transactions->links() }}
        </div>
    </div>
</div>
@endsection
