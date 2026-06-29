<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FormSubmission;
use App\Models\Form;

class FormSubmissionAdminController extends Controller
{
    public function index(Request $request)
    {
        $query = FormSubmission::with(['form', 'page', 'user'])->latest();

        if ($request->filled('form_id')) {
            $query->where('form_id', $request->form_id);
        }

        $submissions = $query->paginate(20);
        $forms = Form::all();

        return view('admin.form_submissions.index', compact('submissions', 'forms'));
    }

    public function show(FormSubmission $submission)
    {
        $submission->load(['form', 'page', 'user']);
        return view('admin.form_submissions.show', compact('submission'));
    }

    public function destroy(FormSubmission $submission)
    {
        $submission->delete();
        return redirect()->route('custom.admin.form_submissions.index')->with('success', 'ลบข้อมูลสำเร็จ');
    }
}
