<?php

namespace App\Filament\Widgets;

use App\Models\Activity;
use App\Models\Announcement;
use App\Models\Article;
use App\Models\ContactMessage;
use App\Models\GalleryAlbum;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ContentStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Artikel terbit', Article::query()->published()->count()),
            Stat::make('Pengumuman', Announcement::query()->published()->count()),
            Stat::make('Kegiatan', Activity::query()->count()),
            Stat::make('Album galeri', GalleryAlbum::query()->count()),
            Stat::make('Pesan belum dibaca', ContactMessage::query()->where('status', 'unread')->count()),
        ];
    }
}
