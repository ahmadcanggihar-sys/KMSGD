<?php

namespace App\Filament\Resources\SpecialBodies;

use App\Filament\Resources\SpecialBodies\Pages\CreateSpecialBody;
use App\Filament\Resources\SpecialBodies\Pages\EditSpecialBody;
use App\Filament\Resources\SpecialBodies\Pages\ListSpecialBodies;
use App\Filament\Resources\SpecialBodies\Schemas\SpecialBodyForm;
use App\Filament\Resources\SpecialBodies\Tables\SpecialBodiesTable;
use App\Models\SpecialBody;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SpecialBodyResource extends Resource
{
    use \App\Filament\Resources\Concerns\HasCmsAuthorization;
    protected static ?string $model = SpecialBody::class;

    protected static string|\UnitEnum|null $navigationGroup = "Tentang";
    protected static ?string $navigationLabel = "Badan Khusus";
    protected static ?int $navigationSort = 70;
    protected static ?string $modelLabel = "Badan Khusus";
    protected static ?string $pluralModelLabel = "Badan Khusus";

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return SpecialBodyForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SpecialBodiesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSpecialBodies::route('/'),
            'create' => CreateSpecialBody::route('/create'),
            'edit' => EditSpecialBody::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
