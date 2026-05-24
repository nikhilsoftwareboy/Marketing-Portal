<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Campaign extends Model
{
    use SoftDeletes;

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
