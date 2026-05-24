<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Click extends Model
{
    protected $fillable = [
        'affiliate_link_id',
        'ip_address',
        'clicked_at',
        'device',
        'browser',
        'is_suspicious',
    ];

    protected function casts(): array
    {
        return [
            'clicked_at' => 'datetime',
            'is_suspicious' => 'boolean',
        ];
    }

    public function affiliateLink()
    {
        return $this->belongsTo(AffiliateLink::class);
    }
}
