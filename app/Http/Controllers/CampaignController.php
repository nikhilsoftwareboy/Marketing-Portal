<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use Illuminate\Http\Request;

class CampaignController extends Controller
{
    public function store(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'target_url' => 'required|url|max:255',
            'commission_amount' => 'required|numeric|min:0',
        ]);

        Campaign::create([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'target_url' => $validated['target_url'],
            'commission_amount' => $validated['commission_amount'],
            'status' => true, // Default to active
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Campaign created successfully!');
    }

    public function destroy(Campaign $campaign)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $campaign->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Campaign deleted successfully!');
    }

    public function update(Request $request, Campaign $campaign)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'target_url' => 'required|url|max:255',
            'commission_amount' => 'required|numeric|min:0',
        ]);

        $campaign->update([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'target_url' => $validated['target_url'],
            'commission_amount' => $validated['commission_amount'],
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Campaign updated successfully!');
    }
}
