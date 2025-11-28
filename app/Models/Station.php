<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Station extends Model
{
    use HasFactory;

    protected $table = 'station';

    protected $fillable = [
        'stidstation_pri',
        'stname_pri',
        'stidusr',
        'stname',
        'stalias',
        'stxx',
        'styy',
        'stzz',
        'stcoddane',
        'stcodpostal',
    ];

    public function primaryStation()
    {
        return $this->belongsTo(Station::class, 'stidstation_pri');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'stidusr');
    }

    public function dataReads()
    {
        return $this->hasMany(DataRead::class, 'dridstation');
    }
}