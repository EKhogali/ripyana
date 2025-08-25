<?php

namespace App\Filament\Resources\Rentals\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;

class RentalsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('invoice_number')->label(__('invoice_number'))->searchable(),
                TextColumn::make('customer.name')->label(__('customer'))->searchable(),
                TextColumn::make('car.plate_number')->label(__('cars'))->searchable(),
                TextColumn::make('driver.name')->label(__('driver'))->searchable(),

                TextColumn::make('start_date')->label(__('start_date'))->dateTime()->sortable(),
                TextColumn::make('end_date')->label(__('end_date'))->dateTime()->sortable(),

                // (3) unified numeric formatting
                TextColumn::make('daily_rate')->label(__('daily_rate'))
                    ->formatStateUsing(fn ($s) => number_format((float) $s, 2))
                    ->alignRight(),

                TextColumn::make('days_count')->label(__('days_count'))
                    ->formatStateUsing(fn ($s) => number_format((float) $s, 2))
                    ->alignRight(),

                TextColumn::make('total_cost')->label(__('total_cost'))
                    ->formatStateUsing(fn ($s) => number_format((float) $s, 2))
                    ->alignRight(),

                TextColumn::make('status')->label(__('status'))->badge()->color(fn ($s) => match ($s) {
                    'booked' => 'gray', 'ongoing' => 'warning', 'completed' => 'success',
                    'cancelled' => 'danger', 'financially_closed' => 'info', default => 'gray',
                }),

                TextColumn::make('created_at')->label(__('created_at'))->dateTime()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')->label(__('status'))
                    ->options([
                        'booked' => __('booked'),
                        'ongoing' => __('ongoing'),
                        'completed' => __('completed'),
                        'cancelled' => __('cancelled'),
                        'financially_closed' => __('financially_closed'),
                    ]),
            ])
            ->recordActions([ EditAction::make() ])
            ->toolbarActions([ BulkActionGroup::make([ DeleteBulkAction::make() ]) ]);
    }
}
