<?php

namespace App\Filament\Resources\Members\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class MemberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('ชื่อผู้ใช้')
                    ->required(),
                TextInput::make('email')
                    ->label('อีเมลแอดเดรส')
                    ->email()
                    ->required(),
                DateTimePicker::make('email_verified_at')
                    ->label('วันที่ยืนยันอีเมล'),
                TextInput::make('password')
                    ->label('รหัสผ่าน')
                    ->password()
                    ->required(),
                Textarea::make('two_factor_secret')
                    ->label('รหัสลับ 2FA')
                    ->columnSpanFull(),
                Textarea::make('two_factor_recovery_codes')
                    ->label('รหัสกู้คืน 2FA')
                    ->columnSpanFull(),
                DateTimePicker::make('two_factor_confirmed_at')
                    ->label('วันที่ยืนยัน 2FA'),
                TextInput::make('firstname')
                    ->label('ชื่อจริง'),
                TextInput::make('lastname')
                    ->label('นามสกุล'),
                DatePicker::make('birthdate')
                    ->label('วันเกิด'),
                TextInput::make('gender')
                    ->label('เพศ'),
                TextInput::make('phone')
                    ->label('เบอร์โทรศัพท์')
                    ->tel(),
                TextInput::make('org_name')
                    ->label('ชื่อองค์กร'),
                TextInput::make('position')
                    ->label('ตำแหน่งงาน'),
                TextInput::make('industry')
                    ->label('ประเภทธุรกิจ'),
                TextInput::make('org_size')
                    ->label('ขนาดองค์กร'),
                Select::make('package')
                    ->label('แพ็กเกจ')
                    ->options([
                        'Free' => 'ฟรี',
                        'Tier 1' => 'Tier1',
                        'Tier 2' => 'Tier2',
                        'Tier 3' => 'Tier3',
                        'Tier 4' => 'Tier4',
                        'Enterprise' => 'Enterprise',
                    ])
                    ->default('Free')
                    ->required(),
                TextInput::make('selected_interests')
                    ->label('ความสนใจที่เลือก'),
                TextInput::make('timeline')
                    ->label('ไทม์ไลน์'),
                TextInput::make('heard_from')
                    ->label('รู้จักจากช่องทาง'),
                Textarea::make('notes')
                    ->label('หมายเหตุ')
                    ->columnSpanFull(),
                Toggle::make('pdpa_consent')
                    ->label('ยินยอม PDPA')
                    ->required(),
                DateTimePicker::make('pdpa_consented_at')
                    ->label('วันที่ยินยอม PDPA'),
                Select::make('status')
                    ->label('สถานะ')
                    ->options([
                        'pending' => 'รอดำเนินการ',
                        'active' => 'ใช้งานอยู่',
                        'suspended' => 'ระงับ',
                        'cancelled' => 'ยกเลิก',
                    ])
                    ->default('active')
                    ->required(),
                Select::make('role')
                    ->label('บทบาท')
                    ->options(['member' => 'สมาชิก', 'admin' => 'ผู้ดูแลระบบ', 'superadmin' => 'ซูเปอร์แอดมิน'])
                    ->default('member')
                    ->required(),
                DateTimePicker::make('last_login_at')
                    ->label('เข้าสู่ระบบครั้งล่าสุด'),
                TextInput::make('last_login_ip')
                    ->label('IP ครั้งล่าสุด'),
            ]);
    }
}
