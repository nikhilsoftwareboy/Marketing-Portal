<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AffiliateController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();

        // Load the user's active affiliate links with campaign relationships and click counts
        $activeLinks = $user->affiliateLinks()->with('campaign')->withCount('clicks')->get();

        // Calculate total clicks across all links
        $totalClicks = $activeLinks->sum('clicks_count');

        // Mock a 10% conversion rate (e.g., round($totalClicks * 0.10))
        $conversions = round($totalClicks * 0.10);

        // Calculate total earnings based on mocked conversions and campaign commissions
        // Assuming the 10% conversion applies proportionally per link
        $totalEarnings = $activeLinks->sum(function ($link) {
            $linkConversions = round($link->clicks_count * 0.10);
            return $link->campaign->commission_amount * $linkConversions;
        });

        // Data for the "Available Campaigns" table
        $campaigns = \App\Models\Campaign::where('status', true)->get();
        // Keep userLinks as an array of IDs for the "Available Campaigns" view check
        $userLinks = $activeLinks->pluck('campaign_id')->toArray();

        return view('affiliate.dashboard', compact('totalClicks', 'totalEarnings', 'conversions', 'campaigns', 'userLinks', 'activeLinks'));
    }

    public function generateLink(Request $request)
    {
        $validated = $request->validate([
            'campaign_id' => 'required|exists:campaigns,id',
        ]);

        $exists = auth()->user()->affiliateLinks()->where('campaign_id', $validated['campaign_id'])->exists();

        if (!$exists) {
            do {
                $code = \Illuminate\Support\Str::random(8);
            } while (\App\Models\AffiliateLink::where('unique_code', $code)->exists());

            auth()->user()->affiliateLinks()->create([
                'campaign_id' => $validated['campaign_id'],
                'unique_code' => $code,
            ]);
        }

        return back()->with('success', 'Tracking link generated successfully!');
    }
}
