<?php

namespace App\Http\Controllers;

use App\Models\AffiliateLink;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    public function track($unique_code, Request $request)
    {
        // 1. Query the AffiliateLink model using the unique code (aborts with 404 if not found)
        $link = AffiliateLink::with('campaign')->where('unique_code', $unique_code)->firstOrFail();

        // Check if the campaign is active
        if (!$link->campaign || !$link->campaign->status) {
            abort(404, 'Campaign is no longer active.');
        }

        $ip = $request->ip();

        // Prevent Duplicate Clicks / Fraud: Check if IP clicked in the last 24 hours
        $hasClickedRecently = $link->clicks()
            ->where('ip_address', $ip)
            ->where('clicked_at', '>=', now()->subDay())
            ->exists();

        if (!$hasClickedRecently) {
            // 2. Insert a new record into the clicks table
            $link->clicks()->create([
                'ip_address' => $ip,
                'clicked_at' => now(),
            ]);
        }

        // 3. Execute an external redirect to the Campaign's target url
        return redirect()->away($link->campaign->target_url);
    }
}
