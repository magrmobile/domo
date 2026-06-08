<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Información del Producto')
                    ->schema([
                        TextInput::make('product_name')
                            ->label('Nombre del Producto')
                            ->required()
                            ->maxLength(150),
                        Select::make('process_id')
                            ->label('Proceso Asociado')
                            ->relationship('process', 'description')
                            ->native(false)
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('family_id')
                            ->label('Familia Asociada')
                            ->relationship('family', 'family_name')
                            ->native(false)
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('metal_type')
                            ->label('Tipo de Metal')
                            ->options([
                                'AL' => 'Aluminio',
                                'AL S8000' => 'Aluminio S8000',
                                'CCA' => 'Cobre CCA',
                                'CU' => 'Cobre',
                                'CCS' => 'Cobre CCS',
                            ])
                            ->native(false)
                            ->required(),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
