<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageMarketingSupply extends Model
{
    protected $table = 'b0766_supply';

    protected $fillable = ['sku_code', 'last_cost', 'lead_days', 'next_delivery', 'contract_until', 'quality_ok'];

    protected $casts = ['last_cost' => 'decimal:2', 'next_delivery' => 'date', 'contract_until' => 'date', 'quality_ok' => 'boolean'];
}
