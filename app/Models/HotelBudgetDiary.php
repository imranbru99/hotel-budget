<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelBudgetDiary extends Model
{
    protected $table = 'b0561_diary';

    protected $fillable = ['entry_title', 'owner_name', 'severity', 'minutes_spent', 'cost_impact', 'next_step'];

    protected $casts = ['cost_impact' => 'decimal:2'];
}
