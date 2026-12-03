<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgencyExtraSupply extends Model
{
    protected $table = 'b0911_supply';

    protected $fillable = ['contact_name', 'min_order', 'contract_until', 'warehouse_name', 'supply_note', 'tax_number'];

    protected $casts = ['contract_until' => 'date'];
}
