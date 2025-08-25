<?php

namespace App\Filament\Resources\Users\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Columns\IconColumn;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label(__('name'))
                    ->searchable(),

                TextColumn::make('email')
                    ->label(__('email'))
                    ->searchable(),

                IconColumn::make('email_verified_at')
                    ->label(__('document')) // or create a key like "verified"
                    ->boolean()
                    ->sortable(),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                // Roles badges
                TextColumn::make('roles.name')
                    ->label(__('roles'))
                    ->badge()
                    ->separator(', ')
                    ->limit(3)
                    ->tooltip(fn ($record) => $record->roles->pluck('name')->join(', '))
                    ->searchable()
                    ->toggleable(),
            ])
            ->filters([
                // SelectFilter::make('roles')
                //     ->label(__('roles'))
                //     ->relationship('roles', 'name')
                //     ->multiple(),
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
