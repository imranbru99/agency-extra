<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgencyExtraCrew extends Model
{
    protected $table = 'b0911_crew';

    protected $fillable = ['badge_code', 'language_name', 'hours_week', 'active_crew', 'review_on', 'overtime_ok'];

    protected $casts = ['active_crew' => 'boolean', 'review_on' => 'date', 'overtime_ok' => 'boolean'];
}
