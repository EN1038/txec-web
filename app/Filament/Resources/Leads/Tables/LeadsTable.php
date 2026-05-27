<?php

namespace App\Filament\Resources\Leads\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class LeadsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('type')
                    ->label('ประเภท')
                    ->searchable(),
                TextColumn::make('name')
                    ->label('ชื่อ')
                    ->searchable(),
                TextColumn::make('email')
                    ->label('อีเมลแอดเดรส')
                    ->searchable(),
                TextColumn::make('phone')
                    ->label('เบอร์โทรศัพท์')
                    ->searchable(),
                TextColumn::make('company')
                    ->label('บริษัท/องค์กร')
                    ->searchable(),
                TextColumn::make('position')
                    ->label('ตำแหน่งงาน')
                    ->searchable(),
                TextColumn::make('industry')
                    ->label('ประเภทธุรกิจ')
                    ->searchable(),
                TextColumn::make('package')
                    ->label('แพ็กเกจที่สนใจ')
                    ->searchable(),
                TextColumn::make('status')
                    ->label('สถานะ')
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
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make()
                    ->label('แก้ไข'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('ลบที่เลือก'),
                ]),
            ]);
    }
}
