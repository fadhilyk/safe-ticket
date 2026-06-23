<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $tickets = $request->user()
            ->tickets()
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('seller.tickets.index', compact('tickets'));
    }

    public function create()
    {
        return view('seller.tickets.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'event_name' => ['required', 'string', 'max:255'],
            'event_date' => ['required', 'date'],
            'location' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0.01'],
            'description' => ['required', 'string'],
            'ticket_file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        if ($request->hasFile('ticket_file')) {
            $file = $request->file('ticket_file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('tickets', $filename, 'public');
            $validated['ticket_file'] = $path;
        }

        $validated['seller_id'] = $request->user()->id;
        $validated['status'] = 'available';

        Ticket::create($validated);

        return redirect()->route('seller.tickets.index')->with('success', 'Ticket created successfully.');
    }

    public function edit(Request $request, $id)
    {
        $ticket = Ticket::findOrFail($id);

        if ($ticket->seller_id !== $request->user()->id) {
            abort(403, 'Unauthorized action.');
        }

        return view('seller.tickets.edit', compact('ticket'));
    }

    public function update(Request $request, $id)
    {
        $ticket = Ticket::findOrFail($id);

        if ($ticket->seller_id !== $request->user()->id) {
            abort(403, 'Unauthorized action.');
        }

        if ($ticket->status === 'sold') {
            return redirect()->route('seller.tickets.index')->with('error', 'Cannot update sold ticket.');
        }

        $validated = $request->validate([
            'event_name' => ['required', 'string', 'max:255'],
            'event_date' => ['required', 'date'],
            'location' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0.01'],
            'description' => ['required', 'string'],
            'ticket_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        if ($request->hasFile('ticket_file')) {
            if ($ticket->ticket_file && Storage::disk('public')->exists($ticket->ticket_file)) {
                Storage::disk('public')->delete($ticket->ticket_file);
            }

            $file = $request->file('ticket_file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('tickets', $filename, 'public');
            $validated['ticket_file'] = $path;
        }

        $ticket->update($validated);

        return redirect()->route('seller.tickets.index')->with('success', 'Ticket updated successfully.');
    }

    public function destroy(Request $request, $id)
    {
        $ticket = Ticket::findOrFail($id);

        if ($ticket->seller_id !== $request->user()->id) {
            abort(403, 'Unauthorized action.');
        }

        if ($ticket->transactions()->exists()) {
            return redirect()->route('seller.tickets.index')->with('error', 'Cannot delete ticket with transactions.');
        }

        if ($ticket->ticket_file && Storage::disk('public')->exists($ticket->ticket_file)) {
            Storage::disk('public')->delete($ticket->ticket_file);
        }

        $ticket->delete();

        return redirect()->route('seller.tickets.index')->with('success', 'Ticket deleted successfully.');
    }
}
