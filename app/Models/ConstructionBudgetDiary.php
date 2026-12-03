<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConstructionBudgetDiary extends Model
{
    protected $table = 'b0241_diary';

    protected $fillable = ['witness_name', 'cost_impact', 'public_flag', 'diary_note', 'happened_on', 'follow_up_on'];

    protected $casts = ['cost_impact' => 'decimal:2', 'public_flag' => 'boolean', 'happened_on' => 'date', 'follow_up_on' => 'date'];
}
