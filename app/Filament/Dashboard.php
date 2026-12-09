<?php

namespace App\Filament;

use Filament\Pages\Dashboard as BaseDashboard;
use Illuminate\Contracts\Support\Htmlable;

class Dashboard extends BaseDashboard
{
    protected static ?string $navigationLabel = 'Beranda';

    protected static ?int $navigationSort = -10;

    public function getTitle(): string | Htmlable
    {
        return 'Beranda';
    }
}
