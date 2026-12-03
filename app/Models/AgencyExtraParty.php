<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgencyExtraParty extends Model
{
    protected $table = 'b0911_party';

    protected $fillable = ['account_name', 'phone_no', 'city_name', 'credit_ok', 'window_start', 'balance_due'];

    protected $casts = ['credit_ok' => 'boolean', 'window_start' => 'datetime', 'balance_due' => 'decimal:2'];
}
