<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonWhiteLabelParty extends Model
{
    protected $table = 'b0715_party';

    protected $fillable = ['account_name', 'contact_name', 'opened_on', 'location_name', 'approved_flag', 'external_ref'];

    protected $casts = ['opened_on' => 'date', 'approved_flag' => 'boolean'];
}
