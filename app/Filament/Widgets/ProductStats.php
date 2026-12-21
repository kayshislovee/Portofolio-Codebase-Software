<?php

namespace App\Filament\Widgets;

use App\Models\Partner;
use App\Models\Product;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ProductStats extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $products = Product::count();
        $partners = Partner::count();
        $android = Product::where('platforms', 'like', '%"android"%')->count();
        $web = Product::where('platforms', 'like', '%"web"%')->count();

        return [
            Stat::make('Produk', $products)
                ->description('Total produk digital')
                ->descriptionIcon(Heroicon::OutlinedRectangleStack)
                ->color('primary'),
            Stat::make('Mitra', $partners)
                ->description('Total mitra kerja sama')
                ->descriptionIcon(Heroicon::OutlinedUserGroup)
                ->color('success'),
            Stat::make('Android', $android)
                ->description('Produk dengan aplikasi Android')
                ->descriptionIcon(Heroicon::OutlinedDevicePhoneMobile)
                ->color('info'),
            Stat::make('Web', $web)
                ->description('Produk berbasis web')
                ->descriptionIcon(Heroicon::OutlinedGlobeAlt)
                ->color('warning'),
        ];
    }
}
