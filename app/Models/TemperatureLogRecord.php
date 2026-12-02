<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TemperatureLogRecord extends Model
{
    protected $table = 'b0116_record';

    protected $fillable = ['ticket_no', 'table_code', 'cover_count', 'location_name', 'money_amount', 'condition_note'];

    protected $casts = ['money_amount' => 'decimal:2'];
}
