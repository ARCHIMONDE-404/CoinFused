<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Saving extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'type',
        'amount',
        'saving_date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}