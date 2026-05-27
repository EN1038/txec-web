<?php

namespace App\Filament\Resources\BlogPosts\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class BlogPostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('ชื่อบล็อก')
                    ->required(),
                TextInput::make('slug')
                    ->label('Slug (URL)')
                    ->required(),
                Textarea::make('excerpt')
                    ->label('บทคัดย่อ')
                    ->columnSpanFull(),
                Textarea::make('content')
                    ->label('เนื้อหา')
                    ->columnSpanFull(),
                FileUpload::make('featured_image')
                    ->label('รูปภาพหลัก')
                    ->image(),
                TextInput::make('category')
                    ->label('หมวดหมู่'),
                TextInput::make('tags')
                    ->label('แท็ก'),
                Select::make('access_level')
                    ->label('ระดับการเข้าถึง')
                    ->options(['public' => 'สาธารณะ', 'exclusive' => 'เฉพาะสมาชิก'])
                    ->default('public')
                    ->required(),
                Select::make('status')
                    ->label('สถานะ')
                    ->options(['draft' => 'ฉบับร่าง', 'published' => 'เผยแพร่แล้ว', 'archived' => 'เก็บถาวร'])
                    ->default('draft')
                    ->required(),
                TextInput::make('author_id')
                    ->label('รหัสผู้เขียน')
                    ->numeric(),
                DateTimePicker::make('published_at')
                    ->label('วันที่เผยแพร่'),
                TextInput::make('view_count')
                    ->label('จำนวนการเข้าชม')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
