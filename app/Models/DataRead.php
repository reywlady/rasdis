<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataRead extends Model
{
    use HasFactory;

    protected $table = 'dataread';

    protected $fillable = [
        'dridstation',
        'drintensity',
        'drdistance',
        'drdatetime',
    ];

    public function station()
    {
        return $this->belongsTo(Station::class, 'dridstation');
    }
}