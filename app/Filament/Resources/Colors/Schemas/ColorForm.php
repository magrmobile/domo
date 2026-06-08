<?php

namespace App\Filament\Resources\Colors\Schemas;

use Filament\Forms\Components\ColorPicker;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;

class ColorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Información del Color')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nombre del Color')
                            ->required()
                            ->unique(table: 'colors', column: 'name', ignoreRecord: true)
                            ->placeholder('Ingrese el nombre del color')
                            ->helperText('El nombre del color debe ser único.'),
                        ColorPicker::make('hex_code')
                            ->label('Código Hexadecimal')
                            ->required()
                            ->unique(table: 'colors', column: 'hex_code', ignoreRecord: true)
                            ->placeholder('Ingrese el código hexadecimal (e.g., #FF5733)')
                            ->helperText('El código hexadecimal debe ser único y en formato válido.'),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
