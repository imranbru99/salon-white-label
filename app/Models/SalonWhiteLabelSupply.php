<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonWhiteLabelSupply extends Model
{
    protected $table = 'b0715_supply';

    protected $fillable = ['item_name', 'lead_days', 'preferred', 'min_order', 'quality_ok', 'supply_note'];

    protected $casts = ['preferred' => 'boolean', 'quality_ok' => 'boolean'];
}
