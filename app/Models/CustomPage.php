<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomPage extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'dzongkha_title',
        'slug',
        'kicker',
        'dzongkha_kicker',
        'content',
        'dzongkha_content',
        'image',
        'show_in_menu',
        'show_in_footer',
        'status',
        'sort_order',
    ];

    protected $casts = [
        'show_in_menu' => 'boolean',
        'show_in_footer' => 'boolean',
        'status' => 'boolean',
    ];
}
