<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalFormBuilderSupply extends Model
{
    protected $table = 'b0629_supply';

    protected $fillable = ['item_name', 'sku_code', 'pack_qty', 'min_order', 'contract_until', 'currency_code'];

    protected $casts = ['contract_until' => 'date'];
}
