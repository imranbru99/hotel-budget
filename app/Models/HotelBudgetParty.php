<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelBudgetParty extends Model
{
    protected $table = 'b0561_party';

    protected $fillable = ['guest_name', 'folio_no', 'nights', 'opened_on', 'location_name', 'balance_due'];

    protected $casts = ['opened_on' => 'date', 'balance_due' => 'decimal:2'];
}
