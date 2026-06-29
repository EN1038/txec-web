<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Menu;
use App\Models\MenuItem;

class CmsDefaultSeeder extends Seeder
{
    public function run()
    {
        // สร้างเมนูหลัก
        $headerMenu = Menu::firstOrCreate(
            ['location' => 'header'],
            ['name' => 'Main Navigation (Header)']
        );

        // ถ้ามีข้อมูลอยู่แล้วไม่ต้องทำ
        if ($headerMenu->items()->count() > 0) {
            return;
        }

        $items = [
            ['title' => 'หน้าแรก', 'url' => '/', 'children' => []],
            ['title' => 'เกี่ยวกับเรา', 'url' => '/about', 'children' => [
                ['title' => 'TXEC คืออะไร', 'url' => '/about#what'],
                ['title' => 'Vision', 'url' => '/about#vision'],
                ['title' => 'Mission', 'url' => '/about#mission'],
            ]],
            ['title' => 'บริการของเรา', 'url' => '/services', 'children' => [
                ['title' => 'บริการพื้นฐาน (ฟรี)', 'url' => '/services#base'],
                ['title' => 'Step 1 — Intelligence & Protection', 'url' => '/services#s1'],
                ['title' => 'Step 2 — Active Defense', 'url' => '/services#s2'],
                ['title' => 'Step 3 — Full Response', 'url' => '/services#s3'],
            ]],
            ['title' => 'สมาชิก', 'url' => '/packages', 'children' => [
                ['title' => 'สิทธิประโยชน์ (Benefit)', 'url' => '/packages#benefits'],
                ['title' => 'แพ็คเกจ (Package)', 'url' => '/packages#packages'],
            ]],
            ['title' => 'บทความ', 'url' => '/articles', 'children' => []],
            ['title' => 'กิจกรรม', 'url' => '/blog', 'children' => []],
            ['title' => 'ติดต่อเรา', 'url' => '/about#contact', 'children' => []],
        ];

        foreach ($items as $index => $item) {
            $parent = MenuItem::create([
                'menu_id' => $headerMenu->id,
                'title' => $item['title'],
                'url' => $item['url'],
                'order' => $index
            ]);

            if (!empty($item['children'])) {
                foreach ($item['children'] as $childIndex => $child) {
                    MenuItem::create([
                        'menu_id' => $headerMenu->id,
                        'parent_id' => $parent->id,
                        'title' => $child['title'],
                        'url' => $child['url'],
                        'order' => $childIndex
                    ]);
                }
            }
        }
    }
}
