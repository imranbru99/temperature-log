<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TemperatureLogCash extends Model
{
    protected $table = 'b0116_cash';

    protected $fillable = ['money_title', 'net_amount', 'tax_amount', 'paid_amount', 'method_name', 'approved_flag'];

    protected $casts = ['net_amount' => 'decimal:2', 'tax_amount' => 'decimal:2', 'paid_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
