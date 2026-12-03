<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgencyExtraDiary extends Model
{
    protected $table = 'b0911_diary';

    protected $fillable = ['entry_title', 'happened_on', 'happened_at', 'location_name', 'attachment_ref', 'next_step'];

    protected $casts = ['happened_on' => 'date', 'happened_at' => 'datetime'];
}
