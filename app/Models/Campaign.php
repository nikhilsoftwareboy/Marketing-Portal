<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    protected $fillable = [
        'name',
        'description',
        'target_url',
        'commission_amount',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
            'commission_amount' => 'decimal:2',
        ];
    }

    public function affiliateLinks()
    {
        return $this->hasMany(AffiliateLink::class);
    }
}
