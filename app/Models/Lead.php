<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $fillable = [
        'type',
        'name',
        'email',
        'phone',
        'company',
        'position',
        'industry',
        'package',
        'interests',
        'message',
        'status',
    ];

    protected $casts = [
        'interests' => 'array',
    ];
}
