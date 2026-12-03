<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConstructionBudgetCash extends Model
{
    protected $table = 'b0241_cash';

    protected $fillable = ['payer_name', 'net_amount', 'paid_amount', 'method_name', 'reference_code', 'currency_code'];

    protected $casts = ['net_amount' => 'decimal:2', 'paid_amount' => 'decimal:2'];
}
