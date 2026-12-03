<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageMarketingCrew extends Model
{
    protected $table = 'b0766_crew';

    protected $fillable = ['station_name', 'badge_code', 'emergency_name', 'shift_name', 'hourly_rate', 'active_crew'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'active_crew' => 'boolean'];
}
