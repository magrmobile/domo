<?php

namespace App\Filament\Resources\Machines\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;

class MachineForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Información de la Máquina')
                    ->schema([
                        TextInput::make('machine_name')
                            ->label('Nombre de Máquina')
                            ->required()
                            ->maxLength(255),
                        Select::make('device_id')
                            ->label('Dispositivo Asociado')
                            ->relationship('device', 'device_name')
                            ->native(false)
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('process_id')
                            ->label('Proceso Asociado')
                            ->relationship('process', 'description')
                            ->native(false)
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('warehouse')
                            ->label('Almacén')
                            ->options([
                                'AL' => 'Aluminio',
                                'CU' => 'Cobre',
                            ])
                            ->native(false)
                            ->required(),
                        Select::make('location')
                            ->label('Ubicación')
                            ->options([
                                'Santo Tomas' => 'Santo Tomas',
                                'Santa Elena' => 'Santa Elena',
                            ])
                            ->native(false)
                            ->required(),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
