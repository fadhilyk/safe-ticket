@extends('layouts.app')

@section('title', 'My Tickets - SafeTicket')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h2>My Tickets</h2>
        <a href="{{ route('seller.tickets.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Create New Ticket
        </a>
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
                                <th>Date</th>
                                <th>Location</th>
                                <th>Price</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tickets as $ticket)
                                <tr>
                                    <td>{{ $ticket->event_name }}</td>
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
                                    <td>
                                        <a href="{{ route('seller.tickets.edit', $ticket->id) }}" class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                        <form action="{{ route('seller.tickets.destroy', $ticket->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this ticket?')">
                                                <i class="bi bi-trash"></i> Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">No tickets found. Create your first ticket!</td>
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
