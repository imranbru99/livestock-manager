<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LivestockManagerDiary extends Model
{
    protected $table = 'b0503_diary';

    protected $fillable = ['entry_title', 'happened_at', 'owner_name', 'severity', 'cost_impact', 'next_step'];

    protected $casts = ['happened_at' => 'datetime', 'cost_impact' => 'decimal:2'];
}
