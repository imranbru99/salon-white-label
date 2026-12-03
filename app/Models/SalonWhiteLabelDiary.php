<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonWhiteLabelDiary extends Model
{
    protected $table = 'b0715_diary';

    protected $fillable = ['witness_name', 'cost_impact', 'diary_note', 'happened_on', 'closed_flag', 'entry_body'];

    protected $casts = ['cost_impact' => 'decimal:2', 'happened_on' => 'date', 'closed_flag' => 'boolean'];
}
