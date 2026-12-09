<?php

namespace App\Filament\Resources\FooterLinks;

use App\Filament\Resources\FooterLinks\Pages\CreateFooterLink;
use App\Filament\Resources\FooterLinks\Pages\EditFooterLink;
use App\Filament\Resources\FooterLinks\Pages\ListFooterLinks;
use App\Filament\Resources\FooterLinks\Schemas\FooterLinkForm;
use App\Filament\Resources\FooterLinks\Tables\FooterLinksTable;
use App\Models\NavigationItem;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class FooterLinkResource extends Resource
{
    use \App\Filament\Resources\Concerns\HasCmsAuthorization;

    protected static ?string $model = NavigationItem::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Pengaturan Website';
    protected static ?string $navigationLabel = 'Link Footer';
    protected static ?int $navigationSort = 40;
    protected static ?string $modelLabel = 'Link Footer';
    protected static ?string $pluralModelLabel = 'Link Footer';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBars3BottomLeft;

    public static function form(Schema $schema): Schema
    {
        return FooterLinkForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FooterLinksTable::configure($table);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('location', 'footer-organisasi');
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->where('location', 'footer-organisasi')
            ->withoutGlobalScopes([SoftDeletingScope::class]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFooterLinks::route('/'),
            'create' => CreateFooterLink::route('/create'),
            'edit' => EditFooterLink::route('/{record}/edit'),
        ];
    }
}
