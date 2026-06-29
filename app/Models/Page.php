<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Page extends Model
{
    use LogsActivity;

    protected $fillable = [
        'slug', 'html_file_path', 'form_id', 'is_active', 
        'meta_title', 'meta_description', 'published_at'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['title', 'slug', 'form_id', 'is_active', 'meta_title'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function form()
    {
        return $this->belongsTo(Form::class);
    }
}
