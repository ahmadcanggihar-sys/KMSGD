<?php

namespace App\Filament\Resources\LeadershipMembers\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class LeadershipMemberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('period_id')->label('Periode')->relationship('period', 'name')->searchable()->preload()->nullable(),
                Select::make('position_id')->label('Posisi')->relationship('position', 'title')->searchable()->preload()->nullable(),
                Select::make('department_id')->label('Departemen')->relationship('department', 'name')->searchable()->preload()->nullable(),
                FileUpload::make('photo_upload')->label('Upload foto anggota')->image()->disk('public')->directory('members')->maxSize(51200)->columnSpanFull(),
                Select::make('image_id')->label('Atau pilih media yang sudah ada')->relationship('image', 'original_name')->searchable()->preload()->nullable(),
                TextInput::make('name')
                    ->required(),
                Textarea::make('bio')
                    ->columnSpanFull(),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(0),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
