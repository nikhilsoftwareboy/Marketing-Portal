<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_blocked',
        'block_reason',
        'unblock_request',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_blocked' => 'boolean',
        ];
    }

    public function affiliateLinks()
    {
        return $this->hasMany(AffiliateLink::class);
    }

    public function payouts()
    {
        return $this->hasMany(Payout::class);
    }

    // Dynamic Calculation Helpers:
    public function getAffiliateEarningsAttribute()
    {
        // Sum of all valid clicks (not suspicious) * campaign commission amount
        $links = $this->affiliateLinks()->with('campaign')->get();
        $earnings = 0;
        foreach ($links as $link) {
            $clickCount = $link->clicks()->where('is_suspicious', false)->count();
            $earnings += $clickCount * ($link->campaign ? $link->campaign->commission_amount : 0);
        }
        return $earnings;
    }

    public function getTotalEarningsAttribute()
    {
        return $this->affiliate_earnings;
    }

    public function getTotalPaidAttribute()
    {
        return $this->payouts()->where('status', 'approved')->sum('amount');
    }

    public function getWalletBalanceAttribute()
    {
        return $this->total_earnings - $this->total_paid;
    }
}
