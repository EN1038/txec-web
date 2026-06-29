<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RestoreMenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = '[{"id":115,"menu_id":1,"parent_id":null,"title":"หน้าแรก","url":"/","target":"_self","order":0,"is_hidden":0},{"id":116,"menu_id":1,"parent_id":null,"title":"เกี่ยวกับเรา","url":"/about","target":"_self","order":1,"is_hidden":0},{"id":117,"menu_id":1,"parent_id":116,"title":"TXEC คืออะไร","url":"/about#what","target":"_self","order":0,"is_hidden":0},{"id":118,"menu_id":1,"parent_id":116,"title":"Vision","url":"/about#vision","target":"_self","order":1,"is_hidden":0},{"id":119,"menu_id":1,"parent_id":116,"title":"Mission","url":"/about#mission","target":"_self","order":2,"is_hidden":0},{"id":120,"menu_id":1,"parent_id":null,"title":"บริการของเรา","url":"/services","target":"_self","order":2,"is_hidden":0},{"id":121,"menu_id":1,"parent_id":120,"title":"บริการพื้นฐาน (ฟรี)","url":"/services#base","target":"_self","order":0,"is_hidden":0},{"id":122,"menu_id":1,"parent_id":120,"title":"Step 1 — Intelligence & Protection","url":"/services#s1","target":"_self","order":1,"is_hidden":0},{"id":123,"menu_id":1,"parent_id":120,"title":"Step 2 — Active Defense","url":"/services#s2","target":"_self","order":2,"is_hidden":0},{"id":124,"menu_id":1,"parent_id":120,"title":"Step 3 — Full Response","url":"/services#s3","target":"_self","order":3,"is_hidden":0},{"id":125,"menu_id":1,"parent_id":null,"title":"สมาชิก","url":"/packages","target":"_self","order":3,"is_hidden":0},{"id":126,"menu_id":1,"parent_id":125,"title":"สิทธิประโยชน์ (Benefit)","url":"/packages#benefits","target":"_self","order":0,"is_hidden":0},{"id":127,"menu_id":1,"parent_id":125,"title":"แพ็คเกจ (Package)","url":"/packages#packages","target":"_self","order":1,"is_hidden":0},{"id":128,"menu_id":1,"parent_id":null,"title":"บทความ","url":"/articles","target":"_self","order":4,"is_hidden":0},{"id":129,"menu_id":1,"parent_id":null,"title":"กิจกรรม","url":"/blog","target":"_self","order":5,"is_hidden":0},{"id":130,"menu_id":1,"parent_id":null,"title":"ติดต่อเรา","url":"/about#contact","target":"_self","order":6,"is_hidden":0}]';

        $menuItems = json_decode($items, true);

        // Delete existing items for safety
        \DB::table('menu_items')->where('menu_id', 1)->delete();

        foreach ($menuItems as $item) {
            \DB::table('menu_items')->insert($item);
        }
    }
}
