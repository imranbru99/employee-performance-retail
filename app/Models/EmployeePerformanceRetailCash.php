<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeePerformanceRetailCash extends Model
{
    protected $table = 'b0044_cash';

    protected $fillable = ['money_title', 'payer_name', 'chase_on', 'currency_code', 'late_fee', 'money_note'];

    protected $casts = ['chase_on' => 'date', 'late_fee' => 'decimal:2'];
}
