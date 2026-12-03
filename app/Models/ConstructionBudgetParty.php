<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConstructionBudgetParty extends Model
{
    protected $table = 'b0241_party';

    protected $fillable = ['account_name', 'contact_name', 'city_name', 'window_start', 'window_end', 'sequence_no'];

    protected $casts = ['window_start' => 'datetime', 'window_end' => 'datetime'];
}
