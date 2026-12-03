<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LivestockManagerParty extends Model
{
    protected $table = 'b0503_party';

    protected $fillable = ['account_name', 'contact_name', 'credit_ok', 'location_name', 'approved_flag', 'condition_note'];

    protected $casts = ['credit_ok' => 'boolean', 'approved_flag' => 'boolean'];
}
