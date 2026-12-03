<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageMarketingCash extends Model
{
    protected $table = 'b0766_cash';

    protected $fillable = ['reference_code', 'chase_on', 'money_note', 'issued_on', 'due_on', 'tax_amount'];

    protected $casts = ['chase_on' => 'date', 'issued_on' => 'date', 'due_on' => 'date', 'tax_amount' => 'decimal:2'];
}
