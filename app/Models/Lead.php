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
        'custom_fields',
    ];

    protected $casts = [
        'interests' => 'array',
        'custom_fields' => 'array',
    ];
}
