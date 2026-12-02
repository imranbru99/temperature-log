<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TemperatureLogDiary extends Model
{
    protected $table = 'b0116_diary';

    protected $fillable = ['entry_title', 'follow_up_on', 'closed_flag', 'attachment_ref', 'cost_impact', 'next_step'];

    protected $casts = ['follow_up_on' => 'date', 'closed_flag' => 'boolean', 'cost_impact' => 'decimal:2'];
}
