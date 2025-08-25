<?php

namespace App\Filament\Resources\Partners\Schemas;

use Filament\Schemas\Schema;                         // ✅ v4 schema
use Filament\Schemas\Components\Section;            // ✅ Section moved here in v4
use Filament\Forms\Components\TextInput;            // fields still under Forms\Components
use Filament\Forms\Components\Textarea;

final class PartnerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('partners'))
                ->columns(2)
                ->components([                                   // ✅ use components(), not schema()
                    TextInput::make('name')
                        ->label(__('name'))
                        ->required()
                        ->maxLength(255),

                    TextInput::make('pct')
                        ->label(__('pct'))
                        ->numeric()
                        ->minValue(0)
                        ->maxValue(100)
                        ->step(0.01)
                        ->default(0.00)
                        ->suffix('%'),

                    TextInput::make('phone')
                        ->label(__('phone'))
                        ->tel()
                        ->maxLength(30),

                    Textarea::make('address')
                        ->label(__('address'))
                        ->rows(2)
                        ->columnSpanFull(),

                    Textarea::make('notes')
                        ->label(__('notes'))
                        ->rows(3)
                        ->columnSpanFull(),
                ]),
        ]);
    }
}
