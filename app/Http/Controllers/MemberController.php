<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MemberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        
        if ($user->user_type === 'member') {
            return response()->json(Member::where('user_id', $user->id)->get());
        }

        return response()->json(Member::all());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_code' => 'required|unique:members',
            'name' => 'required|string',
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'join_date' => 'required|date',
            'status' => 'in:active,inactive',
            'user_id' => 'nullable|exists:users,id'
        ]);

        $member = Member::create($validated);
        return response()->json($member, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $member = Member::with(['savings', 'loans'])->find($id);
        if (!$member) {
            return response()->json(['message' => 'Member not found'], 404);
        }

        // Security check for members
        if (Auth::user()->user_type === 'member' && $member->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json($member);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $member = Member::find($id);
        if (!$member) return response()->json(['message' => 'Not found'], 404);

        if (Auth::user()->user_type === 'member' && $member->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $member->update($request->all());
        return response()->json($member);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        if (Auth::user()->user_type === 'member') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        
        Member::destroy($id);
        return response()->json(['message' => 'Deleted']);
    }
}
