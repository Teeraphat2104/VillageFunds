<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->user_type === 'member') {
            return response()->json(
                Loan::with('member')
                    ->whereHas('member', function($query) use ($user) {
                        $query->where('user_id', $user->id);
                    })
                    ->latest()
                    ->get()
            );
        }

        return response()->json(Loan::with('member')->latest()->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Only staff can directly create a loan
        if (Auth::user()->user_type === 'member') {
            return response()->json(['message' => 'Unauthorized. Please contact fund committee.'], 403);
        }

        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'loan_amount' => 'required|numeric|min:1',
            'interest_rate' => 'required|numeric',
            'term_months' => 'required|integer',
            'start_date' => 'required|date',
            'status' => 'in:pending,active,closed'
        ]);

        $loan = Loan::create($validated);
        return response()->json($loan, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $loan = Loan::with(['member', 'payments'])->find($id);
        if (!$loan) return response()->json(['message' => 'Not found'], 404);

        if (Auth::user()->user_type === 'member' && $loan->member->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json($loan);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        if (Auth::user()->user_type === 'member') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $loan = Loan::find($id);
        if (!$loan) return response()->json(['message' => 'Not found'], 404);

        $loan->update($request->all());
        return response()->json($loan);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        if (Auth::user()->user_type === 'member') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        Loan::destroy($id);
        return response()->json(['message' => 'Deleted']);
    }
}
