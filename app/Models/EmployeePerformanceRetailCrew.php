<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeePerformanceRetailCrew extends Model
{
    protected $table = 'b0044_crew';

    protected $fillable = ['crew_name', 'shift_name', 'hourly_rate', 'hours_week', 'review_on', 'crew_note'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'review_on' => 'date'];
}
