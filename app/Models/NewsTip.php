<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewsTip extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function reporter()
    {
        return $this->belongsTo(User::class, 'assigned_reporter_id');
    }
}
