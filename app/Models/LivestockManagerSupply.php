<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LivestockManagerSupply extends Model
{
    protected $table = 'b0503_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'pack_qty', 'last_cost', 'warehouse_name', 'supply_note'];

    protected $casts = ['last_cost' => 'decimal:2'];
}
