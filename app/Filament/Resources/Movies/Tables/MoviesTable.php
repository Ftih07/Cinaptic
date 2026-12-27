<?php

namespace App\Filament\Resources\Movies\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MoviesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('poster')
                    ->label('Poster')
                    ->disk('public')
                    ->circular()
                    ->defaultImageUrl(url('/images/no-image.svg')),

                TextColumn::make('title')
                    ->label('Judul Film')
                    ->searchable()
                    ->weight('bold')
                    ->description(fn($record) => $record->director ? 'Dir: ' . $record->director : ''),

                TextColumn::make('categories.name')
                    ->label('Genre')
                    ->badge()
                    ->color('info')
                    ->searchable(),

                TextColumn::make('age')
                    ->label('Rating')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'SU' => 'success',
                        '13+' => 'warning',
                        '17+' => 'danger',
                        '21+' => 'danger',
                        default => 'gray',
                    }),

                TextColumn::make('duration')
                    ->label('Durasi')
                    ->numeric()
                    ->suffix(' Menit')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Didaftarkan')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                //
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
