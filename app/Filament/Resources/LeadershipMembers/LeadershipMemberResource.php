<?php

namespace App\Filament\Resources\LeadershipMembers;

use App\Filament\Resources\LeadershipMembers\Pages\CreateLeadershipMember;
use App\Filament\Resources\LeadershipMembers\Pages\EditLeadershipMember;
use App\Filament\Resources\LeadershipMembers\Pages\ListLeadershipMembers;
use App\Filament\Resources\LeadershipMembers\Schemas\LeadershipMemberForm;
use App\Filament\Resources\LeadershipMembers\Tables\LeadershipMembersTable;
use App\Models\LeadershipMember;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class LeadershipMemberResource extends Resource
{
    use \App\Filament\Resources\Concerns\HasCmsAuthorization;
    protected static ?string $model = LeadershipMember::class;

    protected static string|\UnitEnum|null $navigationGroup = "Tentang";
    protected static ?string $navigationLabel = "Anggota Kepengurusan";
    protected static ?int $navigationSort = 40;
    protected static ?string $modelLabel = "Anggota";
    protected static ?string $pluralModelLabel = "Anggota";

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return LeadershipMemberForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LeadershipMembersTable::configure($table);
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
            'index' => ListLeadershipMembers::route('/'),
            'create' => CreateLeadershipMember::route('/create'),
            'edit' => EditLeadershipMember::route('/{record}/edit'),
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
