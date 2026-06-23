<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $purchasedTickets = $user->transactions()->count();
        $pendingTransactions = $user->transactions()
            ->whereIn('transaction_status', ['waiting_payment', 'waiting_confirmation'])
            ->count();
        $completedTransactions = $user->transactions()
            ->where('transaction_status', 'completed')
            ->count();

        return view('buyer.dashboard', compact('purchasedTickets', 'pendingTransactions', 'completedTransactions'));
    }
}
