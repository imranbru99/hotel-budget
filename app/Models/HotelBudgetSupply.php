<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelBudgetSupply extends Model
{
    protected $table = 'b0561_supply';

    protected $fillable = ['supplier_name', 'pack_qty', 'next_delivery', 'contact_name', 'contract_until', 'warehouse_name'];

    protected $casts = ['next_delivery' => 'date', 'contract_until' => 'date'];
}
