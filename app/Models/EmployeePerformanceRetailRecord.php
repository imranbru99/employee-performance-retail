<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeePerformanceRetailRecord extends Model
{
    protected $table = 'b0044_record';

    protected $fillable = ['counter_name', 'sku_code', 'aisle_code', 'sold_on', 'window_end', 'sequence_no'];

    protected $casts = ['sold_on' => 'date', 'window_end' => 'datetime'];
}
