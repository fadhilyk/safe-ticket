@extends('layouts.app')

@section('title', 'Manage Tickets - SafeTicket')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h2>All Tickets</h2>
        <p class="text-muted">View all tickets in the system</p>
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
                                <th>Event Name</th>
                                <th>Seller</th>
                                <th>Date</th>
                                <th>Location</th>
                                <th>Price</th>
                                <th>Status</th>
                                <th>Created</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tickets as $ticket)
                                <tr>
                                    <td>{{ $ticket->event_name }}</td>
                                    <td>{{ $ticket->seller->name }}</td>
                                    <td>{{ $ticket->event_date->format('d M Y') }}</td>
                                    <td>{{ $ticket->location }}</td>
                                    <td>Rp {{ number_format($ticket->price, 0, ',', '.') }}</td>
                                    <td>
                                        @if($ticket->status === 'available')
                                            <span class="badge bg-success">Available</span>
                                        @else
                                            <span class="badge bg-secondary">Sold</span>
                                        @endif
                                    </td>
                                    <td>{{ $ticket->created_at->format('d M Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">No tickets found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">
                    {{ $tickets->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
