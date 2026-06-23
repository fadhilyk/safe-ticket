<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $transactions = $request->user()
            ->transactions()
            ->with(['ticket.seller'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('buyer.transactions.index', compact('transactions'));
    }

    public function buy(Request $request, $id)
    {
        $ticket = Ticket::with('seller')->findOrFail($id);

        if ($ticket->seller_id === $request->user()->id) {
            return redirect()->back()->with('error', 'Cannot buy your own ticket.');
        }

        if ($ticket->status !== 'available') {
            return redirect()->back()->with('error', 'Ticket is not available.');
        }

        DB::transaction(function () use ($ticket, $request) {
            Transaction::create([
                'ticket_id' => $ticket->id,
                'buyer_id' => $request->user()->id,
                'payment_status' => 'pending',
                'escrow_status' => 'hold',
                'transaction_status' => 'waiting_payment',
            ]);

            $ticket->update(['status' => 'sold']);
        });

        return redirect()->route('buyer.transactions.index')->with('success', 'Ticket purchased. Please upload payment proof.');
    }

    public function uploadProof(Request $request, $id)
    {
        $transaction = Transaction::with('ticket')->findOrFail($id);

        if ($transaction->buyer_id !== $request->user()->id) {
            abort(403, 'Unauthorized action.');
        }

        if ($transaction->transaction_status !== 'waiting_payment') {
            return redirect()->back()->with('error', 'Cannot upload proof for this transaction status.');
        }

        $validated = $request->validate([
            'payment_proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ]);

        if ($request->hasFile('payment_proof')) {
            if ($transaction->payment_proof && Storage::disk('public')->exists($transaction->payment_proof)) {
                Storage::disk('public')->delete($transaction->payment_proof);
            }

            $file = $request->file('payment_proof');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('payments', $filename, 'public');
            
            $transaction->update(['payment_proof' => $path]);
        }

        return redirect()->route('buyer.transactions.index')->with('success', 'Payment proof uploaded successfully.');
    }

    public function confirm(Request $request, $id)
    {
        $transaction = Transaction::findOrFail($id);

        if ($transaction->buyer_id !== $request->user()->id) {
            abort(403, 'Unauthorized action.');
        }

        if ($transaction->payment_status !== 'verified') {
            return redirect()->back()->with('error', 'Payment must be verified first.');
        }

        $transaction->update([
            'transaction_status' => 'completed',
            'escrow_status' => 'released',
        ]);

        return redirect()->route('buyer.transactions.index')->with('success', 'Transaction completed successfully.');
    }
}
