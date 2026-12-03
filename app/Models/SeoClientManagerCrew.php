<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeoClientManagerCrew extends Model
{
    protected $table = 'b0653_crew';

    protected $fillable = ['role_title', 'shift_name', 'hired_on', 'station_name', 'badge_code', 'language_name'];

    protected $casts = ['hired_on' => 'date'];
}
