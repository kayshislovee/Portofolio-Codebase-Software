<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ProductInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                ImageEntry::make('image')
                    ->disk('public_root')
                    ->placeholder('-'),
                TextEntry::make('name'),
                TextEntry::make('slug'),
                TextEntry::make('category')
                    ->formatStateUsing(fn ($state) => config('company.categories.'.$state, $state)),
                TextEntry::make('genre')
                    ->placeholder('-'),
                TextEntry::make('price')
                    ->money('IDR')
                    ->placeholder('-'),
                TextEntry::make('status')
                    ->badge(),
                TextEntry::make('platforms')
                    ->formatStateUsing(fn ($state) => collect($state ?? [])
                        ->map(fn ($p) => config('company.platforms.'.$p, $p))
                        ->implode(' · ')),
                TextEntry::make('short_description')
                    ->columnSpanFull(),
                TextEntry::make('description')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('features')
                    ->bulleted()
                    ->listWithLineBreaks()
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('name_en')
                    ->label('Name (EN)')
                    ->placeholder('-'),
                TextEntry::make('short_description_en')
                    ->label('Short description (EN)')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('description_en')
                    ->label('Description (EN)')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('features_en')
                    ->label('Features (EN)')
                    ->bulleted()
                    ->listWithLineBreaks()
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('gallery')
                    ->formatStateUsing(fn ($state) => is_array($state) ? count($state).' gambar' : $state)
                    ->placeholder('-'),
                TextEntry::make('screenshots')
                    ->formatStateUsing(fn ($state) => is_array($state) ? count($state).' gambar' : $state)
                    ->placeholder('-'),
                TextEntry::make('app_store_url')
                    ->placeholder('-'),
                TextEntry::make('play_store_url')
                    ->placeholder('-'),
                TextEntry::make('website_url')
                    ->placeholder('-'),
                TextEntry::make('demo_url')
                    ->placeholder('-'),
                TextEntry::make('video_url')
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
