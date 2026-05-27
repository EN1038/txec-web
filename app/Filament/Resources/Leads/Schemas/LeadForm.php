<?php

namespace App\Filament\Resources\Leads\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class LeadForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('type')
                    ->label('ประเภท')
                    ->required(),
                TextInput::make('name')
                    ->label('ชื่อ')
                    ->required(),
                TextInput::make('email')
                    ->label('อีเมลแอดเดรส')
                    ->email()
                    ->required(),
                TextInput::make('phone')
                    ->label('เบอร์โทรศัพท์')
                    ->tel(),
                TextInput::make('company')
                    ->label('บริษัท/องค์กร'),
                TextInput::make('position')
                    ->label('ตำแหน่งงาน'),
                TextInput::make('industry')
                    ->label('ประเภทธุรกิจ'),
                TextInput::make('package')
                    ->label('แพ็กเกจที่สนใจ'),
                TextInput::make('interests')
                    ->label('ความสนใจ'),
                Textarea::make('message')
                    ->label('ข้อความ')
                    ->columnSpanFull(),
                TextInput::make('status')
                    ->label('สถานะ')
                    ->required()
                    ->default('new'),
            ]);
    }
}
