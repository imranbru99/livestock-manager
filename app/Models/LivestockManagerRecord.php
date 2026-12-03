<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LivestockManagerRecord extends Model
{
    protected $table = 'b0503_record';

    protected $fillable = ['tag_no', 'herd_name', 'weight_kg', 'owner_name', 'channel_name', 'location_name'];

    protected $casts = ['weight_kg' => 'decimal:2'];
}
