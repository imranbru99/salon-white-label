<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonWhiteLabelCrew extends Model
{
    protected $table = 'b0715_crew';

    protected $fillable = ['role_title', 'phone_no', 'skill_name', 'overtime_ok', 'emergency_name', 'language_name'];

    protected $casts = ['overtime_ok' => 'boolean'];
}
