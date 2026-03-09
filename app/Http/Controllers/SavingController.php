<?php

namespace App\Http\Controllers;

use App\Models\Saving;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SavingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->user_type === 'member') {
            return response()->json(
                Saving::with('member')
                    ->whereHas('member', function($query) use ($user) {
                        $query->where('user_id', $user->id);
                    })
                    ->latest()
                    ->get()
            );
        }

        return response()->json(Saving::with('member')->latest()->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Only staff can directly record a deposit
        if (Auth::user()->user_type === 'member') {
            return response()->json(['message' => 'Unauthorized. Please upload a slip instead.'], 403);
        }

        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'amount' => 'required|numeric|min:1',
            'type' => 'required|in:deposit,withdraw',
            'transaction_date' => 'required|date',
            'note' => 'nullable|string'
        ]);

        $saving = Saving::create($validated);
        return response()->json($saving, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $saving = Saving::with('member')->find($id);
        if (!$saving) return response()->json(['message' => 'Not found'], 404);

        if (Auth::user()->user_type === 'member' && $saving->member->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json($saving);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        if (Auth::user()->user_type === 'member') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $saving = Saving::find($id);
        if (!$saving) return response()->json(['message' => 'Not found'], 404);

        $saving->update($request->all());
        return response()->json($saving);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        if (Auth::user()->user_type === 'member') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        Saving::destroy($id);
        return response()->json(['message' => 'Deleted']);
    }
}
