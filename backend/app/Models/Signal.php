<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Signal extends Model
{
    protected $fillable = [
        'candle_time',
        'indicator_name',
        'type',
        'confidence',
    ];
}