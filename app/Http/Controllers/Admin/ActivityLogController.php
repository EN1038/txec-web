<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $module = $request->query('module');

        $query = Activity::with('causer', 'subject');

        if ($module === 'website') {
            $query->whereIn('subject_type', [
                \App\Models\Page::class,
                \App\Models\Menu::class,
                \App\Models\MenuItem::class,
            ]);
        } elseif ($module === 'forms') {
            $query->whereIn('subject_type', [
                \App\Models\Form::class,
                \App\Models\CustomField::class,
                \App\Models\FormSubmission::class,
            ]);
        }

        $logs = $query->latest()->paginate(20)->withQueryString();

        return view('admin.activity-logs.index', compact('logs', 'module'));
    }
}
