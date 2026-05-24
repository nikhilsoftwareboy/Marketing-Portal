<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        // Real data from DB
        $activeCampaigns = \App\Models\Campaign::where('status', true)->count();
        $totalAffiliateLinks = \App\Models\AffiliateLink::count();
        $totalSystemClicks = \App\Models\Click::count();
        
        // Total Spend on Users (Valid click commissions only)
        $totalSpend = \App\Models\Click::where('is_suspicious', false)
            ->join('affiliate_links', 'clicks.affiliate_link_id', '=', 'affiliate_links.id')
            ->join('campaigns', 'affiliate_links.campaign_id', '=', 'campaigns.id')
            ->sum('campaigns.commission_amount');

        // Search & Filter Campaigns
        $search = $request->input('search');
        $campaignsQuery = \App\Models\Campaign::withCount('affiliateLinks')->latest();
        if ($search) {
            $campaignsQuery->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }
        $campaigns = $campaignsQuery->paginate(5, ['*'], 'campaigns_page')->withQueryString();

        // Search & Filter Recent Clicks
        $clickSearch = $request->input('click_search');
        $clicksQuery = \App\Models\Click::with(['affiliateLink.user', 'affiliateLink.campaign'])->latest('clicked_at');
        if ($clickSearch) {
            $clicksQuery->where(function($query) use ($clickSearch) {
                $query->whereHas('affiliateLink.user', function($q) use ($clickSearch) {
                    $q->where('name', 'like', "%{$clickSearch}%");
                })->orWhereHas('affiliateLink.campaign', function($q) use ($clickSearch) {
                    $q->where('name', 'like', "%{$clickSearch}%");
                })->orWhere('ip_address', 'like', "%{$clickSearch}%");
            });
        }
        $recentClicks = $clicksQuery->paginate(8, ['*'], 'clicks_page')->withQueryString();

        // Payout Requests
        $pendingPayouts = \App\Models\Payout::with('user')->where('status', 'pending')->latest()->get();
        $completedPayouts = \App\Models\Payout::with('user')->where('status', '!=', 'pending')->latest()->take(10)->get();

        // User Management (exclude administrator role)
        $totalUsers = \App\Models\User::where('role', '!=', 'admin')->count();
        $userSearch = $request->input('user_search');
        $usersQuery = \App\Models\User::where('role', '!=', 'admin')->latest();
        if ($userSearch) {
            $usersQuery->where(function($q) use ($userSearch) {
                $q->where('name', 'like', "%{$userSearch}%")
                  ->orWhere('email', 'like', "%{$userSearch}%");
            });
        }
        $users = $usersQuery->paginate(5, ['*'], 'users_page')->withQueryString();

        // Analytics Data for ApexCharts
        // Click traffic for the last 7 days
        $trafficRaw = \App\Models\Click::selectRaw('DATE(clicked_at) as date, COUNT(*) as count')
            ->where('clicked_at', '>=', now()->subDays(6))
            ->groupBy('date')
            ->orderBy('date', 'ASC')
            ->get();
        
        $trafficDates = [];
        $trafficCounts = [];
        // Pre-fill last 7 days
        for ($i = 6; $i >= 0; $i--) {
            $dateStr = now()->subDays($i)->format('Y-m-d');
            $trafficDates[] = now()->subDays($i)->format('M d');
            $match = $trafficRaw->firstWhere('date', $dateStr);
            $trafficCounts[] = $match ? $match->count : 0;
        }

        // Device breakdown (Desktop, Mobile, Tablet)
        $deviceRaw = \App\Models\Click::selectRaw('device, COUNT(*) as count')
            ->groupBy('device')
            ->get();
        
        $deviceLabels = ['Desktop', 'Mobile', 'Tablet'];
        $deviceCounts = [
            $deviceRaw->firstWhere('device', 'Desktop')?->count ?? 0,
            $deviceRaw->firstWhere('device', 'Mobile')?->count ?? 0,
            $deviceRaw->firstWhere('device', 'Tablet')?->count ?? 0,
        ];

        return view('admin.dashboard', compact(
            'activeCampaigns', 
            'totalAffiliateLinks', 
            'totalSystemClicks', 
            'totalSpend', 
            'recentClicks', 
            'campaigns', 
            'pendingPayouts', 
            'completedPayouts', 
            'trafficDates', 
            'trafficCounts', 
            'deviceLabels', 
            'deviceCounts',
            'search',
            'clickSearch',
            'totalUsers',
            'users',
            'userSearch'
        ));
    }

    public function destroyClick(\App\Models\Click $click)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $click->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Click log has been successfully removed.');
    }

    public function destroyUser(\App\Models\User $user)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        // Permanently delete clicks, affiliate links, payouts, and user
        foreach ($user->affiliateLinks as $link) {
            $link->clicks()->delete();
            $link->delete();
        }
        $user->payouts()->delete();
        $user->delete();

        return redirect()->route('admin.dashboard')->with('success', 'User account and all related tracking links and click logs have been permanently deleted.');
    }

    public function blockUser(Request $request, \App\Models\User $user)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'block_reason' => 'required|string|max:500',
        ]);

        $user->update([
            'is_blocked' => true,
            'block_reason' => $validated['block_reason'],
            'unblock_request' => null, // clear previous unblock appeal
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'User account has been successfully blocked.');
    }

    public function unblockUser(\App\Models\User $user)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $user->update([
            'is_blocked' => false,
            'block_reason' => null,
            'unblock_request' => null,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'User account has been successfully unblocked.');
    }
}
