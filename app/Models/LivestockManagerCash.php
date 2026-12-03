<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LivestockManagerCash extends Model
{
    protected $table = 'b0503_cash';

    protected $fillable = ['money_title', 'payer_name', 'tax_amount', 'currency_code', 'late_fee', 'money_note'];

    protected $casts = ['tax_amount' => 'decimal:2', 'late_fee' => 'decimal:2'];
}
