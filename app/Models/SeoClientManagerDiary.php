<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeoClientManagerDiary extends Model
{
    protected $table = 'b0653_diary';

    protected $fillable = ['owner_name', 'location_name', 'follow_up_on', 'entry_body', 'cost_impact', 'happened_on'];

    protected $casts = ['follow_up_on' => 'date', 'cost_impact' => 'decimal:2', 'happened_on' => 'date'];
}
