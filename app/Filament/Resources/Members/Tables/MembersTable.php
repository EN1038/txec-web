<?php

namespace App\Filament\Resources\Members\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class MembersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('ชื่อผู้ใช้')
                    ->searchable(),
                TextColumn::make('email')
                    ->label('อีเมลแอดเดรส')
                    ->searchable(),
                TextColumn::make('email_verified_at')
                    ->label('วันที่ยืนยันอีเมล')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('two_factor_confirmed_at')
                    ->label('วันที่ยืนยัน 2FA')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('firstname')
                    ->label('ชื่อจริง')
                    ->searchable(),
                TextColumn::make('lastname')
                    ->label('นามสกุล')
                    ->searchable(),
                TextColumn::make('birthdate')
                    ->label('วันเกิด')
                    ->date()
                    ->sortable(),
                TextColumn::make('gender')
                    ->label('เพศ')
                    ->searchable(),
                TextColumn::make('phone')
                    ->label('เบอร์โทรศัพท์')
                    ->searchable(),
                TextColumn::make('org_name')
                    ->label('ชื่อองค์กร')
                    ->searchable(),
                TextColumn::make('position')
                    ->label('ตำแหน่งงาน')
                    ->searchable(),
                TextColumn::make('industry')
                    ->label('ประเภทธุรกิจ')
                    ->searchable(),
                TextColumn::make('org_size')
                    ->label('ขนาดองค์กร')
                    ->searchable(),
                TextColumn::make('package')
                    ->label('แพ็กเกจ')
                    ->badge(),
                TextColumn::make('timeline')
                    ->label('ไทม์ไลน์')
                    ->searchable(),
                TextColumn::make('heard_from')
                    ->label('รู้จักจากช่องทาง')
                    ->searchable(),
                IconColumn::make('pdpa_consent')
                    ->label('ยินยอม PDPA')
                    ->boolean(),
                TextColumn::make('pdpa_consented_at')
                    ->label('วันที่ยินยอม PDPA')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('status')
                    ->label('สถานะ')
                    ->badge(),
                TextColumn::make('role')
                    ->label('บทบาท')
                    ->badge(),
                TextColumn::make('last_login_at')
                    ->label('เข้าสู่ระบบครั้งล่าสุด')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('last_login_ip')
                    ->label('IP ครั้งล่าสุด')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->label('วันที่สร้าง')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('วันที่แก้ไขล่าสุด')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_at')
                    ->label('วันที่ลบ')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TrashedFilter::make()
                    ->label('รายการที่ถูกลบ'),
            ])
            ->recordActions([
                EditAction::make()
                    ->label('แก้ไข'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('ลบที่เลือก'),
                    ForceDeleteBulkAction::make()
                        ->label('ลบถาวร'),
                    RestoreBulkAction::make()
                        ->label('กู้คืน'),
                ]),
            ]);
    }
}
