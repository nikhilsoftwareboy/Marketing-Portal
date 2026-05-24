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

        // Check if the campaign is active and not deleted
        if (!$link->campaign || $link->campaign->trashed() || !$link->campaign->status) {
            abort(404, 'Campaign is no longer active.');
        }

        $ip = $request->ip();
        $userAgent = $request->header('User-Agent', '');
        $uaInfo = $this->parseUserAgent($userAgent);

        // Fraud Check: If this IP has clicked more than 5 times in the last 1 minute, flag as suspicious
        $recentClickCount = $link->clicks()
            ->where('ip_address', $ip)
            ->where('clicked_at', '>=', now()->subMinute())
            ->count();
        
        $isSuspicious = ($recentClickCount >= 5);

        // 2. Insert a new record into the clicks table with advanced metadata
        $link->clicks()->create([
            'ip_address' => $ip,
            'clicked_at' => now(),
            'device' => $uaInfo['device'],
            'browser' => $uaInfo['browser'],
            'is_suspicious' => $isSuspicious,
        ]);

        // 3. Execute an external redirect to the Campaign's target url
        return redirect()->away($link->campaign->target_url);
    }

    /**
     * Simple native PHP User-Agent parser.
     */
    private function parseUserAgent($userAgent)
    {
        $userAgent = strtolower($userAgent);
        
        // Simple Device Detection
        if (str_contains($userAgent, 'mobile') || str_contains($userAgent, 'phone') || str_contains($userAgent, 'iphone') || str_contains($userAgent, 'android')) {
            if (str_contains($userAgent, 'ipad') || str_contains($userAgent, 'tablet')) {
                $device = 'Tablet';
            } else {
                $device = 'Mobile';
            }
        } elseif (str_contains($userAgent, 'ipad') || str_contains($userAgent, 'tablet')) {
            $device = 'Tablet';
        } else {
            $device = 'Desktop';
        }

        // Simple Browser Detection
        if (str_contains($userAgent, 'chrome') && !str_contains($userAgent, 'edge') && !str_contains($userAgent, 'edg') && !str_contains($userAgent, 'opr')) {
            $browser = 'Chrome';
        } elseif (str_contains($userAgent, 'firefox')) {
            $browser = 'Firefox';
        } elseif (str_contains($userAgent, 'safari') && !str_contains($userAgent, 'chrome') && !str_contains($userAgent, 'android')) {
            $browser = 'Safari';
        } elseif (str_contains($userAgent, 'edge') || str_contains($userAgent, 'edg')) {
            $browser = 'Edge';
        } elseif (str_contains($userAgent, 'opera') || str_contains($userAgent, 'opr')) {
            $browser = 'Opera';
        } else {
            $browser = 'Other';
        }

        return compact('device', 'browser');
    }
}
