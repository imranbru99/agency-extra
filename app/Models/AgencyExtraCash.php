<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgencyExtraCash extends Model
{
    protected $table = 'b0911_cash';

    protected $fillable = ['reference_code', 'currency_code', 'late_fee', 'money_note', 'tax_amount', 'method_name'];

    protected $casts = ['late_fee' => 'decimal:2', 'tax_amount' => 'decimal:2'];
}
