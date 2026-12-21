<?php

namespace App\Filament\Resources\SiteTexts\Tables;

use App\Models\SiteText;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class SiteTextsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('section')
            ->columns([
                TextColumn::make('section')
                    ->label('Bagian')
                    ->badge()
                    ->sortable()
                    ->searchable(),
                TextColumn::make('key')
                    ->label('Kunci')
                    ->searchable()
                    ->sortable()
                    ->limit(40),
                TextColumn::make('text_id')
                    ->label('Indonesia')
                    ->limit(60)
                    ->wrap()
                    ->toggleable(),
                TextColumn::make('text_en')
                    ->label('English')
                    ->limit(60)
                    ->wrap()
                    ->toggleable(),
                TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('section')
                    ->label('Bagian')
                    ->options(fn () => SiteText::query()
                        ->distinct()
                        ->orderBy('section')
                        ->pluck('section', 'section')
                        ->all()),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
