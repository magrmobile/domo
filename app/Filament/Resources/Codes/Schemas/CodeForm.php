<?php

namespace App\Filament\Resources\Codes\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section;

class CodeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Información del Código')
                    ->schema([
                        TextInput::make('code')
                            ->label('Código')
                            ->required()
                            ->numeric()
                            ->unique(table: 'codes', column: 'code', ignoreRecord: true)
                            ->placeholder('Ingrese el código')
                            ->helperText('El código debe ser único y numérico.'),
                        TextInput::make('description')
                            ->label('Descripción')
                            ->required()
                            ->placeholder('Ingrese la descripción del código')
                            ->helperText('Proporcione una descripción para el código.'),
                        Select::make('type')
                            ->label('Tipo')
                            ->native(false)
                            ->required()
                            ->options([
                                'No programado' => 'No programado',
                                'Programado' => 'Programado',
                            ])
                            ->placeholder('Seleccione el tipo de código')
                            ->helperText('Seleccione el tipo correspondiente para este código.'),
                ])
                ->columnSpanFull(),
            ]);
    }
}
