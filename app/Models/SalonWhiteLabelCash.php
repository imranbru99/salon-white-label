<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonWhiteLabelCash extends Model
{
    protected $table = 'b0715_cash';

    protected $fillable = ['payer_name', 'net_amount', 'paid_amount', 'reference_code', 'currency_code', 'approved_flag'];

    protected $casts = ['net_amount' => 'decimal:2', 'paid_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
