<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Form;
use Illuminate\Http\Request;

class FormAdminController extends Controller
{
    public function index(Request $request)
    {
        $query = Form::query();
        if ($search = $request->input('search')) {
            $query->where('name', 'like', "%{$search}%");
        }
        $forms = $query->latest()->paginate(20);
        return view('admin.forms.index', compact('forms'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
        Form::create($validated);
        return redirect()->back()->with('success', 'สร้างฟอร์มสำเร็จ');
    }

    public function update(Request $request, Form $form)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
        $form->update($validated);
        return redirect()->back()->with('success', 'แก้ไขฟอร์มสำเร็จ');
    }

    public function destroy(Form $form)
    {
        $form->delete();
        return redirect()->back()->with('success', 'ลบฟอร์มสำเร็จ');
    }

    public function builder(Form $form)
    {
        $form->load('customFields');
        return view('admin.forms.builder', compact('form'));
    }
}
