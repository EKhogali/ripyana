<?php

namespace App\Filament\Resources\Drivers\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;

class DriverForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('drivers'))
                ->columns(2)
                ->components([
                    TextInput::make('name')->label(__('name'))->required()->maxLength(255),
                    TextInput::make('email')->label(__('email'))->email()->maxLength(255),
                    TextInput::make('phone')->label(__('phone'))->maxLength(30),

                    TextInput::make('license_number')->label(__('license_number'))->maxLength(255),
                    DatePicker::make('license_expires_at')->label(__('license_expires_at'))->native(false),

                    Select::make('status')->label(__('status'))
                        ->options([
                            'active'   => __('active'),
                            'inactive' => __('inactive'),
                            'suspended'=> __('suspended'),
                        ])->required()->native(false),

                    Textarea::make('notes')->label(__('notes'))->rows(3)->columnSpanFull(),
                ]),
        ]);
    }
}
