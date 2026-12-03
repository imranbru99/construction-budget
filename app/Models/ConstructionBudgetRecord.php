<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConstructionBudgetRecord extends Model
{
    protected $table = 'b0241_record';

    protected $fillable = ['budget_name', 'period_label', 'planned_amt', 'reference_code', 'money_amount', 'window_end'];

    protected $casts = ['planned_amt' => 'decimal:2', 'money_amount' => 'decimal:2', 'window_end' => 'datetime'];
}
