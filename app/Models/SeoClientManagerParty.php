<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeoClientManagerParty extends Model
{
    protected $table = 'b0653_party';

    protected $fillable = ['account_name', 'contact_name', 'owner_name', 'due_on', 'priority_band', 'window_start'];

    protected $casts = ['due_on' => 'date', 'window_start' => 'datetime'];
}
