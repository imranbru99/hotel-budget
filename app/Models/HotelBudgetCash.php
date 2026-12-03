<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelBudgetCash extends Model
{
    protected $table = 'b0561_cash';

    protected $fillable = ['money_title', 'due_on', 'net_amount', 'paid_amount', 'money_state', 'approved_flag'];

    protected $casts = ['due_on' => 'date', 'net_amount' => 'decimal:2', 'paid_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
