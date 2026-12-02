<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeePerformanceRetailSupply extends Model
{
    protected $table = 'b0044_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'last_cost', 'lead_days', 'contract_until', 'currency_code'];

    protected $casts = ['last_cost' => 'decimal:2', 'contract_until' => 'date'];
}
