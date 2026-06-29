<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class FormSubmission extends Model
{
    use LogsActivity;

    protected $fillable = ['form_id', 'page_id', 'user_id', 'custom_fields', 'ip_address'];

    protected $casts = [
        'custom_fields' => 'array',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['form_id', 'page_id', 'user_id', 'ip_address'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function form()
    {
        return $this->belongsTo(Form::class);
    }

    public function page()
    {
        return $this->belongsTo(Page::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
