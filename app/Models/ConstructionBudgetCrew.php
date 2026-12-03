<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConstructionBudgetCrew extends Model
{
    protected $table = 'b0241_crew';

    protected $fillable = ['role_title', 'phone_no', 'station_name', 'skill_name', 'review_on', 'overtime_ok'];

    protected $casts = ['review_on' => 'date', 'overtime_ok' => 'boolean'];
}
