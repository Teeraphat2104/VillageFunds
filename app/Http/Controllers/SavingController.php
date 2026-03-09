<?php

namespace App\Http\Controllers;

use App\Models\Saving;
use Illuminate\Http\Request;

class SavingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Saving::with('member')->latest()->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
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
        return response()->json(Saving::find($id));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Typically transactional data shouldn't be edited directly, but allowing for correction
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
        Saving::destroy($id);
        return response()->json(['message' => 'Deleted']);
    }
}
