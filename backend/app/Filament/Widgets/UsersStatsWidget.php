<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class UsersStatsWidget extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        return [
            Stat::make('إجمالي المستخدمين', User::count())
                ->description('جميع المستخدمين المسجلين')
                ->icon('heroicon-o-users')
                ->color('primary'),

            Stat::make('المعلمون', User::role('teacher')->count())
                ->description('عدد المعلمين')
                ->icon('heroicon-o-academic-cap')
                ->color('success'),

            Stat::make('الطلاب', User::role('student')->count())
                ->description('عدد الطلاب')
                ->icon('heroicon-o-user-group')
                ->color('info'),

            Stat::make('أولياء الأمور', User::role('parent')->count())
                ->description('عدد أولياء الأمور')
                ->icon('heroicon-o-heart')
                ->color('warning'),
        ];
    }
}
