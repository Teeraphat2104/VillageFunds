<?php

namespace App\Http\Controllers;

use App\Models\Slip;
use App\Models\Saving;
use App\Models\LoanPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SlipController extends Controller
{
    /**
     * Display a listing of pending slips for admin.
     */
    public function index()
    {
        return response()->json(Slip::with('member')->latest()->get());
    }

    /**
     * Store a newly uploaded slip (Member perspective).
     */
    public function store(Request $request)
    {
        $request->validate([
            'member_id' => 'required|exists:members,id',
            'file' => 'required|image|max:2048', // 2MB max
            'type' => 'required|in:saving,loan_repayment',
            'amount' => 'required|numeric|min:1',
        ]);

        $path = $request->file('file')->store('slips', 'public');

        $slip = Slip::create([
            'member_id' => $request->member_id,
            'file_path' => $path,
            'type' => $request->type,
            'amount' => $request->amount,
            'status' => 'pending',
        ]);

        return response()->json($slip, 201);
    }

    /**
     * Verify a slip (Admin perspective).
     */
    public function verify(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
            'admin_note' => 'nullable|string',
        ]);

        $slip = Slip::findOrFail($id);
        
        if ($slip->status !== 'pending') {
            return response()->json(['message' => 'Slip already processed'], 400);
        }

        DB::transaction(function () use ($slip, $request) {
            $slip->update([
                'status' => $request->status,
                'admin_note' => $request->admin_note,
                'verified_at' => now(),
            ]);

            if ($request->status === 'approved') {
                if ($slip->type === 'saving') {
                    // Create a deposit record
                    Saving::create([
                        'member_id' => $slip->member_id,
                        'amount' => $slip->amount,
                        'type' => 'deposit',
                        'transaction_date' => now(),
                        'note' => 'Auto-generated from Slip #' . $slip->id
                    ]);
                } elseif ($slip->type === 'loan_repayment') {
                    // This logic would normally link to a specific Loan, 
                    // but for simplicity in this MVP we might need a loan_id in the slip or a selection process.
                    // For now, we'll just log it or require loan_id in future iterations.
                }
            }
        });

        return response()->json($slip);
    }
}
