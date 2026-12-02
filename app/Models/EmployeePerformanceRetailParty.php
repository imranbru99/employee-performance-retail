<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeePerformanceRetailParty extends Model
{
    protected $table = 'b0044_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'preferred_aisle', 'channel_name', 'tax_amount'];

    protected $casts = ['tax_amount' => 'decimal:2'];
}
