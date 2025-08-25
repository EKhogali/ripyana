<?php

namespace App\Filament\Resources\Cars\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\SelectFilter;

class CarsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('plate_number')->label(__('plate_number'))->searchable()->sortable(),
                TextColumn::make('vin')->label(__('vin'))->limit(12)->searchable(),
                TextColumn::make('make')->label(__('make'))->searchable(),
                TextColumn::make('model')->label(__('model'))->searchable(),
                TextColumn::make('year')->label(__('year'))->sortable(),
                TextColumn::make('hours_on_meter')->label(__('hours_on_meter'))->sortable(),
                TextColumn::make('rate_per_day')->label(__('rate_per_day'))->money('lyd', true),
                TextColumn::make('status')->label(__('status'))->badge()->color(fn ($state) => match ($state) {
                    'available' => 'success',
                    'rented' => 'warning',
                    'maintenance' => 'info',
                    'retired' => 'gray',
                    default => 'gray',
                }),
                TextColumn::make('created_at')->label(__('created_at'))->dateTime()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')->label(__('status'))
                    ->options([
                        'available'   => __('available'),
                        'rented'      => __('rented'),
                        'maintenance' => __('maintenance'),
                        'retired'     => __('retired'),
                    ]),
            ])
            ->recordActions([ EditAction::make() ])
            ->toolbarActions([ BulkActionGroup::make([ DeleteBulkAction::make() ]) ]);
    }
}
