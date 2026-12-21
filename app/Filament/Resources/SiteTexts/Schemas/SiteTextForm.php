<?php

namespace App\Filament\Resources\SiteTexts\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class SiteTextForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('section')
                    ->label('Bagian')
                    ->required()
                    ->helperText('Contoh: hero, about, products, contact, footer'),
                TextInput::make('key')
                    ->label('Kunci')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->helperText('Dipakai kode untuk mengambil teks. Contoh: hero.title'),
                Textarea::make('text_id')
                    ->label('Teks Indonesia')
                    ->rows(3)
                    ->columnSpanFull(),
                Textarea::make('text_en')
                    ->label('English')
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }
}
