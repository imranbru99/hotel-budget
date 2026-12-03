<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelBudgetRecord extends Model
{
    protected $table = 'b0561_record';

    protected $fillable = ['folio_no', 'room_code', 'arrive_on', 'reference_code', 'location_name', 'source_name'];

    protected $casts = ['arrive_on' => 'date'];
}
