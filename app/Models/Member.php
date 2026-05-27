<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Spatie\Permission\Traits\HasRoles;

class Member extends Authenticatable implements FilamentUser
{
    use HasFactory, Notifiable, SoftDeletes, HasRoles;

    protected $table = 'users';
    
    protected $guard_name = 'web';

    protected $fillable = [
        'name',
        'email',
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
    ];

    public function canAccessPanel(Panel $panel): bool
    {
        // For now, only superadmin and admin can access the filament panel
        return in_array($this->role, ['superadmin', 'admin']);
    }
}
