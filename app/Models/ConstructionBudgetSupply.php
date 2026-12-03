<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConstructionBudgetSupply extends Model
{
    protected $table = 'b0241_supply';

    protected $fillable = ['item_name', 'lead_days', 'next_delivery', 'min_order', 'supply_note', 'tax_number'];

    protected $casts = ['next_delivery' => 'date'];
}
