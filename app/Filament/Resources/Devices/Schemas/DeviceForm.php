<?php

namespace App\Filament\Resources\Devices\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;


class DeviceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Información del dispositivo')
                    ->schema([
                        TextInput::make('device_name')
                            ->label('Nombre del dispositivo')
                            ->required()
                            ->maxLength(50)
                            ->placeholder('Ingresa el nombre del dispositivo')
                            ->helperText('Ejemplo: "Dispositivo 1"'),
                        TextInput::make('serial_number')
                            ->label('Número de serie')
                            ->required()
                            ->maxLength(50)
                            ->placeholder('Ingresa el número de serie')
                            ->helperText('Ejemplo: "SN123456789"'),
                        TextInput::make('mac_address')
                            ->label('MAC Address')
                            ->required()
                            ->maxLength(17)
                            ->placeholder('Ingresa la dirección MAC')
                            ->helperText('Ejemplo: "00:1A:2B:3C:4D:5E"'),
                        Textarea::make('description')
                            ->label('Descripción')
                            ->maxLength(100)
                            ->placeholder('Ingresa una descripción del dispositivo')
                            ->helperText('Ejemplo: "Este dispositivo se utiliza para..."'),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
