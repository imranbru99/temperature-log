<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TemperatureLogCrew extends Model
{
    protected $table = 'b0116_crew';

    protected $fillable = ['crew_name', 'phone_no', 'hours_week', 'active_crew', 'review_on', 'language_name'];

    protected $casts = ['active_crew' => 'boolean', 'review_on' => 'date'];
}
