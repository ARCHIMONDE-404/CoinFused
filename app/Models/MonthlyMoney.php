<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MonthlyMoney extends Model
{
    protected $table = 'monthly_money';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'month',
        'amount',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}