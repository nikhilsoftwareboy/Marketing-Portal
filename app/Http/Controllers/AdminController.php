<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Real data from DB
        $activeCampaigns = \App\Models\Campaign::where('status', true)->count();
        $totalAffiliateLinks = \App\Models\AffiliateLink::count();
        $totalSystemClicks = \App\Models\Click::count();

        // Fetch the 10 most recent clicks with their related data
        $recentClicks = \App\Models\Click::with(['affiliateLink.user', 'affiliateLink.campaign'])
            ->latest('clicked_at')
            ->take(10)
            ->get();

        return view('admin.dashboard', compact('activeCampaigns', 'totalAffiliateLinks', 'totalSystemClicks', 'recentClicks'));
    }
}
