<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeoClientManagerSupply extends Model
{
    protected $table = 'b0653_supply';

    protected $fillable = ['item_name', 'sku_code', 'preferred', 'contact_name', 'contract_until', 'supply_note'];

    protected $casts = ['preferred' => 'boolean', 'contract_until' => 'date'];
}
