<?php

namespace App\Filament\Resources\Roles\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Illuminate\Support\Str;

class RoleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label(__('name'))
                ->required()
                ->live(onBlur: true),

            TextInput::make('slug')
                ->label('slug')
                ->required()
                ->afterStateUpdated(fn ($state, $set) => $set('slug', Str::of($state)->slug())),

            Select::make('users')
                ->label(__('users'))
                ->relationship('users', 'name')
                ->multiple()
                ->preload()
                ->searchable(),
        ]);
    }
}
