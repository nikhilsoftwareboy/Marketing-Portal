<?php

namespace App\Http\Controllers;

use App\Models\Payout;
use App\Models\User;
use Illuminate\Http\Request;

class PayoutController extends Controller
{
    // Affiliate requests a payout
    public function store(Request $request)
    {
        $user = auth()->user();
        if ($user->role === 'admin') {
            return back()->withErrors('Administrators cannot request payouts.');
        }

        $validated = $request->validate([
            'amount' => 'required|numeric|min:10',
            'payout_method' => 'required|string|max:255',
            'notes' => 'nullable|string',
        ]);

        // Check if user has sufficient balance
        if ($user->wallet_balance < $validated['amount']) {
            return back()->withErrors('Sufficient wallet balance is required for this withdrawal.');
        }

        Payout::create([
            'user_id' => $user->id,
            'amount' => $validated['amount'],
            'status' => 'pending',
            'payout_method' => $validated['payout_method'],
            'notes' => $validated['notes'] ?? null,
        ]);

        return back()->with('success', 'Payout request submitted successfully!');
    }

    // Admin updates a payout status (approves or rejects)
    public function update(Request $request, Payout $payout)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized.');
        }

        $validated = $request->validate([
            'status' => 'required|in:approved,rejected',
            'admin_notes' => 'nullable|string',
        ]);

        $adminNotes = $validated['admin_notes'] ?? null;

        $payout->update([
            'status' => $validated['status'],
            'notes' => $adminNotes ? ($payout->notes . "\nAdmin Note: " . $adminNotes) : $payout->notes,
        ]);

        $statusText = $validated['status'] === 'approved' ? 'approved' : 'rejected';
        return back()->with('success', "Payout request has been successfully {$statusText}!");
    }
}
