<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'usname',
        'uslevel',
        'usemail',
        'uspwd',
    ];

    protected $hidden = [
        'uspwd',
    ];

    public function getAuthPassword()
    {
        return $this->uspwd;
    }

    public function isJefeNodo()
    {
        return $this->uslevel === 1;
    }

    public function isEstacion()
    {
        return $this->uslevel === 2;
    }
}