<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageMarketingDiary extends Model
{
    protected $table = 'b0766_diary';

    protected $fillable = ['location_name', 'closed_flag', 'severity', 'witness_name', 'next_step', 'happened_at'];

    protected $casts = ['closed_flag' => 'boolean', 'happened_at' => 'datetime'];
}
