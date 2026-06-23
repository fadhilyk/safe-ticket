<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $activeListings = $user->tickets()->where('status', 'available')->count();
        $soldTickets = $user->tickets()->where('status', 'sold')->count();
        $revenue = $user->tickets()
            ->where('status', 'sold')
            ->sum('price');

        return view('seller.dashboard', compact('activeListings', 'soldTickets', 'revenue'));
    }
}
