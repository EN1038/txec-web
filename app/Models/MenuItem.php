<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class MenuItem extends Model
{
    use LogsActivity;

    protected $fillable = ['menu_id', 'parent_id', 'title', 'url', 'target', 'order', 'is_hidden'];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['menu_id', 'parent_id', 'title', 'url', 'target', 'order', 'is_hidden'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function children()
    {
        return $this->hasMany(MenuItem::class, 'parent_id')->orderBy('order');
    }

    public function parent()
    {
        return $this->belongsTo(MenuItem::class, 'parent_id');
    }

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }
}
