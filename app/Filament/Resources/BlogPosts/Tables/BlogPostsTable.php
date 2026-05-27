<?php

namespace App\Filament\Resources\BlogPosts\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class BlogPostsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('ชื่อบล็อก')
                    ->searchable(),
                TextColumn::make('slug')
                    ->label('Slug (URL)')
                    ->searchable(),
                ImageColumn::make('featured_image')
                    ->label('รูปภาพหลัก'),
                TextColumn::make('category')
                    ->label('หมวดหมู่')
                    ->searchable(),
                TextColumn::make('access_level')
                    ->label('ระดับการเข้าถึง')
                    ->badge(),
                TextColumn::make('status')
                    ->label('สถานะ')
                    ->badge(),
                TextColumn::make('author_id')
                    ->label('รหัสผู้เขียน')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('published_at')
                    ->label('วันที่เผยแพร่')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('view_count')
                    ->label('จำนวนการเข้าชม')
                    ->numeric()
                    ->sortable(),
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
