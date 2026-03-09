<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Saving;
use App\Models\Dividend;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DividendController extends Controller
{
    /**
     * Calculate and distribute dividends based on member savings.
     */
    public function calculate(Request $request)
    {
        $request->validate([
            'net_profit' => 'required|numeric|min:0',
            'period_start' => 'required|date',
            'period_end' => 'required|date',
        ]);

        $netProfit = $request->net_profit;
        $periodStart = $request->period_start;
        $periodEnd = $request->period_end;

        // 1. Calculate Total Savings in the system
        $totalSavings = Saving::where('type', 'deposit')->sum('amount') 
                      - Saving::where('type', 'withdraw')->sum('amount');

        if ($totalSavings <= 0) {
            return response()->json(['message' => 'Total savings must be greater than zero.'], 400);
        }

        $results = [];

        // 2. Iterate through each member
        $members = Member::where('status', 'active')->get();

        DB::transaction(function () use ($members, $totalSavings, $netProfit, $periodStart, $periodEnd, &$results) {
            foreach ($members as $member) {
                // Member specific total savings
                $memberSavings = $member->savings()->where('type', 'deposit')->sum('amount')
                               - $member->savings()->where('type', 'withdraw')->sum('amount');

                if ($memberSavings > 0) {
                    // Formula: (Member Savings / Total Savings) * Net Profit
                    $dividendAmount = ($memberSavings / $totalSavings) * $netProfit;

                    $dividend = Dividend::create([
                        'member_id' => $member->id,
                        'total_savings_at_period' => $memberSavings,
                        'dividend_amount' => $dividendAmount,
                        'period_start' => $periodStart,
                        'period_end' => $periodEnd,
                    ]);

                    $results[] = [
                        'member' => $member->name,
                        'savings' => $memberSavings,
                        'dividend' => round($dividendAmount, 2)
                    ];
                }
            }
        });

        return response()->json([
            'status' => 'success',
            'total_savings' => $totalSavings,
            'net_profit_distributed' => $netProfit,
            'distribution' => $results
        ]);
    }

    public function index()
    {
        return response()->json(Dividend::with('member')->latest()->get());
    }
}
