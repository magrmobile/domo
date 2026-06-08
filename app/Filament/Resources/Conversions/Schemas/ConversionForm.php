<?php

namespace App\Filament\Resources\Conversions\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;

class ConversionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Información de la conversión')
                    ->schema([
                        TextInput::make('description')
                            ->label('Descripcion')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Ingresa una descripción para la conversión')
                            ->helperText('Ejemplo: "De metros a pies"'),
                        TextInput::make('factor')
                            ->label('Factor')
                            ->numeric()
                            ->required()
                            ->placeholder('Ingresa el factor de conversión')
                            ->helperText('Ejemplo: "3.28084" para convertir de metros a, pies'),
                        Select::make('type')
                            ->label('Tipo')
                            ->required()
                            ->native(false)
                            ->options([
                                'R' => 'Rollo',
                                'C' => 'Carrete',
                            ])
                            ->placeholder('Selecciona el tipo de conversión')
                            ->helperText('Selecciona el tipo de conversión, R para rollo y C para carrete'),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
