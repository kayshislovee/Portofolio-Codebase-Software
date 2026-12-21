<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('name')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, $set) => $set('slug', Str::slug((string) $state))),
                TextInput::make('slug')
                    ->required()
                    ->unique(ignoreRecord: true),
                Select::make('category')
                    ->options(config('company.categories'))
                    ->required(),
                TextInput::make('genre'),
                Textarea::make('short_description')
                    ->required()
                    ->rows(2)
                    ->maxLength(255)
                    ->columnSpanFull(),
                RichEditor::make('description')
                    ->columnSpanFull(),
                TextInput::make('price')
                    ->numeric()
                    ->prefix('Rp'),
                Select::make('status')
                    ->options([
                        'available' => 'Available',
                        'sold' => 'Sold',
                    ])
                    ->default('available')
                    ->required(),
                CheckboxList::make('platforms')
                    ->options(config('company.platforms'))
                    ->columns(3)
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('app_store_url')->url(),
                TextInput::make('play_store_url')->url(),
                TextInput::make('website_url')->url(),
                TextInput::make('demo_url')->url(),
                TextInput::make('video_url')->url(),
                FileUpload::make('image')
                    ->image()
                    ->disk('public_root')
                    ->directory('images/products')
                    ->columnSpanFull(),
                FileUpload::make('gallery')
                    ->image()
                    ->multiple()
                    ->reorderable()
                    ->disk('public_root')
                    ->directory('images/products/gallery'),
                FileUpload::make('screenshots')
                    ->image()
                    ->multiple()
                    ->reorderable()
                    ->disk('public_root')
                    ->directory('images/products/screenshots'),
                TagsInput::make('features')
                    ->columnSpanFull(),
                Section::make('English translation')
                    ->description('Opsional. Jika kosong, frontend memakai teks Indonesia.')
                    ->columns(2)
                    ->collapsible()
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('name_en')
                            ->label('Name (EN)'),
                        Textarea::make('short_description_en')
                            ->label('Short description (EN)')
                            ->rows(2)
                            ->maxLength(255),
                        RichEditor::make('description_en')
                            ->label('Description (EN)')
                            ->columnSpanFull(),
                        TagsInput::make('features_en')
                            ->label('Features (EN)')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
