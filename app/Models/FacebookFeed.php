<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FacebookFeed extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'dzongkha_title',
        'post_url',
        'image',
        'post_date',
        'sort_order',
        'status',
    ];

    protected $casts = [
        'post_date' => 'date',
        'status' => 'boolean',
    ];
}
