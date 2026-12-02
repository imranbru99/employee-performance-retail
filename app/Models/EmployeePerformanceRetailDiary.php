<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeePerformanceRetailDiary extends Model
{
    protected $table = 'b0044_diary';

    protected $fillable = ['entry_title', 'happened_at', 'follow_up_on', 'closed_flag', 'entry_body', 'severity'];

    protected $casts = ['happened_at' => 'datetime', 'follow_up_on' => 'date', 'closed_flag' => 'boolean'];
}
