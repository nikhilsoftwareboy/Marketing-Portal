<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AffiliateController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\PayoutController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// The Tracking Link Route (Public)
Route::get('/go/{unique_code}', [TrackingController::class, 'track'])->name('track.link');

Route::get('/dashboard', function (Illuminate\Http\Request $request) {
    if ($request->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('affiliate.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::post('/admin/campaigns', [CampaignController::class, 'store'])->name('admin.campaigns.store');
    Route::delete('/admin/campaigns/{campaign}', [CampaignController::class, 'destroy'])->name('admin.campaigns.destroy');
    Route::patch('/admin/campaigns/{campaign}', [CampaignController::class, 'update'])->name('admin.campaigns.update');
    Route::patch('/admin/payouts/{payout}', [PayoutController::class, 'update'])->name('admin.payouts.update');
    Route::delete('/admin/clicks/{click}', [AdminController::class, 'destroyClick'])->name('admin.clicks.destroy');
    Route::delete('/admin/users/{user}', [AdminController::class, 'destroyUser'])->name('admin.users.destroy');
    Route::post('/admin/users/{user}/block', [AdminController::class, 'blockUser'])->name('admin.users.block');
    Route::post('/admin/users/{user}/unblock', [AdminController::class, 'unblockUser'])->name('admin.users.unblock');
    
    Route::get('/affiliate/dashboard', [AffiliateController::class, 'dashboard'])->name('affiliate.dashboard');
    Route::get('/affiliate/payments', [AffiliateController::class, 'payments'])->name('affiliate.payments');
    Route::post('/affiliate/links/generate', [AffiliateController::class, 'generateLink'])->name('affiliate.links.generate');
    Route::post('/affiliate/payouts', [PayoutController::class, 'store'])->name('affiliate.payouts.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Blocked Accounts Appeals
    Route::get('/blocked', function () {
        $user = auth()->user();
        if (!$user->is_blocked) {
            return redirect()->route('dashboard');
        }
        return view('auth.blocked', compact('user'));
    })->name('blocked');

    Route::post('/blocked/appeal', function (Illuminate\Http\Request $request) {
        $user = auth()->user();
        if (!$user->is_blocked) {
            return redirect()->route('dashboard');
        }
        $request->validate([
            'unblock_request' => 'required|string|max:1000',
        ]);
        $user->update([
            'unblock_request' => $request->input('unblock_request'),
        ]);
        return back()->with('success', 'Your unblock appeal has been successfully submitted.');
    })->name('blocked.appeal');
});

require __DIR__.'/auth.php';
