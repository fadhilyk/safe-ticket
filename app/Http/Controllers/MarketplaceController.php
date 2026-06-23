<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;

class MarketplaceController extends Controller
{
    public function index(Request $request)
    {
        $query = Ticket::with('seller')->available();

        if ($search = $request->input('search')) {
            $query->search($search);
        }

        $sort = $request->input('sort', 'latest');
        
        if ($sort === 'cheapest') {
            $query->orderBy('price', 'asc');
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $tickets = $query->paginate(12);

        return view('marketplace.index', compact('tickets'));
    }

    public function show($id)
    {
        $ticket = Ticket::with('seller')->find($id);

        if (!$ticket) {
            abort(404);
        }

        return view('marketplace.show', compact('ticket'));
    }
}
