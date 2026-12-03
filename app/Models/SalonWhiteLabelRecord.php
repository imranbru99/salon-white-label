<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonWhiteLabelRecord extends Model
{
    protected $table = 'b0715_record';

    protected $fillable = ['service_name', 'stylist_name', 'retail_added', 'due_on', 'external_ref', 'sequence_no'];

    protected $casts = ['retail_added' => 'boolean', 'due_on' => 'date'];
}
