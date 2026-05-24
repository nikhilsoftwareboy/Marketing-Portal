<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AffiliateController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();

        // Admin's or user's own links for the campaigns list copy/generate action check
        $myLinks = $user->affiliateLinks()->with('campaign')->get();
        $userLinks = $myLinks->pluck('campaign_id')->toArray();

        if ($user->role === 'admin') {
            // For admin, load ALL affiliate links with campaign and user relationships
            $activeLinks = \App\Models\AffiliateLink::with(['campaign', 'user'])->withCount('clicks')->get();
            
            // Global clicks
            $totalClicks = \App\Models\Click::count();
            
            // Global valid clicks
            $conversions = \App\Models\Click::where('is_suspicious', false)->count();

            // Total Spend on Users (Valid commissions only)
            $totalEarnings = \App\Models\Click::where('is_suspicious', false)
                ->join('affiliate_links', 'clicks.affiliate_link_id', '=', 'affiliate_links.id')
                ->join('campaigns', 'affiliate_links.campaign_id', '=', 'campaigns.id')
                ->sum('campaigns.commission_amount');

        } else {
            // For normal users, load only their own affiliate links
            $activeLinks = $user->affiliateLinks()->with('campaign')->withCount('clicks')->get();

            // Total click count (including suspicious for transparency)
            $totalClicks = $activeLinks->sum('clicks_count');

            // Valid click count = conversions
            $conversions = $activeLinks->sum(function ($link) {
                return $link->clicks()->where('is_suspicious', false)->count();
            });

            // Dynamically computed metrics using User model Accessors (Anti-Fraud and Referrals included!)
            $totalEarnings = $user->total_earnings;
        }

        // Data for the "Available Campaigns" table
        $campaigns = \App\Models\Campaign::where('status', true)->get();

        // Click traffic for the last 7 days (Personal for user, global for admin)
        if ($user->role === 'admin') {
            $trafficRaw = \App\Models\Click::selectRaw('DATE(clicked_at) as date, COUNT(*) as count')
                ->where('clicked_at', '>=', now()->subDays(6))
                ->groupBy('date')
                ->orderBy('date', 'ASC')
                ->get();
        } else {
            $trafficRaw = \App\Models\Click::selectRaw('DATE(clicked_at) as date, COUNT(*) as count')
                ->join('affiliate_links', 'clicks.affiliate_link_id', '=', 'affiliate_links.id')
                ->where('affiliate_links.user_id', $user->id)
                ->where('clicked_at', '>=', now()->subDays(6))
                ->groupBy('date')
                ->orderBy('date', 'ASC')
                ->get();
        }

        $trafficDates = [];
        $trafficCounts = [];
        // Pre-fill last 7 days
        for ($i = 6; $i >= 0; $i--) {
            $dateStr = now()->subDays($i)->format('Y-m-d');
            $trafficDates[] = now()->subDays($i)->format('M d');
            $match = $trafficRaw->firstWhere('date', $dateStr);
            $trafficCounts[] = $match ? $match->count : 0;
        }

        return view('affiliate.dashboard', compact(
            'totalClicks', 
            'totalEarnings', 
            'conversions', 
            'campaigns', 
            'userLinks', 
            'activeLinks', 
            'myLinks', 
            'trafficDates',
            'trafficCounts'
        ));
    }

    public function generateLink(Request $request)
    {
        if (auth()->user()->role === 'admin') {
            abort(403, 'Unauthorized action. Administrators cannot generate affiliate links.');
        }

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

    public function payments()
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            // Total payouts approved in the system
            $totalPaid = \App\Models\Payout::where('status', 'approved')->sum('amount');

            // Total payouts pending in the system
            $walletBalance = \App\Models\Payout::where('status', 'pending')->sum('amount');
            $pendingPayouts = $walletBalance;
        } else {
            // Dynamic user-specific metrics
            $totalPaid = $user->total_paid;
            $walletBalance = $user->wallet_balance;
            $pendingPayouts = $user->payouts()->where('status', 'pending')->sum('amount');
        }

        // Payout requests history (global ledger for admin, personal for affiliate)
        $payoutsHistory = $user->role === 'admin' 
            ? \App\Models\Payout::with('user')->latest()->take(10)->get()
            : $user->payouts()->latest()->take(10)->get();

        return view('affiliate.payments', compact(
            'walletBalance',
            'totalPaid',
            'pendingPayouts',
            'payoutsHistory'
        ));
    }
}
