<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\Request;

class PackageAdminController extends Controller
{
    public function index()
    {
        $packages = Package::orderBy('tier_level', 'asc')->get();
        return view('admin.packages.index', compact('packages'));
    }

    public function create()
    {
        return view('admin.packages.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'badge_text' => 'nullable|string|max:255',
            'badge_color' => 'required|string|max:50',
            'badge_bg' => 'required|string|max:50',
            'card_bg' => 'required|string|max:255',
            'description' => 'nullable|string',
            'details' => 'nullable|string',
            'tier_level' => 'required|integer',
            'step1_quota' => 'required|integer',
            'step2_quota' => 'required|integer',
            'step3_quota' => 'required|integer',
            'is_enterprise' => 'boolean',
            'is_active' => 'boolean',
        ]);

        $validated['is_enterprise'] = $request->has('is_enterprise');
        $validated['is_active'] = $request->has('is_active');

        Package::create($validated);

        return redirect()->route('custom.admin.packages.index')->with('success', 'เพิ่มแพ็คเกจเรียบร้อยแล้ว');
    }

    public function edit(Package $package)
    {
        return view('admin.packages.edit', compact('package'));
    }

    public function update(Request $request, Package $package)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'badge_text' => 'nullable|string|max:255',
            'badge_color' => 'required|string|max:50',
            'badge_bg' => 'required|string|max:50',
            'card_bg' => 'required|string|max:255',
            'description' => 'nullable|string',
            'details' => 'nullable|string',
            'tier_level' => 'required|integer',
            'step1_quota' => 'required|integer',
            'step2_quota' => 'required|integer',
            'step3_quota' => 'required|integer',
        ]);

        $validated['is_enterprise'] = $request->has('is_enterprise');
        $validated['is_active'] = $request->has('is_active');

        $package->update($validated);

        return redirect()->route('custom.admin.packages.index')->with('success', 'แก้ไขแพ็คเกจเรียบร้อยแล้ว');
    }

    public function destroy(Package $package)
    {
        $package->delete();
        return redirect()->route('custom.admin.packages.index')->with('success', 'ลบแพ็คเกจเรียบร้อยแล้ว');
    }
}
