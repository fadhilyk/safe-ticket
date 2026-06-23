<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalTickets = Ticket::count();
        $totalTransactions = Transaction::count();
        $pendingVerifications = Transaction::where('payment_status', 'pending')->count();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalTickets',
            'totalTransactions',
            'pendingVerifications'
        ));
    }
}
