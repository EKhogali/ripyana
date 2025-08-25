<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Illuminate\Support\Facades\Hash;

class UserForm
{
   public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label(__('name'))
                ->required(),

            TextInput::make('email')
                ->label(__('email'))
                ->email()
                ->required(),

            DateTimePicker::make('email_verified_at')
                ->label(__('email').' - '.__('document')), // tweak as you like

            // Roles (many-to-many)
            Select::make('roles')
                ->label(__('roles'))
                ->relationship('roles', 'name')
                ->multiple()
                ->preload()
                ->searchable()
                ->helperText(__('roles')),

            // Password: create-only, hidden on edit, only saved when filled
            TextInput::make('password')
                ->label(__('password'))
                ->password()
                ->revealable()
                ->hidden(fn (string $operation) => $operation === 'edit')
                ->required(fn (string $operation) => $operation === 'create')
                ->dehydrateStateUsing(fn ($state) => filled($state) ? Hash::make($state) : null)
                ->dehydrated(fn ($state) => filled($state)),
        ]);
    }
}
