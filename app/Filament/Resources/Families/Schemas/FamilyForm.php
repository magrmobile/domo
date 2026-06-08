<?php

namespace App\Filament\Resources\Families\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;

class FamilyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Información de la Familia')
                    ->schema([
                        TextInput::make('family_name')
                            ->label('Nombre de Familia')
                            ->required()
                            ->minLength(3)
                            ->placeholder('Ingrese el nombre de la familia')
                            ->maxLength(100),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
