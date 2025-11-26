<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Trade;

class TradeHistoryController extends Controller
{
    public function index()
    {
        $trades = Trade::all();
        return Inertia::render('Dashboard', ['trades' => $trades]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'trade_date' => 'required|date',
            'trade_count' => 'required|integer|min:1',
            'profit' => 'required|numeric'
        ]);

        // If trade already exists for that date, update it (optional behavior)
        Trade::updateOrCreate(
            ['trade_date' => $validated['trade_date']],
            [
                'trade_count' => $validated['trade_count'],
                'profit' => $validated['profit']
            ]
        );

        return redirect()->back();
    }


}
