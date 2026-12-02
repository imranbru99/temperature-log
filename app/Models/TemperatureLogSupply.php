<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TemperatureLogSupply extends Model
{
    protected $table = 'b0116_supply';

    protected $fillable = ['supplier_name', 'last_cost', 'contact_name', 'min_order', 'quality_ok', 'currency_code'];

    protected $casts = ['last_cost' => 'decimal:2', 'quality_ok' => 'boolean'];
}
