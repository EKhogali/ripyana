<?php

namespace App\Filament\Resources\Rentals\Schemas;

use Filament\Schemas\Schema;                         // v4 schema
use Filament\Schemas\Components\Section;            // layout components live here in v4
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Get;
use Filament\Forms\Set;

final class RentalForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            // General info / relations
            Section::make(__('rentals'))
                ->columns(2)
                ->components([
                    Select::make('customer_id')->label(__('customers'))
                        ->relationship('customer', 'name')->searchable()->preload()->required(),

                    Select::make('car_id')->label(__('cars'))
                        ->relationship('car', 'plate_number')->searchable()->preload()->required(),

                    Select::make('driver_id')->label(__('drivers'))
                        ->relationship('driver', 'name')->searchable()->preload()->required(),

                    TextInput::make('work_place')->label(__('work_place'))->maxLength(255),
                    TextInput::make('invoice_number')->label(__('invoice_number'))->maxLength(255),

                    DateTimePicker::make('start_date')->label(__('start_date'))->seconds(false)->required(),
                    DateTimePicker::make('end_date')->label(__('end_date'))->seconds(false)->required(),

                    Select::make('status')->label(__('status'))
                        ->options([
                            'booked'             => __('booked'),
                            'ongoing'            => __('ongoing'),
                            'completed'          => __('completed'),
                            'cancelled'          => __('cancelled'),
                            'financially_closed' => __('financially_closed'),
                        ])->required()->native(false),
                ]),

            // ---- (1) Pricing group: daily_rate, days_count, total_cost
            Section::make(__('pricing'))      // add "pricing" to ar.json if you want a label
                ->columns(3)
                ->components([
                    TextInput::make('daily_rate')->label(__('daily_rate'))
                        ->numeric()->minValue(0)->step(0.01)->required()
                        ->live(debounce: 400)
                        ->afterStateUpdated(function (Set $set, Get $get) {
                            $set('total_cost', self::calcTotal($get));
                        }),

                    TextInput::make('days_count')->label(__('days_count'))
                        ->numeric()->minValue(0)->step(0.01)
                        ->live(debounce: 400)
                        ->afterStateUpdated(function (Set $set, Get $get) {
                            $set('total_cost', self::calcTotal($get));
                        }),

                    // Auto-calculated, not editable, but persisted
                    TextInput::make('total_cost')->label(__('total_cost'))
                        ->numeric()->step(0.01)
                        ->readOnly()                                      // not user-editable
                        ->dehydrated(true)                                 // still submit value
                        ->dehydrateStateUsing(fn ($state, Get $get) => self::calcTotal($get)),
                ]),

            // ---- (1) Percentages group: rebiana_pct_amount, operate_pct_amount
            Section::make(__('percentages'))           // add "percentages": "النسب" to ar.json if you want
                ->columns(2)
                ->components([
                    TextInput::make('rebiana_pct_amount')
                        ->label(__('rebiana_pct_amount'))->numeric()->minValue(0)->step(0.01),

                    TextInput::make('operate_pct_amount')
                        ->label(__('operate_pct_amount'))->numeric()->minValue(0)->step(0.01),
                ]),
        ]);
    }

    /** Helper to compute total = daily_rate * days_count */
    private static function calcTotal(Get $get): float
    {
        $daily = (float) ($get->get('daily_rate') ?? 0);
        $days  = (float) ($get->get('days_count') ?? 0);
        return round($daily * $days, 2);
    }
}
