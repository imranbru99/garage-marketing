<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageMarketingRecord extends Model
{
    protected $table = 'b0766_record';

    protected $fillable = ['job_card', 'plate_no', 'due_on', 'handler_name', 'condition_note', 'source_name'];

    protected $casts = ['due_on' => 'date'];
}
