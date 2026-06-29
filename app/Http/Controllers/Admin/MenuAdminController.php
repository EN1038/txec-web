<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\MenuItem;

class MenuAdminController extends Controller
{
    public function index()
    {
        $menu = Menu::firstOrCreate(
            ['location' => 'header'],
            ['name' => 'Main Navigation (Header)']
        );
        return redirect()->route('custom.admin.menus.builder', $menu->id);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
        ]);
        Menu::create($validated);
        return redirect()->route('custom.admin.menus.index')->with('success', 'สร้างเมนูสำเร็จ');
    }

    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'is_hidden' => 'nullable|boolean',
        ]);
        $validated['is_hidden'] = $request->has('is_hidden');
        $menu->update($validated);
        return back()->with('success', 'อัปเดตเมนูสำเร็จ');
    }

    public function destroy(Menu $menu)
    {
        $menu->delete();
        return redirect()->route('custom.admin.menus.index')->with('success', 'ลบเมนูสำเร็จ');
    }

    public function builder(Menu $menu)
    {
        $menu->load(['items.children']);
        return view('admin.menus.builder', compact('menu'));
    }

    public function updateItems(Request $request, Menu $menu)
    {
        $items = json_decode($request->input('menu_data'), true);
        if (!$items) {
            return back()->with('error', 'รูปแบบข้อมูลไม่ถูกต้อง');
        }

        \DB::beginTransaction();
        try {
            // Delete all current items for this menu
            MenuItem::where('menu_id', $menu->id)->delete();

            // Recursively save items
            $this->saveItems($items, $menu->id, null);

            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollBack();
            return back()->with('error', 'เกิดข้อผิดพลาดในการบันทึกข้อมูล: ' . $e->getMessage());
        }

        return back()->with('success', 'บันทึกโครงสร้างเมนูสำเร็จ');
    }

    private function saveItems($items, $menuId, $parentId)
    {
        foreach ($items as $index => $itemData) {
            $menuItem = MenuItem::create([
                'menu_id' => $menuId,
                'parent_id' => $parentId,
                'title' => $itemData['title'] ?? 'Untitled',
                'url' => $itemData['url'] ?? '#',
                'target' => $itemData['target'] ?? '_self',
                'order' => $index,
                'is_hidden' => $itemData['is_hidden'] ?? 0,
            ]);

            if (!empty($itemData['children'])) {
                $this->saveItems($itemData['children'], $menuId, $menuItem->id);
            }
        }
    }
}
