<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Saving;
use App\Models\Loan;
use App\Models\LoanPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Get comprehensive system analytics.
     */
    public function dashboard()
    {
        // 1. Core Metrics
        $totalMembers = Member::count();
        $activeMembers = Member::where('status', 'active')->count();
        
        $totalDeposits = Saving::where('type', 'deposit')->sum('amount');
        $totalWithdrawals = Saving::where('type', 'withdraw')->sum('amount');
        $netSavings = $totalDeposits - $totalWithdrawals;
                      
        $activeLoans = Loan::where('status', 'active')->get();
        $totalActiveLoanAmount = $activeLoans->sum('loan_amount');
        
        // 2. Financial Performance
        $totalInterestEarned = LoanPayment::sum('interest');
        
        // 3. Risk Assessment (NPL & Overdue)
        // A simple NPL logic: loans active for more than 6 months or with missed payments (simplified for MVP)
        $overdueLoans = Loan::where('status', 'active')
            ->where('start_date', '<', Carbon::now()->subMonths(6))
            ->count();
            
        $nplRatio = $totalActiveLoanAmount > 0 
            ? ($activeLoans->where('start_date', '<', Carbon::now()->subMonths(6))->sum('loan_amount') / $totalActiveLoanAmount) * 100 
            : 0;

        return response()->json([
            'metrics' => [
                'total_members' => $totalMembers,
                'active_members' => $activeMembers,
                'total_savings' => $netSavings,
                'active_loan_portfolio' => $totalActiveLoanAmount,
                'overdue_loans' => $overdueLoans,
            ],
            'financials' => [
                'interest_revenue' => $totalInterestEarned,
                'npl_ratio' => round($nplRatio, 2) . '%',
                'net_profit_estimate' => $totalInterestEarned, 
            ],
            'growth_trends' => $this->getMonthlyGrowth(),
        ]);
    }

    /**
     * Calculate monthly savings growth for charts.
     */
    private function getMonthlyGrowth()
    {
        // Using cross-platform compatible approach for dates if possible, but keep strftime for SQLite/MySQL compatibility in local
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
