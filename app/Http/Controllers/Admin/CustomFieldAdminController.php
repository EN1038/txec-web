<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomField;
use App\Models\Form;
use Illuminate\Http\Request;

class CustomFieldAdminController extends Controller
{
    public function store(Request $request, Form $form)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'label' => 'required|string|max:255',
            'type' => 'required|string|in:text,email,tel,textarea,select,checkbox,radio,date,html_script',
            'options' => 'nullable|string',
            'is_required' => 'nullable|boolean',
            'order' => 'nullable|integer',
        ]);
        $validated['is_required'] = $request->has('is_required') ? true : false;
        $validated['order'] = $validated['order'] ?? 0;
        
        $form->customFields()->create($validated);
        return redirect()->back()->with('success', 'เพิ่มฟิลด์สำเร็จ');
    }

    public function update(Request $request, Form $form, CustomField $customField)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'label' => 'required|string|max:255',
            'type' => 'required|string|in:text,email,tel,textarea,select,checkbox,radio,date,html_script',
            'options' => 'nullable|string',
            'is_required' => 'nullable|boolean',
            'order' => 'nullable|integer',
        ]);
        $validated['is_required'] = $request->has('is_required') ? true : false;
        
        $customField->update($validated);
        return redirect()->back()->with('success', 'แก้ไขฟิลด์สำเร็จ');
    }

    public function destroy(Form $form, CustomField $customField)
    {
        $customField->delete();
        return redirect()->back()->with('success', 'ลบฟิลด์สำเร็จ');
    }
}
