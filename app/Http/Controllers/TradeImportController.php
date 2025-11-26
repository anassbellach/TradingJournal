<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Trade;
use Illuminate\Support\Facades\Validator;

class TradeImportController extends Controller
{
    public function import(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt',
        ]);

        $file = $request->file('csv_file');
        $rows = array_map('str_getcsv', file($file->getRealPath()));

        // Skip header if your file has one
        if (isset($rows[0]) && str_contains($rows[0][0], 'Ticket')) {
            unset($rows[0]);
        }

        foreach ($rows as $row) {
            $fields = str_getcsv($row[0], ';');

            if (count($fields) < 15) continue; // Ensure valid row

            Trade::create([
                'trade_date' => $fields[1],
                'type' => $fields[2],
                'volume' => $fields[3],
                'symbol' => $fields[4],
                'profit' => $fields[12],
                'pips' => $fields[13],
                'duration_seconds' => $fields[14],
                'commissions' => $fields[11],
                'swap' => $fields[9],
            ]);
        }

        return back()->with('success', 'Trades imported successfully!');
    }


}

