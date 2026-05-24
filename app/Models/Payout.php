<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payout extends Model
{
    protected $fillable = [
        'user_id',
        'amount',
        'status',
        'payout_method',
        'notes',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
