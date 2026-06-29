<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class Member extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $table = 'users';
    
    protected $guard_name = 'web';

    protected $fillable = [
        'name',
        'email',
        'email_verified_at',
        'password',
        'firstname',
        'lastname',
        'birthdate',
        'gender',
        'phone',
        'org_name',
        'position',
        'industry',
        'org_size',
        'package',
        'selected_interests',
        'timeline',
        'heard_from',
        'notes',
        'pdpa_consent',
        'pdpa_consented_at',
        'status',
        'role',
        'last_login_at',
        'last_login_ip',
        'custom_fields',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'selected_interests' => 'array',
        'pdpa_consent' => 'boolean',
        'pdpa_consented_at' => 'datetime',
        'last_login_at' => 'datetime',
        'custom_fields' => 'array',
    ];

    /**
     * Prepare a date for array / JSON serialization.
     *
     * @param  \DateTimeInterface  $date
     * @return string
     */
    protected function serializeDate(\DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }
}
