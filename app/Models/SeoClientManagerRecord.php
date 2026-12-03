<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeoClientManagerRecord extends Model
{
    protected $table = 'b0653_record';

    protected $fillable = ['matter_code', 'opened_on', 'hours_logged', 'billable', 'priority_band', 'tax_amount'];

    protected $casts = ['opened_on' => 'date', 'hours_logged' => 'decimal:2', 'billable' => 'boolean', 'tax_amount' => 'decimal:2'];
}
