<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Income extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'source',
        'amount',
        'income_date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}