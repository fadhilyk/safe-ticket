<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $transactions = Transaction::with(['ticket', 'buyer'])
            ->whereHas('ticket', function ($query) use ($user) {
                $query->where('seller_id', $user->id);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('seller.transactions.index', compact('transactions'));
    }
}
