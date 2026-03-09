<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Loan::with('member')->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'loan_amount' => 'required|numeric|min:100',
            'interest_rate' => 'required|numeric',
            'term_months' => 'required|integer|min:1',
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
        return response()->json(Loan::with(['member', 'payments'])->find($id));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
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
        Loan::destroy($id);
        return response()->json(['message' => 'Deleted']);
    }
}
