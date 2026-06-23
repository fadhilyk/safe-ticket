<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with(['ticket', 'buyer']);

        if ($paymentStatus = $request->input('payment_status')) {
            $query->where('payment_status', $paymentStatus);
        }

        if ($transactionStatus = $request->input('transaction_status')) {
            $query->where('transaction_status', $transactionStatus);
        }

        $transactions = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('admin.transactions.index', compact('transactions'));
    }

    public function verify(Request $request, $id)
    {
        $transaction = Transaction::findOrFail($id);

        if ($transaction->payment_status !== 'pending') {
            return redirect()->back()->with('error', 'Only pending payments can be verified.');
        }

        $transaction->update([
            'payment_status' => 'verified',
            'transaction_status' => 'waiting_confirmation',
        ]);

        return redirect()->route('admin.transactions.index')->with('success', 'Payment verified successfully.');
    }

    public function reject(Request $request, $id)
    {
        $transaction = Transaction::with('ticket')->findOrFail($id);

        if ($transaction->payment_status !== 'pending') {
            return redirect()->back()->with('error', 'Only pending payments can be rejected.');
        }

        $transaction->update([
            'payment_status' => 'rejected',
            'transaction_status' => 'cancelled',
        ]);

        $transaction->ticket->update(['status' => 'available']);

        return redirect()->route('admin.transactions.index')->with('success', 'Payment rejected and ticket restored.');
    }
}
