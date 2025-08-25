<?php

namespace App\Filament\Resources\Drivers\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;

class DriversTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label(__('name'))->searchable()->sortable(),
                TextColumn::make('phone')->label(__('phone'))->searchable(),
                TextColumn::make('email')->label(__('email'))->searchable(),
                TextColumn::make('license_number')->label(__('license_number'))->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('license_expires_at')->label(__('license_expires_at'))->date()->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('status')->label(__('status'))->badge()->color(fn ($s) => match ($s) {
                    'active' => 'success', 'inactive' => 'gray', 'suspended' => 'danger', default => 'gray',
                }),
                TextColumn::make('created_at')->label(__('created_at'))->dateTime()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')->label(__('status'))
                    ->options([
                        'active' => __('active'),
                        'inactive' => __('inactive'),
                        'suspended' => __('suspended'),
                    ]),
            ])
            ->recordActions([ EditAction::make() ])
            ->toolbarActions([ BulkActionGroup::make([ DeleteBulkAction::make() ]) ]);
    }
}
