<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EpaperSubscription extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'starts_at' => 'date',
        'expires_at' => 'date',
        'amount_ngultrum' => 'integer',
    ];

    public function scopeActiveUnexpired($query)
    {
        $today = now()->toDateString();
        return $query->where('status', 'active')
            ->where(function ($q) use ($today) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>=', $today);
            });
    }
}
