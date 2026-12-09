<?php

namespace App\Filament\Resources\OrganizationalPositions;

use App\Filament\Resources\OrganizationalPositions\Pages\CreateOrganizationalPosition;
use App\Filament\Resources\OrganizationalPositions\Pages\EditOrganizationalPosition;
use App\Filament\Resources\OrganizationalPositions\Pages\ListOrganizationalPositions;
use App\Filament\Resources\OrganizationalPositions\Schemas\OrganizationalPositionForm;
use App\Filament\Resources\OrganizationalPositions\Tables\OrganizationalPositionsTable;
use App\Models\OrganizationalPosition;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class OrganizationalPositionResource extends Resource
{
    use \App\Filament\Resources\Concerns\HasCmsAuthorization;
    protected static ?string $model = OrganizationalPosition::class;

    protected static string|\UnitEnum|null $navigationGroup = "Tentang";
    protected static ?string $navigationLabel = "Posisi Organisasi";
    protected static ?int $navigationSort = 50;
    protected static ?string $modelLabel = "Posisi";
    protected static ?string $pluralModelLabel = "Posisi";

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return OrganizationalPositionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return OrganizationalPositionsTable::configure($table);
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
            'index' => ListOrganizationalPositions::route('/'),
            'create' => CreateOrganizationalPosition::route('/create'),
            'edit' => EditOrganizationalPosition::route('/{record}/edit'),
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
