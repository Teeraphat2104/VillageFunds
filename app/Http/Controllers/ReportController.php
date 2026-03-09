<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Saving;
use App\Models\Loan;
use App\Models\LoanPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Get comprehensive system analytics.
     */
    public function dashboard()
    {
        // 1. Core Metrics
        $totalMembers = Member::where('status', 'active')->count();
        
        $totalSavings = Saving::where('type', 'deposit')->sum('amount') 
                      - Saving::where('type', 'withdraw')->sum('amount');
                      
        $activeLoans = Loan::where('status', 'active')->sum('loan_amount');
        
        // 2. Financial Performance
        $totalInterestEarned = LoanPayment::sum('interest');
        
        // 3. Risk Assessment (Loans overdue > 30 days logic would go here)
        $pendingLoans = Loan::where('status', 'pending')->count();

        return response()->json([
            'metrics' => [
                'total_members' => $totalMembers,
                'total_savings' => $totalSavings,
                'active_loan_portfolio' => $activeLoans,
                'pending_applications' => $pendingLoans,
            ],
            'financials' => [
                'interest_revenue' => $totalInterestEarned,
                'net_profit_estimate' => $totalInterestEarned, // Simplified for Phase 3
            ],
            'growth_trends' => $this->getMonthlyGrowth(),
        ]);
    }

    /**
     * Calculate monthly savings growth for charts.
     */
    private function getMonthlyGrowth()
    {
        return Saving::select(
            DB::raw('strftime("%Y-%m", transaction_date) as month'),
            DB::raw('SUM(CASE WHEN type = "deposit" THEN amount ELSE -amount END) as net_change')
        )
        ->groupBy('month')
        ->orderBy('month', 'desc')
        ->limit(6)
        ->get();
    }
}
