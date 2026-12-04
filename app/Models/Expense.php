<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'item_name',
        'category',
        'amount',
        'expense_date',
    ];
}
