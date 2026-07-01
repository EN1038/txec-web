<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Form;
use App\Models\CustomField;
use App\Models\Package;
use Illuminate\Support\Facades\Hash;

class SystemSeeder extends Seeder
{
    public function run()
    {
        // 1. สร้างเมนูหลัก
        $this->call(CmsDefaultSeeder::class);

        // 2. สร้าง Admin User
        User::updateOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'role' => 'superadmin',
                'status' => 'active'
            ]
        );

        // 3. สร้างฟอร์ม Contact Us
        $contactForm = Form::firstOrCreate(
            ['name' => 'Contact Us'],
            ['description' => 'ฟอร์มติดต่อจากหน้า About']
        );

        if ($contactForm->wasRecentlyCreated || $contactForm->customFields()->count() === 0) {
            $contactFields = [
                ['name' => 'firstname', 'label' => 'ชื่อ', 'type' => 'text', 'is_required' => true, 'order' => 1],
                ['name' => 'lastname', 'label' => 'นามสกุล', 'type' => 'text', 'is_required' => true, 'order' => 2],
                ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'is_required' => true, 'order' => 3],
                ['name' => 'phone', 'label' => 'เบอร์โทรศัพท์', 'type' => 'tel', 'is_required' => false, 'order' => 4],
                ['name' => 'company', 'label' => 'องค์กร', 'type' => 'text', 'is_required' => false, 'order' => 5],
                ['name' => 'topic', 'label' => 'หัวข้อที่ต้องการสอบถาม', 'type' => 'select', 'options' => "สมัครสมาชิก / แพ็คเกจ (Membership)\nบริการ Enterprise / Solution\nแจ้งปัญหาการใช้งาน / Support\nอื่นๆ (Others)", 'is_required' => false, 'order' => 6],
                ['name' => 'message', 'label' => 'ข้อความ', 'type' => 'textarea', 'is_required' => false, 'order' => 7],
            ];
            foreach ($contactFields as $f) {
                $contactForm->customFields()->create($f);
            }
        }

        // 4. สร้างฟอร์ม Registration
        $regForm = Form::firstOrCreate(
            ['name' => 'Registration'],
            ['description' => 'Form for user registration']
        );

        if ($regForm->wasRecentlyCreated || $regForm->customFields()->count() === 0) {
            $regFields = [
                ['name' => 'firstname', 'label' => 'ชื่อ', 'type' => 'text', 'is_required' => true, 'order' => 1],
                ['name' => 'lastname', 'label' => 'นามสกุล', 'type' => 'text', 'is_required' => true, 'order' => 2],
                ['name' => 'birthdate', 'label' => 'วันเกิด', 'type' => 'date', 'is_required' => false, 'order' => 3],
                ['name' => 'gender', 'label' => 'เพศ', 'type' => 'select', 'options' => "ชาย\nหญิง\nไม่ระบุ", 'is_required' => false, 'order' => 4],
                ['name' => 'phone', 'label' => 'เบอร์โทรศัพท์', 'type' => 'text', 'is_required' => false, 'order' => 5],
                ['name' => 'org_name', 'label' => 'ชื่อองค์กร / บริษัท', 'type' => 'text', 'is_required' => true, 'order' => 6],
                ['name' => 'position', 'label' => 'ตำแหน่ง', 'type' => 'text', 'is_required' => false, 'order' => 7],
                ['name' => 'industry', 'label' => 'อุตสาหกรรม', 'type' => 'select', 'options' => "การเงิน / ธนาคาร / ประกันภัย\nโทรคมนาคม / เทคโนโลยี\nสาธารณสุข / โรงพยาบาล\nภาครัฐ / รัฐวิสาหกิจ\nค้าปลีก / E-Commerce\nพลังงาน / สาธารณูปโภค\nการศึกษา\nโลจิสติกส์ / ขนส่ง\nอสังหาริมทรัพย์ / ก่อสร้าง\nสื่อ / บันเทิง\nอื่นๆ", 'is_required' => true, 'order' => 8],
                ['name' => 'org_size', 'label' => 'ขนาดองค์กร', 'type' => 'select', 'options' => "เล็ก (1-50 คน)\nขนาดกลาง (51-500 คน)\nขนาดใหญ่ (501-5,000 คน)\nองค์กรขนาดใหญ่มาก (5,000+ คน)", 'is_required' => true, 'order' => 9],
                ['name' => 'timeline', 'label' => 'ระยะเวลาที่ต้องการเริ่มใช้งาน', 'type' => 'select', 'options' => "ทันที (ภายใน 1 เดือน)\n1–3 เดือน\n3–6 เดือน\nมากกว่า 6 เดือน\nยังไม่แน่ใจ / ต้องการข้อมูลก่อน", 'is_required' => false, 'order' => 10],
                ['name' => 'heard_from', 'label' => 'รู้จัก TXEC จากช่องทางใด', 'type' => 'select', 'options' => "Threat Talk / งาน Event\nอีเมล / จดหมายข่าว\nแนะนำโดยเพื่อน / คู่ค้า\nSOSECURE Sales Team\nLinkedIn / Social Media\nอื่นๆ", 'is_required' => false, 'order' => 11],
                ['name' => 'notes', 'label' => 'ข้อความเพิ่มเติม / คำถามที่ต้องการสอบถาม', 'type' => 'textarea', 'is_required' => false, 'order' => 12],
            ];
            foreach ($regFields as $f) {
                $regForm->customFields()->create($f);
            }
        }

        // 5. สร้าง Packages
        $packages = [
            [
                'name' => 'Starter', 'badge_text' => 'Free', 'badge_color' => '#065F46', 'badge_bg' => '#D1FAE5', 'card_bg' => 'linear-gradient(145deg,#F0FDF4,#D1FAE5)', 
                'description' => 'Threat Intelligence พื้นฐาน + Exclusive Blog', 'details' => 'Common IOC / MISP, Threat News, Monthly Report, Workshop', 
                'tier_level' => 0, 'step1_quota' => 0, 'step2_quota' => 0, 'step3_quota' => 0, 'is_enterprise' => false, 'is_active' => true
            ],
            [
                'name' => 'Essential', 'badge_text' => 'Tier 1', 'badge_color' => '#1d4ed8', 'badge_bg' => '#DBEAFE', 'card_bg' => '#ffffff', 
                'description' => 'Step 1 — วางรากฐานความปลอดภัย', 'details' => null, 
                'tier_level' => 1, 'step1_quota' => 2, 'step2_quota' => 0, 'step3_quota' => 0, 'is_enterprise' => false, 'is_active' => true
            ],
            [
                'name' => 'Professional', 'badge_text' => 'Tier 2', 'badge_color' => '#5b21b6', 'badge_bg' => '#EDE9FE', 'card_bg' => '#ffffff', 
                'description' => 'Step 1+2 — เพิ่มมิติเชิงรุก', 'details' => null, 
                'tier_level' => 2, 'step1_quota' => 2, 'step2_quota' => 1, 'step3_quota' => 0, 'is_enterprise' => false, 'is_active' => true
            ],
            [
                'name' => 'Advanced', 'badge_text' => 'Tier 3', 'badge_color' => '#92400e', 'badge_bg' => '#FED7AA', 'card_bg' => '#ffffff', 
                'description' => 'Step 1+2+3 — Coverage ครบทุกด้าน', 'details' => null, 
                'tier_level' => 3, 'step1_quota' => 3, 'step2_quota' => 1, 'step3_quota' => 1, 'is_enterprise' => false, 'is_active' => true
            ],
            [
                'name' => 'Premium', 'badge_text' => 'Tier 4', 'badge_color' => '#991b1b', 'badge_bg' => '#FECACA', 'card_bg' => '#ffffff', 
                'description' => 'Step 1+2+3 ขยาย — Proactive จริงจัง', 'details' => null, 
                'tier_level' => 4, 'step1_quota' => 3, 'step2_quota' => 2, 'step3_quota' => 1, 'is_enterprise' => false, 'is_active' => true
            ],
            [
                'name' => 'Unlimited', 'badge_text' => 'Enterprise', 'badge_color' => '#93C5FD', 'badge_bg' => 'rgba(37,99,235,0.4)', 'card_bg' => 'linear-gradient(135deg,#0D0D1A,#1B3A8C)', 
                'description' => 'Custom — ออกแบบร่วมกับทีม TXEC', 'details' => null, 
                'tier_level' => 5, 'step1_quota' => 999, 'step2_quota' => 999, 'step3_quota' => 999, 'is_enterprise' => true, 'is_active' => true
            ]
        ];

        foreach ($packages as $pkg) {
            Package::firstOrCreate(
                ['name' => $pkg['name']],
                $pkg
            );
        }
    }
}
