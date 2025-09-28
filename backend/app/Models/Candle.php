<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Candle extends Model
{
    protected $fillable = [
        'open',
        'high',
        'low',
        'close',
        'volume',
        'timestamp',
    ];
}
