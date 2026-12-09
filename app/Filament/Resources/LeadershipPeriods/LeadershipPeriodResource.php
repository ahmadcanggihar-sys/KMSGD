<?php

namespace App\Filament\Resources\LeadershipPeriods;

use App\Filament\Resources\LeadershipPeriods\Pages\CreateLeadershipPeriod;
use App\Filament\Resources\LeadershipPeriods\Pages\EditLeadershipPeriod;
use App\Filament\Resources\LeadershipPeriods\Pages\ListLeadershipPeriods;
use App\Filament\Resources\LeadershipPeriods\Schemas\LeadershipPeriodForm;
use App\Filament\Resources\LeadershipPeriods\Tables\LeadershipPeriodsTable;
use App\Models\LeadershipPeriod;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class LeadershipPeriodResource extends Resource
{
    use \App\Filament\Resources\Concerns\HasCmsAuthorization;
    protected static ?string $model = LeadershipPeriod::class;

    protected static string|\UnitEnum|null $navigationGroup = "Tentang";
    protected static ?string $navigationLabel = "Periode Kepengurusan";
    protected static ?int $navigationSort = 30;
    protected static ?string $modelLabel = "Periode";
    protected static ?string $pluralModelLabel = "Periode";

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return LeadershipPeriodForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LeadershipPeriodsTable::configure($table);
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
            'index' => ListLeadershipPeriods::route('/'),
            'create' => CreateLeadershipPeriod::route('/create'),
            'edit' => EditLeadershipPeriod::route('/{record}/edit'),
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
