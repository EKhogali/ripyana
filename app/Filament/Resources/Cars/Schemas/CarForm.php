<?php

namespace App\Filament\Resources\Cars\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;

class CarForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('cars'))
                ->columns(2)
                ->components([
                    TextInput::make('make')->label(__('make'))->required()->maxLength(255),
                    TextInput::make('model')->label(__('model'))->required()->maxLength(255),
                    TextInput::make('year')->label(__('year'))->numeric()->minValue(1900)->maxValue((int) date('Y') + 1)->required(),
                    TextInput::make('vin')->label(__('vin'))->required()->maxLength(255),
                    TextInput::make('plate_number')->label(__('plate_number'))->required()->maxLength(255),

                    TextInput::make('hours_on_meter')->label(__('hours_on_meter'))->numeric()->minValue(0)->default(0),
                    Select::make('status')->label(__('status'))
                        ->options([
                            'available'   => __('available'),
                            'rented'      => __('rented'),
                            'maintenance' => __('maintenance'),
                            'retired'     => __('retired'),
                        ])->required()->native(false),

                    TextInput::make('rate_per_day')->label(__('rate_per_day'))->numeric()->minValue(0)->step(0.01),
                    Textarea::make('notes')->label(__('notes'))->rows(3)->columnSpanFull(),
                ]),
        ]);
    }
}
