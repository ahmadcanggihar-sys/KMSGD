<?php

namespace App\Filament\Resources\AnnouncementCategories;

use App\Filament\Resources\AnnouncementCategories\Pages\CreateAnnouncementCategory;
use App\Filament\Resources\AnnouncementCategories\Pages\EditAnnouncementCategory;
use App\Filament\Resources\AnnouncementCategories\Pages\ListAnnouncementCategories;
use App\Filament\Resources\AnnouncementCategories\Schemas\AnnouncementCategoryForm;
use App\Filament\Resources\AnnouncementCategories\Tables\AnnouncementCategoriesTable;
use App\Models\AnnouncementCategory;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AnnouncementCategoryResource extends Resource
{
    use \App\Filament\Resources\Concerns\HasCmsAuthorization;
    protected static ?string $model = AnnouncementCategory::class;

    protected static string|\UnitEnum|null $navigationGroup = "Pengumuman";
    protected static ?string $navigationLabel = "Kategori Pengumuman";
    protected static ?int $navigationSort = 20;
    protected static ?string $modelLabel = "Kategori Pengumuman";
    protected static ?string $pluralModelLabel = "Kategori Pengumuman";

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return AnnouncementCategoryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AnnouncementCategoriesTable::configure($table);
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
            'index' => ListAnnouncementCategories::route('/'),
            'create' => CreateAnnouncementCategory::route('/create'),
            'edit' => EditAnnouncementCategory::route('/{record}/edit'),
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
