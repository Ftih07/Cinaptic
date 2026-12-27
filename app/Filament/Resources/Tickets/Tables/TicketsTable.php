<?php

namespace App\Filament\Resources\Tickets\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TicketsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('ticket_code')
                    ->label('Kode Tiket')
                    ->searchable()
                    ->weight('bold')
                    ->icon('heroicon-o-qr-code')
                    ->copyable()
                    ->copyMessage('Kode tiket disalin!'),

                TextColumn::make('booking.booking_code')
                    ->label('Ref. Booking')
                    ->searchable()
                    ->sortable()
                    ->description(fn($record) => $record->booking->user->name ?? 'Unknown'),

                TextColumn::make('booking.showtime.movie.title')
                    ->label('Film & Jadwal')
                    ->searchable()
                    ->sortable()
                    ->description(fn($record) => \Carbon\Carbon::parse($record->booking->showtime->show_date)->format('d M') . ' | ' . \Carbon\Carbon::parse($record->booking->showtime->start_time)->format('H:i')),

                TextColumn::make('seat_code')
                    ->label('Kursi')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('info')
                    ->size('lg'),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'valid' => 'success',
                        'used' => 'danger',
                        default => 'gray',
                    })
                    ->searchable(),

                TextColumn::make('created_at')
                    ->label('Dibuat Pada')
                    ->dateTime('d M Y, H:i')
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
