<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelBudgetCrew extends Model
{
    protected $table = 'b0561_crew';

    protected $fillable = ['crew_name', 'hourly_rate', 'hired_on', 'hours_week', 'review_on', 'emergency_name'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'hired_on' => 'date', 'review_on' => 'date'];
}
