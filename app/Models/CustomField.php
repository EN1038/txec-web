<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class CustomField extends Model
{
    use LogsActivity;

    protected $fillable = [
        'form_id', 'name', 'label', 'type', 'options', 'is_required', 'order'
    ];

    protected $casts = [
        'is_required' => 'boolean',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['form_id', 'name', 'label', 'type', 'is_required', 'order'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function form()
    {
        return $this->belongsTo(Form::class);
    }
}
