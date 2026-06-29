<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    protected $fillable = [
        'name',
        'badge_text',
        'badge_color',
        'badge_bg',
        'card_bg',
        'description',
        'details',
        'tier_level',
        'step1_quota',
        'step2_quota',
        'step3_quota',
        'is_enterprise',
        'is_active',
    ];
    
    protected $casts = [
        'is_enterprise' => 'boolean',
        'is_active' => 'boolean',
    ];
}
