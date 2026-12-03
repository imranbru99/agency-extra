<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgencyExtraRecord extends Model
{
    protected $table = 'b0911_record';

    protected $fillable = ['job_title', 'booked_for', 'charge_amt', 'priority_band', 'window_end', 'tax_amount'];

    protected $casts = ['booked_for' => 'datetime', 'charge_amt' => 'decimal:2', 'window_end' => 'datetime', 'tax_amount' => 'decimal:2'];
}
