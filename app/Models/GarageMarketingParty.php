<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageMarketingParty extends Model
{
    protected $table = 'b0766_party';

    protected $fillable = ['account_name', 'contact_name', 'priority_band', 'channel_name', 'location_name', 'balance_due'];

    protected $casts = ['balance_due' => 'decimal:2'];
}
