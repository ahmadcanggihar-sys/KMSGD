<?php

namespace App\Filament\Resources\FormerLeaderships;

use App\Filament\Resources\FormerLeaderships\Pages\CreateFormerLeadership;
use App\Filament\Resources\FormerLeaderships\Pages\EditFormerLeadership;
use App\Filament\Resources\FormerLeaderships\Pages\ListFormerLeaderships;
use App\Filament\Resources\FormerLeaderships\Schemas\FormerLeadershipForm;
use App\Filament\Resources\FormerLeaderships\Tables\FormerLeadershipsTable;
use App\Models\FormerLeadership;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class FormerLeadershipResource extends Resource
{
    use \App\Filament\Resources\Concerns\HasCmsAuthorization;
    protected static ?string $model = FormerLeadership::class;

    protected static string|\UnitEnum|null $navigationGroup = "Tentang";
    protected static ?string $navigationLabel = "Demisioner";
    protected static ?int $navigationSort = 80;
    protected static ?string $modelLabel = "Demisioner";
    protected static ?string $pluralModelLabel = "Demisioner";

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return FormerLeadershipForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FormerLeadershipsTable::configure($table);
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
            'index' => ListFormerLeaderships::route('/'),
            'create' => CreateFormerLeadership::route('/create'),
            'edit' => EditFormerLeadership::route('/{record}/edit'),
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
