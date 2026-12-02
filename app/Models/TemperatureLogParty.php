<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TemperatureLogParty extends Model
{
    protected $table = 'b0116_party';

    protected $fillable = ['guest_name', 'favourite_dish', 'cover_count', 'guest_note', 'channel_name', 'renewal_on'];

    protected $casts = ['renewal_on' => 'date'];
}
