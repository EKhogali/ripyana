<?php

namespace App\Filament\Resources\Customers\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;

class CustomerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('customers'))
                ->columns(2)
                ->components([
                    TextInput::make('name')->label(__('name'))->required()->maxLength(255),
                    TextInput::make('email')->label(__('email'))->email()->required()->maxLength(255),
                    TextInput::make('phone')->label(__('phone'))->required()->maxLength(30),
                    Textarea::make('address')->label(__('address'))->rows(3)->columnSpanFull()
                    ->required(),
                ]),
        ]);
    }
}
