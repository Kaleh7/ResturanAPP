<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Employee extends Authenticatable
{
    protected $fillable = ['name', 'role', 'password', 'email'];

    protected $hidden = ['password'];

    protected $casts = [
        'password' => 'hashed',
    ];
}
